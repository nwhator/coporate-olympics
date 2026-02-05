<?php
declare(strict_types=1);

session_start();

require __DIR__ . '/config.php';

if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];

$status = isset($_GET['status']) ? (string)$_GET['status'] : '';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Corporate Olympics</title>
    <meta name="description" content="Corporate Olympics — high-energy team sport challenges, elite trainers, and a day your company will talk about all year." />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">

    <link rel="icon" type="image/png" href="assets/img/favicon.png" />
    <link rel="stylesheet" href="assets/css/styles.css" />

    <noscript>
        <style>
            #preloader{display:none !important}
        </style>
    </noscript>
</head>
<body>

<div id="preloader" class="preloader" aria-hidden="true">
    <div class="preloader__inner" role="status" aria-label="Loading">
        <img class="preloader__logo" src="assets/img/favicon.png" width="56" height="56" alt="" />
        <div class="preloader__text">Loading…</div>
    </div>
</div>

<header class="topbar">
    <div class="topbar__inner">
        <nav class="nav nav--left" aria-label="Primary">
            <a href="#about">About</a>
            <a href="#sports">Sports</a>
        </nav>

        <a class="logo" href="#top" aria-label="Corporate Olympics">
            <img class="logo__img" src="assets/img/logo.png" width="120" height="32" loading="eager" alt="Corporate Olympics" />
        </a>

        <nav class="nav nav--right" aria-label="Primary">
            <a href="#trainers">Trainers</a>
            <a class="nav__cta" href="#register">Register</a>
        </nav>
    </div>
</header>

