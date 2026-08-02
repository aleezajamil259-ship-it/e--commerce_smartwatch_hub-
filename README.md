# SmartWatch Hub

Final Year Project by Aleeza Jamil  
University of Hertfordshire

An e-commerce smartwatch store with an AI shopping assistant.
Built with Laravel, MySQL, and Google Gemini.

## Features
- Browse and search watches
- Cart and COD checkout
- Admin panel for products and orders
- AI chatbot grounded in MySQL product data

## Setup
1. `composer install`
2. Copy `.env.example` to `.env` and set MySQL + `APP_KEY`
3. `php artisan migrate --seed`
4. `php artisan storage:link`
5. `php artisan serve`

## AI Setup
In `.env`:
- `GEMINI_ENABLED=true`
- `GEMINI_API_KEY=your_key`
- `GEMINI_MODEL=gemini-flash-latest`

Then run: `php artisan config:clear`

## Links
- Store: http://127.0.0.1:8000
- Admin: http://127.0.0.1:8000/admin
