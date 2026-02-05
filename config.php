<?php
declare(strict_types=1);

// cPanel note: update these values to match your domain.
// Many shared hosts require a domain mailbox as the From address.

const SITE_NAME = 'Corporate Olympics';
const ADMIN_EMAIL = 'hello@coporateolympics.org';
const FROM_EMAIL = 'no-reply@yourdomain.com';

// Public contact info (used in footer).
const CONTACT_PHONE = '+1 555 000 0000';

// Email transport:
// - 'mail' (default): uses PHP mail() for production (cPanel)
// - 'log': writes emails to a local log file (useful for local dev in Laragon)
const MAIL_TRANSPORT = 'mail';
const MAIL_LOG_PATH = __DIR__ . '/storage/mail.log';

// Optional: set a friendly reply-to for admin notifications.
// (User email is used as Reply-To in submit.php after sanitization.)

// Rate limit (seconds) between submissions per session.
const MIN_SECONDS_BETWEEN_SUBMITS = 20;

// For consistent timestamps.
date_default_timezone_set('UTC');
