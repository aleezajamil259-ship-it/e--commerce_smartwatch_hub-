<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

/**
 * AI shopping assistant with two modes:
 * - General chat (greetings, small talk) → Gemini only, no MySQL catalogue
 * - Product questions → fetch MySQL products, pass as context, answer grounded in that data
 */
class GeminiChatbotService
{
    protected ?string $lastApiError = null;
    /**
     * @param  list<array{role?: string, content?: string}>  $history
     * @return array{reply: string, quick_replies: list<mixed>, products: list<array<string, mixed>>, mode: string|null, source: string}
     */
    public function reply(string $message, array $history = []): array
    {
        if (! $this->isConfigured()) {
            return $this->errorResponse(
                'The AI assistant is not configured yet. Add GEMINI_API_KEY to the .env file, set GEMINI_ENABLED=true, then run: php artisan config:clear'
            );
        }

        $message = trim($message);
        if ($message === '') {
            return $this->errorResponse('Please type a message — say hi, or ask about a watch.');
        }

        $productRelated = $this->isProductRelated($message, $history);
        $products = $productRelated
            ? $this->fetchRelevantProducts($message)
            : collect();

        if ($productRelated && $products->isEmpty()) {
            $products = $this->allActiveProducts();
        }

        try {
            $payload = $this->callGemini($message, $products, $history, $productRelated);
        } catch (Throwable $e) {
            Log::warning('Gemini chatbot failed: '.$e->getMessage(), [
                'exception' => $e::class,
            ]);

            return $this->errorResponse(
                'I could not reach the AI service right now. Please try again in a moment, or browse the shop.'
            );
        }

        if ($payload === null) {
            return $this->errorResponse(
                $this->lastApiError ?? 'The AI returned an empty response. Please try rephrasing your question.'
            );
        }

        $cardProducts = collect();

        if ($productRelated) {
            $slugs = collect($payload['product_slugs'] ?? [])
                ->filter(fn ($s) => is_string($s) && $s !== '')
                ->map(fn ($s) => Str::slug($s))
                ->unique()
                ->take(6)
                ->values();

            $cardProducts = $products
                ->filter(fn (Product $p) => $slugs->contains($p->slug))
                ->values();

            if ($cardProducts->isEmpty() && $slugs->isNotEmpty()) {
                $cardProducts = Product::query()
                    ->with('category')
                    ->where('is_active', true)
                    ->whereIn('slug', $slugs->all())
                    ->get();
            }

            if ($cardProducts->isEmpty() && $products->isNotEmpty() && $this->looksLikeProductListing($message)) {
                $cardProducts = $products->take(4)->values();
            }
        }

        $mode = $payload['mode'] ?? null;
        if (! in_array($mode, ['compare_pick', 'quiz'], true)) {
            $mode = null;
        }

        $quick = $payload['quick_replies'] ?? $this->defaultQuickReplies();

        return [
            'reply' => (string) ($payload['reply'] ?? 'How else can I help?'),
            'quick_replies' => is_array($quick) ? array_values($quick) : $this->defaultQuickReplies(),
            'products' => $cardProducts->map(fn (Product $p) => $this->productPayload($p))->all(),
            'mode' => $mode,
            'source' => $productRelated ? 'gemini_catalogue' : 'gemini_chat',
        ];
    }

    public function isConfigured(): bool
    {
        return (bool) config('services.gemini.enabled')
            && filled(config('services.gemini.key'));
    }

