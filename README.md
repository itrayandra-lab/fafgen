# RayLife

Platform e-commerce wellness & skincare dengan sistem affiliate/distributor.

## Stack

- **Backend:** Laravel 10
- **Database:** MySQL
- **Payment:** Midtrans Snap
- **Shipping:** RajaOngkir via Komerce API
- **Frontend:** Blade + Alpine.js (vanilla JS)

---

## Dokumentasi

| Dokumentasi | Deskripsi |
|-------------|-----------|
| [Sistem Affiliate](docs/affiliate-system.md) | 2-tier system, komisi, override, registrasi |
| [Dashboard Guide](docs/dashboard-guide.md) | Mobile-first TikTok/Shopee style, bottom nav |
| [Credentials & Access](docs/credentials.md) | Login credentials, API keys, URLs |
| [Changelog](docs/changelog.md) | Riwayat perubahan & pengembangan |
| [System Reference](docs/system-reference.md) | Arsitektur, models, commands, error handling |

---

## Quick Start

```bash
# Install dependencies
composer install
npm install && npm run build

# Setup environment
cp .env.example .env
php artisan key:generate

# Database
php artisan migrate --seed

# Storage link
php artisan storage:link

# Development
php artisan serve
npm run dev
```

---

## Key Commands

```bash
# Clear cache
php artisan optimize:clear

# Monthly closing (cron)
php artisan affiliate:monthly-closing

# Recalculate tiers
php artisan affiliate:recalculate-tiers

# Generate PDF report
php artisan affiliate:generate-report --period=2025-01 --distributor=1
```

---

## Routes Overview

| Area | Prefix | Key Routes |
|------|--------|------------|
| Public | `/` | Home, Articles, Contact |
| Store | `/store` | Catalog, Product, Cart, Checkout |
| Auth | `/login`, `/daftar` | Login, Register |
| Affiliate | `/affiliate` | Dashboard, Report, Add Member |
| Distributor | `/distributor/login` | Branded distributor login |
| Admin | `/admin` | Products, Orders, Affiliates, Distributors |

---

## Affiliate System Summary

| Tier | Komisi | Override | Diskon |
|------|--------|----------|--------|
| **Distributor** | 20% | Basic 13%, Growth 10%, Champion 5% | 30% |
| **Affiliate (Growth)** | 10% | — | 10% |

> Semua affiliate baru **default Growth 10%**.

---

## License

Proprietary - RayLife 2025