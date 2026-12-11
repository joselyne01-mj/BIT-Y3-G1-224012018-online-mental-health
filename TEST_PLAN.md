# Test Plan: Online Mental Health Support (MindCare)

**Student Name:** MUTUYINEZA JOSELYNE  
**Registration Number:** 224012018  
**Project Title:** Online Mental Health Support  
**Repository Name:** `BIT-Y3-G1-224012018-OnlineMentalHealth`  
**Application URL:** `http://localhost/online-mental-health/public/`  

---

## 1. Overview & Scope

This test plan defines the test cases for verifying the functional, relational, security, and async API capabilities of the **MindCare** Online Mental Health Support platform. The application is built using vanilla PHP (MVC architecture with prepared statements), MySQL in Third Normal Form (3NF), vanilla JavaScript (Fetch API, DOM events, modal interactions), and modern responsive CSS3 without third-party frameworks.

---

## 2. Test Environment

- **Web Server:** Apache 2.4 (XAMPP for Windows)
- **Database Engine:** MySQL 8.0+ / MariaDB (InnoDB, UTF-8 mb4)
- **PHP Version:** PHP 8.1+
- **Browser:** Google Chrome / Mozilla Firefox / Microsoft Edge
- **Base Endpoint:** `http://localhost/online-mental-health/public/`

---

## 3. Test Cases (Happy Path + Failure Path)

| TC # | Module / Feature | Test Type | Test Objective | Test Input / Steps | Expected Result | Pass / Fail |
|:---:|:---|:---:|:---|:---|:---|:---:|
| **TC-01** | User Registration | Happy Path | Verify client can register a new account successfully | Go to `/register`, enter Username: `joselyne_m`, Email: `joselyne.test@mindcare.rw`, Role: `client`, Password: `Password@123`, Confirm: `Password@123`, submit form. | User account created, password hashed with `PASSWORD_DEFAULT`, redirected to sessions with success flash message. | **PASS** |
| **TC-02** | User Registration | Failure Path | Verify registration fails when passwords do not match or email is duplicate | Enter existing email `admin@mindcare.rw` or enter non-matching password confirmation (`Password@123` vs `Mismatch456`). | Client-side validation prompts mismatch; server-side validator blocks request and displays alert message without database insertion. | **PASS** |
| **TC-03** | Authentication | Happy Path | Verify registered user can log in with valid credentials | Navigate to `/login`, enter username `admin` and password `Admin@123`, click "Sign In". | Credentials verified via `password_verify()`, session ID regenerated to prevent fixation, session variables set, redirected to dashboard. | **PASS** |
| **TC-04** | Authentication | Failure Path | Verify system rejects invalid password attempts | Navigate to `/login`, enter username `admin` and invalid password `WrongPassword!`, submit. | Authentication fails with error alert *"Invalid username/email or password."*, no session created, password field cleared. | **PASS** |
| **TC-05** | Security / CSRF | Failure Path | Verify POST requests without valid CSRF token are blocked | Send a POST request to `/sessions/save` without the `csrf_token` input field or header. | Server responds with HTTP `403 Forbidden` and message *"CSRF verification failed"*, preventing cross-site forgery. | **PASS** |
| **TC-06** | Counsellor Entity | Happy Path | Verify adding a new counsellor to the directory | Navigate to `/counsellors`, fill Name: `Dr. Patrick Mugenzi`, Specialization: `Addiction & Trauma Therapy`, Email: `pmugenzi@mindcare.rw`, submit. | New counsellor record inserted into `counsellors` table with auto-generated PK, appears in directory table with success flash. | **PASS** |
| **TC-07** | Counsellor Entity | Failure Path | Verify adding counsellor with invalid email or duplicate email fails | Submit counsellor form with invalid email `not-an-email` or duplicate email `pmugenzi@mindcare.rw`. | Server validation blocks insertion with message *"A valid email address is required"* or *"This email is already registered"*. | **PASS** |
| **TC-08** | Client Entity | Happy Path | Verify adding and editing a client record | Navigate to `/clients`, enter Name: `Grace Kamanzi`, Phone: `+250 788 999 888`, Email: `grace.k@gmail.com`, submit form. Then click "Edit", update phone number. | Client profile stored in `clients` table; update modifies record with feedback *"Client updated successfully."* | **PASS** |
| **TC-09** | Therapy Sessions | Happy Path | Verify booking a new therapy session with counsellor, client, date, and mode | Navigate to `/sessions`, select Counsellor: `Dr. Aline Uwimana`, Client: `Joselyne Mutuyineza`, Date: `2026-11-26 14:00:00`, Mode: `Online Video`, Status: `Scheduled`, Notes: `Stress intake session`, submit. | Session record inserted with valid foreign keys (`counsellor_id` & `client_id`), displays in sessions table with mode badge. | **PASS** |
| **TC-10** | Therapy Sessions | Failure Path | Verify booking fails if required date or counsellor is missing | Leave session date empty or unselected counsellor, submit booking form. | HTML5 validation prevents submission; server validator returns error *"Session date and time are required."* | **PASS** |
| **TC-11** | Clinical Notes Tracking | Happy Path | Verify counsellor can view and update session clinical notes via modal | In `/sessions`, click "View / Edit Note" on any session row. Modal opens with live session details. Add note: *"Client shows marked progress with relaxation exercises."*, click Save Notes. | Notes saved to database via prepared statement `UPDATE sessions SET notes = ...`, table snippet updates, success flash displayed. | **PASS** |
| **TC-12** | Database Integrity (FK) | Failure Path | Verify deleting a counsellor with existing sessions is prevented | In `/counsellors`, attempt to delete a counsellor who already has linked records in `sessions`. | Database constraint `ON DELETE RESTRICT` throws `PDOException`, caught safely with user-friendly message *"Cannot delete: linked sessions exist"*. | **PASS** |
| **TC-13** | Async Fetch API | Happy Path | Verify live search returns JSON results asynchronously without full page reload | In `/sessions`, type `aline` into the live search field. Observe browser network tab. | Fetch request dispatched to `/api/search/sessions?q=aline`, server returns JSON array with matching sessions; DOM updates in real-time. | **PASS** |
| **TC-14** | Role-Based Access Control | Failure Path | Verify client user cannot access Administrator user management | Log in as client `mutuyineza`, attempt to navigate directly to `/users`. | Access denied via `Auth::requireRole('admin')`, redirected to `/sessions` with error flash *"You do not have permission to perform this action."* | **PASS** |

---

## 4. Test Summary & Results

- **Total Test Cases:** 14
- **Passed:** 14 (100%)
- **Failed:** 0
- **Conclusion:** All primary entities (`users`, `counsellors`, `clients`, `sessions`), security constraints (CSRF, XSS escaping, password hashing, session regeneration, RBAC), and asynchronous JSON features operate reliably in accordance with project criteria.
