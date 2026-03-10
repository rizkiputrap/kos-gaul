# Requirements Document

## Introduction

This document specifies the requirements for refactoring the booking system in a Laravel-based room rental management application. The refactoring addresses critical bugs in booking status logic, simplifies the customer management workflow, enhances user experience during booking creation, and improves room type management. The system currently manages bookings, transactions, rooms, room types, and customers with roles for KASIR (cashier), ADMIN, and OWNER.

## Glossary

- **Booking_System**: The Laravel application component responsible for managing room reservations
- **Status_Manager**: The component responsible for automatically updating booking statuses based on dates
- **Payment_Processor**: The component that handles payment transactions during booking creation
- **Customer_Data_Store**: The simplified storage mechanism for customer information within bookings
- **Room_Type_Manager**: The component that manages room type configurations and pricing
- **Pricing_Display**: The component that shows room pricing information during booking
- **Deactivation_Guard**: The component that enforces room type deactivation rules
- **Transaction_Creator**: The component that creates transaction and payment records
- **Booking_Creator**: The component that creates new booking records with customer information

## Requirements

### Requirement 1: Automatic Booking Status Management

**User Story:** As a cashier, I want booking statuses to update automatically based on dates, so that I don't have to manually manage status transitions and bookings reflect their current state accurately.

#### Acceptance Criteria

1. WHEN a payment is completed for a booking, THE Booking_System SHALL maintain the booking status as DIBOOKING
2. WHEN the current date is less than the booking start date (tanggal_mulai), THE Status_Manager SHALL ensure the booking status is DIBOOKING
3. WHEN the current date is greater than or equal to the booking start date AND less than or equal to the booking end date (tanggal_selesai), THE Status_Manager SHALL set the booking status to CHECK_IN
4. WHEN the current date is greater than the booking end date, THE Status_Manager SHALL set the booking status to SELESAI
5. THE Status_Manager SHALL update booking statuses automatically through database queries, scheduled tasks, or model accessor logic
6. THE Payment_Processor SHALL NOT change the booking status to CHECK_IN after payment completion
7. FOR ALL bookings with status DIBOOKING or CHECK_IN, the Status_Manager SHALL evaluate and update their status based on current date comparison with booking dates

### Requirement 2: Mandatory Payment During Booking Creation

**User Story:** As a system administrator, I want all bookings to require immediate payment, so that no unpaid bookings exist in the system and revenue is guaranteed.

#### Acceptance Criteria

1. THE Booking_Creator SHALL NOT create a booking record without a completed payment
2. WHEN a cashier initiates booking creation, THE Booking_System SHALL require payment information before saving the booking
3. WHEN payment amount is less than the total price, THE Payment_Processor SHALL reject the transaction and prevent booking creation
4. WHEN payment is successfully completed, THE Transaction_Creator SHALL create both the booking record and transaction record atomically
5. THE Booking_System SHALL calculate the total price before accepting payment
6. THE Payment_Processor SHALL validate that payment amount is greater than or equal to total price
7. IF payment validation fails, THEN THE Booking_System SHALL display an error message and SHALL NOT save any booking data
8. THE Booking_System SHALL execute booking creation and payment processing within a single database transaction to ensure atomicity

### Requirement 3: Simplified Customer Information Storage

**User Story:** As a cashier, I want to enter customer information directly during booking, so that I can complete bookings faster without managing a separate customer database.

#### Acceptance Criteria

1. THE Booking_System SHALL store customer name (nama_pelanggan) directly in the bookings table
2. THE Booking_System SHALL store customer phone number (no_hp) directly in the bookings table
3. THE Booking_Creator SHALL accept nama_pelanggan as a required text input during booking creation
4. THE Booking_Creator SHALL accept no_hp as a required text input during booking creation
5. THE Booking_System SHALL NOT reference the customers table for booking creation
6. THE Booking_System SHALL NOT use the booking_occupants junction table
7. THE Booking_System SHALL remove all customer management functionality including Customer model, CustomerController, customer views, customer routes, and customer-related migrations
8. THE Booking_System SHALL remove the CustomerDocument model and customer_documents table
9. THE Booking_System SHALL remove the BookingOccupant model and booking_occupants table
10. THE Booking_System SHALL add nama_pelanggan column as a string field to the bookings table
11. THE Booking_System SHALL add no_hp column as a string field to the bookings table
12. THE Booking_System SHALL remove all customer-related menu items from the navigation sidebar
13. THE Booking_System SHALL remove all customer-related enum references from the codebase

