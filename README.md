```markdown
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

## Requirements
- XAMPP (Apache + MySQL) or equivalent
- PHP 8.2 or higher
- Composer
- Internet connection (for Gemini AI)
- Google AI Studio API key (needed for chatbot)

## Installation Instruction Manual

### Step 1: Open the project
```bash
cd /Applications/XAMPP/xamppfiles/htdocs/finalProject
```

### Step 2: Install PHP dependencies
```bash
composer install
```

### Step 3: Create environment file
```bash
cp .env.example .env
php artisan key:generate
```

### Step 4: Configure MySQL in `.env`
Create a database named `finalProject` in phpMyAdmin, then set:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=finalProject
DB_USERNAME=root
DB_PASSWORD=
```

(Leave password empty if your XAMPP MySQL has no password.)

### Step 5: Run migrations and seeders
```bash
php artisan migrate --seed
```

### Step 6: Link storage for images
```bash
php artisan storage:link
```

### Step 7: Configure Gemini AI
In `.env` add/update:

```env
GEMINI_ENABLED=true
GEMINI_API_KEY=your_api_key_here
GEMINI_MODEL=gemini-flash-latest
```

Get a free API key from: https://aistudio.google.com/apikey

Then run:

```bash
php artisan config:clear
```

### Step 8: Start the server
Make sure XAMPP MySQL is running, then:

```bash
php artisan serve
```

### Step 9: Open the website
- Storefront: http://127.0.0.1:8000
- Admin panel: http://127.0.0.1:8000/admin

## Quick Verification Checklist
- [ ] Home page loads with products/sliders
- [ ] Shop and product pages work
- [ ] Cart and checkout work
- [ ] Admin dashboard opens
- [ ] AI chat button responds (if API key is set)

## Common Issues
| Problem | Fix |
|--------|-----|
| Database connection error | Check MySQL is running and `.env` DB settings |
| Images not showing | Run `php artisan storage:link` |
| AI not working | Set `GEMINI_API_KEY`, `GEMINI_ENABLED=true`, then `php artisan config:clear` |
| Old config/cache | Run `php artisan config:clear` and `php artisan view:clear` |
| 500 error after setup | Run `composer install` and `php artisan migrate --seed` |

## Author
Aleeza Jamil  
BSc Computer Science — University of Hertfordshire  
Final Year Project: SmartWatch Hub
```
