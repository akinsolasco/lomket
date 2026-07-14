<?php

return [
    'site_name' => 'Lomket Computer Institute',
    'tagline' => 'Computer literacy for everyone, everywhere.',
    'timezone' => 'Africa/Lagos',
    'site_url' => 'https://your-subdomain.example.com',
    'contact' => [
        'phone_primary' => '+234 8033 843 442',
        'phone_secondary' => '0802 752 6226',
        'phone_alt' => '0708 490 3195',
        'email' => 'info@lomket.com',
        'whatsapp' => '2348033843442',
        'address' => '12, Olutunmbi Avenue, Temidire Quarters, Ibafo, Ogun State, Nigeria.',
    ],
    'bank' => [
        'bank_name' => 'Update bank name in app/config.php',
        'account_name' => 'Lomket Computer Institute',
        'account_number' => '0000000000',
        'payment_note' => 'Use the student full name as the transfer narration.',
    ],
    'admin' => [
        'username' => 'admin',
        'password' => 'change-this-password',
    ],
    'email' => [
        'enabled' => false,
        'admin_email' => 'info@lomket.com',
        'from_email' => 'no-reply@lomket.com',
        'from_name' => 'Lomket Computer Institute',
        'send_admin_notice' => true,
        'send_student_receipt' => true,
        'send_status_update' => true,
    ],
    'uploads' => [
        'max_size_mb' => 5,
        'allowed_ext' => ['jpg', 'jpeg', 'png', 'webp', 'pdf'],
    ],
];