### Requirement 4: Room Pricing Information Display

**User Story:** As a cashier, I want to see all pricing options when selecting a room for booking, so that I can inform customers about costs and select the appropriate rental type.

#### Acceptance Criteria

1. WHEN a cashier selects a room during booking creation, THE Pricing_Display SHALL show the daily rental price (Harga Harian)
2. WHEN a cashier selects a room during booking creation, THE Pricing_Display SHALL show the weekly rental price (Harga Mingguan)
3. WHEN a cashier selects a room during booking creation, THE Pricing_Display SHALL show the monthly rental price (Harga Bulanan)
4. WHEN a cashier selects a room during booking creation, THE Pricing_Display SHALL show the yearly rental price (Harga Tahunan)
5. WHEN a cashier selects a room during booking creation, THE Pricing_Display SHALL show the additional occupant price (Harga Tambahan Penghuni)
6. THE Pricing_Display SHALL retrieve pricing information from the room_type_prices table based on the selected room's room type
7. THE Pricing_Display SHALL show pricing information before the cashier confirms the rental type selection
8. WHERE a specific rental type price is not configured, THE Pricing_Display SHALL indicate that the rental type is unavailable or show zero

### Requirement 5: Room Type Deactivation with Usage Validation

**User Story:** As an admin, I want to deactivate unused room types safely, so that I can manage the room type catalog without affecting active rooms or causing data integrity issues.

#### Acceptance Criteria

1. THE Room_Type_Manager SHALL provide an aktif boolean field for room types
2. WHEN an admin attempts to deactivate a room type, THE Deactivation_Guard SHALL check if any rooms reference that room type
3. IF any room references the room type, THEN THE Deactivation_Guard SHALL prevent deactivation and SHALL display an error message indicating the room type is in use
4. IF no rooms reference the room type, THEN THE Room_Type_Manager SHALL allow the admin to set aktif to false
5. THE Room_Type_Manager SHALL NOT delete room type records from the database
6. THE Room_Type_Manager SHALL use the aktif field to filter active room types in selection lists
7. WHEN displaying room types to admins, THE Room_Type_Manager SHALL show both active and inactive room types with clear status indicators
8. THE Deactivation_Guard SHALL count the number of rooms using the room type and include this count in the error message
9. THE Room_Type_Manager SHALL provide a reactivation function to set aktif back to true for deactivated room types

### Requirement 6: Booking Status Transition Integrity

**User Story:** As a system administrator, I want booking status transitions to follow strict rules, so that data integrity is maintained and business logic is enforced correctly.

#### Acceptance Criteria

1. THE Booking_System SHALL transition booking status from DIBOOKING to CHECK_IN only when the current date reaches the booking start date
2. THE Booking_System SHALL transition booking status from CHECK_IN to SELESAI only when the current date exceeds the booking end date
3. THE Booking_System SHALL NOT allow manual status changes that violate date-based transition rules
4. THE Status_Manager SHALL preserve the DIBATALKAN status and SHALL NOT automatically transition cancelled bookings
5. WHEN a booking is created with payment, THE Booking_System SHALL set initial status to DIBOOKING regardless of the booking start date
6. THE Status_Manager SHALL update room status to TERISI when booking status changes to CHECK_IN
7. THE Status_Manager SHALL update room status to TERSEDIA when booking status changes to SELESAI
8. FOR ALL status transitions, the Status_Manager SHALL log the transition with timestamp and triggering condition

### Requirement 7: Payment Transaction Atomicity

**User Story:** As a system administrator, I want booking and payment creation to be atomic, so that the system never has bookings without payments or payments without bookings.

