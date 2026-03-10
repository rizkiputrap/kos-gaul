# Design Document: Booking System Refactor

## Overview

This design document outlines the technical approach for refactoring the booking system in the Laravel-based room rental management application. The refactoring addresses a critical bug where booking status incorrectly transitions to CHECK_IN immediately after payment, simplifies customer data management by embedding customer information directly in bookings, enhances the booking workflow with improved pricing visibility, and adds room type deactivation capabilities.

### Current System Issues

1. **Status Management Bug**: After payment completion, the system incorrectly sets booking status to CHECK_IN regardless of the booking start date. This violates business logic where bookings should remain in DIBOOKING status until the check-in date arrives.

2. **Complex Customer Management**: The current system maintains separate customer records with a many-to-many relationship through booking_occupants, adding unnecessary complexity for a simple use case where each booking typically has one customer.

3. **Limited Pricing Visibility**: Cashiers cannot see all available pricing options when creating bookings, making it difficult to inform customers about different rental types.

4. **No Room Type Deactivation**: Room types cannot be safely deactivated without risking data integrity issues.

### Design Goals

- Implement automatic, date-based booking status management
- Simplify customer data storage by embedding it directly in bookings
- Ensure atomic booking and payment creation
- Enhance pricing information display during booking creation
- Add safe room type deactivation with usage validation
- Maintain backward compatibility with existing booking and transaction data
- Preserve all historical data through proper migration

### Technology Stack

- **Framework**: Laravel 11.x
- **Database**: MySQL/MariaDB
- **PHP Version**: 8.2+
- **Key Dependencies**: 
  - Laravel Eloquent ORM
  - Laravel Database Migrations
  - Laravel Validation
  - Barryvdh DomPDF (for receipts)



## Architecture

### System Components

The refactored system consists of the following key components:

```mermaid
graph TD
    A[Booking Form UI] --> B[BookingController]
    B --> C[BookingCreationService]
    C --> D[PricingService]
    C --> E[StatusManager]
    C --> F[TransactionCreator]
    F --> G[Database Transaction]
    
    H[Scheduled Task] --> E
    I[Model Accessor] --> E
    
    J[Room Type Management] --> K[DeactivationGuard]
    K --> L[Room Type Model]
    
    D --> M[RoomTypePrice Model]
    E --> N[Booking Model]
    F --> O[Transaction Model]
    F --> P[Payment Model]
```

### Component Responsibilities

1. **BookingCreationService**: Orchestrates the entire booking creation process including validation, pricing calculation, and atomic transaction creation.

2. **StatusManager**: Responsible for automatic booking status updates based on date comparisons. Can be implemented as:
   - Scheduled command (runs periodically)
   - Model accessor (evaluates on-demand)
   - Database trigger (evaluates on query)

3. **PricingService** (BookingPricingService): Calculates total prices and provides pricing breakdowns based on room type, rental type, duration, and occupant count.

4. **TransactionCreator**: Creates booking, transaction, and payment records atomically within a database transaction.

5. **DeactivationGuard**: Validates room type deactivation requests by checking for active room references.

### Data Flow

#### Booking Creation Flow

```mermaid
sequenceDiagram
    participant UI as Booking Form
    participant BC as BookingController
    participant BCS as BookingCreationService
    participant PS as PricingService
    participant TC as TransactionCreator
    participant DB as Database
    
    UI->>BC: Submit booking with customer info & payment
    BC->>BCS: Create booking request
    BCS->>PS: Calculate total price
    PS-->>BCS: Return total
    BCS->>BCS: Validate payment amount >= total
    BCS->>TC: Create booking + transaction atomically
    TC->>DB: BEGIN TRANSACTION
    TC->>DB: INSERT booking (status=DIBOOKING)
    TC->>DB: INSERT transaction
    TC->>DB: INSERT payment (status=LUNAS)
    TC->>DB: COMMIT
    TC-->>BCS: Return transaction
    BCS-->>BC: Success
    BC-->>UI: Redirect to receipt
```

