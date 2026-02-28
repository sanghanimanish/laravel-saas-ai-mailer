# AI Content Mailer

A modern, production-ready fullstack web application built natively powered by Laravel 12, robust Clean Architecture (Service/Repository wrappers), and Redis queuing designed to generate elegant SaaS-level email copy utilizing OpenAI APIs — and shipping those campaigns out automatically.

## 🚀 Key Features
- **Authentication & Dashboard**: Deep user mapping utilizing Laravel Breeze, Tailwind CSS UI and securely cached `Redis` data views yielding real-time scalable activity pipelines.
- **AI Content Generator**: Prompts the `gpt-4o` API matching variables explicitly dynamically (Title, Keywords, Custom Lengths, and Tonal changes like Humorous vs Promotional) mapped strictly utilizing OOP principles inside custom Services.
- **Automated Mailer Engine**: Composes emails on scheduled cron beats `dispatchScheduledCampaigns()`, executes natively behind the scenes dynamically processing bulk recipients without delaying request boundaries.
- **Clean Architecture Implementation**: The repository utilizes interfaces effectively routing business execution away strictly from logicless endpoints isolating DTO mappings. 
- **Production Prepared Pipeline**: Implements exponential job `backoff` metrics inside Queue worker deployments implicitly along alongside `throwable` exception handler mappings native to the base configurations.

---

## 💻 Tech Stack
- PHP 8.3
- Laravel 12 (Blade Stack)
- MySQL Database
- Tailwind CSS
- Redis (Queues, Scheduled Tasks, Cache Memory layer)

---

## 🛠 Project Structure overview

```
.
├── app
│   ├── DTOs/                 # Object parsing bounds mapping form requests payload structures
│   ├── Exceptions/           # Application layer
│   ├── Http/
│   │   ├── Controllers/      # Only used for routing bindings 
│   │   └── Requests/         # Strongly typed Form Request inputs
│   ├── Interfaces/
│   ├── Jobs/                 # Redis-powered `SendCampaignEmailJob.php` with Backoff retry execution wrappers
│   ├── Mail/                 # Clean Transactional Markdown logic for `$campaign` properties
│   ├── Models/               # Deep Relationship mappings (Cascade vs Nullable On Delete configurations)
│   ├── Policies/             # Deep bound Auth scopes filtering User-ID ownerships mappings.
│   ├── Providers/            # Central logic. Note `RepositoryServiceProvider` binding contracts dynamically
│   ├── Repositories/         # Explicitly wrapping `Eloquent` from mutating out-of-bounds layer restrictions. 
│   ├── Services/
│   │   ├── AI/                 # Restful APIs integrations handling `OpenAI` via raw HTTP endpoints reliably.
│   │   ├── CampaignService.php # Business execution testing emails orchestrations.
│   │   └── ProfileService.php 
│   ├── Traits/
```

---

## 📦 Setup & Installation Instructions

**1. Clone the project and install PHP dependencies**
```bash
git clone ...
cd AIContentMailer
composer install
```

**2. Copy Environment map & generate encryption Keys**
```bash
cp .env.example .env
php artisan key:generate
```

**3. Database Configuration (`.env`)**
Make sure MySQL is running on your machine config mapping these variables securely:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ai_content_mailer
DB_USERNAME=root
DB_PASSWORD=
```
Then migrate schemas fully automatically mapping indexes properly:
```bash
php artisan migrate
```

**4. External Configurations (`.env`)**
Update memory handling effectively scaling traffic requirements mapping over from simple memory structures:
```env
# Switch the active layer to map into the memory instance properly over files/database
CACHE_STORE=redis
QUEUE_CONNECTION=redis
SESSION_DRIVER=redis

# Define OpenAI API keys accurately:
OPENAI_API_KEY="sk-proj-YourToken"
```

**5. Mail Services**
Provide sandbox credentials (like `Mailtrap`) or your official production SMTP mapping into variables securely validating your SSL/TLS connection port bounds correctly.
```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=YOUR_USER
MAIL_PASSWORD=YOUR_PASS
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="hello@example.com"
```

**6. Compile frontend Assets**
Tailwind setup:
```bash
npm install
npm run build
```

**7. Running Required Service Daemons**
Run the native server dynamically:
```bash
php artisan serve
```

Run the redis queue wrapper checking jobs:
```bash
php artisan queue:work redis --tries=3 --timeout=60
```
*(In production, this must run supervised under `Supervisor`)*

Run the Scheduler routing cron execution beats checking if tasks reside queued:
```bash
php artisan schedule:work
```
*(In production, run `* * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1` securely to your crontab config).*
