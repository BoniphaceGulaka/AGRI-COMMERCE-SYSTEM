# Database Migrations

This directory contains sequential SQL migration scripts for updating the database schema.

## Naming Convention

Use the following format for migration files:

`YYYYMMDD_HHMMSS_description.sql`

Example: `20240115_143000_add_coupons_table.sql`

## How to Apply Migrations

1. **Identify your current migration version** (e.g., from a `schema_version` table or Git tag).
2. **Run all new migration files in chronological order** using a tool like `mysql` command line or a PHP migration runner.

### Using MySQL Command Line

```bash
mysql -u root -p agri_commerce < sql/updates/20240115_143000_add_coupons_table.sql