#### Status Update Flow

```mermaid
sequenceDiagram
    participant Scheduler as Task Scheduler
    participant SM as StatusManager
    participant DB as Database
    
    Scheduler->>SM: Run status update command
    SM->>DB: Query bookings with status DIBOOKING or CHECK_IN
    loop For each booking
        SM->>SM: Compare current date with booking dates
        alt Current date >= start date AND <= end date
            SM->>DB: UPDATE status to CHECK_IN
            SM->>DB: UPDATE room status to TERISI
        else Current date > end date
            SM->>DB: UPDATE status to SELESAI
            SM->>DB: UPDATE room status to TERSEDIA
        end
    end
```

### Database Schema Changes

#### Modified Tables

**bookings table** - Add customer information columns:
- `nama_pelanggan` (VARCHAR 255, NOT NULL) - Customer name
- `no_hp` (VARCHAR 20, NOT NULL) - Customer phone number

**room_types table** - Add activation status:
- `aktif` (BOOLEAN, DEFAULT TRUE) - Active/inactive flag

#### Removed Tables

- `customers` - Customer master data (to be dropped after migration)
- `customer_documents` - Customer document storage (to be dropped after archival)
- `booking_occupants` - Junction table (to be dropped after migration)

#### Migration Strategy

1. **Data Migration Phase**:
   - Create new columns in bookings table
   - Copy customer data from customers table to bookings table via booking_occupants
   - For bookings with multiple occupants, concatenate names or select primary customer
   - Archive customer_documents data to JSON file or separate archive table
   - Validate data integrity

2. **Cleanup Phase**:
   - Drop foreign key constraints
   - Drop booking_occupants table
   - Drop customer_documents table
   - Drop customers table
   - Remove Customer, CustomerDocument, and BookingOccupant models

3. **Rollback Support**:
   - Provide down() migration to restore previous schema
   - Keep archived data accessible for emergency recovery



## Components and Interfaces

### BookingCreationService

```php
class BookingCreationService
{
    public function __construct(
        private BookingPricingService $pricingService,
        private ActivityLogger $activityLogger
    ) {}
    
    /**
     * Create a booking with payment atomically.
     * 
     * @throws ValidationException if payment is insufficient
     * @throws BookingConflictException if room is already booked
     */
    public function createBookingWithPayment(
        int $roomId,
        string $checkInDate,
        int $duration,
        RentalType $rentalType,
        string $customerName,
        string $customerPhone,
        float $paymentAmount,
        User $user
    ): Transaction;
    
    /**
     * Validate room availability for the specified period.
     */
    private function validateAvailability(
        int $roomId,
        Carbon $startDate,
        Carbon $endDate
    ): void;
    
    /**
     * Calculate booking end date based on rental type and duration.
     */
    private function calculateEndDate(
        Carbon $startDate,
        int $duration,
        RentalType $rentalType
    ): Carbon;
}
```

### StatusManager

```php
class StatusManager
{
    /**
     * Update all booking statuses based on current date.
     * Called by scheduled command or manually.
     */
    public function updateAllBookingStatuses(): int;
    
    /**
     * Update a single booking status based on current date.
     */
    public function updateBookingStatus(Booking $booking): bool;
    
    /**
     * Get the correct status for a booking based on dates.
     */
    public function determineStatus(
        BookingStatus $currentStatus,
        Carbon $startDate,
        Carbon $endDate,
        Carbon $referenceDate = null
    ): BookingStatus;
    
    /**
     * Update room status when booking status changes.
     */
    private function updateRoomStatus(Booking $booking): void;
}
```

### DeactivationGuard

```php
class DeactivationGuard
{
    /**
     * Check if a room type can be safely deactivated.
     * 
     * @throws RoomTypeInUseException if rooms reference this type
     */
    public function validateDeactivation(RoomType $roomType): void;
    
    /**
     * Get count of rooms using this room type.
     */
    public function getRoomCount(RoomType $roomType): int;
    
    /**
     * Deactivate a room type if validation passes.
     */
    public function deactivate(RoomType $roomType): bool;
    
    /**
     * Reactivate a room type.
     */
    public function reactivate(RoomType $roomType): bool;
}
```