<main id="top">
    <section class="hero">
        <div class="hero__bg" aria-hidden="true"></div>
        <div class="container hero__content">
            <div class="hero__copy">
                <p class="pill">Red-hot. Team-first. Unforgettable.</p>
                <h1>Turn your company into a <span class="accent">team of champions</span>.</h1>
                <p class="lead">
                    Corporate Olympics is a high-energy fitness & sport experience built for teams —
                    challenges, trainers, and a day that brings people together.
                </p>
                <div class="hero__actions">
                    <a class="btn btn--primary" href="#register">Get early access</a>
                    <a class="btn btn--ghost" href="#sports">See the sports</a>
                </div>
                <div class="hero__stats" role="list">
                    <div class="stat" role="listitem">
                        <div class="stat__k">Built for teams</div>
                        <div class="stat__v">Communication + competition</div>
                    </div>
                    <div class="stat" role="listitem">
                        <div class="stat__k">Coached & safe</div>
                        <div class="stat__v">Warmups + scaling options</div>
                    </div>
                </div>
            </div>

            <div class="hero__right">
                <div class="hero__card hero__card--waitlist" aria-label="Waitlist card">
                    <div class="hero__cardTop">
                        <div>
                            <div class="label">Early access</div>
                            <div class="value">Join the waitlist</div>
                        </div>
                        <div class="tag">Limited slots</div>
                    </div>
                    <div class="hero__cardBody">
                        <p class="lead hero__cardLead">Get the first invite when dates drop.</p>
                        <div class="hero__bullets" role="list">
                            <div class="hero__bullet" role="listitem">
                                <img class="hero__bulletIcon" src="assets/img/icon-team.svg" width="22" height="22" alt="" aria-hidden="true" />
                                <span>Team-based scoring</span>
                            </div>
                            <div class="hero__bullet" role="listitem">
                                <img class="hero__bulletIcon" src="assets/img/icon-whistle.svg" width="22" height="22" alt="" aria-hidden="true" />
                                <span>Coaches on-site</span>
                            </div>
                            <div class="hero__bullet" role="listitem">
                                <img class="hero__bulletIcon" src="assets/img/icon-shield.svg" width="22" height="22" alt="" aria-hidden="true" />
                                <span>Safety-first programming</span>
                            </div>
                        </div>
                    </div>
                    <div class="hero__cardBottom">
                        <a class="btn btn--primary btn--full" href="#register">Join the waitlist</a>
                        <p class="micro">No spam. Just event updates.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="section">
        <div class="container">
            <div class="section__head">
                <h2>About the Corporate Olympics</h2>
                <p>
                    A modern, high-impact event built around gym-style challenges and team competition.
                    We mix strength, cardio, agility, and fun — and we run it with real coaches.
                </p>
            </div>

            <div class="features">
                <div class="feature">
                    <div class="feature__icon" aria-hidden="true">01</div>
                    <h3>Team bonding that actually works</h3>
                    <p>Collaborative challenges that reward communication and leadership.</p>
                </div>
                <div class="feature">
                    <div class="feature__icon" aria-hidden="true">02</div>
                    <h3>Designed for all levels</h3>
                    <p>Scaling options and coaching so everyone can participate safely.</p>
                </div>
                <div class="feature">
                    <div class="feature__icon" aria-hidden="true">03</div>
                    <h3>Premium, bright, and bold</h3>
                    <p>Red/black/white aesthetic with a polished, energetic feel.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="sports" class="section section--alt section--track">
        <div class="container">
            <div class="section__head">
                <h2>Sports & challenges</h2>
                <p>Here’s a preview of the types of events you’ll see at Corporate Olympics.</p>
            </div>

            <div class="slider" data-slider>
                <div class="slider__track" data-slider-track>
                    <article class="slide">
                        <img class="slide__icon" src="assets/img/icon-strength.svg" width="52" height="52" loading="lazy" alt="Strength icon" />
                        <h3>Gym Strength</h3>
                        <p>Push, pull, carry, and lift challenges for teams.</p>
                        <div class="badgeRow">
                            <span class="badge">Strength</span>
                            <span class="badge">Team</span>
                            <span class="badge">Scaled</span>
                        </div>
                    </article>
                    <article class="slide">
                        <img class="slide__icon" src="assets/img/icon-hiit.svg" width="52" height="52" loading="lazy" alt="HIIT icon" />
                        <h3>HIIT Relay</h3>
                        <p>Fast-paced stations with maximum hype.</p>
                        <div class="badgeRow">
                            <span class="badge">Cardio</span>
                            <span class="badge">Relay</span>
                            <span class="badge">Timed</span>
                        </div>
                    </article>
                    <article class="slide">
                        <img class="slide__icon" src="assets/img/icon-boxing.svg" width="52" height="52" loading="lazy" alt="Boxing icon" />
                        <h3>Boxing Conditioning</h3>
                        <p>Pad work and movement drills led by coaches.</p>
                        <div class="badgeRow">
                            <span class="badge">Skills</span>
                            <span class="badge">Coached</span>
                            <span class="badge">Fun</span>
                        </div>
                    </article>
                    <article class="slide">
                        <img class="slide__icon" src="assets/img/icon-agility.svg" width="52" height="52" loading="lazy" alt="Agility icon" />
                        <h3>Agility Arena</h3>
                        <p>Ladders, cones, balance and reaction challenges.</p>
                        <div class="badgeRow">
                            <span class="badge">Agility</span>
                            <span class="badge">Speed</span>
                            <span class="badge">Precision</span>
                        </div>
                    </article>
                    <article class="slide">
                        <img class="slide__icon" src="assets/img/icon-endurance.svg" width="52" height="52" loading="lazy" alt="Endurance icon" />
                        <h3>Endurance Run</h3>
                        <p>Team pace strategy with a big finish.</p>
                        <div class="badgeRow">
                            <span class="badge">Endurance</span>
                            <span class="badge">Outdoors</span>
                            <span class="badge">Community</span>
                        </div>
                    </article>
                </div>

                <div class="slider__controls">
                    <button class="iconBtn" type="button" data-slider-prev aria-label="Previous">
                        <span aria-hidden="true">←</span>
                    </button>
                    <div class="dots" data-slider-dots aria-label="Slider navigation"></div>
                    <button class="iconBtn" type="button" data-slider-next aria-label="Next">
                        <span aria-hidden="true">→</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <section id="moments" class="section">
        <div class="container">
            <div class="section__head">
                <h2>Moments & energy</h2>
                <p>A quick feel for the vibe — crisp icons for now, real photography later.</p>
            </div>

            <div class="iconGrid" aria-label="Event moments icons">
                <div class="iconCard">
                    <img class="iconCard__img" src="assets/img/icon-trophy.svg" width="46" height="46" loading="lazy" alt="Trophy icon" />
                    <div>
                        <p class="iconCard__title">Awards</p>
                        <p class="iconCard__meta">Medals + team trophies</p>
                    </div>
                </div>
                <div class="iconCard">
                    <img class="iconCard__img" src="assets/img/icon-whistle.svg" width="46" height="46" loading="lazy" alt="Whistle icon" />
                    <div>
                        <p class="iconCard__title">Coaches</p>
                        <p class="iconCard__meta">Safety-first guidance</p>
                    </div>
                </div>
                <div class="iconCard">
                    <img class="iconCard__img" src="assets/img/icon-timer.svg" width="46" height="46" loading="lazy" alt="Timer icon" />
                    <div>
                        <p class="iconCard__title">Timing</p>
                        <p class="iconCard__meta">Relays + leaderboards</p>
                    </div>
                </div>
                <div class="iconCard">
                    <img class="iconCard__img" src="assets/img/icon-team.svg" width="46" height="46" loading="lazy" alt="Team icon" />
                    <div>
                        <p class="iconCard__title">Teamwork</p>
                        <p class="iconCard__meta">Communication wins</p>
                    </div>
                </div>
                <div class="iconCard">
                    <img class="iconCard__img" src="assets/img/icon-energy.svg" width="46" height="46" loading="lazy" alt="Energy icon" />
                    <div>
                        <p class="iconCard__title">Energy</p>
                        <p class="iconCard__meta">Big atmosphere all day</p>
                    </div>
                </div>
                <div class="iconCard">
                    <img class="iconCard__img" src="assets/img/icon-location.svg" width="46" height="46" loading="lazy" alt="Location icon" />
                    <div>
                        <p class="iconCard__title">Venue</p>
                        <p class="iconCard__meta">Indoor + outdoor options</p>
                    </div>
                </div>
                <div class="iconCard">
                    <img class="iconCard__img" src="assets/img/icon-shield.svg" width="46" height="46" loading="lazy" alt="Shield icon" />
                    <div>
                        <p class="iconCard__title">Safety</p>
                        <p class="iconCard__meta">Warmups + scaling</p>
                    </div>
                </div>
                <div class="iconCard">
                    <img class="iconCard__img" src="assets/img/icon-camera.svg" width="46" height="46" loading="lazy" alt="Camera icon" />
                    <div>
                        <p class="iconCard__title">Content</p>
                        <p class="iconCard__meta">Highlight reels + photos</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="trainers" class="section">
        <div class="container">
            <div class="section__head">
                <h2>Meet the trainers</h2>
                <p>Elite coaches bring the energy and keep the event safe.</p>
            </div>

            <div class="gallery">
                <article class="trainer">
                    <div class="trainer__avatar">
                        <img src="assets/img/trainer-ava.svg" width="54" height="54" loading="lazy" alt="Avatar for Ava Rivers" />
                    </div>
                    <div class="trainer__meta">
                        <h3>Ava Rivers</h3>
                        <p>Strength & conditioning</p>
                    </div>
                </article>
                <article class="trainer">
                    <div class="trainer__avatar">
                        <img src="assets/img/trainer-kai.svg" width="54" height="54" loading="lazy" alt="Avatar for Kai Monroe" />
                    </div>
                    <div class="trainer__meta">
                        <h3>Kai Monroe</h3>
                        <p>HIIT & team performance</p>
                    </div>
                </article>
                <article class="trainer">
                    <div class="trainer__avatar">
                        <img src="assets/img/trainer-sam.svg" width="54" height="54" loading="lazy" alt="Avatar for Sam Lee" />
                    </div>
                    <div class="trainer__meta">
                        <h3>Sam Lee</h3>
                        <p>Mobility & recovery</p>
                    </div>
                </article>
                <article class="trainer">
                    <div class="trainer__avatar">
                        <img src="assets/img/trainer-noah.svg" width="54" height="54" loading="lazy" alt="Avatar for Noah James" />
                    </div>
                    <div class="trainer__meta">
                        <h3>Noah James</h3>
                        <p>Boxing conditioning</p>
                    </div>
                </article>
                <article class="trainer">
                    <div class="trainer__avatar">
                        <img src="assets/img/trainer-mina.svg" width="54" height="54" loading="lazy" alt="Avatar for Mina Grey" />
                    </div>
                    <div class="trainer__meta">
                        <h3>Mina Grey</h3>
                        <p>Agility & speed</p>
                    </div>
                </article>
                <article class="trainer">
                    <div class="trainer__avatar">
                        <img src="assets/img/trainer-deon.svg" width="54" height="54" loading="lazy" alt="Avatar for Deon Taylor" />
                    </div>
                    <div class="trainer__meta">
                        <h3>Deon Taylor</h3>
                        <p>Endurance coaching</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section id="register" class="section section--alt">
        <div class="container">
            <div class="section__head">
                <h2>Register interest</h2>
                <p>Tell us about your team. We’ll email you updates and next steps.</p>
            </div>

            <?php if ($status === 'ok'): ?>
                <div class="alert alert--ok" role="status">
                    <strong>You're in!</strong> Check your email for confirmation.
                </div>
            <?php elseif ($status === 'error'): ?>
                <div class="alert alert--error" role="status">
                    <strong>Something went wrong.</strong> Please try again in a moment.
                </div>
            <?php elseif ($status === 'invalid'): ?>
                <div class="alert alert--error" role="status">
                    <strong>Check your details.</strong> Some fields were missing or invalid.
                </div>
            <?php elseif ($status === 'rate'): ?>
                <div class="alert alert--error" role="status">
                    <strong>Too fast.</strong> Please wait a bit before submitting again.
                </div>
            <?php endif; ?>

            <form class="form" action="submit.php" method="post" novalidate>
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>" />

                <div class="hp" aria-hidden="true">
                    <label>Website
                        <input type="text" name="website" tabindex="-1" autocomplete="off" />
                    </label>
                </div>

                <div class="grid">
                    <label>
                        Full name
                        <input name="name" type="text" required maxlength="80" placeholder="Your name" />
                    </label>
                    <label>
                        Work email
                        <input name="email" type="email" required maxlength="120" placeholder="you@company.com" />
                    </label>
                    <label>
                        Phone (optional)
                        <input name="phone" type="tel" maxlength="40" placeholder="+1 555 000 0000" />
                    </label>
                    <label>
                        Company
                        <input name="company" type="text" required maxlength="120" placeholder="Company name" />
                    </label>
                    <label>
                        Team size
                        <select name="team_size" required>
                            <option value="">Select…</option>
                            <option>5-10</option>
                            <option>11-25</option>
                            <option>26-50</option>
                            <option>51-100</option>
                            <option>100+</option>
                        </select>
                    </label>
                    <label>
                        Primary interest
                        <select name="sport" required>
                            <option value="">Select…</option>
                            <option>Gym Strength</option>
                            <option>HIIT Relay</option>
                            <option>Boxing Conditioning</option>
                            <option>Agility Arena</option>
                            <option>Endurance Run</option>
                        </select>
                    </label>
                </div>

                <label>
                    Message (optional)
                    <textarea name="message" rows="5" maxlength="1000" placeholder="Any notes, preferred dates, location, or goals?"></textarea>
                </label>

                <div class="form__bottom">
                    <button class="btn btn--primary" type="submit">Send</button>
                    <p class="micro">By submitting, you agree to receive event-related emails.</p>
                </div>
            </form>
        </div>
    </section>
