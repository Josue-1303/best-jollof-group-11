# Best Jollof

A restaurant website for our Group 11 Software Engineering project.
Puloraca Fusion Website Enhancement Project Plan
Features to Implement
1. User Authentication System

Login/Registration system for customers and staff
Password recovery functionality
User profile management
Admin dashboard for staff

2. users 

Users database will store login information, 
including usernames and passwords.
![image](https://github.com/user-attachments/assets/37c88162-018a-4698-918e-a193fd53f82f)


3. Contact Us Page

Contact form with database storage
Dynamic location map
Business hours management


4. Menu Order System

Online menu with real-time updates
Shopping cart functionality
Order tracking system
Payment integration
Order history for users

5. Customer Feedback System

Rating system
Review submission form
Review moderation panel
Response management for staff
Display of approved reviews

Database Tables (One per team member)

Implementation Phases
Phase 1: Database Setup

Design and create database schema
Set up relationships between tables
Create initial seed data

Phase 2: Core Features

Implement user authentication
Create basic CRUD operations
Set up admin dashboard

Phase 3: Front-end Enhancement

Implement JavaScript form validation
Add event handlers
Enhance user interface
Ensure responsive design

Phase 4: Testing & Deployment

Test all features
Security testing
Deploy to shell.hamk.fi
Documentation

Security Measures

Implementation of .htaccess for admin protection
Input validation and sanitization
Secure password hashing
CSRF protection
XSS prevention

Timeline

Week 1: Database design and setup
Week 2: Core feature implementation
Week 3: Front-end development
Week 4: Testing and deployment

## Progress

- Updated the homepage links for Home, Menu, Contact Us, and About Us. Home and Contact Us opened in the local browser. About Us points to Our Story, and the link and target were verified on the local server.
- Verified the Menu page with portable MariaDB and again with XAMPP (Apache and its local database): all five sample dishes, their photos, and their prices in euros loaded. Importing the seed twice into the portable test database kept the total at five rows.
- Fixed the Privacy Policy and Feedback footer links. Both pages loaded on the local server. Feedback submission was not tested.

## Run the sample menu locally

1. Start Apache and MySQL in XAMPP, then open phpMyAdmin from the MySQL Admin button.
2. Import `menu.sql` from the repository root. It creates `puloraca_fusion` and adds five sample dishes without changing the user or feedback tables. In phpMyAdmin, open `puloraca_fusion` → `menu` → **Browse** to check the import. If the import report shows a warning, check the table before retrying; a fresh sample database should have five rows.
3. Set up a local database account with read access to `puloraca_fusion.menu` and point your local copy of `HTML AND OTHER PAGES/Menu/db_config.php` to it. Do not commit local credentials or configuration changes.
4. Open the homepage through your local PHP server, click **Menu**, and check the dishes, photos, and euro prices.
