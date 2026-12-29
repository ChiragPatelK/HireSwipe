# HireSwipe

A swipe-style job matching platform connecting employers and job seekers, built with **Core PHP 8+**, **MySQL / MariaDB (PDO)**, and a custom **Playful Pop-Card UI**.

---

## Features

### Employer Suite
- **Candidate Discovery Deck:** Swipe right (Accept) or left (Reject) on candidate cards, with instant queue updates.
- **Job Management:** Create, edit, close/reopen, and soft-delete job listings (`employer-jobs.php`, `employer-create-job.php`).
- **Talent Search & Invitations:** Search candidates by keyword, filter by tabs (*People*, *Job*, *Invited*, *Applied*), and invite candidates to specific roles.
- **Applicant Tracking & CSV Export:** Review applicants, update application statuses, download PDF resumes securely, and export applicant lists.
- **Interview Scheduling:** Schedule interviews with automatic Jitsi Meet video-call links and track *Live*, *Past*, and *Future* rounds.

### Job Seeker Workspace
- **Job Discovery Deck:** Swipe right (Interested) or left (Skip) on curated job cards.
- **Apply & Invitations:** Manage employer invitations (*Accept* / *Decline*), track applied jobs, save roles (`seeker-saved.php`), and browse *More Jobs*.
- **Profile & CV:** Step-by-step onboarding wizard with map pin picker, square avatar cropper, up to 5 work tickets/licences, and PDF CV upload.

### Shared & Admin
- **Single-Account Role Switching:** Switch seamlessly between Employer and Job Seeker workspaces (`switch-role.php`).
- **In-App Notifications & Preferences:** Role-specific notification feeds and persistent toggle settings.
- **Subscription Plans:** 14-day free trial with Monthly, Quarterly, and Yearly plan selection (`plans.php`).
- **Admin Dashboard:** Platform metrics and user activation/deactivation controls (`admin-dashboard.php`).

---

## Tech Stack
- **Backend:** PHP 8.1+ (PDO MySQL, `mbstring`, `fileinfo`)
- **Database:** MySQL / MariaDB (`database/hireswipe.sql`)
- **Frontend:** HTML5, CSS3 (Playful Pop-Card Design System with `Fredoka` & `Nunito`), Vanilla JavaScript
- **Security:** Prepared statements, `password_hash()` / `password_verify()`, CSRF token validation, XSS output escaping, and authenticated resume downloads

---

## Local Setup (XAMPP)

1. Copy the project folder to `C:\xampp\htdocs\HireSwipe`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`, create/import **`database/hireswipe.sql`** (creates `hireswipe_db` with demo data).
4. Open `http://localhost/HireSwipe/` (or run `php -S 127.0.0.1:8080` in the project root).

---

## Demo Logins

All demo accounts use password: **`Password@123`**

| Role | Email | Notes |
| --- | --- | --- |
| **Employer** | `chirag@vertexlabs.in` | Chirag Patel — *VertexLabs Pvt. Ltd.* |
| **Job Seeker** | `chirag.patel@example.com` | Chirag Patel — Full-Stack Developer |
| **Admin** | `admin@hireswipe.local` | Platform Administrator |

- **Demo Mobile OTP:** `123456` (local loopback demo mode only)
- See `DEMO_DATA.txt` for the full list of 20 demo users, 21 jobs, and sample resumes.
