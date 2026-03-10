# New Booking Flow - Quick Reference

## Overview

The booking system has been simplified. Booking and payment now happen in a single step, and customer data is entered directly without needing to create customer records first.

## For Cashiers (KASIR Role)

### Creating a New Booking

#### Step 1: Select Room
1. Navigate to **Booking** → **Booking Baru**
2. Browse available rooms or use search
3. Each room card now shows:
   - Room number and type
   - Maximum occupants
   - **All pricing tiers** (Harian, Mingguan, Bulanan, Tahunan)
   - Additional occupant price
4. Click **Pilih Kamar** on desired room

#### Step 2: Fill Booking Details

**Periode Booking Section:**
- **Tanggal Check-in**: Select start date (blocked dates are unavailable)
- **Durasi**: Enter duration (number of days/weeks/months/years)
- **Tipe Sewa**: Select rental type (HARIAN, MINGGUAN, BULANAN, TAHUNAN)
- System automatically calculates check-out date

**Data Pelanggan Section:**
- **Nama Pelanggan**: Enter customer's full name
- **Nomor HP**: Enter customer's phone number (e.g., 081234567890)
- **Jumlah Penghuni**: Enter number of occupants (max shown)

**Rincian Harga Section:**
- System automatically calculates:
  - Base price per rental type
  - Duration
  - Subtotal
  - Additional occupant cost (if > 1 person)
  - **Total price**

**Pembayaran Section:**
- **Jumlah Bayar**: Enter payment amount (must be ≥ total price)
- System shows calculated change amount
- ⚠️ **Important**: Payment must be full amount (no partial payments)

#### Step 3: Submit
1. Click **Simpan Booking & Pembayaran**
2. System validates:
   - All required fields filled
   - Payment amount sufficient
   - Room available for selected dates
3. If valid:
   - Booking created with status DIBOOKING
   - Transaction and payment records created
   - Redirects to transaction receipt
4. If invalid:
   - Shows error message
   - No records created (atomic transaction)

### Key Changes from Old System

| Old Flow | New Flow |
|----------|----------|
| Create customer first | Enter customer data directly |
| Create booking | Combined in one form |
| Redirect to payment page | Payment in same form |
| Two-step process | Single atomic transaction |
| Status becomes CHECK_IN after payment | Status stays DIBOOKING until check-in date |
| No pricing visible | All prices shown upfront |

### Booking Status Logic

Booking status now updates automatically based on dates:

- **DIBOOKING**: Before check-in date (today < start date)
- **CHECK_IN**: During rental period (today >= start date AND today <= end date)
- **SELESAI**: After rental period (today > end date)
- **DIBATALKAN**: Manually cancelled (never changes automatically)

### Common Scenarios

#### Scenario 1: Booking for Tomorrow
- Customer wants to book starting tomorrow
- Status after payment: **DIBOOKING**
- Status tomorrow: **CHECK_IN** (automatic)
- Room status: TERSEDIA (until tomorrow)

#### Scenario 2: Booking for Today
- Customer wants to book starting today
- Status after payment: **DIBOOKING**
- Room status: **TERISI** (immediately)
- Status will be CHECK_IN when system checks

#### Scenario 3: Multiple Occupants
- Customer brings 2 friends (3 total)
- Base price: Rp 100,000/day
- Additional occupant: Rp 20,000/day
- Duration: 7 days
- Calculation:
  - Base: 100,000 × 7 = 700,000
  - Extra: 20,000 × 2 × 7 = 280,000
  - **Total: Rp 980,000**

#### Scenario 4: Insufficient Payment
- Total price: Rp 500,000
- Customer pays: Rp 450,000
- Result: **Error** - "Pembayaran harus lunas"
- Booking NOT created

#### Scenario 5: Overlapping Dates
- Room 101 already booked: 10/03 - 15/03
- Try to book: 12/03 - 17/03
- Result: **Error** - "Periode sewa bertabrakan"
- Booking NOT created

### Tips for Cashiers

1. **Check pricing before quoting**: All prices are visible on room cards
2. **Verify customer phone number**: Format should be valid (numbers, spaces, hyphens, +, parentheses)
3. **Calculate change**: System shows change amount automatically
4. **Check blocked dates**: Calendar shows unavailable dates in red
5. **Print receipt**: Always print receipt for customer after successful booking

