# JELET Academy Portal — Hostinger PHP build

## Deployment
The configured Hostinger Git deployment should deploy this branch's repository root into `public_html`:
`portal-redesign-hostinger`.

## One-time setup
1. In Hostinger hPanel, create a MySQL database and database user.
2. Visit `https://jeletacademy.online/setup.php`.
3. Enter the database host/name/user/password and create the admin email/password. Use a new strong admin password (12+ characters).
4. After setup, remove or rename `setup.php` from the deployed hosting directory.
5. Student registration is at `register.php`; admin login is at `admin-login.php`.

The setup script creates the required tables and writes `config.php` on the server. The config file is excluded from Git and denied by .htaccess.

## Current feature scope
- Local email/password student registration and login; passwords use PHP password_hash/password_verify.
- Pending/approved/rejected student states; admin approval.
- Student dashboard, test listing, exam timer, navigation palette, scoring, answer review, stored attempts and rank.
- Admin can create tests by entering question data in JSON and optionally attach a PDF; tests are saved as drafts and can be published.

## Not yet included
- Google OAuth is intentionally not used.
- Forgot-password email delivery needs SMTP configuration and a verified mail sender; current forgot page directs students to contact the academy.
- Automatic PDF/OCR question extraction is not implemented; questions must currently be entered in the provided JSON format.
- Live server installation cannot complete until the Hostinger MySQL database is created and its credentials entered in the setup page.
