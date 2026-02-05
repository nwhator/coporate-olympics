# Corporate Olympics (Landing Page)

A cPanel-friendly landing page built with PHP + HTML/CSS/JS.

## What’s included
- Hero section + About section
- Sports slider/carousel (no dependencies)
- Trainers gallery
- Registration form
- Email notifications:
  - Sends a notification to the admin
  - Sends a confirmation email to the user

## Configure email
Edit `config.php`:
- `ADMIN_EMAIL` = where registrations should be sent
- `FROM_EMAIL` = sender address (often must be a mailbox on your domain on shared hosting)

## Deploy to cPanel
1. Upload all files to `public_html/` (or a subfolder like `public_html/corporate-olympics/`).
2. Update `config.php` with your real email addresses.
3. Visit the site URL, submit the form, and confirm:
   - Admin receives a registration email
   - User receives a confirmation email

## Run locally (Windows)

### Option A (recommended): Laragon or XAMPP/WAMP
1. Install **Laragon** (easy) or **XAMPP/WAMP**.
2. Put this project folder where your server can serve it:
  - Laragon: `C:\laragon\www\Coporate Olympics\`
  - XAMPP: `C:\xampp\htdocs\Coporate Olympics\`
3. Start Apache.
4. Open:
  - `http://localhost/Coporate%20Olympics/`

#### Laragon virtual host tip
- If you rename the folder to something without spaces (example: `corporate-olympics`), Laragon can give you a pretty URL like:
  - `http://corporate-olympics.test/`

### Option B: PHP’s built-in dev server
1. Install PHP on Windows and make sure `php` is on your PATH.
2. In a terminal:
  - `cd "C:\Users\nwhat\Coporate Olympics"`
  - `php -S localhost:8000`
3. Open `http://localhost:8000/`.

## Local email testing
- On many local stacks, PHP `mail()` won’t be configured.
- For local development you can log outgoing emails instead:
  1. Set `MAIL_TRANSPORT = 'log'` in `config.php`
  2. Submit the form
  3. Check `storage/mail.log`

## Notes
- If emails don’t arrive, check cPanel → “Email Deliverability” and ensure your domain has SPF/DKIM.
- Some hosts restrict `mail()`; in that case you can switch to SMTP (e.g., PHPMailer). If you want, tell me your host mail settings and I’ll wire SMTP in.