#### Acceptance Criteria

1. THE Transaction_Creator SHALL create booking, transaction, and payment records within a single database transaction
2. IF any step in the booking creation process fails, THEN THE Booking_System SHALL roll back all changes including booking, transaction, and payment records
3. THE Transaction_Creator SHALL create the booking record first within the transaction
4. THE Transaction_Creator SHALL create the transaction record second, referencing the booking ID
5. THE Transaction_Creator SHALL create the payment record third, referencing the transaction ID
6. THE Transaction_Creator SHALL calculate and store jumlah_kembalian (change amount) as the difference between payment amount and total price
7. THE Transaction_Creator SHALL set payment status to LUNAS (paid in full) for all successful transactions
8. THE Booking_System SHALL validate room availability before starting the transaction to prevent booking conflicts

### Requirement 8: Customer Data Migration and Cleanup

**User Story:** As a system administrator, I want existing customer data to be properly migrated or archived, so that historical booking information is preserved during the refactoring.

#### Acceptance Criteria

1. THE Booking_System SHALL provide a migration script to copy customer names from the customers table to the bookings table
2. THE Booking_System SHALL provide a migration script to copy customer phone numbers from the customers table to the bookings table
3. WHERE multiple customers are associated with a booking through booking_occupants, THE Booking_System SHALL concatenate customer names or select the primary customer
4. THE Booking_System SHALL preserve existing booking records during the migration process
5. THE Booking_System SHALL archive customer_documents data before removing the table
6. THE Booking_System SHALL remove foreign key constraints from booking_occupants before dropping the table
7. THE Booking_System SHALL remove foreign key constraints from customer_documents before dropping the table
8. THE Booking_System SHALL drop the booking_occupants table after data migration
9. THE Booking_System SHALL drop the customer_documents table after data archival
10. THE Booking_System SHALL drop the customers table after data migration
11. THE Booking_System SHALL provide a rollback migration to restore the previous schema if needed

### Requirement 9: Booking Form Workflow Simplification

**User Story:** As a cashier, I want a streamlined booking form that collects all necessary information in one flow, so that I can create bookings quickly and efficiently.

#### Acceptance Criteria

1. THE Booking_Creator SHALL display a single form that collects room selection, dates, customer information, and payment in sequence
2. THE Booking_Creator SHALL validate customer name as a required non-empty string
3. THE Booking_Creator SHALL validate customer phone number as a required string matching phone number format
4. THE Booking_Creator SHALL remove the customer search and selection interface from the booking form
5. THE Booking_Creator SHALL provide text input fields for nama_pelanggan and no_hp on the booking form
6. THE Booking_Creator SHALL calculate total price after room, dates, and rental type are selected
7. THE Booking_Creator SHALL display the calculated total price before accepting payment input
8. THE Booking_Creator SHALL validate that payment amount is numeric and greater than zero
9. THE Booking_Creator SHALL display calculated change amount (kembalian) after payment input
10. THE Booking_Creator SHALL show pricing information for the selected room before date selection

### Requirement 10: Room Type Pricing Display Enhancement

**User Story:** As a cashier, I want to see which rental types are available for a room, so that I only offer valid options to customers.

#### Acceptance Criteria

1. THE Pricing_Display SHALL retrieve all configured prices for the selected room's room type
2. WHERE a rental type has no configured price (harga_dasar is null or zero), THE Pricing_Display SHALL mark that rental type as unavailable
3. THE Pricing_Display SHALL show rental type options only for rental types with configured prices greater than zero
4. THE Pricing_Display SHALL display harga_dasar and harga_tambahan_penghuni for each available rental type
5. THE Pricing_Display SHALL format prices with thousand separators and two decimal places
6. THE Pricing_Display SHALL show rental type labels in Indonesian (Harian, Mingguan, Bulanan, Tahunan)
7. THE Pricing_Display SHALL update pricing information dynamically when the cashier changes room selection
8. THE Pricing_Display SHALL show a message indicating no pricing is configured if the room type has no prices defined
