# Migration Guide: Booking System Refactor

## Overview

This guide provides step-by-step instructions for applying the booking system refactoring to your Kos Gaul application.

## Pre-Migration Checklist

### 1. Backup Your Database

**CRITICAL**: Always backup your database before running migrations.

```bash
# MySQL backup
mysqldump -u daffabot -p kosgaul > backup_$(date +%Y%m%d_%H%M%S).sql

# Or use your preferred backup method
```

### 2. Verify Current State

Check that your application is in a clean state:

```bash
# Check migration status
php artisan migrate:status

# Verify no pending migrations
php artisan migrate:status | grep Pending
```

### 3. Check Data Integrity

Verify that all bookings have associated customers:

```sql
-- Check for bookings without customers
SELECT b.id, b.tanggal_mulai, b.tanggal_selesai
FROM bookings b
LEFT JOIN booking_occupants bo ON b.id = bo.id_bookings
WHERE bo.id IS NULL;

-- Should return 0 rows
```

## Migration Steps

### Step 1: Pull Latest Code

Ensure you have all the refactored code:

```bash
git pull origin main
# or however you're deploying the code
```

### Step 2: Clear Caches

```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
```

### Step 3: Run Migrations

```bash
php artisan migrate
```

Expected output:
```
Migrating: 2026_03_10_000001_add_aktif_to_room_types
Migrated:  2026_03_10_000001_add_aktif_to_room_types (XX.XXms)
Migrating: 2026_03_10_000002_refactor_booking_remove_customers
Migrated:  2026_03_10_000002_refactor_booking_remove_customers (XX.XXms)
```

### Step 4: Verify Migration Success

Check that the migrations completed successfully:

```sql
-- Verify bookings table has new fields
DESCRIBE bookings;
-- Should show: nama_pelanggan, no_hp, jumlah_penghuni

-- Verify room_types has aktif field
DESCRIBE room_types;
-- Should show: aktif

-- Verify old tables are dropped
SHOW TABLES LIKE 'customers';
-- Should return empty result

SHOW TABLES LIKE 'booking_occupants';
-- Should return empty result

SHOW TABLES LIKE 'customer_documents';
-- Should return empty result
```

### Step 5: Verify Data Migration

Check that customer data was migrated correctly:

```sql
-- Check that all bookings have customer data
SELECT COUNT(*) FROM bookings WHERE nama_pelanggan IS NULL OR no_hp IS NULL;
-- Should return 0

-- Sample some bookings to verify data looks correct
SELECT id, nama_pelanggan, no_hp, jumlah_penghuni, tanggal_mulai, tanggal_selesai
FROM bookings
ORDER BY created_at DESC
LIMIT 10;
```

### Step 6: Test the Application

1. **Login** to the application
2. **Navigate to Booking** → Create New Booking
3. **Select a room** - verify pricing information is displayed
4. **Fill booking form** - verify customer fields are present
5. **Enter payment** - verify payment section is in the same form
6. **Submit booking** - verify it creates successfully
7. **Check transaction** - verify receipt shows customer data
8. **Check room types** - verify toggle status button appears

## Troubleshooting

### Migration Fails: "Column not found"

**Problem**: Migration tries to access a column that doesn't exist.

**Solution**: 
1. Check your database schema matches the expected state
2. Verify you're running migrations in order
3. Check for any custom migrations that might conflict

### Migration Fails: "Cannot drop table"

**Problem**: Foreign key constraints prevent table drop.

**Solution**:
```sql
-- Manually drop foreign keys if needed
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS booking_occupants;
DROP TABLE IF EXISTS customer_documents;
DROP TABLE IF EXISTS customers;
SET FOREIGN_KEY_CHECKS = 1;
```

Then re-run the migration.

### Data Migration Issues

**Problem**: Some bookings don't have customer data after migration.

