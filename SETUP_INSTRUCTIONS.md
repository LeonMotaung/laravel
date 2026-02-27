# Mafube Municipal CMS Setup Guide

I've generated the core Laravel models, controllers, migrations, policies, and services based on `GEMINI.md`.

To fully initialize the Laravel application around this scaffold, please run the following commands sequentially in your terminal (since my internal composer process hung trying to download Laravel automatically):

1. **Initialize the base project**:
```bash
cd c:\xampp\htdocs\mafube
composer create-project laravel/laravel . --force
```

2. **Configure Environment Variables**:
Open your `.env` file and set up MySQL logic:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mafube_cms
DB_USERNAME=root
DB_PASSWORD=
```

3. **Run Migrations & Seeders**:
```bash
php artisan migrate
php artisan db:seed
```

4. **Start the App Locally**:
```bash
php artisan serve
```

## Structure Created
- **Migrations**: Found in `database/migrations/` (Tables for UUIDs, soft deletes, SLA rules, Audit Logs, Complaints, Evidences, Updates).
- **Models**: `User`, `Complaint`, `Department`, `Subdivision`, `SlaRule`, `AuditLog`, `ComplaintEvidence`, `ComplaintUpdate` configured with UUID boot methods.
- **Policies**: `ComplaintPolicy` enforcing RBAC.
- **Services**: `SlaService` (ETA handling) and `AuditService` (logging).
- **Controllers**: `ComplaintController` validating data and updating histories.
- **Seeder**: `DatabaseSeeder` inserts a Super Admin and initial SLAs for Infrastructure.

Let me know if you would like me to generate the Blade + Tailwind UI views next!
