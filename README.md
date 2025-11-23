# Fingerprint Application - Live Coding Interview

A full-stack application with Laravel backend and React TypeScript frontend, integrated with Fingerprint API.

## Project Structure

```
.
├── backend/          # Laravel REST API
├── frontend/         # React TypeScript Application
├── docker-compose.yml
└── README.md
```

## Prerequisites

- Docker and Docker Compose installed
- Git (optional)

## Quick Start with Docker

### 1. Start All Services

```bash
docker-compose up -d
```

This will start:
- MySQL database on port `3306`
- Laravel backend on port `8000`
- React frontend on port `3000`

### 2. Setup Backend

Once containers are running, install dependencies and run migrations:

```bash
# Install Composer dependencies
docker-compose exec backend composer install

# Run database migrations
docker-compose exec backend php artisan migrate

# Generate application key (if needed)
docker-compose exec backend php artisan key:generate
```

### 3. Access the Application

- **Frontend**: http://localhost:3000
- **Backend API**: http://localhost:8000
- **MySQL**: localhost:3306

### 4. View Logs

```bash
# All services
docker-compose logs -f

# Specific service
docker-compose logs -f backend
docker-compose logs -f frontend
docker-compose logs -f mysql
```

### 5. Stop Services

```bash
docker-compose down
```

To also remove volumes (database data):

```bash
docker-compose down -v
```

## Manual Setup (Without Docker)

### Backend Setup

1. Navigate to backend directory:
```bash
cd backend
```

2. Install dependencies:
```bash
composer install
```

3. Copy environment file:
```bash
cp .env.example .env
```

4. Configure `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fingerprint_app
DB_USERNAME=root
DB_PASSWORD=your_password
FINGERPRINT_SECRET_KEY=your_fingerprint_secret_key
```

5. Generate application key:
```bash
php artisan key:generate
```

6. Run migrations:
```bash
php artisan migrate
```

7. Start development server:
```bash
php artisan serve
```

### Frontend Setup

1. Navigate to frontend directory:
```bash
cd frontend
```

2. Install dependencies:
```bash
npm install
```

3. Start development server:
```bash
npm start
```

## Database Configuration

The application uses MySQL/MariaDB database named `fingerprint_app`.

Default Docker credentials:
- Database: `fingerprint_app`
- Username: `laravel`
- Password: `laravel`
- Root Password: `rootpassword`

## Environment Variables

### Backend (.env)

```env
APP_NAME=Laravel
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=fingerprint_app
DB_USERNAME=laravel
DB_PASSWORD=laravel
```

### Frontend (.env)

```env
REACT_APP_API_URL=http://localhost:8000
```

## API Credentials

Fingerprint API credentials (from Live_Coding.md):
- Dashboard: https://dashboard.fingerprint.com
- Email: dev@dyncep.com
- Password: (see Live_Coding.md - **REMOVE FROM PRODUCTION**)

## Troubleshooting

### Permission Issues

If you encounter permission issues with storage:

```bash
docker-compose exec backend chmod -R 775 storage bootstrap/cache
```

### Database Connection Issues

Ensure MySQL container is healthy:
```bash
docker-compose ps
```

Check MySQL logs:
```bash
docker-compose logs mysql
```

### Port Conflicts

If ports 3000, 8000, or 3306 are already in use, modify them in `docker-compose.yml`.

## Development

### Backend Commands

```bash
# Run migrations
docker-compose exec backend php artisan migrate

# Create migration
docker-compose exec backend php artisan make:migration migration_name

# Create model
docker-compose exec backend php artisan make:model ModelName

# Create controller
docker-compose exec backend php artisan make:controller ControllerName

# Clear cache
docker-compose exec backend php artisan cache:clear
docker-compose exec backend php artisan config:clear
```

### Frontend Commands

```bash
# Install package
docker-compose exec frontend npm install package_name

# Build for production
docker-compose exec frontend npm run build
```
