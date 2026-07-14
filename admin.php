<?php
require __DIR__ . '/app/helpers.php';

$loginError = '';
$notice = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'login') {
        if (verify_admin_credentials(trim((string) ($_POST['username'] ?? '')), (string) ($_POST['password'] ?? ''))) {
            $_SESSION['admin_logged_in'] = true;
            redirect_to('admin.php');
        }

        $loginError = 'Invalid admin login details.';
    }

    if ($action === 'logout') {
        unset($_SESSION['admin_logged_in']);
        redirect_to('admin.php');
    }

    if ($action === 'update' && admin_is_logged_in()) {
        if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
            $notice = 'Security check failed. Please try again.';
        } else {
            $records = load_enrollments();
            $updatedRecord = null;
            foreach ($records as &$record) {
                if (($record['id'] ?? '') === ($_POST['id'] ?? '')) {
                    $record['status'] = trim((string) ($_POST['status'] ?? $record['status']));
                    $record['admin_note'] = trim((string) ($_POST['admin_note'] ?? ''));
                    $record['class_details'] = trim((string) ($_POST['class_details'] ?? ''));
                    $record['zoom_link'] = trim((string) ($_POST['zoom_link'] ?? ''));
                    $record['updated_at'] = date('c');
                    $updatedRecord = $record;
                    $notice = 'Registration ' . $record['id'] . ' updated.';
                    break;
                }
            }
            unset($record);
            $saved = save_enrollments($records);

            if (!$saved) {
                $notice = 'Could not save the registration update. Check that the storage folder is writable.';
            } elseif ($updatedRecord !== null) {
                notify_status_update($updatedRecord);
            }
        }
    }

    if ($action === 'change_password' && admin_is_logged_in()) {
        if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
            $notice = 'Security check failed. Please try again.';
        } else {
            $username = trim((string) ($_POST['username'] ?? current_admin_username()));
            $currentPassword = (string) ($_POST['current_password'] ?? '');
            $newPassword = (string) ($_POST['new_password'] ?? '');
            $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

            if ($username === '') {
                $notice = 'Admin username cannot be empty.';
            } elseif (!verify_admin_credentials(current_admin_username(), $currentPassword)) {
                $notice = 'Current admin password is not correct.';
            } elseif (strlen($newPassword) < 8) {
                $notice = 'New admin password must be at least 8 characters.';
            } elseif ($newPassword !== $confirmPassword) {
                $notice = 'New admin password and confirmation do not match.';
            } elseif (save_admin_account($username, $newPassword)) {
                $notice = 'Admin login details updated. Use the new username and password next time.';
            } else {
                $notice = 'Could not update admin login details. Check that the storage folder is writable.';
            }
        }
    }
}

$records = load_enrollments();
$adminAccount = load_admin_account();
usort($records, function ($a, $b) {
    return strcmp($b['created_at'] ?? '', $a['created_at'] ?? '');
});

