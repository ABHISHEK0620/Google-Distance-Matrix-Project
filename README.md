# 🚀 Laravel 12 – Async Distance Matrix Calculator

**Queue-based Laravel 12 application that calculates distance and travel time between multiple locations using Google Distance Matrix API with async processing, caching, and robust error handling.**

---

## 📌 Project Overview
This project demonstrates real-world Laravel development using **asynchronous queues**, **external API integration**, and **clean architecture**.  
It is designed as an **interview-ready submission** showcasing production-grade practices.

---

## ✨ Key Features
- Multiple origins & destinations support
- Google Distance Matrix API integration
- Queue-based asynchronous processing
- Caching to reduce API cost
- Rate limiting & graceful error handling
- Clean UI with Blade, Tailwind CSS & SweetAlert

---

## 🧱 Tech Stack
- **Framework:** Laravel 12
- **Language:** PHP 8.2+
- **Frontend:** Blade, Tailwind CSS, JavaScript
- **Queue:** Laravel Database Queue
- **HTTP Client:** Laravel HTTP Client (Guzzle internally)
- **Cache:** Laravel Cache
- **API:** Google Distance Matrix API

---

## 📦 Requirements
- PHP >= 8.2
- Composer
- MySQL / SQLite
- Google Cloud account (Distance Matrix API enabled)

---

## 🔑 Google Distance Matrix API Setup
1. Go to Google Cloud Console
2. Create a new project
3. Enable **Distance Matrix API**
4. Enable billing (required by Google)
5. Generate an API key

Add the key to your `.env` file:

```
GOOGLE_MAPS_API_KEY=your_api_key_here
```

Update `config/services.php`:

```php
'google' => [
    'maps_api_key' => env('GOOGLE_MAPS_API_KEY'),
],
```

---

## ▶️ Installation & Running Locally

### 1️⃣ Clone Repository
```bash
git clone https://github.com/your-username/your-repo-name.git
cd your-repo-name
```

### 2️⃣ Install Dependencies
```bash
composer install
```

> ⚠️ Do NOT upload the `vendor/` folder to GitHub.

---

### 3️⃣ Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

Configure database credentials in `.env`.

---

### 4️⃣ Run Migrations
```bash
php artisan migrate
```

This creates the `jobs` and `failed_jobs` tables for queue processing.

---

### 5️⃣ Start the Application

**Terminal 1:**
```bash
php artisan serve
```

**Terminal 2:**
```bash
php artisan queue:work
```

Open in browser:
```
http://127.0.0.1:8000
```

---

## 🔁 Application Workflow
1. User submits origins & destinations
2. Request is validated
3. Job is dispatched to queue
4. Background worker calls Google API
5. Result is cached
6. UI polls and displays result or error

---

## 🛡 Error Handling & Edge Cases
| Scenario | Handling |
|--------|---------|
| Invalid API key | Error alert |
| Rate limit exceeded | Retry + alert |
| Invalid address | Route-level error |
| API down | Graceful failure |

---

## 📂 Project Structure (Simplified)
```
app/
 ├── Http/Controllers
 ├── Jobs
 ├── Services
resources/views
routes/web.php
```

---

## 🧪 Testing
- Service-level unit tests
- HTTP client mocking for Google API
- Error case validation

---

## 📤 Deployment Notes
- Suitable for shared hosting (Hostinger)
- Use cron-based queue processing
- API keys managed via environment variables

---

## 👤 Author
**Abhishek Verma**  
Laravel Developer

---


