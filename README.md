# Hotel Management

This project is a PHP hotel management system intended for local development with XAMPP and MySQL.

## File structure

- `config.php` — Root configuration loader, forwards to `/includes/config.php`.
- `connect.php` — Database connection bootstrap, imports `/includes/db.php`.
- `includes/config.php` — Local MySQL connection settings.
- `includes/db.php` — Creates the MySQL connection using configuration constants.
- `sql/schema.sql` — Database schema for the hotel management application.
- `index.php` — Public landing page.
- `login.php` / `logout.php` — Staff login workflow.
- `dashboard.php` — Staff dashboard.
- `room.php` / `rooms.php` — Room management.
- `report.php` / `reports.php` — Reports overview.
- `customer.php` — Customer management.
- `booking.php` — Booking management.
- `payment.php` — Payment overview.
- `user.php` — Create new staff users.
- `update.php` — Update staff users.
- `delete.php` — Delete staff users.
- `add_room.php`, `edit_room.php` — Add and edit rooms.
- `add_customer.php`, `edit_customer.php` — Add and edit customers.
- `add_booking.php` — Add new bookings.

## Local setup

1. Start XAMPP and MySQL.
2. Import `sql/schema.sql` into your local MySQL instance.
3. Verify `includes/config.php` matches your local settings.
4. Open the project in your browser via XAMPP, for example: `http://localhost/hotel-management/`.

## Notes

- The app uses MySQL tables: `staff`, `rooms`, `customers`, `bookings`, `payments`.
- Passwords are stored in plain text in this version; for production, use password hashing.
