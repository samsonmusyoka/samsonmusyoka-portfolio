<?php
declare(strict_types=1);

return [
    'app_name' => 'Samson Musyoka',
    'app_env' => getenv('APP_ENV') ?: 'production',
    'app_debug' => filter_var(getenv('APP_DEBUG') ?: false, FILTER_VALIDATE_BOOL),
    'base_url' => rtrim(getenv('APP_URL') ?: 'https://samsonmusyoka.dev', '/'),
    'timezone' => 'Africa/Nairobi',
    'db' => [
        'driver' => getenv('DB_DRIVER') ?: 'mysql',
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'port' => getenv('DB_PORT') ?: '3306',
        'database' => getenv('DB_NAME') ?: 'portfolio',
        'username' => getenv('DB_USER') ?: 'portfolio',
        'password' => getenv('DB_PASSWORD') ?: '',
        'charset' => 'utf8mb4',
    ],
    'session' => [
        'name' => 'sm_portfolio_session',
        'lifetime' => 7200,
        'secure' => filter_var(getenv('SESSION_SECURE') ?: false, FILTER_VALIDATE_BOOL),
    ],
    'mail' => [
        'enabled' => filter_var(getenv('MAIL_ENABLED') ?: false, FILTER_VALIDATE_BOOL),
        'from' => getenv('MAIL_FROM') ?: 'hello@samsonmusyoka.dev',
        'to' => getenv('MAIL_TO') ?: 'hello@samsonmusyoka.dev',
    ],
    'security' => [
        'contact_max_per_hour' => 5,
        'login_max_attempts' => 5,
        'login_lockout_seconds' => 60,
        'csrf_key' => getenv('CSRF_KEY') ?: 'change-this-csrf-secret-in-production',
    ],
    'cache' => ['ttl' => 600, 'enabled' => true],
    'profile' => [
        'name' => 'Samson Musyoka',
        'role' => 'Cloud Engineer, Automation Expert & ICT Consultant',
        'email' => 'hello@samsonmusyoka.dev',
        'phone' => '+254700000000',
        'location' => 'Kenya',
        'availability' => 'Available for select projects',
        'linkedin' => 'https://www.linkedin.com/in/samsonmusyoka',
        'github' => 'https://github.com/samsonmusyoka',
        'x' => 'https://x.com/samsonmusyoka',
        'youtube' => 'https://www.youtube.com/@samsonmusyoka',
        'credly' => 'https://www.credly.com/users/samsonmusyoka',
    ],
];