</main>

<footer class="footer">
    <div class="container footer__inner">
        <img class="footer__logoWide" src="assets/img/logo.png" width="180" height="48" loading="lazy" alt="Corporate Olympics" />
        <div class="micro">© <?php echo (int)date('Y'); ?> Corporate Olympics. All rights reserved.</div>

        <div class="footer__contact" aria-label="Contact">
            <a class="footer__chip" href="mailto:<?php echo htmlspecialchars(ADMIN_EMAIL, ENT_QUOTES, 'UTF-8'); ?>">
                <span class="footer__chipK">Email</span>
                <span class="footer__chipV"><?php echo htmlspecialchars(ADMIN_EMAIL, ENT_QUOTES, 'UTF-8'); ?></span>
            </a>
            <a class="footer__chip" href="tel:<?php echo htmlspecialchars(CONTACT_PHONE, ENT_QUOTES, 'UTF-8'); ?>">
                <span class="footer__chipK">Phone</span>
                <span class="footer__chipV"><?php echo htmlspecialchars(CONTACT_PHONE, ENT_QUOTES, 'UTF-8'); ?></span>
            </a>
        </div>

        <div class="footer__links">
            <a href="#about">About</a>
            <a href="#sports">Sports</a>
            <a href="#moments">Gallery</a>
            <a href="#trainers">Trainers</a>
            <a href="#register">Register</a>
        </div>
    </div>
</footer>

<script src="assets/js/main.js" defer></script>
</body>
</html>
