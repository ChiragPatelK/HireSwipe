<div align="center">

<!-- Animated Typing Header -->
<a href="https://github.com/ChiragPatelK/HireSwipe">
  <img src="https://readme-typing-svg.demolab.com?font=Fredoka&weight=700&size=34&duration=2800&pause=900&color=EC4899&center=true&vCenter=true&width=720&height=65&lines=HireSwipe+%E2%80%94+Swipe-Style+Job+Matching;Connect+Top+Talent+with+Great+Teams;Built+with+Core+PHP+8+%26+MySQL" alt="HireSwipe Animated Banner" />
</a>

<p><strong>A swipe-style recruitment platform connecting employers and job seekers — featuring a custom Playful Pop-Card UI, single-account role switching, and automated interview scheduling.</strong></p>

<p>
  <img src="https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.1+" />
  <img src="https://img.shields.io/badge/MySQL-MariaDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL / MariaDB" />
  <img src="https://img.shields.io/badge/UI-Playful_Pop--Card-38BDF8?style=for-the-badge" alt="Playful Pop-Card UI" />
  <img src="https://img.shields.io/badge/XAMPP-Ready-FB7A24?style=for-the-badge&logo=xampp&logoColor=white" alt="XAMPP Ready" />
</p>

</div>

---

## UI Showcase

| Sign In (Desktop) | Create Account (Desktop) |
| :---: | :---: |
| ![Sign In](docs/screenshots/1_signin.png) | ![Create Account](docs/screenshots/2_signup.png) |

| Employer Discover | Employer Job Posts |
| :---: | :---: |
| ![Employer Discover](docs/screenshots/3_employer_home.png) | ![Employer Job Posts](docs/screenshots/4_employer_jobs.png) |

| Employer Company Profile | Job Seeker Discover |
| :---: | :---: |
| ![Employer Company Profile](docs/screenshots/5_employer_profile.png) | ![Job Seeker Discover](docs/screenshots/6_seeker_home.png) |

| Job Seeker Apply & Invitations | Admin Dashboard |
| :---: | :---: |
| ![Job Seeker Apply](docs/screenshots/7_seeker_jobs.png) | ![Admin Dashboard](docs/screenshots/8_admin_dashboard.png) |

---

## How HireSwipe Works

```mermaid
flowchart LR
    A[Sign Up / Sign In] --> B{Choose Workspace}
    B -->|Employer| C[Onboarding Wizard + Logo]
    B -->|Job Seeker| D[Onboarding Wizard + CV & Tickets]
    C --> E[Swipe Candidate Cards]
    D --> F[Swipe Job Cards]
    E -->|Mutual Match / Invite Accepted| G[Auto-Scheduled Interview + Jitsi Link]
    F -->|Mutual Match / Invite Accepted| G
    C <-->|Switch Workspace| D
```

---

## Key Features

### Employer Suite
- **Candidate Discovery Deck:** Swipe right (**Accept**) or left (**Reject**) on candidate cards with live queue updates.
- **Job Management:** Post, edit, close/reopen, and soft-delete job listings.
- **Talent Search & Invites:** Filter candidates across *People*, *Job*, *Invited*, and *Applied* tabs and send role-specific invitations.
- **Applicant Tracking & CSV Export:** Update application statuses, securely download PDF resumes, and export applicant data.
- **Interview Scheduling:** Manage *Live*, *Past*, and *Future* interviews with auto-generated Jitsi Meet links.

### Job Seeker Workspace
- **Job Discovery Deck:** Swipe right (**Interested**) or left (**Skip**) on tailored job cards.
- **Apply & Invitations:** Accept or decline employer invitations, track applied roles, and bookmark jobs under **Saved Roles**.
- **Profile & CV:** Responsive onboarding (**complete 2-column form on desktop**, step-by-step wizard on mobile), interactive **Leaflet map pin** with OpenStreetMap Nominatim auto-fill (*City, State* & *Nationality*), **live typeable Nationality dropdown** with 49 nationalities & country/alias lookup (`uk` → `British`, `usa` → `American`), **16 kawaii Pop-Card preset avatars** (`p1.svg`–`p16.svg`) + square avatar cropper, up to 5 **Work Licences / Certificates (Tickets)**, and PDF CV upload.

### Platform & Admin
- **Single-Account Role Switching:** Toggle between Employer and Job Seeker workspaces without logging out.
- **Notifications & Settings:** Role-scoped notification feeds and persistent preference toggles.
- **Subscription Plans:** 14-day free trial with Monthly, Quarterly, and Yearly plan selection.
- **Admin Dashboard:** Live platform metrics and user activation/deactivation controls.

---

## Project Structure

```text
HireSwipe/
├── app/
│   ├── admin/              # Admin dashboard module
│   ├── auth/               # Login, signup, password reset, onboarding, role switch
│   ├── employer/           # Employer deck, jobs, applicants, search, interviews, settings
│   ├── seeker/             # Seeker deck, apply, saved jobs, interviews, CV download
│   └── shared/             # Shared home router & subscription plans
├── assets/
│   ├── css/                # Playful Pop-Card stylesheets (style.css, employer.css, home.css)
│   ├── js/                 # Progressive swipe, wizard, map & settings scripts
│   └── img/                # 16 kawaii Pop-Card avatars (p1–p16), company icons & badges
├── config/                 # PDO MySQL connection & environment configuration
├── database/               # SQL schema & fictional seed dataset (hireswipe.sql)
├── docs/
│   ├── screenshots/        # UI screenshots for documentation
│   ├── DEMO_DATA.txt       # Full list of 20 demo accounts & sample resumes
│   ├── README.txt          # XAMPP setup notes
│   └── TESTING.txt         # Test plan & verification notes
├── includes/               # Bootstrap, validation, CSRF/security, icons, head & sidebar nav
├── uploads/                # Protected logos, profile photos & PDF resumes
├── .htaccess               # Apache URL rewrites to app/ modules
├── index.php               # Root entrypoint
├── router.php              # PHP built-in dev server router
└── README.md
```

---

## Quick Start (XAMPP)

1. Clone or copy this repository into `C:\xampp\htdocs\HireSwipe`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin` and import **`database/hireswipe.sql`** (creates `hireswipe_db` with 20 demo users and 21 jobs).
4. Visit **`http://localhost/HireSwipe/`** (or run `php -S 127.0.0.1:8080 router.php` from the project root).

---

## Demo Logins

All demo accounts share the password: **`Password@123`**

| Role | Email | Details |
| --- | --- | --- |
| **Employer** | `chirag@vertexlabs.in` | Chirag Patel — *VertexLabs Pvt. Ltd.* |
| **Job Seeker** | `chirag.patel@example.com` | Chirag Patel — Full-Stack Developer |
| **Admin** | `admin@hireswipe.local` | Platform Administrator |

- **Local Demo Mobile OTP:** `123456` (loopback only)
- Full list of 20 demo accounts and 5 sample PDF resumes: [`docs/DEMO_DATA.txt`](docs/DEMO_DATA.txt)
