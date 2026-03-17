# Event Booking System (Laravel 11)

## Setup Instructions

1. Clone repo
2. Run:
   ```bash
   composer install
   ```
3. Setup .env file with database configuration
4. Run:
   ```bash
   php artisan migrate --seed
   ```
5. Start server:
   ```bash
   php artisan serve
   ```

## Features

* Authentication (Laravel Sanctum)
* Role-based Access Control (Admin, Organizer, Customer)
* Event & Ticket Management
* Booking System with Double Booking Prevention
* Payment Simulation
* Notifications & Queues (Database notifications)
* Redis Caching
* API Testing Suite

## Roles & Permissions

### Admin
- Full access to all resources
- Can manage all events, tickets, bookings, and payments

### Organizer
- Manage their own events and tickets
- Create, update, delete events
- Create, update, delete tickets for their events

### Customer
- Book tickets for events
- View their own bookings
- Cancel bookings
- Process payments

## Seeded Data

After running `php artisan migrate --seed`, the system will contain:

### Users (15 total)
- **Admins (2)**: admin1@example.com, admin2@example.com (password: password)
- **Organizers (3)**: organizer1@example.com, organizer2@example.com, organizer3@example.com (password: password)
- **Customers (10)**: customer1@example.com through customer10@example.com (password: password)

### Events (5)
- Summer Music Festival
- Tech Conference 2026
- Art Exhibition
- Sports Championship
- Theater Performance

### Tickets (15 total)
- Various types: VIP, Standard, Early Bird
- Price range: $25 - $200
- Quantities: 50-200 per ticket type

### Bookings (20)
- Random bookings across different customers and tickets
- Mix of pending, confirmed, and cancelled statuses

### Payments (matching successful bookings)
- Various amounts based on ticket prices and quantities
- Success/failure statuses

## API Endpoints

### Authentication
- `POST /api/register` - Register new user
- `POST /api/login` - Login user
- `GET /api/me` - Get current user profile
- `POST /api/logout` - Logout user

### Events
- `GET /api/events` - List events (public, paginated, filterable)
  - Query params: `page`, `search`, `date`, `location`
- `GET /api/events/{id}` - Get event details with tickets
- `POST /api/events` - Create event (organizer only)
- `PUT /api/events/{id}` - Update event (organizer only)
- `DELETE /api/events/{id}` - Delete event (organizer only)

### Tickets
- `POST /api/events/{event_id}/tickets` - Create ticket (organizer only)
- `PUT /api/tickets/{id}` - Update ticket (organizer only)
- `DELETE /api/tickets/{id}` - Delete ticket (organizer only)

### Bookings
- `POST /api/tickets/{id}/bookings` - Book ticket (customer only, prevents double booking)
- `GET /api/bookings` - Get user's bookings
- `PUT /api/bookings/{id}/cancel` - Cancel booking (customer only)

### Payments
- `POST /api/bookings/{id}/payment` - Process payment (simulated)
- `GET /api/payments/{id}` - Get payment details

## Testing

Run the test suite:
```bash
php artisan test
```

### Test Coverage
- Feature tests for authentication, event management, booking, payment
- Unit tests for PaymentService
- Edge cases: double booking prevention, insufficient tickets, unauthorized access

## Postman Collection

Import `Event_Booking_API.postman_collection.json` for complete API testing.

### Environment Variables
- `base_url`: http://localhost:8000
- `token`: Set this after login to test authenticated endpoints

## Architecture

### Models & Relationships
- **User**: hasMany Events, hasMany Bookings, hasManyThrough Payments
- **Event**: belongsTo User, hasMany Tickets
- **Ticket**: belongsTo Event, hasMany Bookings
- **Booking**: belongsTo User, belongsTo Ticket, hasOne Payment
- **Payment**: belongsTo Booking

### Services & Traits
- **PaymentService**: Handles payment simulation with realistic success rates
- **CommonQueryScopes**: Reusable scopes for filtering by date and searching by title

### Middleware
- **RoleMiddleware**: Enforces role-based access control
- **PreventDoubleBooking**: Prevents users from booking the same ticket twice

### Notifications & Queues
- **BookingConfirmed**: Queued notification sent when payment succeeds
- Uses database channel for notifications

### Caching
- Events list cached for 60 seconds
- Cache invalidated on create/update/delete operations