**Solution**:
```sql
-- Find bookings without customer data
SELECT b.id, b.tanggal_mulai
FROM bookings b
WHERE b.nama_pelanggan IS NULL OR b.no_hp IS NULL;

-- Manually update if needed (use appropriate customer data)
UPDATE bookings
SET nama_pelanggan = 'Unknown Customer',
    no_hp = '000000000000',
    jumlah_penghuni = 1
WHERE nama_pelanggan IS NULL;
```

### Application Errors After Migration

**Problem**: Application shows errors about missing relationships or methods.

**Solution**:
1. Clear all caches again:
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
composer dump-autoload
```

2. Restart your web server/PHP-FPM

3. Check error logs:
```bash
tail -f storage/logs/laravel.log
```

## Rollback Instructions

If you need to rollback the migrations:

### Step 1: Rollback Migrations

```bash
php artisan migrate:rollback --step=2
```

This will:
- Remove `aktif` field from room_types
- Remove customer fields from bookings
- Recreate customers, customer_documents, and booking_occupants tables

### Step 2: Restore Data

**IMPORTANT**: The rollback will restore the schema but NOT the data. You'll need to restore from your backup:

```bash
# Restore from backup
mysql -u daffabot -p kosgaul < backup_YYYYMMDD_HHMMSS.sql
```

### Step 3: Verify Rollback

```sql
-- Verify old tables exist
SHOW TABLES LIKE 'customers';
SHOW TABLES LIKE 'booking_occupants';
SHOW TABLES LIKE 'customer_documents';

-- Verify bookings table doesn't have new fields
DESCRIBE bookings;
-- Should NOT show: nama_pelanggan, no_hp, jumlah_penghuni
```

## Post-Migration Tasks

### 1. Update Documentation

Update any internal documentation that references:
- Customer management features
- Booking creation process
- Payment workflow

### 2. Train Users

Inform users (cashiers) about:
- New combined booking + payment form
- Direct customer data entry (no more customer search)
- Real-time price calculation
- Room type deactivation feature (for admins)

### 3. Monitor Application

For the first few days after migration:
- Monitor error logs closely
- Watch for any unusual behavior
- Collect user feedback
- Be ready to rollback if critical issues arise

### 4. Clean Up

After confirming everything works:
- Remove old backup files (after retention period)
- Archive customer documents if needed
- Update any external integrations

## Verification Checklist

After migration, verify these features work:

- [ ] Can view room list with pricing
- [ ] Can create new booking with customer data
- [ ] Payment is required during booking creation
- [ ] Booking status shows correctly based on dates
- [ ] Transaction receipt displays customer data
- [ ] Can view booking list with customer info
- [ ] Can toggle room type status (admin)
- [ ] Cannot deactivate room type in use
- [ ] Inactive room types hidden from dropdowns
- [ ] No customer menu in sidebar
- [ ] All existing bookings display correctly

## Support

If you encounter issues:

1. Check the error logs: `storage/logs/laravel.log`
2. Review the refactoring summary: `REFACTORING_SUMMARY.md`
3. Consult the design document: `.kiro/specs/booking-system-refactor/design.md`
4. Restore from backup if critical issues occur

## Success Criteria

Migration is successful when:

1. ✅ All migrations run without errors
2. ✅ All existing bookings have customer data
3. ✅ Old tables (customers, booking_occupants, customer_documents) are dropped
4. ✅ New bookings can be created with payment
5. ✅ Booking status logic works correctly
6. ✅ Room pricing displays properly
7. ✅ Room type deactivation works
8. ✅ No application errors in logs
9. ✅ Users can perform all booking operations
10. ✅ Transaction receipts generate correctly

## Timeline

Recommended migration timeline:

- **Backup**: 5-10 minutes
- **Migration**: 1-2 minutes
- **Verification**: 10-15 minutes
- **Testing**: 30-60 minutes
- **Total**: ~1-2 hours

Schedule during low-traffic period if possible.

## Contact

For technical support or questions about the migration, refer to the development team or project documentation.
