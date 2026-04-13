# FUTURE_FS_02 — Mini CRM System
**Future Interns | Full Stack Web Development Internship**
**Intern:** Gadisa Gutema | **CIN:** FIT/MAR26/FS13520

---

## Project Overview
A full-featured **Client Lead Management System (Mini CRM)** built with PHP and MySQL. Allows admins to track, manage, and update client leads with status tracking, notes, and follow-up scheduling.

## Features
- 🔐 Secure admin login (session-based authentication)
- 📊 Dashboard with live stats (total, new, contacted, converted, lost)
- 👥 Full lead listing with search and status filter
- ➕ Add new leads with all details
- ✏️ Edit existing leads
- 👁 View detailed lead profile
- 🔄 Quick status update (New → Contacted → Converted / Lost)
- 📝 Notes and follow-up date per lead
- 📅 Upcoming follow-ups widget (next 7 days)
- 🗑 Delete leads with confirmation
- 📱 Responsive design

## Tech Stack
| Layer    | Technology          |
|----------|---------------------|
| Frontend | HTML5, CSS3, JavaScript |
| Backend  | PHP 8+              |
| Database | MySQL               |
| Server   | Apache (XAMPP/WAMP) |

## Setup Instructions

### 1. Clone the repo
```bash
git clone https://github.com/YOUR_USERNAME/FUTURE_FS_02.git
```

### 2. Move to your server root
```
htdocs/FUTURE_FS_02/   (XAMPP)
www/FUTURE_FS_02/      (WAMP)
```

### 3. Import the database
- Open **phpMyAdmin**
- Create a new database named `crm_db`
- Import `database.sql`

### 4. Configure DB connection
Open `includes/config.php` and update:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');     // your MySQL username
define('DB_PASS', '');         // your MySQL password
define('DB_NAME', 'crm_db');
```

### 5. Open in browser
```
http://localhost/FUTURE_FS_02/
```

## Login Credentials
| Field    | Value     |
|----------|-----------|
| Username | admin     |
| Password | admin123  |

## Folder Structure
```
FUTURE_FS_02/
├── index.php              # Dashboard
├── login.php              # Login page
├── logout.php             # Logout handler
├── database.sql           # Database setup
├── css/
│   └── style.css          # Main stylesheet
├── includes/
│   ├── config.php         # DB config + helpers
│   └── layout.php         # Shared sidebar layout
└── pages/
    ├── leads.php          # All leads list
    ├── add_lead.php       # Add new lead
    ├── edit_lead.php      # Edit lead
    ├── view_lead.php      # View lead detail
    ├── update_status.php  # Status update handler
    └── delete_lead.php    # Delete handler
```

## LinkedIn Post
After deploying, post on LinkedIn and tag **@Future Interns** with `#futureinterns`

---
Built with passion 🇪🇹 by **Gadisa Gutema**
