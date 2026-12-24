# SHIPYARD - Ship Computerized Maintenance Management System

## Project Overview
SHIPYARD is a Laravel-based Computerized Maintenance Management System (CMMS) designed for the Training Vessel Seri Ilmu. It provides vessel crew and shore-based administration with tools to manage vessel assets, maintenance plans, work orders, and spare parts inventory.

## Technology Stack
- **Framework**: Laravel 13.x
- **PHP Version**: 8.3+
- **Database**: PostgreSQL (Docker) / SQLite (local development)
- **Web Server**: Apache with mod_rewrite enabled
- **Frontend**: Bootstrap 5.3
- **Authentication**: Laravel Auth with role-based access control
- **Containerization**: Docker Compose
- **File Storage**: Local filesystem

## Installation

### Prerequisites
- Docker Desktop installed
- Ubuntu WSL 2
- At least 2GB RAM available

### Quick Start
1. Clone the repository or navigate to the project directory
2. Run: `docker compose up -d --build`
3. Access the application at: `http://localhost:8000`
4. Login credentials are provided below

### Local Development (without Docker)
1. Copy `.env.example` to `.env`
2. Run: `composer install`
3. Run: `php artisan key:generate`
4. Run: `php artisan migrate --force`
5. Run: `php artisan db:seed`
6. Run: `npm install && npm run build`
7. Start: `php artisan serve --port=8000`

## Docker Startup Instructions

### Start the application
```bash
docker compose up -d --build
```

### Stop the application
```bash
docker compose down
```

### View logs
```bash
docker compose logs -f app
```

### Access the application
The application will be available at `http://localhost:8000`

### Docker volumes
- `postgres_data`: Persistent PostgreSQL data volume
- Application files are mounted via volume `.:/var/www/html`

## Database Setup

### PostgreSQL (Docker)
When running with Docker, the application uses PostgreSQL:
- **Database**: `cmms`
- **Username**: `cmms_user`
- **Password**: `cmms_pass`
- **Host**: `db`
- **Port**: `5432`

The database is automatically configured via Docker Compose. The PostgreSQL data is persisted in the `postgres_data` volume.

### SQLite (Local Development)
For local development without Docker, the application uses SQLite:
- **Database**: `database/database.sqlite`
- **Path**: `/home/dhz29_/laravel/CMMS_S79165/database/database.sqlite`

The .env file is configured for SQLite local development. To switch to PostgreSQL, change `DB_CONNECTION=pgsql` in the .env file and ensure PostgreSQL is running.

## Login Credentials (Development)

| Role | Email | Password |
|------|-------|----------|
| Chief Engineer | chief.engineer@training.silmu | password123 |
| Technician | technician@training.silmu | password123 |
| Viewer | viewer@training.silmu | password123 |

## Role-Based Access Control

### Chief Engineer
- Full administrative access
- Manage vessels, assets, maintenance plans and spare parts
- Create and assign work orders
- Review submitted work orders
- Approve, close or return work orders
- View reports and audit records

### Technician
- View assigned work orders
- Start work orders
- Submit completed work orders
- View relevant assets and spare parts
- Cannot approve or close work orders
- Cannot access administrative functions

### Viewer
- Read-only dashboard and information
- Cannot create, edit, delete, approve or submit records

## Application Features

### Vessel Management
- Create, view, edit, and delete vessels
- One fictional vessel: "Training Vessel Seri Ilmu"
- Fields: name, description, home port, IMO number, classification society

### Asset Management
- Create, view, edit, and delete 10 vessel assets
- Each asset has: asset code, name, vessel, subsystem, location, criticality, service status, meter availability
- Supported subsystems: Propulsion, Transmission, Electrical power, Bilge system, Fire main, Steering, Cooling, Compressed air

### Maintenance Plan Management
- 8 maintenance plans: 3 calendar-based, 3 running-hour-based, 2 dual-trigger
- Plan code, related asset, trigger type, interval days/hours, last completion date/hours, active/inactive status
- Dual-trigger plans use OR logic: whichever trigger is reached first generates a work order

### Meter Readings
- Record cumulative running-hour readings
- Readings cannot decrease below previous cumulative reading
- Used to evaluate running-hour maintenance triggers

### Work Order Management
- Lifecycle: OPEN → IN PROGRESS → SUBMITTED → CLOSED
- Chief Engineer can create, assign, approve, close, or return work orders
- Technician can start and submit work orders
- Prevents duplicate active work orders for the same maintenance plan
- Closed work orders remain in historical records

### Spare Parts and Inventory
- 6 initial spare items with codes S01-S06
- Each spare has: spare code, description, unit, current stock, reorder level, minimum stock
- Operations: stock issue, stock return, stock adjustment
- Low-stock and out-of-stock warnings
- Stock movement history recorded with user, quantity, type, and timestamp

## Troubleshooting

### Common Issues

1. **"Unable to locate file in Vite manifest" error**
   - Run: `npm run build` or `npm run dev`

2. **Database connection failure in Docker**
   - Ensure: `docker compose up -d --build`
   - Check: `docker compose logs`
   - Verify: `.env` has `DB_CONNECTION=pgsql` for Docker mode

3. **Apache returns 404 at root URL**
   - Ensure Dockerfile has: `a2enmod rewrite headers`
   - Verify: DocumentRoot points to `/var/www/html/public`

4. **Login page redirects back to login**
   - Check: User passwords use `bcrypt('password123')`
   - Verify: Email addresses are unique in the users table

5. **Role-based access not working**
   - Ensure: User has correct `role` enum value (`chief_engineer`, `technician`, `viewer`)
   - Verify: `@if (auth()->user()->isChiefEngineer())` directives in views

6. **Migration errors**
   - Run: `php artisan migrate:reset && php artisan migrate --force`
   - Ensure: LOG_CHANNEL=null in .env to avoid logging errors

7. **Seed data not loading**
   - Run: `php artisan db:seed --seeder=ShipyardSeeder`
   - Ensure: Database is fresh (migrate:reset first)

8. **Storage permission errors**
   - Run: `chmod 777 storage/logs/laravel.log` or `chown -R www-data:www-data storage`
   - Set: `LOG_CHANNEL=null` in .env to bypass file logging

## License
This project is for educational purposes (MNA4003, Semester 1, 2026/2027).