# Testing the Refactored Booking System

## Migration Status: ✅ SUCCESS

The database migrations have been successfully applied:
- ✅ `aktif` field added to `room_types` table
- ✅ `nama_pelanggan`, `no_hp`, `jumlah_penghuni` fields added to `bookings` table
- ✅ Old tables dropped: `customers`, `customer_documents`, `booking_occupants`

## Quick Test Checklist

### 1. Access the Application

```bash
# Start the development server
php artisan serve
```

Then open: http://localhost:8000

### 2. Login

Use your existing admin/kasir credentials.

### 3. Test Booking Creation

#### Navigate to Booking
1. Click **Booking** in sidebar
2. Click **Booking Baru**

#### Verify Room Pricing Display
- [ ] Room cards show pricing information
- [ ] Harga Harian displayed
- [ ] Harga Mingguan displayed
- [ ] Harga Bulanan displayed
- [ ] Harga Tahunan displayed
- [ ] Tambahan Penghuni displayed

#### Create a Test Booking
1. Click **Pilih Kamar** on any available room
2. Fill in the form:
   - **Tanggal Check-in**: Select today or tomorrow
   - **Durasi**: Enter 1
   - **Tipe Sewa**: Select HARIAN
   - **Nama Pelanggan**: Enter "Test Customer"
   - **Nomor HP**: Enter "081234567890"
   - **Jumlah Penghuni**: Enter 1
   - **Jumlah Bayar**: Enter amount >= total price shown

3. Verify:
   - [ ] Total price calculates automatically
   - [ ] Change amount shows correctly
   - [ ] All fields are present

4. Click **Simpan Booking & Pembayaran**

5. Expected result:
   - [ ] Redirects to transaction receipt
   - [ ] Shows customer name and phone
   - [ ] Shows booking details
   - [ ] Shows payment information

### 4. Test Booking Status

#### Check Booking List
1. Navigate to **Booking**
2. Verify:
   - [ ] Booking shows customer name
   - [ ] Booking shows phone number
   - [ ] Booking shows jumlah penghuni
   - [ ] Status shows DIBOOKING (if check-in is future)
   - [ ] No "Proses Pembayaran" link (payment already done)

### 5. Test Room Type Deactivation (Admin Only)

#### Navigate to Room Types
1. Click **Jenis Kamar** in sidebar
2. Verify:
   - [ ] Status column shows Aktif/Nonaktif badge
   - [ ] Toggle button shows (Nonaktifkan/Aktifkan)

#### Try to Deactivate Used Room Type
1. Find a room type that has rooms
2. Click **Nonaktifkan**
3. Expected result:
   - [ ] Error message: "Tidak dapat menonaktifkan tipe kamar yang masih digunakan oleh X kamar"

#### Create and Deactivate Unused Room Type
1. Create a new room type (if needed)
2. Don't assign any rooms to it
3. Click **Nonaktifkan**
4. Expected result:
   - [ ] Success message
   - [ ] Status badge changes to "Nonaktif"
   - [ ] Button changes to "Aktifkan"

#### Verify Inactive Room Type Hidden
1. Navigate to **Data Kamar** → **Tambah Kamar**
2. Check room type dropdown
3. Expected result:
   - [ ] Inactive room type NOT in dropdown

#### Reactivate Room Type
1. Navigate back to **Jenis Kamar**
2. Find inactive room type
3. Click **Aktifkan**
4. Expected result:
   - [ ] Success message
   - [ ] Status badge changes to "Aktif"
   - [ ] Appears in room creation dropdown again

### 6. Test Transaction Receipt

1. Navigate to **Transaksi**
2. Click on a transaction
3. Verify:
   - [ ] Customer name displayed
   - [ ] Phone number displayed
   - [ ] Jumlah penghuni displayed
   - [ ] All pricing details correct

4. Click **Cetak Bukti Transaksi**
5. Verify:
   - [ ] Receipt shows customer data
   - [ ] All information correct

### 7. Test Error Handling

#### Test Insufficient Payment
1. Create new booking
2. Enter payment amount LESS than total
3. Click submit
4. Expected result:
   - [ ] Error message: "Pembayaran harus lunas..."
   - [ ] Booking NOT created
   - [ ] Form retains entered data

#### Test Overlapping Booking
1. Note an existing booking's dates
2. Try to book same room with overlapping dates
3. Expected result:
   - [ ] Error message: "Periode sewa bertabrakan..."
   - [ ] Booking NOT created

#### Test Missing Customer Data
1. Create new booking
2. Leave customer name or phone empty
3. Click submit
4. Expected result:
   - [ ] Validation error shown
   - [ ] Booking NOT created

### 8. Verify No Customer Menu

- [ ] "Pelanggan" menu NOT in KASIR sidebar
- [ ] No customer-related routes accessible
- [ ] No customer search functionality

## Database Verification

Run these SQL queries to verify data structure:

```sql
-- Check bookings table structure
DESCRIBE bookings;
-- Should show: nama_pelanggan, no_hp, jumlah_penghuni

-- Check room_types table structure
DESCRIBE room_types;
-- Should show: aktif

-- Verify old tables are gone
SHOW TABLES LIKE 'customers';
-- Should return empty

SHOW TABLES LIKE 'booking_occupants';
-- Should return empty

SHOW TABLES LIKE 'customer_documents';
-- Should return empty

-- Check if any bookings exist
SELECT id, nama_pelanggan, no_hp, jumlah_penghuni, status 
FROM bookings 
LIMIT 5;
```

## Common Issues and Solutions

### Issue: "Class 'App\Models\Customer' not found"
**Solution**: Clear caches
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
composer dump-autoload
```

### Issue: "Column not found: nama_pelanggan"
**Solution**: Migration didn't run. Check:
```bash
php artisan migrate:status
```

### Issue: Pricing not showing
**Solution**: Check that room types have prices configured

### Issue: Can't create booking
**Solution**: Check error logs
```bash
tail -f storage/logs/laravel.log
```

## Performance Check

After testing, verify:
- [ ] Page loads quickly
- [ ] No N+1 query issues
- [ ] JavaScript calculations work smoothly
- [ ] No console errors in browser

## Success Criteria

All tests pass when:
1. ✅ Can create booking with customer data and payment
2. ✅ Booking status shows correctly
3. ✅ Room pricing displays properly
4. ✅ Room type deactivation works with validation
5. ✅ Transaction receipts show customer data
6. ✅ No customer management menu
7. ✅ No PHP errors in logs
8. ✅ No JavaScript errors in console

## Next Steps

If all tests pass:
1. ✅ Mark refactoring as complete
2. ✅ Train users on new booking flow
3. ✅ Monitor for any issues
4. ✅ Update documentation

If tests fail:
1. Check error logs
2. Review REFACTORING_SUMMARY.md
3. Consult MIGRATION_GUIDE.md
4. Consider rollback if critical issues

## Test Results

Date: _______________
Tester: _______________

| Test | Status | Notes |
|------|--------|-------|
| Room pricing display | ⬜ Pass ⬜ Fail | |
| Booking creation | ⬜ Pass ⬜ Fail | |
| Payment validation | ⬜ Pass ⬜ Fail | |
| Status logic | ⬜ Pass ⬜ Fail | |
| Room type deactivation | ⬜ Pass ⬜ Fail | |
| Transaction receipt | ⬜ Pass ⬜ Fail | |
| Error handling | ⬜ Pass ⬜ Fail | |
| No customer menu | ⬜ Pass ⬜ Fail | |

Overall Result: ⬜ PASS ⬜ FAIL

Comments:
_________________________________________________________________
_________________________________________________________________
_________________________________________________________________
