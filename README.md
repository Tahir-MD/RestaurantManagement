# 🍽️ TMD Restaurant Management System

A complete, production-ready web-based restaurant management system built with **PHP**, **MySQL**, **HTML5**, **CSS3**, and **JavaScript**. No frameworks - pure PHP for maximum performance and simplicity.

## 📋 Table of Contents
- [Features](#features)
- [Technology Stack](#technology-stack)
- [System Requirements](#system-requirements)
- [Installation Guide](#installation-guide)
- [Folder Structure](#folder-structure)
- [Default Login Credentials](#default-login-credentials)
- [User Roles](#user-roles)
- [Screenshots](#screenshots)
- [API Endpoints](#api-endpoints)
- [Troubleshooting](#troubleshooting)
- [Support](#support)
- [License](#license)

## ✨ Features

### 👑 Admin Features
- **Dashboard Analytics** - Real-time statistics, revenue charts, order tracking
- **User Management** - Add, edit, delete, activate/deactivate users
- **Role Management** - Admin, Staff, User roles with permissions
- **Menu Management** - Add, edit, delete menu items with categories
- **Order Management** - View all orders, update status, track payments
- **Reports** - Sales reports, popular items, category performance
- **Activity Logs** - Track all user actions

### 👤 User Features
- **User Registration** - Create account with email verification
- **User Login** - Secure authentication with remember me
- **Password Reset** - Forgot password with email reset link
- **Menu Browsing** - View all menu items with categories
- **Shopping Cart** - Add/remove items, update quantities
- **Online Ordering** - Place orders for dine-in, takeaway, or delivery
- **Order History** - View past orders with status tracking
- **Order Tracking** - Real-time order status (pending → confirmed → preparing → ready → completed)

### 🔐 Security Features
- Password hashing (BCrypt)
- SQL injection prevention (Prepared statements)
- XSS protection
- CSRF protection
- Session management
- Activity logging

### 🎨 UI/UX Features
- Responsive design (Mobile, Tablet, Desktop)
- Glassmorphism effects
- Smooth animations
- Modern gradient backgrounds
- Font Awesome icons
- Interactive charts (Chart.js)

## 🛠️ Technology Stack

| Technology | Version | Purpose |
|------------|---------|---------|
| PHP | 7.4+ | Backend logic |
| MySQL | 5.7+ | Database |
| HTML5 | - | Structure |
| CSS3 | - | Styling |
| JavaScript | ES6 | Frontend interactivity |
| Bootstrap | 5.1.3 | UI components |
| jQuery | 3.6.0 | AJAX requests |
| Chart.js | 3.9+ | Data visualization |
| Font Awesome | 6.0 | Icons |

## 💻 System Requirements

### Minimum Requirements
- **Web Server**: Apache 2.4+ (XAMPP/WAMP/LAMP)
- **PHP**: Version 7.4 or higher
- **MySQL**: Version 5.7 or higher
- **Browser**: Chrome, Firefox, Safari, Edge (latest versions)
- **RAM**: 512MB minimum
- **Storage**: 100MB free space

### Recommended Requirements
- **Web Server**: Apache 2.4+ with mod_rewrite
- **PHP**: Version 8.0 or higher
- **MySQL**: Version 8.0 or higher
- **RAM**: 1GB or more
- **Storage**: 500MB free space

## 📥 Installation Guide

### Step 1: Install XAMPP/WAMP
Download and install XAMPP from [https://www.apachefriends.org/](https://www.apachefriends.org/)

### Step 2: Clone or Download Project
```bash
# Clone repository
git clone https://github.com/yourusername/tmd-restaurant.git

# Or download ZIP and extract
# Move to htdocs folder
C:\xampp\htdocs\tmd-restaurant\