### Updated BookingController

```php
class BookingController extends Controller
{
    public function __construct(
        private BookingCreationService $bookingService,
        private BookingPricingService $pricingService,
        private ActivityLogger $activityLogger
    ) {}
    
    /**
     * Display room selection for booking.
     */
    public function create(Request $request): View;
    
    /**
     * Display booking form for selected room with pricing info.
     */
    public function createForRoom(Room $room): View;
    
    /**
     * Get pricing information for a room (AJAX endpoint).
     */
    public function getPricing(Room $room): JsonResponse;
    
    /**
     * Store new booking with payment.
     */
    public function store(StoreBookingRequest $request): RedirectResponse;
}
```

### Updated Models

#### Booking Model

```php
class Booking extends Model
{
    protected $fillable = [
        'id_rooms',
        'tanggal_mulai',
        'tanggal_selesai',
        'tipe_sewa',
        'status',
        'nama_pelanggan',  // NEW
        'no_hp',           // NEW
        'created_at',
    ];
    
    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'created_at' => 'datetime',
        'tipe_sewa' => RentalType::class,
        'status' => BookingStatus::class,
    ];
    
    // Remove: occupants(), customers() relationships
    
    /**
     * Get computed status based on dates (accessor approach).
     */
    public function getComputedStatusAttribute(): BookingStatus;
}
```

#### RoomType Model

```php
class RoomType extends Model
{
    protected $fillable = [
        'nama_tipe',
        'deskripsi',
        'aktif',  // NEW
        'created_at',
    ];
    
    protected $casts = [
        'aktif' => 'boolean',
        'created_at' => 'datetime',
    ];
    
    /**
     * Scope to get only active room types.
     */
    public function scopeActive($query);
    
    /**
     * Check if this room type can be deactivated.
     */
    public function canBeDeactivated(): bool;
    
    /**
     * Get count of rooms using this type.
     */
    public function getRoomCountAttribute(): int;
}
```

### Request Validation

#### StoreBookingRequest

```php
class StoreBookingRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'id_rooms' => ['required', 'exists:rooms,id'],
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'durasi' => ['required', 'integer', 'min:1'],
            'tipe_sewa' => ['required', 'string', Rule::in(RentalType::values())],
            'nama_pelanggan' => ['required', 'string', 'max:255'],  // NEW
            'no_hp' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],  // NEW
            'jumlah_bayar' => ['required', 'numeric', 'min:0'],  // NEW
        ];
    }
    
    // Remove: occupants validation
}
```



## Data Models

### Entity Relationship Diagram

```mermaid
erDiagram
    BOOKINGS ||--o{ TRANSACTIONS : has
    BOOKINGS }o--|| ROOMS : "booked for"
    ROOMS }o--|| ROOM_TYPES : "is of type"
    ROOM_TYPES ||--o{ ROOM_TYPE_PRICES : has
    TRANSACTIONS ||--|| PAYMENTS : has
    TRANSACTIONS }o--|| USERS : "created by"
    USERS ||--o{ ACTIVITY_LOGS : generates
    
    BOOKINGS {
        bigint id PK
        bigint id_rooms FK
        date tanggal_mulai
        date tanggal_selesai
        enum tipe_sewa
        enum status
        string nama_pelanggan
        string no_hp
        timestamp created_at
    }
    
    ROOMS {
        bigint id PK
        string nomor_kamar
        bigint id_room_types FK
        int maksimal_penghuni
        enum status
        boolean aktif
        timestamp created_at
    }
    
    ROOM_TYPES {
        bigint id PK
        string nama_tipe
        text deskripsi
        boolean aktif
        timestamp created_at
    }
    
    ROOM_TYPE_PRICES {
        bigint id PK
        bigint id_room_types FK
        enum tipe_sewa
        decimal harga_dasar
        decimal harga_tambahan_penghuni
    }
    
    TRANSACTIONS {
        bigint id PK
        bigint id_bookings FK
        bigint id_users FK
        decimal total_harga
        decimal jumlah_bayar
        decimal jumlah_kembalian
        timestamp created_at
    }
    
    PAYMENTS {
        bigint id PK
        bigint id_transactions FK
        datetime tanggal_pembayaran
        decimal jumlah_dibayar
        enum status_pembayaran
    }
```

