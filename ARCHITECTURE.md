# Architecture

## Stack
- PHP 8+ handles registration, sessions, validation, database operations, and upload processing.
- MySQL stores visitor and photo metadata.
- Apache serves PHP pages and static assets.
- JavaScript Fetch API polls the photo endpoint for slideshow updates.
- Image files are stored on disk; MySQL stores their generated filenames.

## Request flow
1. Visitor submits name and email to `visitor/register.php`.
2. PHP finds or creates the visitor row and stores its ID in the session.
3. Visitor selects images and submits `visitor/upload.php`.
4. PHP checks consent, count, file size, MIME type, and image readability.
5. PHP moves images to `uploads/photos/` and inserts photo rows.
6. `slideshow/display.php` loads a separate display page.
7. `assets/js/slideshow.js` polls `api/get_photos.php` every 3 seconds.
8. API returns consented, approved photos; the display appends new items to its queue.

## Mermaid diagram
```mermaid
flowchart TD
  A[Visitor] --> B[Registration / Email Lookup]
  B --> C[PHP Session]
  C --> D[Photo Upload Form]
  D --> E[Consent and File Validation]
  E --> F[Image Storage]
  E --> G[(MySQL Database)]
  F --> H[Slideshow API]
  G --> H
  H --> I[AJAX Polling]
  I --> J[Smart TV / Browser Slideshow]
```

## Data model
- `visitors` has one row per email address.
- `photos.visitor_id` references `visitors.id`.
- One visitor can have many photos.
- `consent_status` and `display_status` determine whether an image is eligible for the public slideshow.

## Limitations and next steps
The assignment starter uses polling instead of WebSockets to keep the PHP stack straightforward. Production use should add organiser authentication, moderation, deletion controls, email verification, CSRF protection for every state-changing endpoint, rate limiting, and stronger upload isolation.
