## ZZL Store (Laravel E-Commerce)

Simple e-commerce application built with Laravel. This repository contains a small online store with product listing, cart, admin product management, and basic authentication.

### Key Features
- Product catalogue and product pages
- Add to cart (authenticated users)
- Admin area to add/edit products
- Image assets and seeded demo data

### Requirements
- PHP 8.0+
- Composer
- MySQL (or other DB supported by Laravel)
- Node.js + npm (for frontend assets)
- XAMPP or similar for local development on Windows

### Quick Start (local)
1. Clone the repository (already done in this workspace).
2. Copy the example env and install dependencies:

	```bash
	cp .env.example .env
	composer install
	npm install
	```

3. Configure `.env` database credentials and `APP_URL`.
4. Generate application key and run migrations + seeders:

	```bash
	php artisan key:generate
	php artisan migrate --seed
	```

5. Create the storage symlink (if using public storage):

	```bash
	php artisan storage:link
	```

6. Build frontend assets (optional) and start the server:

	```bash
	npm run build   # or npm run dev
	php artisan serve --host=127.0.0.1 --port=8000
	```

Open the app at http://127.0.0.1:8000

### Admin and Seed Data
The repo includes seeders that create an admin user and sample products. Check `database/seeders` for details.

### Tests
Run PHPUnit tests with:

```bash
./vendor/bin/phpunit
```

### Notes
- Large media and generated files are stored under `img/` and `public/img/`.
- Ensure your `.env` is configured correctly for mail and storage when deploying.

### License
This project is provided under the MIT License.

---
If you want, I can expand this README with deployment instructions or screenshots.
