# Database Setup Instructions

## Step 1: Create the Database
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Create a new database named: `web_project`
3. Set collation to: `utf8mb4_unicode_ci`

## Step 2: Configure .env File
Create a `.env` file in the root directory with the following content:

```
APP_NAME=Laravel
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=web_project
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
SESSION_LIFETIME=120
```

**Note:** If your MySQL password is not empty, update `DB_PASSWORD` accordingly.

## Step 3: Generate Application Key
Run this command in your terminal:
```
php artisan key:generate
```

## Step 4: Run Migrations
Run this command to create the users table:
```
php artisan migrate
```

## Step 5: Start the Server
Run this command:
```
php artisan serve
```

Then visit: http://localhost:8000

## Usage
- **Sign Up**: Visit http://localhost:8000/signup to create a new account
- **Login**: Visit http://localhost:8000/login to login
- **Index Page**: After login, you'll be redirected to http://localhost:8000 (protected route)

