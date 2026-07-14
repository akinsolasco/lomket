<?php
require __DIR__ . '/app/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('index.php#apply');
}

if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
    flash_set('form_errors', ['Your session expired. Please submit the form again.']);
    redirect_to('index.php#apply');
}

if (!empty($_POST['website'])) {
    redirect_to('index.php');
}

$fields = [
    'full_name' => trim((string) ($_POST['full_name'] ?? '')),
    'phone' => trim((string) ($_POST['phone'] ?? '')),
    'email' => trim((string) ($_POST['email'] ?? '')),
    'course' => trim((string) ($_POST['course'] ?? '')),
    'learning_mode' => trim((string) ($_POST['learning_mode'] ?? '')),
    'schedule' => trim((string) ($_POST['schedule'] ?? '')),
    'amount_paid' => trim((string) ($_POST['amount_paid'] ?? '')),
    'transfer_reference' => trim((string) ($_POST['transfer_reference'] ?? '')),
    'message' => trim((string) ($_POST['message'] ?? '')),
    'consent' => isset($_POST['consent']) ? '1' : '',
];

$errors = [];

if ($fields['full_name'] === '') {
    $errors[] = 'Full name is required.';
}

if ($fields['phone'] === '') {
    $errors[] = 'Phone or WhatsApp number is required.';
}

if (!filter_var($fields['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'A valid email address is required.';
}

$course = course_by_slug($fields['course']);
if ($course === null) {
    $errors[] = 'Please select a valid course.';
}

if ($fields['learning_mode'] === '') {
    $errors[] = 'Please choose a learning mode.';
}

if ($fields['schedule'] === '') {
    $errors[] = 'Please choose a preferred schedule.';
}

if ($fields['amount_paid'] === '') {
    $errors[] = 'Please enter the amount paid.';
}

if ($fields['consent'] !== '1') {
    $errors[] = 'Please confirm that you understand the receipt review process.';
}

$upload = $_FILES['receipt'] ?? null;
$uploadConfig = site_config('uploads');
$maxBytes = (int) ($uploadConfig['max_size_mb'] ?? 5) * 1024 * 1024;
$allowedExt = $uploadConfig['allowed_ext'] ?? ['jpg', 'jpeg', 'png', 'webp', 'pdf'];

if (!$upload || ($upload['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
    $errors[] = 'Please upload your transfer receipt.';
} elseif (($upload['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
    $errors[] = 'The receipt upload failed. Please try again.';
} else {
    if (($upload['size'] ?? 0) > $maxBytes) {
        $errors[] = 'Receipt file is too large. Maximum allowed size is ' . (int) ($uploadConfig['max_size_mb'] ?? 5) . 'MB.';
    }

    $extension = strtolower(pathinfo((string) ($upload['name'] ?? ''), PATHINFO_EXTENSION));
    if (!in_array($extension, $allowedExt, true)) {
        $errors[] = 'Receipt must be one of these file types: ' . implode(', ', $allowedExt) . '.';
    }
}

if (!empty($errors)) {
    flash_set('form_errors', $errors);
    flash_set('old', $fields);
    redirect_to('index.php#apply');
}

$trackingId = generate_tracking_id();
$receiptFile = $trackingId . '.' . strtolower(pathinfo((string) $upload['name'], PATHINFO_EXTENSION));
$receiptPath = storage_path('receipts' . DIRECTORY_SEPARATOR . $receiptFile);

if (!move_uploaded_file((string) $upload['tmp_name'], $receiptPath)) {
    flash_set('form_errors', ['Could not save the uploaded receipt. Please contact Lomket or try again.']);
    flash_set('old', $fields);
    redirect_to('index.php#apply');
}

$records = load_enrollments();
$records[] = [
    'id' => $trackingId,
    'created_at' => date('c'),
    'status' => 'Pending confirmation',
    'full_name' => $fields['full_name'],
    'phone' => $fields['phone'],
    'email' => $fields['email'],
    'course_slug' => $fields['course'],
    'course_title' => $course['title'],
    'learning_mode' => $fields['learning_mode'],
    'schedule' => $fields['schedule'],
    'amount_paid' => $fields['amount_paid'],
    'transfer_reference' => $fields['transfer_reference'],
    'message' => $fields['message'],
    'receipt_file' => $receiptFile,
    'admin_note' => '',
    'zoom_link' => '',
    'class_details' => '',
    'updated_at' => date('c'),
];

if (!save_enrollments($records)) {
    @unlink($receiptPath);
    flash_set('form_errors', ['Could not save your registration. Please contact Lomket directly.']);
    flash_set('old', $fields);
    redirect_to('index.php#apply');
}

notify_new_enrollment(end($records));

redirect_to('confirmation.php?id=' . rawurlencode($trackingId));