### Data Validation Rules

#### Booking Data

- `nama_pelanggan`: Required, string, max 255 characters, non-empty after trim
- `no_hp`: Required, string, max 20 characters, must match phone number pattern
- `tanggal_mulai`: Required, date, must be today or future date
- `tanggal_selesai`: Required, date, must be after tanggal_mulai
- `tipe_sewa`: Required, must be one of: HARIAN, MINGGUAN, BULANAN, TAHUNAN
- `status`: Required, must be one of: DIBOOKING, CHECK_IN, SELESAI, DIBATALKAN

#### Payment Data

- `jumlah_bayar`: Required, numeric, must be >= total_harga
- `jumlah_kembalian`: Calculated as jumlah_bayar - total_harga, must be >= 0
- `status_pembayaran`: Always LUNAS for new payments

#### Room Type Data

- `aktif`: Boolean, defaults to true
- Cannot be set to false if any rooms reference the room type

### Business Rules

1. **Booking Status Transitions**:
   - New bookings always start with status DIBOOKING
   - DIBOOKING → CHECK_IN: Only when current_date >= tanggal_mulai
   - CHECK_IN → SELESAI: Only when current_date > tanggal_selesai
   - DIBATALKAN: Terminal state, no automatic transitions

2. **Room Status Synchronization**:
   - When booking status → CHECK_IN: room status → TERISI
   - When booking status → SELESAI: room status → TERSEDIA
   - When booking status → DIBATALKAN: room status → TERSEDIA

3. **Payment Requirements**:
   - All bookings must have payment before creation
   - Payment amount must be >= total price (no partial payments)
   - Payment status is always LUNAS

4. **Room Type Deactivation**:
   - Room type can only be deactivated if no rooms reference it
   - Deactivated room types are hidden from selection lists
   - Deactivated room types can be reactivated at any time

5. **Customer Data**:
   - Each booking has exactly one customer (nama_pelanggan, no_hp)
   - Customer data is stored directly in the booking record
   - No separate customer management or history tracking



## Correctness Properties

A property is a characteristic or behavior that should hold true across all valid executions of a system—essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.

### Property 1: Payment Completion Maintains DIBOOKING Status

For any booking created with payment, the booking status should be DIBOOKING immediately after creation, regardless of the booking start date.

**Validates: Requirements 1.1, 6.5**

### Property 2: Future Bookings Remain DIBOOKING

For any booking where the current date is less than the start date (tanggal_mulai), the status should be DIBOOKING after status evaluation.

**Validates: Requirements 1.2**

### Property 3: Active Period Bookings Transition to CHECK_IN

For any booking where the current date is greater than or equal to the start date AND less than or equal to the end date, the status should be CHECK_IN after status evaluation.

**Validates: Requirements 1.3, 6.1**

### Property 4: Past Bookings Transition to SELESAI

For any booking where the current date is greater than the end date, the status should be SELESAI after status evaluation.

**Validates: Requirements 1.4, 6.2**

### Property 5: Booking Requires Payment

For any booking creation attempt, if no payment information is provided, the booking creation should fail and no booking record should be created.

**Validates: Requirements 2.1**

### Property 6: Insufficient Payment Rejected

For any booking creation attempt where the payment amount is less than the total price, the transaction should be rejected and no booking, transaction, or payment records should be created.

**Validates: Requirements 2.3**

