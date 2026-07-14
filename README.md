# Lomket Computer Institute Website

This folder contains the Lomket Computer Institute website for Hostinger or any normal PHP shared hosting account.

The site includes:

- Public homepage with courses, physical classes, Zoom classes, payment instructions, and registration form.
- Bank-transfer receipt upload.
- Student tracking page.
- Admin dashboard for reviewing receipts, changing statuses, adding class details, and adding Zoom links.
- Admin password change inside the dashboard.
- Optional email notifications using PHP `mail()`.

## Admin Login

Default admin URL:

```text
/admin.php
```

Default login:

```text
Username: admin
Password: change-this-password
```

Important: change this immediately after first login.

How to change it:

1. Open `/admin.php`.
2. Log in with the default details above.
3. Find the `Admin account` section.
4. Enter the current password.
5. Enter a new password and confirmation.
6. Click `Update admin login`.

The new password is saved as a secure hash in:

```text
storage/admin.json
```

Do not edit `storage/admin.json` manually unless you know what you are doing.

If you ever lock yourself out, delete `storage/admin.json` from the server file manager. The login will fall back to the default details in `app/config.php`, then you can log in and set a new password again.

## Hostinger Upload

Upload the contents of this folder into the document root of your subdomain.

Example Hostinger paths:

```text
public_html/lomket/
public_html/subdomain-name/
```

Recommended PHP version:

```text
PHP 8.1 or newer
```

PHP 8.3 was used for local testing.

## GitHub Version Control And Hostinger Updates

This project is prepared for GitHub version control at:

```text
https://github.com/akinsolasco/lomket.git
```

Recommended branch:

```text
main
```

If Hostinger Git deployment is available on your hosting plan, connect Hostinger to the GitHub repository above and deploy from the `main` branch into the subdomain document root.

For future updates from this computer:

```powershell
git add .
git commit -m "Describe the update"
git push origin main
```

Then deploy/pull the latest version from Hostinger hPanel if automatic deployment is not enabled.

Do not commit live private data. The `.gitignore` file excludes:

```text
storage/admin.json
storage/receipts/
Lomket_Hostinger_Upload/
Lomket_Hostinger_Upload.zip
local preview screenshots
```

This means student receipts and the changed admin password stay on the live server instead of being pushed to GitHub.

## Required Writable Folders

These folders/files must be writable by PHP:

```text
storage/
storage/enrollments.json
storage/receipts/
```

Hostinger usually handles this automatically. If uploads or admin password changes fail, check file permissions in Hostinger File Manager.

Suggested permissions:

```text
Folders: 755
Files: 644
```

If that does not allow uploads on your hosting account, set `storage/` and `storage/receipts/` to `775`.

## Main Configuration

Edit this file before going live:

```text
app/config.php
```

Update these values:

```php
'site_url' => 'https://your-subdomain.example.com',
```

Set it to the real subdomain URL.

Update contact details:

```php
'contact' => [
    'phone_primary' => '+234 8033 843 442',
    'phone_secondary' => '0802 752 6226',
    'phone_alt' => '0708 490 3195',
    'email' => 'info@lomket.com',
    'whatsapp' => '2348033843442',
    'address' => '12, Olutunmbi Avenue, Temidire Quarters, Ibafo, Ogun State, Nigeria.',
],
```

Update bank transfer details:

```php
'bank' => [
    'bank_name' => 'Update bank name in app/config.php',
    'account_name' => 'Lomket Computer Institute',
    'account_number' => '0000000000',
    'payment_note' => 'Use the student full name as the transfer narration.',
],
```

Do not leave the bank name or account number as placeholders before launch.

## Email Notifications

Email notifications are included but turned off by default.

They use PHP `mail()`, which can work on Hostinger when the sender email belongs to your domain.

Email config is in:

```text
app/config.php
```

Default:

```php
'email' => [
    'enabled' => false,
    'admin_email' => 'info@lomket.com',
    'from_email' => 'no-reply@lomket.com',
    'from_name' => 'Lomket Computer Institute',
    'send_admin_notice' => true,
    'send_student_receipt' => true,
    'send_status_update' => true,
],
```

To enable email:

```php
'enabled' => true,
```

Recommended Hostinger email setup:

1. Create a domain email address in Hostinger, for example `no-reply@yourdomain.com`.
2. Set `from_email` to that domain email.
3. Set `admin_email` to the email address that should receive new registration alerts.
4. Set `site_url` to the live subdomain so email links point to the correct website.
5. Test registration and status-update emails after upload.

If Hostinger blocks PHP `mail()` or messages go to spam, keep `enabled` as `false` and use the admin dashboard plus WhatsApp. SMTP sending is not currently built into this version.

## Student Flow

1. Student chooses a course.
2. Student confirms the current fee with Lomket.
3. Student pays by bank transfer.
4. Student fills the registration form and uploads the receipt.
5. The site gives a tracking ID.
6. Admin reviews the receipt in `/admin.php`.
7. Admin updates the status and adds class details or Zoom link.
8. Student checks status on `/confirmation.php`.

## Important Pages

```text
index.php                 Public website and registration form
process-enrollment.php    Form handler and receipt upload
confirmation.php          Student tracking page
admin.php                 Admin dashboard
receipt.php               Protected receipt viewer for admin
app/config.php            Contact, bank, admin default, email settings
app/data.php              Courses, schedules, FAQs, and admission steps
storage/                  Saved registrations, admin password hash, receipts
```

## Receipt Uploads

Allowed receipt file types:

```text
JPG, JPEG, PNG, WEBP, PDF
```

Default maximum file size:

```text
5MB
```

To change this, edit:

```php
'uploads' => [
    'max_size_mb' => 5,
    'allowed_ext' => ['jpg', 'jpeg', 'png', 'webp', 'pdf'],
],
```

## Security Notes

The `storage/.htaccess` file blocks direct public access to receipts and JSON data on Apache hosting.

Receipts are only viewable from the admin dashboard through:

```text
receipt.php
```

Before launch:

1. Change the admin password.
2. Update bank account details.
3. Update `site_url`.
4. Confirm contact details.
5. Confirm `storage/` is writable.
6. Decide whether email notifications should stay disabled or be enabled.

## Local Preview

If PHP is installed locally, run:

```powershell
php -S localhost:8787
```

Then open:

```text
http://localhost:8787/index.php
```
