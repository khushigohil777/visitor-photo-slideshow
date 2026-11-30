# Visitor Moments – Visitor Photo Slideshow

A PHP and MySQL web application for collecting visitor photos and displaying approved, consented images in a live slideshow on a separate screen.

## Features
- Visitor registration using name and email.
- Returning visitor recognition by unique email.
- Multiple image upload with previews.
- Server-side MIME, image, count, and size validation.
- Consent required before upload.
- Persistent visitor and photo records in MySQL.
- Separate TV-friendly slideshow page.
- AJAX polling every 3 seconds; each photo is shown for 8 seconds.
- New photos are appended to the slideshow without resetting the current slide.

## Technology
PHP 8.2+, MySQL 8+, Apache, HTML, CSS, JavaScript, PDO, Fetch API.

## Setup (XAMPP)
1. Copy the `visitor-photo-slideshow` folder into `xampp/htdocs/`.
2. Start Apache and MySQL from XAMPP.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Import `database/visitor_slideshow.sql`.
5. Check database settings in `config/database.php` (default XAMPP settings: root user, empty password).
6. Ensure `uploads/photos/` is writable by the web server.
7. Open `http://localhost/visitor-photo-slideshow/`.

## URLs
- Visitor home: `http://localhost/visitor-photo-slideshow/`
- Upload flow: `http://localhost/visitor-photo-slideshow/visitor/register.php`
- TV display: `http://localhost/visitor-photo-slideshow/slideshow/display.php`

Open the TV display URL on the computer or Smart TV browser. For another device, deploy the site to a server reachable by that device; `localhost` only refers to the current device.

## Configuration
For a non-local server, configure database credentials using environment variables `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS`, or update `config/database.php`. Never commit real secrets.

## Important deployment notes
- Use HTTPS in production.
- Configure PHP `upload_max_filesize` and `post_max_size` to at least 5M and 55M respectively (10 files × 5 MB plus request overhead; a higher post limit such as 60M is recommended).
- Ensure the uploads directory is writable but not executable.
- Add authentication and role-based access for photo moderation before using this for a public event. This starter assignment build displays all consented uploads.
- Add a verified photo deletion/admin workflow before production. Visitors currently need to contact the organiser for removal.
- The sample project uses email as an identifier, not as proof of identity. Do not use sensitive personal data in the slideshow.

## Test
See `TESTING.md` for the manual test plan.
