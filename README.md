# TalentForge

A peer-to-peer student talent marketplace where university students can showcase their skills, connect with peers, and generate AI-powered resumes — built with PHP, MySQL, and Groq AI.

---

##  Features

- **Student Profiles** — Full name, university, bio, avatar upload, skills, and projects
- **Explore / Marketplace** — Browse and search students by skill or keyword
- **Peer Messaging** — Real-time inbox with unread badge counts and conversation threads
- **AI Resume Generator** — One-click resume generation powered by Groq AI (LLaMA 3.3)
- **Project Portfolio** — Add projects with GitHub links and AI-generated resume bullet points
- **Print / Save PDF** — Export generated resume as a clean printable PDF
- **Green + White Theme** — Fiverr-inspired clean UI with green accents

---

##  Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | PHP 8+ |
| Database | MySQL / MariaDB |
| Frontend | HTML5, CSS3, Vanilla JS |
| AI | Groq API (LLaMA 3.3 70B) |
| Fonts | Inter + Space Grotesk (Google Fonts) |
| Server | Apache / XAMPP / WAMP |

---

##  Project Structure

```
talentforge/
├── api/
│   └── generate_resume.php     ← Groq AI resume generation endpoint
├── assets/
│   └── css/
│   |    └── style.css           ← Global design system & theme
|   |__ js/
|        |__      
|            main.js  
├── includes/
│   ├── db.php                  ← Database connection & helper functions
│   ├── header.php              ← Global HTML head + navbar
│   └── footer.php              ← Global footer
├── pages/
│   ├── explore.php             ← Student marketplace / search
│   ├── profile.php             ← Public student profile view
│   ├── edit_profile.php        ← Edit personal info, skills, projects
│   ├── messages.php            ← Peer-to-peer messaging / inbox
│   ├── login.php               ← Login page
│   ├── register.php            ← Registration page
│   └── logout.php              ← Logout handler
|   |__ inbox.php               <- This script verifies that the user is securely logged in and immediately redirects them to the main messages page.
├── uploads/
│   └── avatars/                ← User uploaded profile pictures
└── README.md
|__ index.php                   ← The main public landing page for browsing categories and searching services.
|__ services.php                ← Displays matching freelancers and prompts visitors to log in for full access.
|__ talentforge.sql             ← Creates the database tables and inserts the initial demo data.

```

---

##  Installation & Setup

### Requirements
- PHP 8.0+
- MySQL 5.7+ or MariaDB
- Apache (XAMPP / WAMP / Laragon recommended)
- cURL enabled in PHP

### Step 1 — Clone / Download
```bash
git clone https://github.com/yourusername/talentforge.git
```
Or extract the ZIP into your server's `htdocs` or `www` folder.

### Step 2 — Database Setup
1. Open **phpMyAdmin** or any MySQL client
2. Create a new database:
```sql
CREATE DATABASE talentforge;
```
3. Import the SQL schema file:
```bash
mysql -u root -p talentforge < database.sql
```

### Step 3 — Configure the App
Open `includes/db.php` and update your credentials:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'talentforge');
define('DB_USER', 'root');
define('DB_PASS', '');
define('BASE_URL', 'http://localhost/talentforge');
```

### Step 4 — Groq API Key
Open `api/generate_resume.php` and replace the API key:
```php
$apiKey = 'your_groq_api_key_here';
```
Get your free API key at: **https://console.groq.com/**

### Step 5 — Uploads Folder Permissions
Make sure the uploads folder is writable:
```bash
chmod 777 uploads/avatars/
```
On Windows (XAMPP) this is usually automatic.

### Step 6 — Run the App
Start Apache and MySQL from XAMPP/WAMP, then open:
```
http://localhost/talentforge/pages/explore.php
```

---

##  Key Pages

| URL | Description |
|-----|-------------|
| `/pages/register.php` | Create a new student account |
| `/pages/login.php` | Login to your account |
| `/pages/explore.php` | Browse all students & search by skill |
| `/pages/profile.php?id=1` | View a student's public profile |
| `/pages/edit_profile.php` | Edit your profile, skills & projects |
| `/pages/messages.php?to=2` | Message a specific student |

---

##  AI Resume Generation

The resume generator uses **Groq's LLaMA 3.3 70B** model to convert your project descriptions into professional resume bullet points.

**How it works:**
1. Click **" Generate AI Resume"** on your profile page
2. The app sends each project title + description to Groq API
3. Groq returns 2 professional bullet points per project
4. A formatted resume is rendered in a modal
5. Click **" Print / Save as PDF"** to export

**Generated bullets are cached** in the database (`AIBullets` column) so the API is only called once per project.

---

##  Messaging System

- Sidebar shows all conversation partners sorted by latest message
- Unread message count shown as badge in navbar
- Messages marked as read automatically when thread is opened
- `Ctrl + Enter` keyboard shortcut to send messages quickly

---

##  Theme & Design

- **Color Scheme:** White background + Fiverr-green (`#1dbf73`) accents
- **Typography:** Space Grotesk (headings) + Inter (body)
- **Design tokens** all defined as CSS variables in `style.css` `:root`
- To change the accent color, update only `--clr-indigo` in `:root`

---

##  Security Notes

- All user input sanitized with `htmlspecialchars()` via `h()` helper
- Passwords hashed with `password_hash()` / `password_verify()`
- Session-based authentication with `requireLogin()` guard
- Users can only generate/edit their own resume (ID check in API)
- File uploads restricted to image types only (jpg, jpeg, png, webp)

---

##  Dependencies

All dependencies are CDN-based — no npm or composer required.

- [Google Fonts — Inter + Space Grotesk](https://fonts.google.com/)
- [Groq API](https://console.groq.com/) — LLaMA 3.3 70B model

---

##  Deployment (Live Server)

1. Upload all files to your hosting via FTP/cPanel
2. Create MySQL database and import schema
3. Update `BASE_URL` in `db.php` to your live domain:
```php
define('BASE_URL', 'https://yourdomain.com/talentforge');
```
4. Set `uploads/avatars/` folder permission to `755` or `777`
5. Make sure `allow_url_fopen` and `curl` are enabled in PHP

---

##  Author

Built as an AI Lab project — TalentForge connects university students and helps them land opportunities using AI-powered tools.

---

##  License

MIT License — free to use, modify, and distribute.
