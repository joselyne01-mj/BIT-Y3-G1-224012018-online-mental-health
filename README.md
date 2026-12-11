# MindCare — Online Mental Health Support Platform

> **Academic Project Submission — Web Technology (Day 1 – Day 10)**  
> **Student Name:** MUTUYINEZA JOSELYNE  
> **Student Reg Number:** 224012018  
> **GitHub Repository:** `BIT-Y3-G1-224012018-OnlineMentalHealth`  
> **Collaborator Added:** `bemmy2005`  

---

## 1. Project Overview

**MindCare** is a secure, responsive online mental health support web application built with **Vanilla PHP 8 (MVC architecture)**, **MySQL (3NF schema with foreign keys)**, **vanilla JavaScript (DOM, Events, Fetch API)**, and **custom CSS3**.

The application allows users and clients to book therapy sessions with licensed counsellors across various therapeutic modes (Online Video, In-Person, Phone Call, Live Chat) while empowering mental health professionals to securely record, update, and track clinical session notes.

---

## 2. Relational Database Design (3NF)

The database `online_mental_health_db` is normalized in **Third Normal Form (3NF)**:
1. **1NF:** All column values are atomic; primary keys uniquely identify every row.
2. **2NF:** All non-key attributes are fully functionally dependent on the complete primary key.
3. **3NF:** No transitive functional dependencies exist (e.g., counsellor details reside exclusively in `counsellors`, client details in `clients`, authentication credentials in `users`, and appointments in `sessions`).

### Entity Specifications

1. **`users`**
   - `user_id` (INT, AUTO_INCREMENT, PRIMARY KEY)
   - `username` (VARCHAR(50), NOT NULL, UNIQUE)
   - `email` (VARCHAR(100), NOT NULL, UNIQUE)
   - `password_hash` (VARCHAR(255), NOT NULL)
   - `role` (ENUM('admin', 'counsellor', 'client'), NOT NULL, DEFAULT 'client')
   - `created_at` (TIMESTAMP, DEFAULT CURRENT_TIMESTAMP)

2. **`counsellors`**
   - `counsellor_id` (INT, AUTO_INCREMENT, PRIMARY KEY)
   - `full_name` (VARCHAR(100), NOT NULL)
   - `specialization` (VARCHAR(100), NOT NULL)
   - `email` (VARCHAR(100), NOT NULL, UNIQUE)
   - `created_at` (TIMESTAMP, DEFAULT CURRENT_TIMESTAMP)

3. **`clients`**
   - `client_id` (INT, AUTO_INCREMENT, PRIMARY KEY)
   - `full_name` (VARCHAR(100), NOT NULL)
   - `phone` (VARCHAR(20), NOT NULL)
   - `email` (VARCHAR(100), NOT NULL, UNIQUE)
   - `created_at` (TIMESTAMP, DEFAULT CURRENT_TIMESTAMP)

4. **`sessions`**
   - `session_id` (INT, AUTO_INCREMENT, PRIMARY KEY)
   - `counsellor_id` (INT, NOT NULL, FOREIGN KEY -> `counsellors.counsellor_id` ON DELETE RESTRICT ON UPDATE CASCADE)
   - `client_id` (INT, NOT NULL, FOREIGN KEY -> `clients.client_id` ON DELETE RESTRICT ON UPDATE CASCADE)
   - `session_date` (DATETIME, NOT NULL)
   - `mode` (ENUM('Online Video', 'In-Person', 'Phone Call', 'Live Chat'), NOT NULL, DEFAULT 'Online Video')
   - `status` (ENUM('Scheduled', 'Completed', 'Cancelled'), NOT NULL, DEFAULT 'Scheduled')
   - `notes` (TEXT, NULL) — Counsellor clinical observations and assessment
   - `created_at` (TIMESTAMP, DEFAULT CURRENT_TIMESTAMP)
   - `updated_at` (DATETIME, NULL, ON UPDATE CURRENT_TIMESTAMP)

---

## 3. Directory Structure

The project strictly follows the clean MVC structure established in `mini-spms-secured`:

```
c:\xampp\htdocs\online-mental-health\
├── database\
│   ├── schema.sql         # 3NF DDL definitions with PK, FK, and indexes
│   ├── seed.sql           # Realistic seed data (passwords hashed via bcrypt)
│   └── setup.sql          # Combined schema + seed for 1-click import
├── public\
│   ├── .htaccess          # URL rewriting to front controller
│   ├── index.php          # Front Controller & HTTP router
│   └── assets\
│       ├── style.css      # Custom soothing light-colored wellness theme
│       └── app.js         # Fetch API live search, modals, validations
├── src\
│   ├── Config\
│   │   └── Database.php   # PDO Singleton connection & error reporting
│   ├── Controllers\
│   │   ├── HomeController.php       # Landing page (features, top counsellors)
│   │   ├── AuthController.php       # Login, Register, Logout
│   │   ├── SessionController.php    # Therapy Sessions CRUD & Notes
│   │   ├── CounsellorController.php # Counsellors Directory CRUD
│   │   ├── ClientController.php     # Clients Directory CRUD
│   │   ├── UserController.php       # User Accounts & RBAC CRUD
│   │   └── ApiController.php        # Async JSON endpoints (Live search & notes)
│   ├── Models\
│   │   ├── User.php
│   │   ├── Counsellor.php
│   │   ├── Client.php
│   │   └── TherapySession.php
│   ├── Services\
│   │   ├── AuthValidator.php
│   │   ├── SessionValidator.php
│   │   ├── CounsellorValidator.php
│   │   ├── ClientValidator.php
│   │   └── UserValidator.php
│   ├── Support\
│   │   ├── autoload.php   # PSR-4 autoloader for App\ namespace
│   │   ├── Auth.php       # Authentication & role verification guards
│   │   ├── Csrf.php       # Cryptographic CSRF token generation & validation
│   │   ├── Flash.php      # Session flash messages, errors, and old inputs
│   │   └── View.php       # Template renderer, XSS escaper (View::e), JSON responder
│   └── Views\
│       ├── layouts\
│       │   ├── header.php
│       │   └── footer.php
│       ├── home\
│       │   └── index.php  # Public landing page with MindCare theme
│       ├── sessions\
│       │   └── index.php  # Sessions CRUD table, filter, and booking form
│       ├── counsellors\
│       │   └── index.php  # Counsellors CRUD directory
│       ├── clients\
│       │   └── index.php  # Clients CRUD directory
│       ├── users\
│       │   └── index.php  # User management and RBAC tiers
│       └── auth\
│           ├── login.php
│           └── register.php
├── README.md              # Documentation & setup guide
└── TEST_PLAN.md           # 14 Comprehensive Happy & Failure Path Test Cases
```

---

## 4. Setup & Installation Instructions

### Prerequisites
- **XAMPP** for Windows (with Apache and MySQL / MariaDB)
- **PHP 8.1+** with `pdo_mysql` enabled

### Step-by-Step Setup
1. **Clone or Place Repository in XAMPP:**
   Ensure the project folder is placed at:
   ```
   C:\xampp\htdocs\online-mental-health
   ```
2. **Start Apache & MySQL:**
   Open the **XAMPP Control Panel** and click **Start** on both **Apache** and **MySQL**.
3. **Import Database:**
   - Open your browser and navigate to `http://localhost/phpmyadmin/`.
   - Click on the **Import** tab.
   - Choose the file: `database/setup.sql` located inside `C:\xampp\htdocs\online-mental-health\database\setup.sql`.
   - Click **Import** (or **Go**).
   *(Alternatively, run in terminal: `C:\xampp\mysql\bin\mysql.exe -u root < C:\xampp\htdocs\online-mental-health\database\setup.sql`)*
4. **Access the Application:**
   Open your browser and navigate to:
   ```
   http://localhost/online-mental-health/public/
   ```

---

## 5. Pre-Seeded Test Credentials

| Role | Username | Email | Password | Access Privileges |
|---|---|---|---|---|
| **Administrator** | `admin` | `admin@mindcare.rw` | `Admin@123` | Full access (Users, Counsellors, Clients, Sessions, Notes) |
| **Counsellor** | `aline` | `aline.uwimana@mindcare.rw` | `Aline@123` | Clinical access (Sessions, Notes, Counsellors, Clients) |
| **Client** | `mutuyineza` | `joselyne@gmail.com` | `Client@123` | Patient booking access (Sessions, Counsellor Directory) |

---

## 6. HTTP Application Routes

