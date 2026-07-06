# ⚡ TalentForge — University Talent Marketplace

A full-stack PHP/MySQL talent marketplace and AI-powered portfolio builder for students.
Think LinkedIn × Fiverr, exclusively for your campus.

---

## 📁 Project Structure

```
talentforge/
├── index.php                  ← Root redirect
├── setup.sql                  ← Run once to create DB + seed data
├── includes/
│   ├── db.php                 ← PDO connection, session helpers, auth utilities
│   ├── header.php             ← Shared HTML header + navbar
│   └── footer.php             ← Shared HTML footer
├── pages/
│   ├── register.php           ← Sign-up (password_hash bcrypt)
│   ├── login.php              ← Sign-in (password_verify)
│   ├── logout.php             ← Session destroy
│   ├── edit_profile.php       ← Manage bio, skills, projects
│   ├── profile.php            ← Public profile + AI resume generator
│   ├── explore.php            ← Marketplace search + skill filters
│   ├── messages.php           ← Peer-to-peer chat inbox + thread
│   └── inbox.php              ← Redirect alias for messages
├── api/
│   └── generate_resume.php    ← Gemini API cURL → resume HTML JSON endpoint
└── assets/
    ├── css/style.css          ← Full design system (dark theme)
    └── js/main.js             ← Vanilla JS enhancements
```

---

## 🚀 Setup Instructions

### 1. Prerequisites
- **XAMPP** (Apache + MySQL + PHP 8.1+)
- A **Google Gemini API key** (free at https://aistudio.google.com/app/apikey)

### 2. Install

```bash
# Copy the entire talentforge/ folder into your XAMPP htdocs
cp -r talentforge/ C:/xampp/htdocs/talentforge      # Windows
cp -r talentforge/ /Applications/XAMPP/htdocs/talentforge  # macOS
```

### 3. Create the Database

Open **phpMyAdmin** → SQL tab → paste and run `setup.sql`.

OR run from terminal:
```bash
mysql -u root -p < setup.sql
```

### 4. Configure

Open `includes/db.php` and update:

```php
define('DB_PASS',        '');                    // your MySQL root password
define('Grok_API_KEY', 'YOUR_KEY_HERE');        // paste your Grok API key
define('BASE_URL',       'http://localhost/talentforge'); // adjust if needed
```

### 5. Start

Visit: **http://localhost/talentforge**

Demo credentials (created by seed data):
| Email | Password |
|---|---|
| alice@university.edu | password123 |
| bob@university.edu   | password123 |

---

## 🔑 Feature Walkthrough

### Authentication
- **Register**: `pages/register.php` — bcrypt password hashing (`cost=12`), duplicate email prevention
- **Login**: `pages/login.php` — `password_verify()`, session regeneration to prevent fixation
- **Logout**: `pages/logout.php` — full session destroy + cookie expiry

### Profile Management (`pages/edit_profile.php`)
- Update bio, full name, university
- Add/remove skills (prevents duplicates)
- Add/edit/delete projects (title + detailed description + URL)

### Marketplace (`pages/explore.php`)
- Live search across name, university, bio, AND skills
- Trending skill chips for one-click filter
- Student cards with skill tags, quick message button

### Messaging (`pages/messages.php`)
- Inbox sidebar with all conversation threads
- Unread message badge on navbar + in sidebar
- Messages auto-marked as read when thread opens
- `Ctrl+Enter` to submit message

### AI Resume Generator (`api/generate_resume.php`)
1. Click "✨ Generate AI Resume" on your own profile
2. PHP fetches all your data from MySQL
3. For each project, a cURL POST is sent to the Grok API with an engineered prompt
4. Grock returns 2 professional bullet points per project
5. Bullets are **cached** in `projects.AIBullets` (no re-charging API quota on repeat views)
6. A clean print-ready HTML resume is built and shown in a modal
7. Click "Print / Save as PDF" → `window.print()` → browser PDF save dialog

---

## 🔒 Security Notes

| Threat | Mitigation |
|---|---|
| SQL Injection | PDO prepared statements everywhere |
| XSS | `htmlspecialchars()` (the `h()` helper) on all output |
| CSRF | Redirect-After-Post pattern; add CSRF tokens for production |
| Session Fixation | `session_regenerate_id(true)` on login |
| Password Storage | bcrypt via `password_hash(BCRYPT, cost=12)` |
| Unauthorized Resume | Server validates `student_id === session student_id` |
| Cookie Security | `httponly=true`, `samesite=Lax` |

---

## 📐 Database Schema

```sql
users    (StudentID, FullName, Email, PasswordHash, University, Bio, AvatarURL, CreatedAt, UpdatedAt)
skills   (SkillID, StudentID[FK], SkillName)
projects (ProjectID, StudentID[FK], Title, Description, ProjectURL, AIBullets, AIGeneratedAt, CreatedAt)
messages (MessageID, SenderID[FK], ReceiverID[FK], Content, IsRead, CreatedAt)
```

---

## 🛠 Tech Stack

- **Backend**: PHP 8.1+ (native, PDO, cURL)
- **Database**: MySQL 8 via XAMPP
- **Frontend**: HTML5, CSS3 (Flexbox + Grid, CSS Custom Properties), Vanilla JS (ES2020)
- **AI**: Google Gemini 1.5 Flash via REST API
- **Fonts**: Space Grotesk + Inter (Google Fonts)
- **PDF**: `window.print()` with print-specific CSS (zero dependencies)
