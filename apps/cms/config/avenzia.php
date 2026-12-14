<?php

return [
    'version' => '0.1.0-alpha',
    'installed' => false,
    'setup_secret' => env('AVENZIA_SETUP_TOKEN'),
    'registration' => env('AVENZIA_REGISTRATION', true),
    'name' => env('AVENZIA_NAME', 'Avenzia Socials'),
];
