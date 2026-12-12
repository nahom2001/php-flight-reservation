USE flight_reservation_db;

-- 1. Locations (Domestic + International for flight_type validation)
INSERT INTO locations (country, city, airport_code) VALUES
('Ethiopia', 'Addis Ababa', 'ADD'),
('Ethiopia', 'Bahir Dar', 'BJR'),
('Ethiopia', 'Dire Dawa', 'DIR'),
('United Arab Emirates', 'Dubai', 'DXB'),
('Kenya', 'Nairobi', 'NBO'),
('United Kingdom', 'London', 'LHR');

-- 2. Airlines
INSERT INTO airlines (airline_name, iata_code) VALUES
('Ethiopian Airlines', 'ET'),
('Emirates', 'EK'),
('Kenya Airways', 'KQ'),
('Turkish Airlines', 'TK');

-- 3. Fare Classes
INSERT INTO fare_classes (fare_name, description) VALUES
('Economy', 'Standard cabin seating with regular baggage allowance'),
('Business', 'Priority boarding, lounge access, and extra legroom'),
('First Class', 'Private suite seating and full premium service');

-- 4. Test Users (All 3 Roles)
-- Default password for all three accounts: password
INSERT INTO users (full_name, email, password_hash, phone, role) VALUES
('System Admin', 'admin@flightapp.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+251911000001', 'admin'),
('Booking Agent', 'agent@flightapp.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+251911000002', 'agent'),
('Sample Passenger', 'passenger@flightapp.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+251911000003', 'passenger');

-- 5. Sample Reservation (so the reservations table isn't empty during testing)
INSERT INTO reservations (
    booking_reference, user_id, handled_by,
    passenger_title, passenger_first_name, passenger_last_name,
    contact_title, contact_first_name, contact_last_name,
    contact_email, contact_area_code, contact_phone,
    street_address, street_address_line2,
    flight_type, departure_datetime, return_datetime,
    departing_from_id, destination_id, airline_id, fare_id, status
) VALUES (
    'FLT-2026-0001', 3, NULL,
    'Mr', 'Abebe', 'Bikila',
    'Mr', 'Abebe', 'Bikila',
    'passenger@flightapp.local', '+251', '911000003',
    'Bole Road', 'Near Edna Mall',
    'International', '2026-12-25 08:30:00', '2027-01-05 14:00:00',
    1, 4, 1, 1, 'Pending'
);