    /**
     * True when the user is asking about products / shopping — then we load MySQL.
     * False for greetings, small talk, and general chat.
     *
     * @param  list<array{role?: string, content?: string}>  $history
     */
    protected function isProductRelated(string $message, array $history = []): bool
    {
        $raw = trim($message);
        $text = Str::lower($raw);

        // Card / UI intents always hit the catalogue
        if (preg_match('/^(details:|compare:|quiz:)/i', $raw)) {
            return true;
        }

        // Pure greetings / thanks / small talk — no DB
        if ($this->isGeneralChatOnly($text)) {
            return false;
        }

        // Explicit product / shopping language
        if ($this->looksLikeProductQuery($text)) {
            return true;
        }

        // Known product name mentioned
        if ($this->mentionsCatalogueProduct($text)) {
            return true;
        }

        // Short follow-up during an active product / quiz conversation
        $recent = collect($history)
            ->filter(fn ($h) => is_array($h) && filled($h['content'] ?? null))
            ->take(-6)
            ->map(fn ($h) => Str::lower((string) $h['content']))
            ->implode(' ');

        if ($recent !== '' && Str::contains($recent, [
            'budget', 'recommend', 'catalogue', 'quiz', 'compare', 'in stock',
            'men\'s', 'women\'s', 'price', '£', 'which watch', 'style quiz',
            'tap a', 'watch #',
        ])) {
            return true;
        }

        return false;
    }

    protected function isGeneralChatOnly(string $text): bool
    {
        $text = trim($text);

        if ($text === '') {
            return true;
        }

        // Short social messages
        if (preg_match(
            '/^(hi|hello|hey|hiya|yo|hola|salaam|salam|good\s*(morning|afternoon|evening|night)|how\s*are\s*you|how\'?s\s*it\s*going|what\'?s\s*up|thanks|thank\s*you|ty|cheers|bye|goodbye|see\s*you|nice\s*to\s*meet\s*you|who\s*are\s*you|what\s*can\s*you\s*do|help)[\s!.?]*$/iu',
            $text
        )) {
            return true;
        }

        // Small-talk patterns without product intent
        if (preg_match(
            '/\b(how are you|what\'?s your name|tell me a joke|good (morning|afternoon|evening)|nice day|weather|just chatting|bored)\b/u',
            $text
        ) && ! $this->looksLikeProductQuery($text)) {
            return true;
        }

        return false;
    }

    protected function looksLikeProductQuery(string $text): bool
    {
        return (bool) preg_match(
            '/\b(watch|watches|rolex|cartier|omega|price|priced|cost|budget|stock|sku|feature|features|recommend|suggest|compare|comparison|difference|men\'?s|women\'?s|mens|womens|luxury|cheap|affordable|under\s*£?\d+|over\s*£?\d+|help me choose|quiz|order|checkout|cart|cod|cash on delivery|in stock|out of stock|details?:|shop|confused|unsure|not sure|don\'?t know what to buy|which one should i buy|what should i buy)\b/u',
            $text
        ) || Str::contains($text, ['details:', 'compare:', 'vs ', ' versus ']);
    }

    protected function looksLikeProductListing(string $message): bool
    {
        return $this->looksLikeProductQuery(Str::lower($message));
    }