$statusOptions = [
    'Pending confirmation',
    'Confirmed - class details sent',
    'Needs clearer receipt',
    'Payment not found',
    'Completed',
    'Cancelled',
];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin | Lomket Computer Institute</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,700;9..144,900&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="assets/img/lomket-favicon-32.png" sizes="32x32" type="image/png">
    <link rel="icon" href="assets/img/lomket-favicon-192.png" sizes="192x192" type="image/png">
    <link rel="apple-touch-icon" href="assets/img/lomket-icon-512.png">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="admin-page">
    <header class="site-header compact">
        <a class="brand" href="index.php">
            <img src="assets/img/lomket-header-mark.png" alt="Lomket logo mark">
            <span><strong>Lomket</strong><small>Admin desk</small></span>
        </a>
        <nav class="site-nav visible">
            <a href="index.php">Website</a>
            <a href="confirmation.php">Status page</a>
        </nav>
    </header>

    <main class="admin-shell">
        <?php if (!admin_is_logged_in()): ?>
            <section class="login-card reveal">
                <p class="eyebrow">Private area</p>
                <h1>Admin login</h1>
                <p>Review transfer receipts, confirm registrations, and add Zoom or physical class details.</p>
                <?php if ($loginError): ?><div class="form-alert"><?= e($loginError); ?></div><?php endif; ?>
                <form method="post">
                    <input type="hidden" name="action" value="login">
                    <label>
                        <span>Username</span>
                        <input type="text" name="username" required>
                    </label>
                    <label>
                        <span>Password</span>
                        <input type="password" name="password" required>
                    </label>
                    <button class="button primary wide" type="submit">Log in</button>
                </form>
                <p class="small-note">Default login: username <code>admin</code>, password <code>change-this-password</code>. Change it immediately after first login.</p>
            </section>
        <?php else: ?>
            <section class="admin-top reveal">
                <div>
                    <p class="eyebrow">Receipt dashboard</p>
                    <h1><?= count($records); ?> registration<?= count($records) === 1 ? '' : 's'; ?></h1>
                    <p>Use this area to review uploaded receipts and update what students see on their tracking page.</p>
                </div>
                <form method="post">
                    <input type="hidden" name="action" value="logout">
                    <button class="button ghost" type="submit">Log out</button>
                </form>
            </section>

            <?php if ($notice): ?><div class="notice"><?= e($notice); ?></div><?php endif; ?>
            <?php if (admin_uses_default_password()): ?>
                <div class="form-alert">Important: this site is still using the default admin password. Change it before uploading to Hostinger or immediately after first login.</div>
            <?php endif; ?>

            <section class="admin-record account-card reveal">
                <div>
                    <p class="eyebrow">Admin account</p>
                    <h2>Change admin password</h2>
                    <p>Update the admin username and password from here. The new password is saved as a secure hash in protected storage.</p>
                </div>
                <form class="account-form" method="post">
                    <input type="hidden" name="action" value="change_password">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">
                    <label>
                        <span>Admin username</span>
                        <input type="text" name="username" value="<?= e($adminAccount['username'] ?? 'admin'); ?>" required>
                    </label>
                    <label>
                        <span>Current password</span>
                        <input type="password" name="current_password" autocomplete="current-password" required>
                    </label>
                    <label>
                        <span>New password</span>
                        <input type="password" name="new_password" autocomplete="new-password" minlength="8" required>
                    </label>
                    <label>
                        <span>Confirm new password</span>
                        <input type="password" name="confirm_password" autocomplete="new-password" minlength="8" required>
                    </label>
                    <button class="button secondary" type="submit">Update admin login</button>
                </form>
            </section>

            <section class="admin-records">
                <?php if (empty($records)): ?>
                    <article class="empty-state">
                        <h2>No registrations yet.</h2>
                        <p>When students submit their transfer receipt, entries will appear here.</p>
                    </article>
                <?php endif; ?>

                <?php foreach ($records as $record): ?>
                    <article class="admin-record reveal">
                        <div class="record-summary">
                            <div>
                                <span class="badge"><?= e($record['status'] ?? 'Pending confirmation'); ?></span>
                                <h2><?= e($record['full_name'] ?? 'Unnamed student'); ?></h2>
                                <p><?= e($record['course_title'] ?? 'Course not set'); ?> / <?= e($record['learning_mode'] ?? ''); ?></p>
                            </div>
                            <dl>
                                <div><dt>ID</dt><dd><?= e($record['id'] ?? ''); ?></dd></div>
                                <div><dt>Phone</dt><dd><?= e($record['phone'] ?? ''); ?></dd></div>
                                <div><dt>Email</dt><dd><?= e($record['email'] ?? ''); ?></dd></div>
                                <div><dt>Paid</dt><dd><?= e($record['amount_paid'] ?? ''); ?></dd></div>
                                <div><dt>Reference</dt><dd><?= e($record['transfer_reference'] ?? ''); ?></dd></div>
                                <div><dt>Submitted</dt><dd><?= e(date('M j, Y g:ia', strtotime($record['created_at'] ?? 'now'))); ?></dd></div>
                            </dl>
                            <div class="record-actions">
                                <a class="button secondary" href="receipt.php?id=<?= e(rawurlencode($record['id'] ?? '')); ?>" target="_blank" rel="noopener">View receipt</a>
                                <a class="button ghost" href="confirmation.php?id=<?= e(rawurlencode($record['id'] ?? '')); ?>" target="_blank" rel="noopener">Student view</a>
                            </div>
                        </div>
                        <form class="record-form" method="post">
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">
                            <input type="hidden" name="id" value="<?= e($record['id'] ?? ''); ?>">
                            <label>
                                <span>Status</span>
                                <select name="status">
                                    <?php foreach ($statusOptions as $status): ?>
                                        <option <?= ($record['status'] ?? '') === $status ? 'selected' : ''; ?>><?= e($status); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </label>
                            <label>
                                <span>Admin note</span>
                                <textarea name="admin_note" rows="3" placeholder="Example: Payment confirmed. Welcome to class."><?= e($record['admin_note'] ?? ''); ?></textarea>
                            </label>
                            <label>
                                <span>Class details</span>
                                <textarea name="class_details" rows="3" placeholder="Example: Physical class starts Monday, 10am."><?= e($record['class_details'] ?? ''); ?></textarea>
                            </label>
                            <label>
                                <span>Zoom link if online</span>
                                <input type="url" name="zoom_link" value="<?= e($record['zoom_link'] ?? ''); ?>" placeholder="https://zoom.us/j/...">
                            </label>
                            <button class="button primary" type="submit">Save update</button>
                        </form>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>
    <script src="assets/js/app.js"></script>
</body>
</html>
