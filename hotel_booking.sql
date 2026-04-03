-- ============================================
--   LuxeStay Hotel Booking System
--   Database Setup Script
--   Run this in phpMyAdmin or MySQL CLI
-- ============================================

CREATE DATABASE IF NOT EXISTS hotel_booking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hotel_booking;

-- ─────────────────────────────
--  USERS
-- ─────────────────────────────
CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    full_name  VARCHAR(100)  NOT NULL,
    email      VARCHAR(100)  NOT NULL UNIQUE,
    phone      VARCHAR(20),
    password   VARCHAR(255)  NOT NULL,
    role       ENUM('customer','admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ─────────────────────────────
--  ROOMS
-- ─────────────────────────────
CREATE TABLE IF NOT EXISTS rooms (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    room_name        VARCHAR(100)  NOT NULL,
    room_type        ENUM('Standard','Deluxe','Suite','Presidential Suite') DEFAULT 'Standard',
    description      TEXT,
    price_per_night  DECIMAL(10,2) NOT NULL,
    capacity         INT  DEFAULT 2,
    size_sqft        INT  DEFAULT 300,
    image            VARCHAR(500),
    available        TINYINT(1) DEFAULT 1,
    created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ─────────────────────────────
--  BOOKINGS
-- ─────────────────────────────
CREATE TABLE IF NOT EXISTS bookings (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT NOT NULL,
    room_id     INT NOT NULL,
    check_in    DATE NOT NULL,
    check_out   DATE NOT NULL,
    total_price DECIMAL(10,2),
    notes       TEXT,
    status      ENUM('pending','confirmed','cancelled') DEFAULT 'pending',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE
);

-- ─────────────────────────────
--  SEED: Admin Account
--  Email: admin@luxestay.com
--  Password: admin123
-- ─────────────────────────────
INSERT INTO users (full_name, email, phone, password, role) VALUES
('LuxeStay Admin', 'admin@luxestay.com', '9876543210',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- ─────────────────────────────
--  SEED: Sample Rooms
-- ─────────────────────────────
INSERT INTO rooms (room_name, room_type, description, price_per_night, capacity, size_sqft, image, available) VALUES
(
  'The Heritage Room', 'Standard',
  'A cozy retreat wrapped in warm wooden accents, plush Belgian linens, and soft ambient lighting. Features a queen bed, rainfall shower, and garden-view balcony. Ideal for couples or solo travellers seeking comfort and quiet.',
  4500, 2, 280,
  'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&q=80', 1
),
(
  'Grand Deluxe Suite', 'Deluxe',
  'Elevated comfort with a king-size bed, walk-in wardrobe, a soaking tub, and panoramic city views. Enjoy the spacious living area, espresso machine, and complimentary minibar. Perfect for business travellers and special occasions.',
  8500, 3, 420,
  'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&q=80', 1
),
(
  'The Garden Suite', 'Suite',
  'Surrounded by lush greenery, this suite features floor-to-ceiling windows, a private garden terrace, twin washbasins, and a deep soaking tub. The gentle sound of water features outside creates a truly serene experience.',
  14000, 2, 650,
  'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=800&q=80', 1
),
(
  'Royal Penthouse Suite', 'Presidential Suite',
  'The pinnacle of indulgence. Spanning the entire top floor with a private sky terrace, butler service, dedicated dining salon, home theatre system, and unobstructed 360° views of the Chennai skyline. Reserved for the most discerning guests.',
  25000, 4, 1200,
  'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=800&q=80', 1
),
(
  'Classic Twin Room', 'Standard',
  'Two plush single beds with premium cotton linens, a sleek work desk, and en-suite bathroom. Thoughtfully designed for friends or colleagues travelling together, with ample storage and high-speed Wi-Fi.',
  3800, 2, 260,
  'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=800&q=80', 1
),
(
  'Luxury Ocean-View Room', 'Deluxe',
  'Wake up to sweeping ocean vistas from the comfort of your king bed. Featuring a private balcony, marble bathroom with dual vanities, and curated local artwork. A perfect blend of luxury and natural beauty.',
  11000, 2, 380,
  'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?w=800&q=80', 1
);
