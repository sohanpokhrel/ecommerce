# 🛒 Multi-Vendor E-Commerce Platform

A Laravel-based e-commerce web application that allows customers to explore and purchase products while enabling vendors to register, manage their shops, and sell products through a shared online marketplace.

## 📖 About the Project

This project is a multi-vendor e-commerce platform developed using the Laravel framework. Unlike a traditional online store, the platform supports multiple independent vendors who can register and participate in the marketplace.

Customers can browse available products and make purchases, while registered vendors can manage their own products and selling activities.

The project focuses on developing a scalable web application with user authentication, vendor management, database operations, and e-commerce functionality.

## ✨ Key Features

### 🛍️ Customer Features
- User registration and authentication.
- Browse available products.
- Explore products from different vendors.
- View product information and details.
- Purchase products through the platform.

### 🏪 Vendor Features
- Vendor registration.
- Vendor account management.
- Manage personal product listings.
- Add and update product information.
- Participate in the multi-vendor marketplace.

### ⚙️ Platform Features
- Laravel MVC architecture.
- Database-driven product management.
- User and vendor management.
- Organized application routing.
- Responsive web interface.

## 🛠️ Technologies Used

- **PHP** – Backend programming.
- **Laravel** – PHP web application framework.
- **MySQL** – Relational database management.
- **HTML5** – Web page structure.
- **CSS3** – Styling and responsive design.
- **JavaScript** – Frontend interactivity.
- **Composer** – PHP dependency management.
- **NPM** – Frontend package management.

## 🏗️ Application Architecture

The application follows Laravel's Model-View-Controller (MVC) architecture.

- **Models:** Handle database interactions and application data.
- **Views:** Present the user interface.
- **Controllers:** Process requests and manage application logic.
- **Routes:** Define application endpoints and navigation.
- **Database:** Stores users, vendors, products, and related information.

## 🚀 Installation and Setup

### Prerequisites

Make sure you have installed:

- PHP
- Composer
- MySQL
- Node.js and NPM

### 1. Clone the repository

```bash
git clone https://github.com/sohanpokhrel/ecommerce.git
```

### 2. Navigate to the project

```bash
cd ecommerce
```

### 3. Install dependencies

```bash
composer install
npm install
```

### 4. Configure environment variables

```bash
cp .env.example .env
```

### 5. Generate application key

```bash
php artisan key:generate
```

### 6. Configure the database

Update your `.env` file with your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce
DB_USERNAME=root
DB_PASSWORD=
```

Create the database before running migrations.

### 7. Run migrations

```bash
php artisan migrate
```

### 8. Build frontend assets

```bash
npm run build
```

### 9. Start the development server

```bash
php artisan serve
```

Visit:

http://127.0.0.1:8000

## 🎯 Learning Outcomes

Through this project, I gained practical experience in:

- Developing full-stack applications using Laravel.
- Implementing user registration and authentication.
- Understanding multi-vendor marketplace architecture.
- Working with relational databases.
- Applying the MVC software design pattern.
- Developing backend application logic.
- Building dynamic and interactive web applications.

## 🔮 Future Improvements

- Online payment gateway integration.
- Product ratings and customer reviews.
- Order tracking and management.
- Vendor sales analytics dashboard.
- Advanced product search and filtering.
- Customer wishlists.
- Email notifications.
- Improved security and automated testing.

## 👨‍💻 Developer

**Sohan Pokhrel**

GitHub: [@sohanpokhrel](https://github.com/sohanpokhrel)

Project Repository: [Multi-Vendor E-Commerce Platform](https://github.com/sohanpokhrel/ecommerce)

---

⭐ If you find this project interesting, consider giving the repository a star!