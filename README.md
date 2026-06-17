# FitPeak

A fitness-focused website built with HTML, CSS, JavaScript, and PHP. It features a multi-page layout, a Bootstrap-powered UI, and a MySQL-backed product store manager.

## Pages

| Page | File | Description |
|------|------|-------------|
| Home | `index.html` | Hero, carousel, programs overview, intro video |
| Plans | `programs.html` | Workout program listings |
| Store | `products.php` | CRUD product manager (requires PHP + MySQL) |
| Contact | `contact.html` | Contact form with validation |
| About | `about.html` | Team and mission |
| Sign Up / Login | `signup.html` | Client-side validated auth forms |

## Tech Stack

- HTML5, CSS3, JavaScript (vanilla)
- Bootstrap 5 (bundled locally)
- PHP 8 with PDO
- MySQL (via XAMPP)

## Local Setup

### Static pages (no backend needed)
Open `index.html` directly in a browser — all pages except the Store work without a server.

### Store page (PHP + MySQL)
1. Install [XAMPP](https://www.apachefriends.org/) and start Apache + MySQL.
2. Copy the project folder into `htdocs/fitpeak/`.
3. Copy `db_connect.example.php` → `db_connect.php` and update credentials if needed.
4. Import `fitpeak.sql` into phpMyAdmin (creates the `fitpeak` database with sample data).
5. Open `http://localhost/fitpeak/products.php`.

## Features

- Responsive layout with hamburger nav on mobile
- Bootstrap carousel and embedded video on the home page
- Fully accessible: skip-link, ARIA labels, keyboard navigation
- Text-to-speech and high-contrast accessibility toggles (About page)
- BMI calculator (Programs page)
- Contact form with character counter and privacy checkbox
- Product store: SELECT with JOIN, sort A→Z / Z→A, ADD, MODIFY, DELETE with confirmation
- Client-side and server-side form validation

## Project Structure

```
fitpeak/
├── index.html
├── about.html
├── contact.html
├── programs.html
├── signup.html
├── products.php          # Store manager (PHP)
├── db_connect.example.php
├── fitpeak.sql           # Database schema + sample data
├── main.js
├── styles.css
├── css/
│   ├── global.css
│   ├── index.css
│   ├── about.css
│   ├── contact.css
│   ├── plans.css
│   ├── products.css
│   ├── signup.css
│   ├── responsive.css
│   └── bootstrap.min.css
├── js/
│   └── bootstrap.bundle.min.js
├── images/
└── videos/
```

## Acknowledgement

We acknowledge the Kaurna people of the Adelaide Plains as the Traditional Custodians of the lands on which this project was developed, and pay our respects to Elders past, present, and emerging.
