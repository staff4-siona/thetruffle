# Truffle Ice Cream — Laravel Website

A Laravel 13 recreation of the **Truffle Ice Cream** (`thetruffle.in`) website, built with Blade templates, Tailwind CSS v4, and Vite, with all media assets stored locally in `storage/app/public/images`.

## Tech Stack

- **Backend**: PHP 8.3+, Laravel 13 (`laravel/framework: ^13.17`)
- **Frontend**: Blade, Tailwind CSS v4 (`@tailwindcss/vite`), Vite 8, Vanilla JS
- **Database**: SQLite (default local configuration)
- **Containerization**: Docker & Docker Compose (`../compose.yaml`, `../Dockerfile`)

## Features

- **Header & Navigation**: Two-row `#333333` header featuring a hamburger dropdown menu, centered logo, full-screen search overlay, and a horizontal navigation bar with white vertical dividers.
- **Hero & Flavors Showcase**: Responsive hero banner (`topimg.jpg` / `topimgmob.jpg`) and four full-bleed flavor sections (*Cotton Candy.*, *crunchy malt.*, *Cookie monster.*, *lotus biscoff.*) with `#FFFFFFD1` overlay cards and circular CTA buttons.
- **Quote Carousel**: Auto-advancing slider with previous/next controls and slide indicators.
- **Photo Gallery & Lightbox**: 3-column responsive grid of 9 gallery images with an interactive keyboard-accessible (`Esc`, `ArrowLeft`, `ArrowRight`) lightbox modal.
- **About Us & Location**: Brand story sections (`long5.jpg`) and embedded Google Map for the Mangalore outlet.
- **Franchise Inquiry Form**: Validated `POST /franchise-inquiry` endpoint with CSRF protection, Google reCAPTCHA v2 verification, SQLite persistence (`franchise_inquiries` table), inline error display, and success flash feedback.
- **Owner Applications View**: `GET /franchise-inquiries` page displaying all submitted franchise applications (`#`, `Name`, `Email`, `Message`, `Submitted At`), ordered newest first.
- **5-Column Footer**: Right-aligned quick links, centered logo, Mangalore address and phone (`+91 9591984114`), franchise CTA, and social links.

## Project Structure

```text
├── compose.yaml                          # Docker Compose service (ports 8090:8000, 5174:5173)
├── Dockerfile                            # Container image definition
└── src/
    ├── app/
    │   ├── Http/Controllers/
    │   │   └── HomeController.php        # Renders pages, saves & lists franchise inquiries
    │   └── Models/
    │       └── FranchiseInquiry.php      # Eloquent model for franchise applications
    ├── database/migrations/              # Includes franchise_inquiries table migration
    ├── resources/
    │   ├── css/app.css                   # Tailwind CSS v4 & custom Truffle styles
    │   ├── js/app.js                     # Preloader, menu, search, carousel & lightbox
    │   └── views/
    │       ├── layouts/app.blade.php     # Master layout, header & 5-column footer
    │       ├── home.blade.php            # Main landing page sections
    │       └── inquiries.blade.php       # Owner view of franchise applications
    ├── routes/web.php                    # GET /, POST /franchise-inquiry, GET /franchise-inquiries
    ├── storage/app/public/images/        # Local site images (29 assets)
    └── public/storage -> ../storage/app/public
```

## Getting Started

### Option 1: Docker Compose (Recommended)

From the repository root (`/home/siona/projects/thetruffle`):

```bash
docker compose up -d
```

Ensure the storage symlink is relative so it resolves both inside the container (`/var/www/html`) and on the host:

```bash
docker compose exec app ln -sfn ../storage/app/public public/storage
```

Build frontend assets inside `src/`:

```bash
npm install
npm run build
```

Visit `http://localhost:8090`.

### Option 2: Local PHP & Node

From `src/`:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --force
ln -sfn ../storage/app/public public/storage
npm install
npm run build
php artisan serve
```

## Google reCAPTCHA Setup

The franchise form uses **Google reCAPTCHA v2** ("I'm not a robot" Checkbox), which is free up to 10,000 assessments/month:

1. Create a site at [https://www.google.com/recaptcha/admin/create](https://www.google.com/recaptcha/admin/create) (choose **Challenge (v2)** → **"I'm not a robot" Checkbox** and add `localhost` for local testing or your production domain).
2. Add your keys to `src/.env`:

```env
RECAPTCHA_SITE_KEY=your_free_site_key
RECAPTCHA_SECRET_KEY=your_free_secret_key
```

For local development without an account, Google's official test keys can be used (these always pass and show a *"for testing purposes only"* notice):

```env
RECAPTCHA_SITE_KEY=6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI
RECAPTCHA_SECRET_KEY=6LeIxAcTAAAAAGG-vFI1TnRWxMZNFuojJ4WifJWe
```

## Viewing Franchise Applications (Owner)

Submitted franchise applications are stored in the `franchise_inquiries` database table and can be viewed in the browser at:

- **`http://localhost:8090/franchise-inquiries`** (or `/franchise-inquiries` on your local server)

You can also inspect the records from the terminal inside `src/`:

```bash
php artisan tinker --execute="dump(\App\Models\FranchiseInquiry::latest()->get()->toArray());"
```

## Testing

Run the test suite from `src/`:

```bash
php artisan test
```
