<?php
require __DIR__ . '/app/helpers.php';

$contact = site_config('contact');
$bank = site_config('bank');
$uploadConfig = site_config('uploads');
$maxUploadMb = (int) ($uploadConfig['max_size_mb'] ?? 5);
$allowedReceiptTypes = strtoupper(implode(', ', $uploadConfig['allowed_ext'] ?? ['jpg', 'jpeg', 'png', 'webp', 'pdf']));
$courses = site_data('courses');
$stats = site_data('stats');
$pathway = site_data('pathway');
$faqs = site_data('faqs');
$schedules = site_data('schedules');
$errors = flash_get('form_errors', []);
$old = flash_get('old', []);
$categories = [];

foreach ($courses as $course) {
    if (!in_array($course['category'], $categories, true)) {
        $categories[] = $course['category'];
    }
}

function old_value(array $old, string $key, string $default = ''): string
{
    return e($old[$key] ?? $default);
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Lomket Computer Institute trains students, entrepreneurs, workers, and beginners in computer literacy, Microsoft Office, web development, programming, graphics, and practical ICT skills.">
    <title>Lomket Computer Institute | Practical Tech Training</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,700;9..144,900&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="assets/img/lomket-favicon-32.png" sizes="32x32" type="image/png">
    <link rel="icon" href="assets/img/lomket-favicon-192.png" sizes="192x192" type="image/png">
    <link rel="apple-touch-icon" href="assets/img/lomket-icon-512.png">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <div class="topline">
        <span>Now accepting physical and live Zoom learners</span>
        <a href="<?= e(whatsapp_link('Hello Lomket, I want to ask about a computer course.')); ?>">WhatsApp admission office</a>
    </div>

    <header class="site-header" id="top">
        <a class="brand" href="#top" aria-label="Lomket home">
            <img src="assets/img/lomket-header-mark.png" alt="Lomket logo mark">
            <span>
                <strong>Lomket</strong>
                <small>Computer Institute</small>
            </span>
        </a>
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <nav id="site-nav" class="site-nav" aria-label="Primary navigation">
            <a href="#courses">Courses</a>
            <a href="#modes">Classes</a>
            <a href="#payment">Payment</a>
            <a href="#apply">Register</a>
            <a href="confirmation.php">Check status</a>
        </nav>
    </header>

    <main>
        <section class="hero section-grid">
            <div class="hero-copy reveal">
                <p class="eyebrow">Ibafo campus + online learning</p>
                <h1>Practical tech skills for students, workers, business owners, and complete beginners.</h1>
                <p class="hero-text">Learn web development, Microsoft Office, programming, graphics, computer basics, database tools, and support skills with a clear admission and receipt-confirmation process.</p>
                <div class="hero-actions">
                    <a class="button primary" href="#apply">Register and upload receipt</a>
                    <a class="button ghost" href="#courses">Explore courses</a>
                </div>
                <div class="hero-contact">
                    <span><?= e($contact['phone_primary']); ?></span>
                    <span><?= e($contact['email']); ?></span>
                </div>
            </div>
            <div class="hero-panel reveal delay-1" aria-label="Lomket admission preview">
                <div class="logo-stage">
                    <img src="assets/img/lomket-logo-improved.png" alt="Improved Lomket logo">
                </div>
                <div class="admission-card">
                    <span class="status-dot"></span>
                    <div>
                        <strong>Transfer receipt workflow</strong>
                        <p>Student submits form, uploads receipt, then admin confirms physical or Zoom class details.</p>
                    </div>
                </div>
                <div class="orbit-card course-orbit">Web</div>
                <div class="orbit-card office-orbit">Office</div>
                <div class="orbit-card code-orbit">Code</div>
            </div>
        </section>

        <section class="stats-strip" aria-label="Lomket highlights">
            <?php foreach ($stats as $stat): ?>
                <article class="stat reveal">
                    <strong><?= e($stat['value']); ?></strong>
                    <span><?= e($stat['label']); ?></span>
                    <p><?= e($stat['detail']); ?></p>
                </article>
            <?php endforeach; ?>
        </section>

        <section class="section" id="courses">
            <div class="section-heading reveal">
                <p class="eyebrow">Course catalogue</p>
                <h2>Training paths built for real-life computer confidence.</h2>
                <p>Filter by learning goal, choose a course, and the registration form will prepare itself for that track.</p>
            </div>

            <div class="filter-bar reveal" role="list" aria-label="Course filters">
                <button type="button" class="filter-pill active" data-filter="all">All courses</button>
                <?php foreach ($categories as $category): ?>
                    <button type="button" class="filter-pill" data-filter="<?= e($category); ?>"><?= e($category); ?></button>
                <?php endforeach; ?>
            </div>

            <div class="course-grid">
                <?php foreach ($courses as $course): ?>
                    <article class="course-card reveal" data-course-category="<?= e($course['category']); ?>">
                        <div class="course-icon"><?= e($course['icon']); ?></div>
                        <p class="course-meta"><?= e($course['category']); ?> / <?= e($course['level']); ?></p>
                        <h3><?= e($course['title']); ?></h3>
                        <p><?= e($course['summary']); ?></p>
                        <ul>
                            <?php foreach ($course['outcomes'] as $outcome): ?>
                                <li><?= e($outcome); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="card-foot">
                            <span><?= e($course['duration']); ?></span>
                            <button class="text-button" type="button" data-enroll-course="<?= e($course['slug']); ?>">Choose course</button>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="split-section" id="modes">
            <div class="mode-board reveal">
                <p class="eyebrow">Class options</p>
                <h2>Choose classroom learning, Zoom lessons, or private coaching.</h2>
                <p>Lomket can support school learners, adults learning office skills, entrepreneurs who need digital tools, and young people preparing for tech careers.</p>
                <div class="mode-list">
                    <article>
                        <span>01</span>
                        <strong>Physical class</strong>
                        <p>Hands-on sessions at the Ibafo training centre with guided practice and instructor feedback.</p>
                    </article>
                    <article>
                        <span>02</span>
                        <strong>Live Zoom class</strong>
                        <p>Online lessons for learners outside the centre, with class links sent after receipt confirmation.</p>
                    </article>
                    <article>
                        <span>03</span>
                        <strong>Private or group coaching</strong>
                        <p>Flexible coaching for families, staff training, holiday lessons, and school ICT support.</p>
                    </article>
                </div>
            </div>
            <aside class="location-card reveal delay-1">
                <div class="map-chip">Ibafo, Ogun State</div>
                <h3>Visit the training centre</h3>
                <p><?= e($contact['address']); ?></p>
                <a class="button secondary" href="<?= e(whatsapp_link('Hello Lomket, I want directions to the training centre.')); ?>">Ask for directions</a>
            </aside>
        </section>

        <section class="section payment-section" id="payment">
            <div class="section-heading reveal">
                <p class="eyebrow">Admissions flow</p>
                <h2>Bank transfer payment with receipt confirmation.</h2>
                <p>The site is set up for the workflow Lomket actually needs: confirm course fee, pay by transfer, upload receipt, then get class details.</p>
            </div>
            <div class="pathway">
                <?php foreach ($pathway as $index => $step): ?>
                    <article class="path-card reveal">
                        <span><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT); ?></span>
                        <h3><?= e($step['title']); ?></h3>
                        <p><?= e($step['text']); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="apply-shell" id="apply">
            <div class="apply-copy reveal">
                <p class="eyebrow">Register</p>
                <h2>Send your details and receipt for confirmation.</h2>
                <p>Before paying, please confirm the current course fee by phone or WhatsApp. After transfer, upload your receipt here and you will receive a tracking number.</p>
                <div class="bank-card">
                    <span>Official transfer details</span>
                    <dl>
                        <div>
                            <dt>Bank</dt>
                            <dd><?= e($bank['bank_name']); ?></dd>
                        </div>
                        <div>
                            <dt>Account name</dt>
                            <dd><?= e($bank['account_name']); ?></dd>
                        </div>
                        <div>
                            <dt>Account number</dt>
                            <dd><?= e($bank['account_number']); ?></dd>
                        </div>
                    </dl>
                    <p><?= e($bank['payment_note']); ?></p>
                </div>
            </div>

            <form class="admission-form reveal delay-1" action="process-enrollment.php" method="post" enctype="multipart/form-data">
                <?php if (!empty($errors)): ?>
                    <div class="form-alert" role="alert">
                        <strong>Please check these details:</strong>
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?= e($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">
                <label class="trap-field">Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>

                <div class="field-grid">
                    <label>
                        <span>Full name</span>
                        <input type="text" name="full_name" value="<?= old_value($old, 'full_name'); ?>" required>
                    </label>
                    <label>
                        <span>Phone / WhatsApp</span>
                        <input type="tel" name="phone" value="<?= old_value($old, 'phone'); ?>" required>
                    </label>
                </div>

                <label>
                    <span>Email address</span>
                    <input type="email" name="email" value="<?= old_value($old, 'email'); ?>" required>
                </label>

                <div class="field-grid">
                    <label>
                        <span>Course</span>
                        <select name="course" id="course-select" required>
                            <option value="">Select a course</option>
                            <?php foreach ($courses as $course): ?>
                                <option value="<?= e($course['slug']); ?>" <?= ($old['course'] ?? '') === $course['slug'] ? 'selected' : ''; ?>><?= e($course['title']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>
                        <span>Learning mode</span>
                        <select name="learning_mode" required>
                            <option value="">Select mode</option>
                            <option <?= ($old['learning_mode'] ?? '') === 'Physical class' ? 'selected' : ''; ?>>Physical class</option>
                            <option <?= ($old['learning_mode'] ?? '') === 'Live Zoom class' ? 'selected' : ''; ?>>Live Zoom class</option>
                            <option <?= ($old['learning_mode'] ?? '') === 'Private coaching' ? 'selected' : ''; ?>>Private coaching</option>
                        </select>
                    </label>
                </div>

                <label>
                    <span>Preferred schedule</span>
                    <select name="schedule" required>
                        <option value="">Choose a schedule</option>
                        <?php foreach ($schedules as $schedule): ?>
                            <option <?= ($old['schedule'] ?? '') === $schedule ? 'selected' : ''; ?>><?= e($schedule); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <div class="field-grid">
                    <label>
                        <span>Amount paid</span>
                        <input type="text" name="amount_paid" value="<?= old_value($old, 'amount_paid'); ?>" placeholder="Example: 50000" required>
                    </label>
                    <label>
                        <span>Transfer reference</span>
                        <input type="text" name="transfer_reference" value="<?= old_value($old, 'transfer_reference'); ?>" placeholder="Bank reference or narration">
                    </label>
                </div>

                <label>
                    <span>Upload transfer receipt</span>
                    <input class="file-input" type="file" name="receipt" accept=".jpg,.jpeg,.png,.webp,.pdf" required>
                    <small>Accepted: <?= e($allowedReceiptTypes); ?>. Maximum <?= e($maxUploadMb); ?>MB.</small>
                </label>

                <label>
                    <span>Message or learning goal</span>
                    <textarea name="message" rows="4" placeholder="Tell us your goal or any question."><?= old_value($old, 'message'); ?></textarea>
                </label>

                <label class="check-row">
                    <input type="checkbox" name="consent" value="1" <?= !empty($old['consent']) ? 'checked' : ''; ?> required>
                    <span>I understand payment is reviewed by Lomket before my class is confirmed.</span>
                </label>

                <button class="button primary wide" type="submit">Submit registration and receipt</button>
            </form>
        </section>

        <section class="faq-section" id="faq">
            <div class="section-heading reveal">
                <p class="eyebrow">Questions</p>
                <h2>Helpful answers before you register.</h2>
            </div>
            <div class="faq-grid">
                <?php foreach ($faqs as $faq): ?>
                    <details class="faq-card reveal">
                        <summary><?= e($faq['question']); ?></summary>
                        <p><?= e($faq['answer']); ?></p>
                    </details>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div>
            <img src="assets/img/lomket-header-mark.png" alt="" aria-hidden="true">
            <strong>Lomket Computer Institute</strong>
            <p><?= e(site_config('tagline')); ?></p>
        </div>
        <address>
            <span><?= e($contact['address']); ?></span>
            <a href="tel:<?= e(preg_replace('/\D+/', '', $contact['phone_primary'])); ?>"><?= e($contact['phone_primary']); ?></a>
            <a href="mailto:<?= e($contact['email']); ?>"><?= e($contact['email']); ?></a>
        </address>
        <div class="footer-actions">
            <a href="admin.php">Admin</a>
            <a href="confirmation.php">Check registration</a>
        </div>
    </footer>

    <script src="assets/js/app.js"></script>
</body>
</html>