### Property 7: Atomic Booking and Payment Creation

For any successful booking creation with payment, either all three records (booking, transaction, payment) are created together, or none are created. If any step fails, all changes are rolled back.

**Validates: Requirements 2.4, 7.1, 7.2**

### Property 8: Customer Data Required and Stored

For any booking creation attempt, both nama_pelanggan and no_hp must be provided as non-empty strings. For any successfully created booking, the nama_pelanggan and no_hp fields in the bookings table must contain the provided values.

**Validates: Requirements 3.1, 3.2, 3.3, 3.4, 9.2**

### Property 9: All Configured Prices Displayed

For any room with a room type that has configured prices, the pricing display should show all rental types (HARIAN, MINGGUAN, BULANAN, TAHUNAN) that have a configured harga_dasar value greater than zero, along with their harga_tambahan_penghuni values.

**Validates: Requirements 4.1, 4.2, 4.3, 4.4, 4.5**

### Property 10: Missing Prices Show Unavailable

For any room with a room type where a specific rental type has no configured price (harga_dasar is null or zero), the pricing display should indicate that rental type as unavailable or show zero.

**Validates: Requirements 4.8, 10.2**

### Property 11: Room Type Deactivation Blocked When In Use

For any room type that has one or more rooms referencing it, attempting to deactivate the room type (set aktif to false) should fail with an error indicating the room type is in use.

**Validates: Requirements 5.3**

### Property 12: Room Type Deactivation Succeeds When Not In Use

For any room type that has zero rooms referencing it, attempting to deactivate the room type (set aktif to false) should succeed and the aktif field should be set to false.

**Validates: Requirements 5.4**

### Property 13: Deactivation Preserves Records

For any room type that is deactivated, the room type record should remain in the database (not deleted), with only the aktif field changed to false.

**Validates: Requirements 5.5**

### Property 14: Inactive Room Types Filtered from Selection

For any room type where aktif is false, that room type should not appear in selection lists used for creating or editing rooms.

**Validates: Requirements 5.6**

### Property 15: Room Type Reactivation Round Trip

For any room type that is deactivated (aktif set to false) and then reactivated (aktif set to true), the room type should return to its original active state and appear in selection lists again.

**Validates: Requirements 5.9**

### Property 16: Invalid Status Transitions Rejected

For any booking, attempting to manually set the status to CHECK_IN when the current date is before the start date, or to SELESAI when the current date is before the end date, should be rejected.

**Validates: Requirements 6.3**

### Property 17: Cancelled Status Preserved

For any booking with status DIBATALKAN, automatic status evaluation should never change the status, regardless of the current date relative to booking dates.

**Validates: Requirements 6.4**

### Property 18: Room Status Synchronizes on CHECK_IN

For any booking that transitions from DIBOOKING to CHECK_IN, the associated room's status should be updated to TERISI.

**Validates: Requirements 6.6**

### Property 19: Room Status Synchronizes on SELESAI

For any booking that transitions from CHECK_IN to SELESAI, the associated room's status should be updated to TERSEDIA.

**Validates: Requirements 6.7**

### Property 20: Change Amount Calculated Correctly

For any transaction, the jumlah_kembalian (change amount) should equal the jumlah_bayar (payment amount) minus the total_harga (total price), and should be greater than or equal to zero.

**Validates: Requirements 7.6**

### Property 21: Payment Status Always LUNAS

For any successfully created payment record, the status_pembayaran field should be set to LUNAS.

**Validates: Requirements 7.7**

### Property 22: Overlapping Bookings Rejected

For any booking creation attempt, if another booking exists for the same room with status DIBOOKING or CHECK_IN, and the date ranges overlap, the new booking should be rejected.

**Validates: Requirements 7.8**

### Property 23: Phone Number Format Validation

For any booking creation attempt, the no_hp field must match a valid phone number pattern (containing only digits, spaces, hyphens, plus signs, and parentheses). Invalid phone numbers should be rejected.

