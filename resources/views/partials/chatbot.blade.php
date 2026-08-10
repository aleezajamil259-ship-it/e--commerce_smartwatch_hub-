<div id="swh-chatbot"
     data-endpoint="{{ route('chatbot.reply') }}"
     data-csrf="{{ csrf_token() }}"
     data-gemini-ready="{{ config('services.gemini.enabled') && filled(config('services.gemini.key')) ? '1' : '0' }}">
    <button type="button"
            class="swh-chat-fab js-swh-chat-toggle"
            id="swh-chatbot-toggle"
            aria-expanded="false"
            aria-controls="swh-chatbot-panel"
            title="AI Assistant"
            aria-label="Open AI assistant">
        <i class="icon-chat" aria-hidden="true"></i>
        <span class="swh-chat-fab-label">AI</span>
    </button>

    <div id="swh-chatbot-panel" aria-hidden="true" role="dialog" aria-label="AI product assistant">
        <div class="swh-chat-header">
            <div class="swh-chat-header-text">
                <h4>SmartWatch Hub AI</h4>
                <p id="swh-chatbot-mode-label">Chat naturally · products from live MySQL</p>
            </div>
            <button type="button" class="swh-chat-close" id="swh-chatbot-close" aria-label="Close chat">&times;</button>
        </div>
        <div class="swh-chat-messages" id="swh-chatbot-messages"></div>
        <div class="swh-chat-quick" id="swh-chatbot-quick"></div>
        <form class="swh-chat-form" id="swh-chatbot-form" autocomplete="off">
            <input type="text"
                   id="swh-chatbot-input"
                   name="message"
                   maxlength="500"
                   placeholder="Ask about watches, budget, style…"
                   aria-label="Chat message"
                   required>
            <button type="submit" id="swh-chatbot-send">Send</button>
        </form>
    </div>
</div>
