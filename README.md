<div align="center">

<!-- Animated Wave Hero Header -->
<img src="https://capsule-render.vercel.app/api?type=waving&color=0:38BDF8,50:EC4899,100:FDE047&height=210&section=header&text=HireSwipe&fontSize=72&fontColor=1E293B&fontAlignY=38&desc=Swipe-Style%20Job%20Matching%20Platform%20%E2%80%A2%20Playful%20Pop-Card%20UI&descAlignY=62&descSize=18&animation=twinkling" width="100%" alt="HireSwipe Animated Header" />

<!-- Animated Typing Tagline -->
<a href="https://github.com/ChiragPatelK/HireSwipe">
  <img src="https://readme-typing-svg.demolab.com?font=Fredoka&weight=700&size=26&duration=2600&pause=800&color=EC4899&center=true&vCenter=true&width=760&height=55&lines=Swipe+Right+to+Hire+%E2%80%A2+Swipe+Right+to+Get+Hired;16+Kawaii+Pop-Card+Avatars+%26+Live+Map+Auto-Fill;Built+with+Core+PHP+8+%2B+MySQL+%2B+Vanilla+JS" alt="HireSwipe Animated Typing Banner" />
</a>

<br />

<!-- Tech Stack Badges -->
<p>
  <img src="https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.1+" />
  <img src="https://img.shields.io/badge/MySQL-MariaDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL / MariaDB" />
  <img src="https://img.shields.io/badge/UI-Playful_Pop--Card-38BDF8?style=for-the-badge" alt="Playful Pop-Card UI" />
  <img src="https://img.shields.io/badge/XAMPP-Ready-FB7A24?style=for-the-badge&logo=xampp&logoColor=white" alt="XAMPP Ready" />
  <img src="https://img.shields.io/badge/Leaflet-OpenStreetMap-199900?style=for-the-badge&logo=leaflet&logoColor=white" alt="Leaflet Map" />
</p>

<img src="https://user-images.githubusercontent.com/74038190/212284100-561aa473-3905-4a80-b561-0d28506553ee.gif" width="75%" alt="Animated Rainbow Divider" />

</div>

---

## Kawaii Pop-Card Preset Avatars

<div align="center">
  <img src="assets/img/p1.svg" width="72" alt="Shiba" />
  <img src="assets/img/p2.svg" width="72" alt="Kitty" />
  <img src="assets/img/p3.svg" width="72" alt="Panda" />
  <img src="assets/img/p4.svg" width="72" alt="Frog" />
  <img src="assets/img/p5.svg" width="72" alt="Bunny" />
  <img src="assets/img/p6.svg" width="72" alt="Bear" />
  <img src="assets/img/p7.svg" width="72" alt="Fox" />
  <img src="assets/img/p8.svg" width="72" alt="Koala" />
  <br />
  <sub><em>16 custom SVG kawaii Pop-Card avatars (<code>p1.svg</code>–<code>p16.svg</code>) selectable during onboarding &amp; profile editing</em></sub>
</div>

---

## UI Showcase (`1440×900` Desktop)

| Sign In (2-Column Desktop) | Create Account (2-Column Desktop) |
| :---: | :---: |
| ![Sign In](docs/screenshots/1_signin.png) | ![Create Account](docs/screenshots/2_signup.png) |

| Employer Discover (Swipe Deck) | Employer Job Posts |
| :---: | :---: |
| ![Employer Discover](docs/screenshots/3_employer_home.png) | ![Employer Job Posts](docs/screenshots/4_employer_jobs.png) |

| Employer Company Profile | Job Seeker Discover (Swipe Deck) |
| :---: | :---: |
| ![Employer Company Profile](docs/screenshots/5_employer_profile.png) | ![Job Seeker Discover](docs/screenshots/6_seeker_home.png) |

| Job Seeker Apply & Invitations | Admin Dashboard |
| :---: | :---: |
| ![Job Seeker Apply](docs/screenshots/7_seeker_jobs.png) | ![Admin Dashboard](docs/screenshots/8_admin_dashboard.png) |

---

## How HireSwipe Works

```mermaid
flowchart LR
    A["Sign Up / Sign In"] --> B{"Choose Workspace"}
    B -->|Employer| C["Desktop Full Form / Mobile Wizard + Logo"]
    B -->|Job Seeker| D["Desktop Full Form / Mobile Wizard + CV, Map & Avatars"]
    C --> E["Swipe Candidate Cards"]
    D --> F["Swipe Job Cards"]
    E -->|"Mutual Match or Invite Accepted"| G["Auto-Scheduled Interview + Jitsi Link"]
    F -->|"Mutual Match or Invite Accepted"| G
    C <-->|"One-Click Switch Workspace"| D
```

---

## Key Features

<table>
<tr>
<td width="50%" valign="top">

### Employer Suite
- **Candidate Discovery Deck:** Swipe right (**Accept**) or left (**Reject**) with live queue updates.
- **Job Management:** Post, edit, close/reopen, and soft-delete job listings.
- **Talent Search & Invites:** Filter candidates across *People*, *Job*, *Invited*, and *Applied* tabs.
- **Applicant Tracking & CSV Export:** Update application statuses and securely download PDF resumes.
- **Interview Scheduling:** Track *Live*, *Past*, and *Future* interviews with auto-generated Jitsi Meet links.

</td>
<td width="50%" valign="top">

### Job Seeker Workspace
- **Job Discovery Deck:** Swipe right (**Interested**) or left (**Skip**) on tailored job cards.
- **Apply & Invitations:** Accept/decline employer invitations, track applications, and bookmark **Saved Roles**.
- **Responsive Onboarding:** Complete 2-column form on desktop (`>= 768px`), step-by-step wizard on mobile (`< 768px`).
- **Smart Map & Nationality:** Leaflet pin auto-fills *City, State* & *Nationality* via OpenStreetMap Nominatim + 49-nationality lookup (`uk` → `British`).
- **16 Kawaii Avatars & CV:** Pick from 16 SVG avatars or crop your photo + upload PDF CV & up to 5 **Work Licences / Certificates**.

</td>
</tr>
</table>

### Platform & Admin
- **Single-Account Role Switching:** Toggle between Employer and Job Seeker workspaces via CSRF-protected POST without logging out.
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
│   ├── screenshots/        # 1440x900 desktop UI screenshots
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

<details open>
<summary><strong>Run Locally in 4 Steps</strong></summary>

1. Copy or clone this repository into `C:\xampp\htdocs\HireSwipe`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin` and import **`database/hireswipe.sql`** (creates `hireswipe_db` with 20 demo users and 21 jobs).
4. Visit **`http://localhost/HireSwipe/`** (or run `php -S 127.0.0.1:8080 router.php` from the project root).

</details>

---

## Demo Logins

All demo accounts share the password: **`Password@123`**

| Role | Email | Details |
| :--- | :--- | :--- |
| **Employer** | `chirag@vertexlabs.in` | Chirag Patel — *VertexLabs Pvt. Ltd.* |
| **Job Seeker** | `chirag.patel@example.com` | Chirag Patel — Full-Stack Developer |
| **Admin** | `admin@hireswipe.local` | Platform Administrator |

- **Local Demo Mobile OTP:** `123456` (loopback only)
- Full list of 20 demo accounts and 5 sample PDF resumes: [`docs/DEMO_DATA.txt`](docs/DEMO_DATA.txt)

<div align="center">
  <img src="https://capsule-render.vercel.app/api?type=waving&color=0:38BDF8,50:EC4899,100:FDE047&height=110&section=footer" width="100%" alt="HireSwipe Footer Wave" />
</div>