**Validates: Requirements 9.3**

### Property 24: Payment Amount Validation

For any booking creation attempt, the jumlah_bayar field must be numeric and greater than zero. Non-numeric, zero, or negative payment amounts should be rejected.

**Validates: Requirements 9.8**

### Property 25: Only Priced Rental Types Shown

For any room type, only rental types with harga_dasar greater than zero should be shown as selectable options in the booking form.

**Validates: Requirements 10.3**

### Property 26: Price Formatting Consistency

For any price value displayed in the pricing information, the value should be formatted with thousand separators and exactly two decimal places.

**Validates: Requirements 10.5**



## Error Handling

### Error Categories

#### Validation Errors

**Insufficient Payment**
- Trigger: Payment amount < total price
- Response: Return validation error with message "Pembayaran harus lunas (tidak boleh kurang dari total harga)"
- HTTP Status: 422 Unprocessable Entity
- Action: Redirect back with input and error message

**Invalid Customer Data**
- Trigger: Missing or invalid nama_pelanggan or no_hp
- Response: Return validation error with field-specific messages
- HTTP Status: 422 Unprocessable Entity
- Action: Redirect back with input and error messages

**Invalid Phone Number Format**
- Trigger: no_hp doesn't match pattern `/^[0-9+\-\s()]+$/`
- Response: Return validation error "Format nomor telepon tidak valid"
- HTTP Status: 422 Unprocessable Entity
- Action: Redirect back with input and error message

**Invalid Payment Amount**
- Trigger: jumlah_bayar is not numeric, zero, or negative
- Response: Return validation error "Jumlah pembayaran harus berupa angka positif"
- HTTP Status: 422 Unprocessable Entity
- Action: Redirect back with input and error message

#### Business Logic Errors

**Booking Conflict**
- Trigger: Overlapping booking exists for the same room
- Response: Return error "Periode sewa bertabrakan dengan booking lain untuk kamar yang sama"
- HTTP Status: 422 Unprocessable Entity
- Action: Redirect back with input and error message
- Logging: Log the conflict with room ID and date ranges

**Room Type In Use**
- Trigger: Attempting to deactivate room type with active rooms
- Response: Return error "Jenis kamar tidak dapat dinonaktifkan karena masih digunakan oleh {count} kamar"
- HTTP Status: 422 Unprocessable Entity
- Action: Redirect back with error message
- Logging: Log the attempt with room type ID and room count

**Invalid Status Transition**
- Trigger: Manual status change violates date-based rules
- Response: Return error "Perubahan status tidak valid berdasarkan tanggal booking"
- HTTP Status: 422 Unprocessable Entity
- Action: Redirect back with error message
- Logging: Log the invalid transition attempt

**Booking Already Completed**
- Trigger: Attempting to process payment for SELESAI or DIBATALKAN booking
- Response: Return error "Booking ini sudah selesai atau dibatalkan"
- HTTP Status: 422 Unprocessable Entity
- Action: Redirect to bookings index with error message

#### Database Errors

**Transaction Rollback**
- Trigger: Any exception during atomic booking creation
- Response: Rollback all changes, return error "Terjadi kesalahan saat membuat booking. Silakan coba lagi"
- HTTP Status: 500 Internal Server Error
- Action: Redirect back with error message
- Logging: Log full exception with stack trace

**Foreign Key Constraint Violation**
- Trigger: Invalid room ID or user ID
- Response: Return error "Data tidak valid"
- HTTP Status: 422 Unprocessable Entity
- Action: Redirect back with error message
- Logging: Log the constraint violation

**Unique Constraint Violation**
- Trigger: Duplicate room number or room type name
- Response: Return field-specific error
- HTTP Status: 422 Unprocessable Entity
- Action: Redirect back with input and error message

### Error Recovery Strategies

#### Automatic Retry
- Not applicable for user-initiated actions
- Status update command should handle transient database errors with retry logic

