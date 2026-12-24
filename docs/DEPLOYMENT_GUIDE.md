# DEPLOYMENT GUIDE - SHIPYARD CMMS

## Docker Deployment

### Starting the Application
```bash
docker compose up -d --build
```

This will:
1. Build the Laravel Apache PHP container
2. Start the PostgreSQL container
3. Mount application files and persist database data
4. Expose the application on port 8000

### Accessing the Application
Once the containers are running:
- Open a web browser to `http://localhost:8000`
- The login page will be displayed
- Use the development credentials to log in

### Stopping the Application
```bash
docker compose down
```

This stops and removes the containers. Note that the PostgreSQL data is persisted in the `postgres_data` volume, so running `docker compose up` again will restore the previous state.

### Restarting a Container
```bash
docker compose restart
```

### Viewing Logs
```bash
# View all logs
docker compose logs

# View app container logs
docker compose logs -f app

# View db container logs
docker compose logs -f db
```

## Environment Configuration

### .env File Configuration
The `.env` file contains configuration for both local development and Docker production:

**Local Development (SQLite):**
```
DB_CONNECTION=sqlite
DB_DATABASE=/home/dhz29_/laravel/CMMS_S79165/database/database.sqlite
LOG_CHANNEL=null
```

**Docker Production (PostgreSQL):**
When running with Docker Compose, the environment variables in `docker-compose.yml` override the `.env` file:

```
DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=cmms
DB_USERNAME=cmms_user
DB_PASSWORD=cmms_pass
VESSEL_NAME=Training Vessel Seri Ilmu
TIMEZONE=Asia/Kuala_Lumpur
APP_URL=http://localhost:8000
```

**Important**: Do not change the database environment variables in `.env` when running with Docker Compose, as the docker-compose.yml settings take precedence.

### Timezone Configuration
The application is configured for `Asia/Kuala_Lumpur` timezone. Ensure this is correct for your vessel's location. The Docker Compose file sets `TIMEZONE=Asia/Kuala_Lumpur`.

### Laravel Configuration
Key Laravel configuration files are:
- `config/app.php`: Application settings (timezone, locale, etc.)
- `config/database.php`: Database configuration (used only for local development)
- `config/logging.php`: Logging channels (set LOG_CHANNEL=null to avoid file permission issues)

## Cloudflare Tunnel Setup

### Prerequisites
- Cloudflare account
- Domain name (e.g., shipyard.cmms.example)
- cloudflared installed

### Setup Steps
1. **Create a Cloudflare Tunnel**
   ```bash
   cloudflared tunnel create shipyard-cmms
   ```

2. **Expose the local service**
   ```bash
   cloudflared tunnel route dns shipyard-cmms example.com shipyard-cmms
   ```

3. **Configure the tunnel**
   - Get the tunnel URL from Cloudflare dashboard
   - Configure DNS records to point to the tunnel

4. **Test the connection**
   - Visit the Cloudflare-assigned URL
   - Verify the SHIPYARD CMMS application is accessible

### Cloudflare Tunnel Configuration Example
```bash
cloudflared tunnel create cmms-shipyard
cloudflared tunnel route http cmms-shipyard example.com /http
```

## Public Access Instructions

### Local Access
The application is accessible at `http://localhost:8000` when running with Docker.

### External Access via Cloudflare
1. Ensure Docker is running: `docker compose up -d`
2. Set up Cloudflare Tunnel as described above
3. The application will be publicly accessible via the Cloudflare-assigned URL

### Access Levels
- **Public**: Login page accessible
- **Authenticated users**: All three roles can log in
- **Role-based access**: Permissions enforced per role

## Recovery and Restart Procedures

### Database Recovery
1. If the database container needs restart:
   ```bash
   docker compose restart db
   ```

2. If data needs to be restored from backup:
   ```bash
   # Backup the postgres_data volume
   docker cp cmms_db:/var/lib/postgresql/data ./
   
   # Restore from backup
   docker cp ./backup/data cmms_db:/var/lib/postgresql/data
   ```

3. Check database status:
   ```bash
   docker compose logs db
   ```

### Application Recovery
1. If the app container fails:
   ```bash
   docker compose restart app
   ```

2. If application is unresponsive:
   ```bash
   docker compose down
   docker compose up -d
   ```

3. If configuration changes are needed:
   - Modify the `.env` file (for local) or docker-compose.yml (for Docker)
   - Run `docker compose up -d --build` to rebuild and restart

4. Clear Laravel cache if needed:
   ```bash
   docker compose exec app php artisan config:clear
   docker compose exec app php artisan cache:clear
   docker compose exec app php artisan view:clear
   ```

### Data Loss Prevention
- The `postgres_data` volume persists PostgreSQL data across container restarts
- Regular backups of the volume are recommended
- Never run `docker compose down -v` as this will delete the PostgreSQL data
- The ShipyardSeeder can be re-run if seed data needs to be restored: `php artisan db:seed --seeder=ShipyardSeeder`

## Changelog

### Version 1.0 (Initial Release)
- Vessel management (create, edit, delete)
- Asset management (10 assets across 3 subsystems)
- Maintenance plan management (8 plans: calendar, running-hour, dual-trigger)
- Work order lifecycle (OPEN → IN_PROGRESS → SUBMITTED → CLOSED)
- Spare parts inventory (6 items with stock operations)
- Meter readings (cumulative hour tracking)
- Role-based access control (Chief Engineer, Technician, Viewer)
- Dashboard summaries for all three roles