### Troubleshooting

**Problem**: "Pembayaran harus lunas" error
- **Solution**: Increase payment amount to at least match total price

**Problem**: "Periode sewa bertabrakan" error
- **Solution**: Choose different dates or different room

**Problem**: Can't select certain dates
- **Solution**: Those dates are already booked, choose other dates

**Problem**: Price seems wrong
- **Solution**: Check number of occupants and duration - extra occupants add cost

**Problem**: Customer data not saving
- **Solution**: Ensure both name and phone number are filled

## For Admins (ADMIN Role)

### Managing Room Types

#### Deactivating Room Types

1. Navigate to **Jenis Kamar**
2. Find room type to deactivate
3. Check status column:
   - **Aktif** (green badge): Currently active
   - **Nonaktif** (gray badge): Currently inactive
4. Click **Nonaktifkan** button
5. System checks:
   - If rooms use this type: **Error** - "Tidak dapat menonaktifkan tipe kamar yang masih digunakan oleh X kamar"
   - If no rooms use this type: Success - Type deactivated
6. Deactivated types:
   - Don't appear in room creation dropdown
   - Still visible in admin list with "Nonaktif" badge
   - Can be reactivated anytime

#### Reactivating Room Types

1. Navigate to **Jenis Kamar**
2. Find inactive room type (gray badge)
3. Click **Aktifkan** button
4. Type becomes active immediately
5. Appears in room creation dropdown again

### Room Type Status Rules

- ✅ Can deactivate: Room type with 0 rooms
- ❌ Cannot deactivate: Room type with 1+ rooms
- ✅ Can reactivate: Any inactive room type
- 💡 Tip: Delete or reassign rooms before deactivating type

## For Owners (OWNER Role)

### Viewing Bookings

- All bookings show customer name and phone directly
- No need to click through to see customer details
- Status shows current state based on dates
- Can view transaction details for each booking

### Understanding Reports

- Transaction reports now include customer name and phone
- Booking reports show occupant count
- All historical data preserved from migration

## Technical Notes

### Data Storage

Customer data is now stored directly in the bookings table:
- `nama_pelanggan`: Customer name
- `no_hp`: Customer phone number
- `jumlah_penghuni`: Number of occupants

### Validation Rules

- `nama_pelanggan`: Required, max 255 characters
- `no_hp`: Required, max 20 characters, must match phone pattern
- `jumlah_penghuni`: Required, integer, min 1, max room capacity
- `jumlah_bayar`: Required, numeric, must be >= total price

### Status Calculation

Status is calculated dynamically based on:
- Current date
- Booking start date (tanggal_mulai)
- Booking end date (tanggal_selesai)
- Current status (DIBATALKAN never changes)

### Atomic Transactions

All booking operations use database transactions:
- If any step fails, entire operation rolls back
- No partial bookings or orphaned records
- Ensures data consistency

## FAQ

**Q: What happened to the customer management page?**
A: It's been removed. Customer data is now entered directly during booking creation.

**Q: Can I still see customer history?**
A: Customer data is stored with each booking. You can search bookings by customer name or phone.

**Q: What if I need to change customer information?**
A: Edit the booking record directly (feature may need to be added).

**Q: Can I create a booking without payment?**
A: No. Payment is required during booking creation. This ensures all bookings are paid.

**Q: What if customer wants to pay partial amount?**
A: Not supported. Payment must be full amount. If needed, adjust the booking duration.

**Q: How do I know when a booking becomes CHECK_IN?**
A: Status updates automatically based on dates. Check the booking list to see current status.

**Q: Can I manually change booking status?**
A: Only to DIBATALKAN. Other statuses are calculated automatically based on dates.

**Q: What if I deactivate a room type by mistake?**
A: Simply click "Aktifkan" to reactivate it. No data is lost.

**Q: Why can't I deactivate a room type?**
A: It's being used by one or more rooms. Reassign or delete those rooms first.

## Support

For questions or issues:
- Check this guide first
- Review error messages carefully
- Contact technical support if needed
- Refer to REFACTORING_SUMMARY.md for technical details