#### Graceful Degradation
- If pricing information cannot be loaded, show message "Informasi harga tidak tersedia"
- Allow booking creation to proceed if pricing service fails (calculate manually)

#### Data Integrity Protection
- Always use database transactions for multi-record operations
- Validate all foreign key references before insertion
- Check for conflicts before starting transactions

### Logging Strategy

#### Activity Logging
- Log all booking creations with room number and date range
- Log all transaction creations with booking ID and amount
- Log all room type deactivation attempts
- Log all status transitions with old and new status

#### Error Logging
- Log all validation errors with user ID and input data (sanitized)
- Log all business logic errors with context
- Log all database errors with full stack trace
- Log all failed status transitions

#### Audit Trail
- Use existing activity_logs table for user actions
- Include timestamp, user ID, and action description
- Format: "{action} {entity} {details}"
- Examples:
  - "Membuat booking kamar 101 periode 01/01/2024 - 07/01/2024"
  - "Memproses transaksi booking ID 123 sebesar 500000"
  - "Menonaktifkan jenis kamar Deluxe"



## Testing Strategy

### Overview

The testing strategy employs a dual approach combining unit tests for specific examples and edge cases with property-based tests for universal properties. This ensures both concrete bug prevention and comprehensive input coverage.

### Property-Based Testing

#### Framework Selection

For PHP/Laravel, we will use **Pest PHP** with the **Pest Property Testing Plugin** (based on Rapid). This provides:
- Native Laravel integration
- Fluent property testing syntax
- Built-in generators for common types
- Minimum 100 iterations per property test

#### Property Test Configuration

Each property test must:
- Run minimum 100 iterations to ensure comprehensive coverage
- Include a comment tag referencing the design property
- Use appropriate generators for input data
- Verify the property holds for all generated inputs

Tag format:
```php
// Feature: booking-system-refactor, Property {number}: {property description}
```

#### Property Test Implementation

**Property 1: Payment Completion Maintains DIBOOKING Status**
```php
// Feature: booking-system-refactor, Property 1: Payment Completion Maintains DIBOOKING Status
test('booking status remains DIBOOKING after payment regardless of start date')
    ->with(function () {
        // Generate bookings with various start dates (past, present, future)
        // Generate valid payment amounts
        // Verify status is DIBOOKING after creation
    })
    ->repeat(100);
```

**Property 2-4: Date-Based Status Transitions**
```php
// Feature: booking-system-refactor, Property 2-4: Date-Based Status Transitions
test('booking status transitions correctly based on dates')
    ->with(function () {
        // Generate bookings with various date ranges
        // Generate reference dates (before, during, after booking period)
        // Verify correct status for each date scenario
    })
    ->repeat(100);
```

**Property 6: Insufficient Payment Rejected**
```php
// Feature: booking-system-refactor, Property 6: Insufficient Payment Rejected
test('insufficient payment is rejected')
    ->with(function () {
        // Generate valid booking data
        // Generate payment amount < total price
        // Verify booking creation fails
        // Verify no records created
    })
    ->repeat(100);
```

**Property 7: Atomic Booking and Payment Creation**
```php
// Feature: booking-system-refactor, Property 7: Atomic Booking and Payment Creation
test('booking and payment creation is atomic')
    ->with(function () {
        // Generate valid booking data with payment
        // Simulate various failure scenarios
        // Verify either all records exist or none exist
    })
    ->repeat(100);
```

**Property 8: Customer Data Required and Stored**
```php
// Feature: booking-system-refactor, Property 8: Customer Data Required and Stored
test('customer data is required and stored correctly')
    ->with(function () {
        // Generate random customer names and phone numbers
        // Create bookings with this data
        // Verify data is stored in booking record
    })
    ->repeat(100);
```

**Property 20: Change Amount Calculated Correctly**
```php
// Feature: booking-system-refactor, Property 20: Change Amount Calculated Correctly
test('change amount is calculated correctly')
    ->with(function () {
        // Generate random total prices
        // Generate payment amounts >= total
        // Verify kembalian = payment - total
    })
    ->repeat(100);
```

