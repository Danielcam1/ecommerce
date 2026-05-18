# 🛍 Simple PHP/MySQL E-Commerce Website

A lightweight e-commerce system built with **PHP** and **MySQL**, featuring user, client, and admin modules.  
Designed for teaching, demos, and small-scale deployments.

---

## 🚀 Features

### 👤 User Module
- Register and login
- Role-based access (client vs admin)
- Secure password hashing

### 🛒 Client Module
- Product listing
- Shopping cart (session-based)
- Checkout and order placement
- Order history

### ⚙️ Admin Module
- Dashboard (overview stats)
- Product management (CRUD)
- Order management (status updates)
- Settings (site name, currency, admin password)

---

## 📂 Project Structure

ecommerce/
│── config/
│   └── db.php              # Database connection
│── public/
│   ├── index.php           # Product listing
│   ├── login.php           # User login
│   ├── register.php        # User registration
│   ├── cart.php            # Shopping cart
│   ├── checkout.php        # Order placement
│   ├── orders.php          # Client order history
│   └── logout.php          # Logout
│── admin/
│   ├── dashboard.php       # Admin dashboard
│   ├── products.php        # Product management
│   ├── orders.php          # Order management
│   └── settings.php        # Admin settings
│── includes/
│   ├── header.php          # Navigation bar
│   ├── footer.php          # Footer
│   └── functions.php       # Helper functions
└── assets/
├── css/
└── js/
 
---

## 🎨 Brand & Style

- **Business name:** Black Iron Armory
- **Tagline:** Precision. Safety. Trust.
- **Design goal:** Simple, modern storefront with a sober, professional palette emphasizing trust and safety.

Color palette (used in `assets/css/style.css`):
- **Primary (text / charcoal):** #0f1720
- **Background:** #f5f7fa
- **Surface / cards:** #ffffff
- **Accent (buttons / CTAs):** #d97706
- **Muted (secondary text):** #6b7280

Typography: system font stack for fast loading and a modern look.

Key files updated for branding:
- [assets/css/style.css](assets/css/style.css#L1-L200)
- [includes/header.php](includes/header.php#L1-L80)
- [includes/footer.php](includes/footer.php#L1-L60)

Notes: The footer includes a short compliance note about lawful sales and background checks. Adjust the wording to match your jurisdiction and legal requirements.



---

## 🗄 Database Schema

### `users`
- id (PK)
- username
- email
- password (hashed)
- role (`admin` / `client`)
- created_at

### `products`
- id (PK)
- name
- description
- price
- stock
- image
- created_at

### `orders`
- id (PK)
- user_id (FK → users)
- total
- status (`pending`, `paid`, `shipped`, `completed`, `cancelled`)
- created_at

### `order_items`
- id (PK)
- order_id (FK → orders)
- product_id (FK → products)
- quantity
- price

### `settings`
- id (PK)
- site_name
- currency
- updated_at

---

## ⚙️ Setup Instructions

1. **Clone or copy project files** into your web server directory (e.g., `htdocs/ecommerce` for XAMPP).
2. **Create database**:
   ```sql
   CREATE DATABASE ecommerce_db;
   USE ecommerce_db;
