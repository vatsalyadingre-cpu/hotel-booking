# LuxeStay Hotel Booking System

A full-stack hotel booking web application built with PHP, MySQL, and Bootstrap 5.

---

## Tech Stack
- **Frontend**: HTML, CSS, Bootstrap 5, Bootstrap Icons, Google Fonts
- **Backend**: PHP (procedural)
- **Database**: MySQL
- **Local Server**: XAMPP (Apache + MySQL)

---

## Setup Instructions

### 1. Install XAMPP
Download from https://www.apachefriends.org/ and install.

### 2. Place the Project
Copy the `hotel_booking/` folder to:
```
C:/xampp/htdocs/hotel_booking/
```

### 3. Start XAMPP
Open XAMPP Control Panel → Start **Apache** and **MySQL**.

### 4. Import the Database
- Open browser → go to `http://localhost/phpmyadmin`
- Click **Import** → choose `hotel_booking.sql`
- Click **Go**

### 5. Visit the Site
- **Homepage**: http://localhost/hotel_booking/
- **Admin Panel**: http://localhost/hotel_booking/admin/dashboard.php

---

## Login Credentials

| Role  | Email                  | Password  |
|-------|------------------------|-----------|
| Admin | admin@luxestay.com     | admin123  |

Create a customer account via the Register page.

---

## Folder Structure

```
hotel_booking/
├── index.php               Homepage
├── rooms.php               All rooms listing
├── room_detail.php         Single room + booking trigger
├── login.php               Customer/Admin login
├── register.php            Customer registration
├── logout.php              Session logout
├── booking.php             Booking confirmation page
├── my_bookings.php         Customer booking history
├── cancel_booking.php      Cancel a booking
├── hotel_booking.sql       Database setup file
│
├── css/
│   ├── style.css           Main site styles
│   └── admin.css           Admin panel styles
│
├── js/
│   ├── main.js             Date picker + price calculator
│   └── admin.js            Admin utilities
│
├── includes/
│   ├── db.php              Database connection
│   ├── auth.php            Session & role helpers
│   ├── functions.php       Reusable DB functions
│   ├── header.php          Site-wide HTML head + navbar
│   └── footer.php          Site-wide footer + scripts
│
└── admin/
    ├── sidebar.php         Admin navigation sidebar
    ├── dashboard.php       Stats + recent bookings
    ├── rooms.php           Room list + manage
    ├── add_room.php        Add new room form
    ├── edit_room.php       Edit existing room
    ├── bookings.php        All bookings + approve/cancel
    ├── delete_room.php     Delete room handler
    └── toggle_room.php     Toggle room availability
```

---

## Features

### Customer
- Register and login securely (bcrypt passwords)
- Browse all available rooms with filtering by type
- View room details with live price calculator
- Book rooms with date validation and overlap checking
- View full booking history with status badges
- Cancel pending/confirmed bookings

### Admin
- Secure admin panel (role-protected)
- Dashboard with live stats (rooms, bookings, guests, revenue)
- Pending booking alert badge
- Add / Edit / Delete rooms with image preview
- Toggle room availability on/off
- View and manage all bookings
- Filter bookings by status (pending / confirmed / cancelled)
- Approve or cancel any booking
