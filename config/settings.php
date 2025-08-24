<?php

return [
    // Toggle built‑in UI routes (set false if you only want programmatic use)
    'ui' => [
        'enabled' => true,
        'middleware' => ['web', 'auth'], // extend/replace as you like (e.g., add 'can:manage-settings')
        'prefix' => 'admin/settings',
        'route_name_prefix' => 'settings.',
    ],

    // Cache settings to avoid frequent DB calls
    'cache' => [
        'enabled' => true,
        'key' => 'rayhan.settings.all',
        'ttl' => 3600, // seconds
    ],

    // Form sections/fields rendered by the built‑in UI
    // Each field supports: type, label, key, placeholder, help, rules, options (for select), input_attr (array), wrapper_attr (array)
    'sections' => [
        'general' => [
            'title' => 'General',
            'icon'  => 'bi-gear',
            'fields' => [
                [
                    'type' => 'text',
                    'label' => 'Site Name',
                    'key' => 'site_name',
                    'placeholder' => 'My Awesome Site',
                    'help' => 'Your brand/site display name.',
                    'rules' => 'nullable|string|max:120',
                ],
                [
                    'type' => 'text',
                    'label' => 'Site Tagline',
                    'key' => 'site_tagline',
                    'placeholder' => 'Just another Laravel site',
                    'rules' => 'nullable|string|max:160',
                ],
                [
                    'type' => 'url',
                    'label' => 'Site URL',
                    'key' => 'site_url',
                    'placeholder' => 'https://example.com',
                    'rules' => 'nullable|url|max:255',
                ],
            ],
        ],

        'email' => [
            'title' => 'Email',
            'icon'  => 'bi-envelope',
            'fields' => [
                [
                    'type' => 'email',
                    'label' => 'Sender Address',
                    'key' => 'mail_from_address',
                    'placeholder' => 'noreply@example.com',
                    'rules' => 'nullable|email|max:190',
                ],
                [
                    'type' => 'text',
                    'label' => 'Sender Name',
                    'key' => 'mail_from_name',
                    'placeholder' => 'Your App',
                    'rules' => 'nullable|string|max:120',
                ],
                [
                    'type' => 'select',
                    'label' => 'Mail Driver',
                    'key' => 'mail_mailer',
                    'options' => [
                        'smtp' => 'SMTP',
                        'sendmail' => 'Sendmail',
                        'log' => 'Log',
                    ],
                    'rules' => 'nullable|in:smtp,sendmail,log',
                ],
                [
                    'type' => 'text',
                    'label' => 'SMTP Host',
                    'key' => 'mail_host',
                    'placeholder' => 'smtp.mailtrap.io',
                    'rules' => 'nullable|string|max:190',
                    'input_attr' => ['autocomplete' => 'off']
                ],
                [
                    'type' => 'number',
                    'label' => 'SMTP Port',
                    'key' => 'mail_port',
                    'placeholder' => '587',
                    'rules' => 'nullable|integer|min:1|max:65535',
                ],
                [
                    'type' => 'text',
                    'label' => 'SMTP Username',
                    'key' => 'mail_username',
                    'rules' => 'nullable|string|max:190',
                    'input_attr' => ['autocomplete' => 'off']
                ],
                [
                    'type' => 'password',
                    'label' => 'SMTP Password',
                    'key' => 'mail_password',
                    'rules' => 'nullable|string|max:190',
                ],
                [
                    'type' => 'text',
                    'label' => 'Encryption',
                    'key' => 'mail_encryption',
                    'placeholder' => 'tls',
                    'rules' => 'nullable|string|max:10',
                ],
            ],
        ],

        'social' => [
            'title' => 'Social',
            'icon'  => 'bi-people',
            'fields' => [
                [
                    'type' => 'url',
                    'label' => 'Facebook URL',
                    'key' => 'social_facebook',
                    'rules' => 'nullable|url|max:255',
                ],
                [
                    'type' => 'url',
                    'label' => 'Twitter/X URL',
                    'key' => 'social_twitter',
                    'rules' => 'nullable|url|max:255',
                ],
                [
                    'type' => 'url',
                    'label' => 'Instagram URL',
                    'key' => 'social_instagram',
                    'rules' => 'nullable|url|max:255',
                ],
                [
                    'type' => 'url',
                    'label' => 'YouTube URL',
                    'key' => 'social_youtube',
                    'rules' => 'nullable|url|max:255',
                ],
            ],
        ],

        'payment' => [
            'title' => 'Payment',
            'icon'  => 'bi-credit-card',
            'fields' => [
                [
                    'type' => 'select',
                    'label' => 'Default Gateway',
                    'key' => 'payment_default',
                    'options' => [
                        'stripe' => 'Stripe',
                        'paypal' => 'PayPal',
                        'sslcommerz' => 'SSLCommerz',
                    ],
                    'rules' => 'nullable|in:stripe,paypal,sslcommerz',
                ],
                // Stripe
                [
                    'type' => 'text',
                    'label' => 'Stripe Key',
                    'key' => 'stripe_key',
                    'rules' => 'nullable|string|max:255',
                ],
                [
                    'type' => 'password',
                    'label' => 'Stripe Secret',
                    'key' => 'stripe_secret',
                    'rules' => 'nullable|string|max:255',
                ],
                // PayPal
                [
                    'type' => 'text',
                    'label' => 'PayPal Client ID',
                    'key' => 'paypal_client_id',
                    'rules' => 'nullable|string|max:255',
                ],
                [
                    'type' => 'password',
                    'label' => 'PayPal Secret',
                    'key' => 'paypal_secret',
                    'rules' => 'nullable|string|max:255',
                ],
                // SSLCommerz (Bangladesh)
                [
                    'type' => 'text',
                    'label' => 'SSLCommerz Store ID',
                    'key' => 'sslcz_store_id',
                    'rules' => 'nullable|string|max:255',
                ],
                [
                    'type' => 'password',
                    'label' => 'SSLCommerz Store Password',
                    'key' => 'sslcz_store_passwd',
                    'rules' => 'nullable|string|max:255',
                ],
            ],
        ],
    ],
];
