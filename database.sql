CREATE DATABASE IF NOT EXISTS findra_realestate
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE findra_realestate;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS inquiries;
DROP TABLE IF EXISTS property_images;
DROP TABLE IF EXISTS articles;
DROP TABLE IF EXISTS testimonials;
DROP TABLE IF EXISTS admin_users;
DROP TABLE IF EXISTS agents;
DROP TABLE IF EXISTS properties;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE properties (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    location VARCHAR(255) NOT NULL,
    price BIGINT UNSIGNED NOT NULL,
    bedrooms INT UNSIGNED DEFAULT 0,
    bathrooms INT UNSIGNED DEFAULT 0,
    garage INT UNSIGNED DEFAULT 0,
    area VARCHAR(50) NOT NULL,
    area_sqm INT UNSIGNED DEFAULT 0,
    type VARCHAR(100) NOT NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'For Sale',
    purpose ENUM('Beli', 'Sewa', 'Jual') NOT NULL DEFAULT 'Beli',
    featured TINYINT(1) NOT NULL DEFAULT 0,
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    description LONGTEXT NOT NULL,
    short_description TEXT NOT NULL,
    thumbnail VARCHAR(500) NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE property_images (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    property_id INT UNSIGNED NOT NULL,
    image VARCHAR(500) NOT NULL,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
);

CREATE TABLE agents (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    role VARCHAR(120) NOT NULL,
    phone VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    photo VARCHAR(500) NOT NULL,
    photo_url VARCHAR(500) NOT NULL,
    bio TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE inquiries (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    property_id INT UNSIGNED NULL,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE SET NULL
);

CREATE TABLE testimonials (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    client_name VARCHAR(100) NOT NULL,
    quote TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE articles (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    summary TEXT NOT NULL,
    published_at DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE admin_users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(80) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO properties
    (title, slug, location, price, bedrooms, bathrooms, garage, area, area_sqm, type, status, purpose, featured, is_featured, description, short_description, thumbnail, image_url)
VALUES
    ('Skyline Residence Senopati', 'skyline-residence-senopati', 'Jakarta Selatan', 8750000000, 4, 4, 2, '320 m2', 320, 'Villa', 'For Sale', 'Beli', 1, 1, 'A cinematic private residence with open-plan living, warm timber detailing, generous outdoor space, and direct access to the city lifestyle of Senopati.', 'Private luxury residence with warm timber detailing, large garden, and city access.', 'https://images.unsplash.com/photo-1600607688969-a5bfcd646154?auto=format&fit=crop&w=1200&q=84', 'https://images.unsplash.com/photo-1600607688969-a5bfcd646154?auto=format&fit=crop&w=1200&q=84'),
    ('Penthouse City View Kuningan', 'penthouse-city-view-kuningan', 'Jakarta Selatan', 4200000000, 3, 3, 2, '188 m2', 188, 'Penthouse', 'For Rent', 'Sewa', 1, 1, 'A fully furnished penthouse with panoramic skyline views, premium amenities, and fast access to Jakarta business districts.', 'Fully furnished penthouse with panoramic skyline view and premium facilities.', 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1200&q=84', 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1200&q=84'),
    ('BSD Boulevard Commercial House', 'bsd-boulevard-commercial-house', 'BSD', 3900000000, 0, 2, 3, '210 m2', 210, 'Ruko', 'For Sale', 'Beli', 1, 1, 'A strategic two-floor commercial property on an active boulevard, ideal for boutique offices, showrooms, or premium F&B.', 'Strategic two-floor commercial property on an active BSD boulevard.', 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=84', 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=84'),
    ('Bandung Hills Modern Home', 'bandung-hills-modern-home', 'Bandung', 2650000000, 3, 2, 2, '175 m2', 175, 'Rumah', 'For Sale', 'Beli', 0, 0, 'A calm hillside home with natural light, generous family spaces, and a private garden for weekend living.', 'Calm hillside home with generous family spaces and private garden.', 'https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=1200&q=84', 'https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=1200&q=84'),
    ('Studio Loft Near Campus', 'studio-loft-near-campus', 'Depok', 42000000, 1, 1, 0, '31 m2', 31, 'Apartemen', 'For Rent', 'Sewa', 0, 0, 'A practical fully furnished studio for students and young professionals, designed for efficient daily living.', 'Practical fully furnished studio for students and young professionals.', 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=1200&q=84', 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=1200&q=84'),
    ('Alam Sutera Premium Land', 'alam-sutera-premium-land', 'Tangerang', 5200000000, 0, 0, 0, '420 m2', 420, 'Tanah', 'For Sale', 'Jual', 0, 0, 'A premium hook land plot inside a developed cluster, ready for a custom private residence or investment build.', 'Premium hook land plot inside a developed Alam Sutera cluster.', 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1200&q=84', 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1200&q=84');

INSERT INTO property_images (property_id, image)
SELECT id, image_url FROM properties;

INSERT INTO property_images (property_id, image)
VALUES
    (1, 'https://images.unsplash.com/photo-1600607687644-c7171b42498b?auto=format&fit=crop&w=1200&q=84'),
    (1, 'https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?auto=format&fit=crop&w=1200&q=84'),
    (2, 'https://images.unsplash.com/photo-1600210491369-e753d80a41f3?auto=format&fit=crop&w=1200&q=84'),
    (2, 'https://images.unsplash.com/photo-1600566752355-35792bedcfea?auto=format&fit=crop&w=1200&q=84'),
    (3, 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1200&q=84');

INSERT INTO agents (name, role, phone, email, photo, photo_url, bio)
VALUES
    ('Alya Pramesti', 'Luxury Residential Advisor', '+62 812 7000 1122', 'alya@findra.test', 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=800&q=84', 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=800&q=84', 'Specialist for premium South Jakarta homes with consultative, data-backed guidance.'),
    ('Raka Mahendra', 'Investment Property Specialist', '+62 813 9000 3344', 'raka@findra.test', 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=800&q=84', 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=800&q=84', 'Helps investors read yield, emerging corridors, and acquisition timing.'),
    ('Nadia Santoso', 'Leasing & Relocation Partner', '+62 811 2550 7788', 'nadia@findra.test', 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=800&q=84', 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=800&q=84', 'Focused on premium leasing, family relocation, and seamless move-in transitions.');

INSERT INTO testimonials (client_name, quote)
VALUES
    ('Rania Putri', 'The team helped us move from confusion to clarity. We found the right home without feeling rushed.'),
    ('Daniel Wijaya', 'The pricing, photography, and follow-up were handled like a premium advisory service.'),
    ('Mei Kartika', 'Every option was explained with real pros and cons, so the final decision felt safe.');

INSERT INTO articles (title, summary, published_at)
VALUES
    ('Luxury corridors Jakarta buyers are watching', 'A look at transport, schools, lifestyle, and long-term value signals for premium buyers.', '2026-05-10'),
    ('Before buying your first premium home', 'The legal, financial, and lifestyle checks that should be clear before signing.', '2026-04-22'),
    ('When is the right moment to sell?', 'How to read market timing, unit readiness, and price strategy for better outcomes.', '2026-03-18');

INSERT INTO admin_users (username, password)
VALUES
    ('admin', '$2y$10$itcdbOTQ62qMqxuD3f4L3eC/1Flvexs866FXoJW/7UtE8AxQpLo32');