    protected function mentionsCatalogueProduct(string $text): bool
    {
        $names = Product::query()
            ->where('is_active', true)
            ->pluck('name')
            ->map(fn ($n) => Str::lower((string) $n))
            ->filter(fn ($n) => strlen($n) >= 4);

        foreach ($names as $name) {
            if (Str::contains($text, $name)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return Collection<int, Product>
     */
    protected function fetchRelevantProducts(string $message): Collection
    {
        $raw = trim($message);

        if (preg_match('/^details:\s*(.+)$/i', $raw, $m)) {
            $found = $this->findProductsByNameOrSlug(trim($m[1]));

            return $found->isNotEmpty() ? $found : $this->allActiveProducts();
        }

        if (preg_match('/^compare:\s*([^|]+)\|(.+)$/i', $raw, $m)) {
            $a = $this->findProductsByNameOrSlug(trim($m[1]));
            $b = $this->findProductsByNameOrSlug(trim($m[2]));

            return $a->merge($b)->unique('id')->values();
        }

        $text = Str::lower($raw);
        $query = Product::query()->with('category')->where('is_active', true);
        $filtered = false;

        $wantsWomen = (bool) preg_match('/\b(women|women\'s|womens|lady|ladies|female)\b/u', $text);
        $wantsMen = (bool) preg_match('/\b(men|men\'s|mens|male|gentleman)\b/u', $text) && ! $wantsWomen;

        if ($wantsWomen) {
            $query->whereHas('category', fn ($q) => $q->where('slug', 'womens-watches'));
            $filtered = true;
        } elseif ($wantsMen) {
            $query->whereHas('category', fn ($q) => $q->where('slug', 'mens-watches'));
            $filtered = true;
        }

        if (preg_match('/under\s*£?\s*(\d+)/', $text, $m) || preg_match('/below\s*£?\s*(\d+)/', $text, $m)
            || preg_match('/budget\s*(?:of|is|:)?\s*£?\s*(\d+)/', $text, $m)) {
            $query->where('price', '<=', (float) $m[1]);
            $filtered = true;
        }

        if (preg_match('/over\s*£?\s*(\d+)/', $text, $m) || preg_match('/above\s*£?\s*(\d+)/', $text, $m)) {
            $query->where('price', '>=', (float) $m[1]);
            $filtered = true;
        }

        if (Str::contains($text, ['cheap', 'affordable', 'budget', 'inexpensive'])) {
            $query->where('price', '<=', 500);
            $filtered = true;
        }

        if (Str::contains($text, ['luxury', 'premium', 'expensive'])) {
            $query->where('price', '>=', 5000);
            $filtered = true;
        }

        $tokens = collect(preg_split('/[\s,?.!]+/', $text) ?: [])
            ->map(fn ($t) => trim($t))
            ->filter(fn ($t) => strlen($t) >= 4)
            ->reject(fn ($t) => in_array($t, [
                'want', 'need', 'show', 'find', 'with', 'have', 'please', 'about',
                'watch', 'watches', 'something', 'under', 'over', 'from', 'that', 'this',
                'tell', 'more', 'help', 'choose', 'compare', 'difference', 'recommend',
                'suggest', 'looking', 'style', 'quiz', 'which', 'would', 'could',
            ], true))
            ->take(6)
            ->values();

        if ($tokens->isNotEmpty()) {
            $query->where(function ($q) use ($tokens, $text) {
                $q->where('name', 'like', "%{$text}%")
                    ->orWhere('description', 'like', "%{$text}%")
                    ->orWhere('sku', 'like', "%{$text}%");

                foreach ($tokens as $token) {
                    $q->orWhere('name', 'like', "%{$token}%")
                        ->orWhere('description', 'like', "%{$token}%")
                        ->orWhere('sku', 'like', "%{$token}%");
                }
            });
            $filtered = true;
        }

        $results = $query->orderBy('name')->limit(12)->get();

        if (! $filtered || $results->count() < 2) {
            return $this->allActiveProducts();
        }

        return $results;
    }

    /**
     * @return Collection<int, Product>
     */
    protected function findProductsByNameOrSlug(string $needle): Collection
    {
        $needle = trim($needle);
        if ($needle === '') {
            return collect();
        }

        $slug = Str::slug($needle);

        $exact = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->where(function ($q) use ($needle, $slug) {
                $q->where('slug', $slug)
                    ->orWhere('slug', $needle)
                    ->orWhere('name', $needle);
            })
            ->get();

        if ($exact->isNotEmpty()) {
            return $exact;
        }

        return Product::query()
            ->with('category')
            ->where('is_active', true)
            ->where(function ($q) use ($needle) {
                $q->where('name', 'like', "%{$needle}%")
                    ->orWhere('slug', 'like', '%'.Str::slug($needle).'%');
            })
            ->orderBy('name')
            ->limit(4)
            ->get();
    }

    /**
     * @return Collection<int, Product>
     */
    protected function allActiveProducts(): Collection
    {
        return Product::query()
            ->with('category')
            ->where('is_active', true)
            ->orderBy('name')
            ->limit(20)
            ->get();
    }

    /**
     * @param  Collection<int, Product>  $products
     * @param  list<array{role?: string, content?: string}>  $history
     * @return array{reply?: string, product_slugs?: list<string>, quick_replies?: list<mixed>, mode?: string|null}|null
     */
    protected function callGemini(string $message, Collection $products, array $history = [], bool $productRelated = false): ?array
    {
        $this->lastApiError = null;

        $key = (string) config('services.gemini.key');
        $base = rtrim((string) config('services.gemini.endpoint'), '/');
        $configuredModel = (string) config('services.gemini.model', 'gemini-flash-latest');

        $catalogue = $products->map(fn (Product $p) => [
            'slug' => $p->slug,
            'name' => $p->name,
            'category' => $p->category?->name,
            'price_gbp' => (float) $p->price,
            'compare_price_gbp' => $p->compare_price !== null ? (float) $p->compare_price : null,
            'stock' => (int) $p->stock,
            'sku' => $p->sku,
            'description' => $p->description,
            'url_path' => '/shop/'.$p->slug,
        ])->values()->all();

        $cleanHistory = collect($history)
            ->filter(fn ($h) => is_array($h) && filled($h['content'] ?? null))
            ->map(fn ($h) => [
                'role' => in_array($h['role'] ?? '', ['user', 'assistant'], true) ? $h['role'] : 'user',
                'content' => Str::limit((string) $h['content'], 400),
            ])
            ->take(-8)
            ->values()
            ->all();

        $system = $productRelated
            ? $this->productGroundedSystemPrompt()
            : $this->generalChatSystemPrompt();

        $userPayload = json_encode([
            'mode' => $productRelated ? 'product_grounded' : 'general_chat',
            'customer_message' => $message,
            'conversation_history' => $cleanHistory,
            'PRODUCT_CATALOGUE' => $productRelated ? $catalogue : [],
            'store_notes' => [
                'currency' => 'GBP',
                'payment' => 'cash_on_delivery',
                'brand' => 'SmartWatch Hub',
                'store_name' => 'SmartWatch Hub',
            ],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $requestBody = [
            'systemInstruction' => [
                'parts' => [
                    ['text' => $system],
                ],
            ],
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [
                        ['text' => $userPayload],
                    ],
                ],
            ],
            'generationConfig' => [
                'temperature' => $productRelated ? 0.35 : 0.7,
                'maxOutputTokens' => 1024,
                'responseMimeType' => 'application/json',
            ],
        ];

        $models = array_values(array_unique(array_filter([
            $configuredModel,
            'gemini-flash-latest',
            'gemini-3.5-flash-lite',
        ])));

        foreach ($models as $model) {
            $url = "{$base}/{$model}:generateContent?key={$key}";

            $response = Http::timeout((int) config('services.gemini.timeout', 30))
                ->acceptJson()
                ->post($url, $requestBody);

            if ($response->status() === 404) {
                Log::warning('Gemini model unavailable, trying fallback', [
                    'model' => $model,
                    'body' => Str::limit($response->body(), 300),
                ]);

                continue;
            }

            if (! $response->successful()) {
                $apiMessage = (string) data_get($response->json(), 'error.message', '');
                Log::warning('Gemini HTTP error', [
                    'model' => $model,
                    'status' => $response->status(),
                    'body' => Str::limit($response->body(), 500),
                ]);

                $this->lastApiError = match ($response->status()) {
                    401, 403 => 'Invalid Gemini API key. Check GEMINI_API_KEY in .env and run php artisan config:clear.',
                    429 => 'Gemini free-tier quota reached. Wait a few minutes or create a new API key at Google AI Studio.',
                    default => $apiMessage !== ''
                        ? 'AI service error: '.$apiMessage
                        : 'I could not reach the AI service right now. Please try again in a moment.',
                };

                return null;
            }

            $text = data_get($response->json(), 'candidates.0.content.parts.0.text');

            if (! is_string($text) || trim($text) === '') {
                $this->lastApiError = 'The AI returned an empty response. Please try again.';

                return null;
            }

            $text = trim($text);
            $text = preg_replace('/^```(?:json)?\s*/i', '', $text) ?? $text;
            $text = preg_replace('/\s*```$/', '', $text) ?? $text;

            $decoded = json_decode($text, true);

            if (! is_array($decoded)) {
                return [
                    'reply' => $text,
                    'product_slugs' => [],
                    'quick_replies' => $this->defaultQuickReplies(),
                    'mode' => null,
                ];
            }

            return $decoded;
        }

        $this->lastApiError = 'No compatible Gemini model is available for your API key. Set GEMINI_MODEL=gemini-flash-latest in .env.';

        return null;
    }

    protected function generalChatSystemPrompt(): string
    {
        return <<<'PROMPT'
You are the friendly SmartWatch Hub AI assistant for a watch e-commerce store.

MODE: GENERAL CONVERSATION (no product database attached).
- Handle greetings, small talk, thanks, and general questions naturally like a typical chatbot.
- Be warm, concise, and helpful (max ~120 words).
- You may briefly say you can help find watches, compare models, check prices/stock, recommend by budget, or run a style quiz.
- If the user sounds unsure about what to buy, gently offer a short personal quiz about style, preferences, and budget.
- Do NOT invent specific product names, prices, stock levels, or features. If they ask about a product, invite them to ask about watches / budget / style so the system can load live catalogue data.
- Store payment fact if asked: Cash on Delivery (COD) only.
- Respond with VALID JSON only (no markdown):
{"reply":"string","product_slugs":[],"quick_replies":["Men's watches","Women's watches","Help me choose","How to order"],"mode":null}
PROMPT;
    }

    protected function productGroundedSystemPrompt(): string
    {
        return <<<'PROMPT'
You are the SmartWatch Hub AI shopping assistant for a watch e-commerce store (final-year project).

MODE: PRODUCT-GROUNDED (live MySQL records in PRODUCT_CATALOGUE).
1. Answer product questions ONLY using PRODUCT_CATALOGUE. Never invent products, prices, stock, SKUs, or features.
2. Explain products, answer price/feature/stock queries, recommend by budget/category/style, compare catalogue watches, and run an interactive style quiz (one question at a time using conversation history).
3. If the catalogue cannot answer, say so and suggest Men's/Women's watches, the style quiz, or Contact.
4. Payment fact: Cash on Delivery (COD) only.
5. Keep replies concise and friendly (max ~180 words). Use £ for prices.
6. When recommending or listing watches, put exact catalogue slugs in product_slugs for UI cards.
7. Special intents:
   - "details:" → explain that product from the catalogue.
   - "compare:" → compare the two catalogue products (price, stock, category, description).
   - Compare without picks yet → ask to tap two watches, mode "compare_pick", include product_slugs.
   - "Help me choose" / quiz → ask gender/style then budget, then recommend 2–3 matching watches; mode "quiz" while collecting answers.
   - If the user sounds confused, unsure, overwhelmed, or says they do not know what to buy, proactively suggest a short personal quiz and ask the first question about style/lifestyle/preference.
8. Respond with VALID JSON only (no markdown):
{"reply":"string","product_slugs":["exact-slug"],"quick_replies":["Men's watches","Women's watches","Help me choose","How to order"],"mode":null}
mode may be null, "compare_pick", or "quiz".
PROMPT;
    }

    /**
     * @return list<string>
     */
    protected function defaultQuickReplies(): array
    {
        return [
            "Men's watches",
            "Women's watches",
            'Compare 2 watches',
            'Help me choose',
            'How to order',
        ];
    }

    /**
     * @return array{reply: string, quick_replies: list<string>, products: list<array<string, mixed>>, mode: null, source: string}
     */
    protected function errorResponse(string $reply): array
    {
        return [
            'reply' => $reply,
            'quick_replies' => ['Shop all', 'Contact us', 'How to order'],
            'products' => [],
            'mode' => null,
            'source' => 'error',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function productPayload(Product $product): array
    {
        return [
            'name' => $product->name,
            'slug' => $product->slug,
            'price' => '£'.number_format((float) $product->price, 2),
            'stock' => $product->stock,
            'category' => $product->category?->name ?? 'Watch',
            'url' => route('products.show', $product),
            'image' => $product->image_url,
            'selected' => false,
        ];
    }
}
