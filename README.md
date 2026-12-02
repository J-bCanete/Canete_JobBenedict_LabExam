# Login and Registration System

Lab exam project: UI/UX design (Figma) implemented with PHP.

- **Figma design:** https://www.figma.com/design/wKZi8kLZ03LFV2aywR6Xus/2ndLabExam?node-id=0-1&t=fGFPVxjwW56LgH1u-1

## Pages
| File | Purpose |
|---|---|
| `login.php` | Login form. On error: "Oh no! / Try again!", pink fields, red "!" icons |
| `register.php` | Sign-up form with inline error messages |
| `dashboard.php` | Shown after login, with a Log out button |
| `logout.php` | Ends the session and returns to login |
| `index.php` | Redirects to login (or dashboard if logged in) |

## Validation
- **Login:** required email and password, valid email format, credential check
- **Register:** required fields, username 2–50 characters, valid email format, duplicate-email check, password of at least 8 characters, password confirmation
- Checked in the browser (JavaScript) and again on the server (PHP)

## Security
- Passwords stored with `password_hash()` and checked with `password_verify()`
- CSRF token on every form
- All output escaped with `htmlspecialchars()`
- `data/` is blocked from direct web access by `.htaccess`

## Run locally (XAMPP)
1. Start **Apache** in the XAMPP Control Panel (PHP 8.1 or newer).
2. Copy this folder into `C:\xampp\htdocs\`.
3. Open `http://localhost/Canete_JobBenedict_LabExam/login.php`

Without XAMPP: run `php -S localhost:8000` in this folder and open `http://localhost:8000/login.php`.

Registered users are saved in `data/users.json` (created on first registration).

## Structure
```
login.php, register.php, dashboard.php, logout.php, index.php
includes/functions.php     shared PHP helpers (sessions, validation, storage)
assets/css/login.css       login page styles
assets/css/register.css    register page styles
assets/js/app.js           client-side validation
data/                      JSON user storage
recordings/                screen recording (add demo.mp4 here)
```
Note: `login.php` and `dashboard.php` also carry their own styles inline.