**Property 22: Overlapping Bookings Rejected**
```php
// Feature: booking-system-refactor, Property 22: Overlapping Bookings Rejected
test('overlapping bookings are rejected')
    ->with(function () {
        // Generate existing booking with date range
        // Generate new booking with overlapping dates
        // Verify new booking is rejected
    })
    ->repeat(100);
```

### Unit Testing

Unit tests focus on specific examples, edge cases, and integration points. They complement property tests by verifying concrete scenarios.

#### Status Management Tests

```php
test('booking created today with future start date has DIBOOKING status')
test('booking with start date today transitions to CHECK_IN')
test('booking with end date yesterday transitions to SELESAI')
test('cancelled booking never changes status automatically')
test('room status updates to TERISI when booking checks in')
test('room status updates to TERSEDIA when booking completes')
```

#### Payment and Transaction Tests

```php
test('booking creation fails without payment')
test('booking creation fails with payment less than total')
test('successful booking creates all three records atomically')
test('failed booking creation rolls back all changes')
test('payment status is always LUNAS for successful transactions')
test('change amount is zero when payment equals total')
```

#### Customer Data Tests

```php
test('booking creation fails without customer name')
test('booking creation fails without phone number')
test('booking creation fails with empty customer name')
test('booking creation fails with whitespace-only customer name')
test('customer data is stored in booking record')
```

#### Pricing Display Tests

```php
test('pricing display shows all configured rental types')
test('pricing display shows unavailable for unconfigured rental types')
test('pricing display shows zero for rental types with zero price')
test('pricing display formats prices with thousand separators')
test('pricing display shows two decimal places')
```

#### Room Type Deactivation Tests

```php
test('room type with rooms cannot be deactivated')
test('room type without rooms can be deactivated')
test('deactivation does not delete room type record')
test('inactive room types are filtered from selection lists')
test('inactive room types appear in admin list with status indicator')
test('deactivated room type can be reactivated')
```

#### Validation Tests

```php
test('phone number with only digits is valid')
test('phone number with spaces and hyphens is valid')
test('phone number with letters is invalid')
test('payment amount must be numeric')
test('payment amount must be greater than zero')
test('payment amount cannot be negative')
```

#### Edge Cases

```php
test('booking for one day calculates correctly')
test('booking spanning year boundary calculates correctly')
test('booking with maximum occupants calculates correctly')
test('booking with one occupant has zero extra cost')
test('room type with no prices shows all types unavailable')
test('booking on leap year February 29 handles correctly')
```

### Integration Testing

Integration tests verify the interaction between components:

```php
test('complete booking flow from form to receipt')
test('status update command updates all eligible bookings')
test('pricing service integrates with booking creation')
test('activity logging records all booking actions')
test('room availability check prevents double booking')
```

### Migration Testing

```php
test('customer data migrates correctly from customers to bookings')
test('bookings with multiple occupants handle migration correctly')
test('customer documents are archived before table drop')
test('migration can be rolled back successfully')
test('all foreign key constraints are removed before table drop')
```

### Test Data Management

#### Factories

Update existing factories and create new ones:

```php
// BookingFactory - add customer fields
'nama_pelanggan' => fake()->name(),
'no_hp' => fake()->phoneNumber(),

// RoomTypeFactory - add aktif field
'aktif' => true,
```

#### Seeders

Create test seeders for:
- Room types with various pricing configurations
- Rooms with different statuses
- Bookings with various date ranges and statuses
- Transactions with payments

### Test Coverage Goals

- Minimum 80% code coverage for new services
- 100% coverage for critical paths (booking creation, payment processing)
- All 26 correctness properties implemented as property tests
- All edge cases covered by unit tests
- All error scenarios tested

### Continuous Integration

- Run all tests on every commit
- Run property tests with 100 iterations in CI
- Run migration tests against clean database
- Generate coverage reports
- Fail build if coverage drops below threshold

