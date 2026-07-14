<?php
require __DIR__ . '/app/helpers.php';

$contact = site_config('contact');
$id = strtoupper(trim((string) ($_GET['id'] ?? $_POST['id'] ?? '')));
$record = $id !== '' ? find_enrollment($id) : null;
$whatsAppMessage = $record
    ? 'Hello Lomket, I submitted my receipt. My tracking ID is ' . $record['id'] . '.'
    : 'Hello Lomket, I want to check my course registration.';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registration Status | Lomket Computer Institute</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,700;9..144,900&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="assets/img/lomket-favicon-32.png" sizes="32x32" type="image/png">
    <link rel="icon" href="assets/img/lomket-favicon-192.png" sizes="192x192" type="image/png">
    <link rel="apple-touch-icon" href="assets/img/lomket-icon-512.png">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="status-page">
    <header class="site-header compact">
        <a class="brand" href="index.php">
            <img src="assets/img/lomket-header-mark.png" alt="Lomket logo mark">
            <span><strong>Lomket</strong><small>Registration status</small></span>
        </a>
        <nav class="site-nav visible">
            <a href="index.php#apply">Register</a>
            <a href="index.php#courses">Courses</a>
            <a href="admin.php">Admin</a>
        </nav>
    </header>

    <main class="status-shell">
        <section class="status-card reveal">
            <p class="eyebrow">Receipt confirmation</p>
            <?php if ($record): ?>
                <h1>Receipt sent for confirmation.</h1>
                <p class="lead">Thank you, <?= e($record['full_name']); ?>. Your transfer receipt has been received and is waiting for Lomket admin review.</p>

                <div class="tracking-box">
                    <span>Tracking ID</span>
                    <strong><?= e($record['id']); ?></strong>
                </div>

                <dl class="status-list">
                    <div>
                        <dt>Status</dt>
                        <dd><span class="badge"><?= e($record['status']); ?></span></dd>
                    </div>
                    <div>
                        <dt>Course</dt>
                        <dd><?= e($record['course_title']); ?></dd>
                    </div>
                    <div>
                        <dt>Learning mode</dt>
                        <dd><?= e($record['learning_mode']); ?></dd>
                    </div>
                    <div>
                        <dt>Preferred schedule</dt>
                        <dd><?= e($record['schedule']); ?></dd>
                    </div>
                </dl>

                <?php if (!empty($record['admin_note']) || !empty($record['class_details']) || !empty($record['zoom_link'])): ?>
                    <div class="admin-message">
                        <h2>Message from Lomket</h2>
                        <?php if (!empty($record['admin_note'])): ?><p><?= nl2br(e($record['admin_note'])); ?></p><?php endif; ?>
                        <?php if (!empty($record['class_details'])): ?><p><?= nl2br(e($record['class_details'])); ?></p><?php endif; ?>
                        <?php if (!empty($record['zoom_link'])): ?><a class="button secondary" href="<?= e($record['zoom_link']); ?>" target="_blank" rel="noopener">Open Zoom class link</a><?php endif; ?>
                    </div>
                <?php endif; ?>

                <div class="next-steps">
                    <h2>What happens next?</h2>
                    <ol>
                        <li>Lomket reviews your bank transfer receipt.</li>
                        <li>If confirmed, your physical class details or Zoom link will be sent to you.</li>
                        <li>If the receipt is unclear, admin will contact you using your phone or email.</li>
                    </ol>
                </div>
            <?php elseif ($id !== ''): ?>
                <h1>We could not find that tracking ID.</h1>
                <p class="lead">Please check the ID and try again, or contact Lomket with your payment details.</p>
            <?php else: ?>
                <h1>Check your registration status.</h1>
                <p class="lead">Enter the tracking ID you received after uploading your transfer receipt.</p>
            <?php endif; ?>

            <form class="lookup-form" action="confirmation.php" method="get">
                <label>
                    <span>Tracking ID</span>
                    <input type="text" name="id" value="<?= e($id); ?>" placeholder="Example: LOM-20260714-ABC123">
                </label>
                <button class="button primary" type="submit">Check status</button>
            </form>

            <div class="status-actions">
                <a class="button ghost" href="index.php">Back to website</a>
                <a class="button secondary" href="<?= e(whatsapp_link($whatsAppMessage)); ?>">Message on WhatsApp</a>
            </div>
        </section>
    </main>

    <footer class="mini-footer">
        <span><?= e($contact['phone_primary']); ?></span>
        <span><?= e($contact['email']); ?></span>
    </footer>
    <script src="assets/js/app.js"></script>
</body>
</html>
