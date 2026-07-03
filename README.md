# Laravel 12 Starter Template

## Setup

### 1. Clone Repository

```bash
git clone git@github.com:mdshafiqcs/laravel-12-starter-template.git
```

### 2. Go to Project Folder

```bash
cd laravel-12-starter-template
```

### 3. Install Dependencies

```bash
composer install
npm install
```

### 4. Create Environment File

**Linux / macOS**

```bash
cp .env.example .env
```

**Windows CMD**

```cmd
copy .env.example .env
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Configure Database

Open the `.env` file and update your database credentials.

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=root
DB_PASSWORD=
```

### 7. Run Migration

```bash
php artisan migrate
```

### 8. Start the Application

```bash
php artisan serve
```

### 9. Create Admin User

Open:

```
http://127.0.0.1:8000/register
```

Create your admin account.

### 10. Disable Registration

After creating the admin account, remove or disable the registration route.

### 11. Run Vite

```bash
npm run dev
```

### 12. Login

Open:

```
http://127.0.0.1:8000
```