| Method | Path | Controller & Action | Access Tier | Description |
|---|---|---|---|---|
| `GET` | `/` | `HomeController@index` | Public | Homepage showcasing MindCare, features, top counsellors |
| `GET` | `/login` | `AuthController@loginForm` | Public | Login form with credentials helper |
| `POST` | `/login` | `AuthController@login` | Public | Authenticates credentials with `password_verify()` |
| `GET` | `/register` | `AuthController@registerForm` | Public | User registration form with instant validation |
| `POST` | `/register` | `AuthController@register` | Public | Creates user account with `password_hash()` |
| `GET` | `/logout` | `AuthController@logout` | Authenticated | Safely terminates session and regenerates cookies |
| `GET` | `/sessions` | `SessionController@index` | Authenticated | Therapy sessions dashboard with status filter & stats |
| `POST` | `/sessions/save` | `SessionController@save` | Authenticated | Creates or updates therapy session booking |
| `POST` | `/sessions/delete`| `SessionController@delete`| Authenticated | Deletes a therapy session record |
| `POST` | `/sessions/notes` | `SessionController@updateNotes` | Authenticated | Updates counsellor clinical observations |
| `GET` | `/counsellors` | `CounsellorController@index` | Authenticated | Counsellors directory with stats and CRUD form |
| `POST` | `/counsellors/save`| `CounsellorController@save` | Authenticated | Adds or edits a counsellor record |
| `POST` | `/counsellors/delete`| `CounsellorController@delete`| Authenticated | Deletes counsellor (protected by FK constraint) |
| `GET` | `/clients` | `ClientController@index` | Authenticated | Clients directory with stats and CRUD form |
| `POST` | `/clients/save` | `ClientController@save` | Authenticated | Adds or edits a client record |
| `POST` | `/clients/delete` | `ClientController@delete` | Authenticated | Deletes a client profile |
| `GET` | `/users` | `UserController@index` | Admin Only | User management, role assignment, and credentials |
| `POST` | `/users/save` | `UserController@save` | Admin Only | Creates or updates user account and role tier |
| `POST` | `/users/delete` | `UserController@delete` | Admin Only | Deletes user (prevents deleting active admin) |
| `GET` | `/api/search/sessions` | `ApiController@searchSessions` | Public/Auth | Async JSON API for live search of sessions |
| `GET` | `/api/search/counsellors` | `ApiController@searchCounsellors` | Public/Auth | Async JSON API for live search of counsellors |
| `GET` | `/api/search/clients` | `ApiController@searchClients` | Public/Auth | Async JSON API for live search of clients |
| `GET` | `/api/session-notes` | `ApiController@getSessionNotes` | Public/Auth | Async JSON API fetching session notes for modal |
| `POST` | `/api/quick-book` | `ApiController@quickBook` | Public/Auth | Async JSON API for booking from homepage |

---

## 7. Security Implementations

1. **Cross-Site Scripting (XSS) Prevention:**
   All user-supplied and dynamic outputs are escaped using `App\Support\View::e($var)` which applies `htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8')`.
2. **Cross-Site Request Forgery (CSRF) Tokens:**
   Every POST form includes a cryptographically secure token generated with `bin2hex(random_bytes(32))`. Verified using timing-safe `hash_equals()`. Token is also exposed via `<meta name="csrf-token">` for async AJAX requests.
3. **SQL Injection Defense:**
   100% of database queries execute through PDO prepared statements with parameter binding. No raw SQL concatenation.
4. **Password Security:**
   Passwords are never stored in plain text. Stored using `password_hash($password, PASSWORD_DEFAULT)` and authenticated via `password_verify()`.
5. **Session Fixation & Cookie Protection:**
   Calls `session_regenerate_id(true)` upon successful login. Logout destroys session storage and purges the session cookie.
6. **Role-Based Access Control (RBAC):**
   Sensitive routes (e.g., `/users`) enforce `Auth::requireRole('admin')`, redirecting unauthorized users with flash notices.

---

## 8. Asynchronous Fetch / JSON API Feature

The application implements modern asynchronous Fetch API endpoints:
- **Live Search (`/api/search/sessions`, `/api/search/counsellors`, `/api/search/clients`):**
  As the user types in the search bar, JavaScript debounces input and issues an asynchronous `fetch()` request receiving a JSON response payload:
  ```json
  {
    "query": "aline",
    "count": 2,
    "results": [ ... ]
  }
  ```
- **Clinical Notes Modal (`/api/session-notes?id=1`):**
  Clicking "View / Edit Note" opens an interactive modal, fetches the counsellor's notes asynchronously, and allows the counsellor to edit clinical notes without disrupting the table view.

---

## 9. Alignment with Marking Rubric

| Marking Criterion | Weight | Implementation Evidence |
|---|:---:|---|
| **Database Design** | **20%** | 4 normalized 3NF entities (`users`, `counsellors`, `clients`, `sessions`) with PKs, FK constraints (`ON DELETE RESTRICT`), indexes, and UTF-8 mb4 encoding. |
| **PHP Server-Side Logic** | **20%** | Pure OOP MVC architecture, PDO prepared statements, custom autoloader, services, validators, and controllers. |
| **Front-End & Responsiveness** | **15%** | Responsive design, CSS variables, mobile menu toggle, accessible forms, light wellness theme inspired by MindCare. |
| **Async Feature (Fetch / JSON API)** | **10%** | Async live search and asynchronous session clinical notes modal powered by Fetch API endpoints in `ApiController`. |
| **Security** | **10%** | `htmlspecialchars()` for XSS, CSRF tokens on all POST requests, bcrypt hashing, session fixation prevention, and RBAC guards. |
| **Working CRUD (All 4 Entities)** | **15%** | Full Create, Read, Update, and Delete implemented on all 4 entities (`sessions`, `counsellors`, `clients`, `users`). |
| **Documentation & Test Plan** | **10%** | Comprehensive `README.md`, `setup.sql`, `schema.sql`, `seed.sql`, and `TEST_PLAN.md` with 14 test cases. |
