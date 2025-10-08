<?php
// Global configuration

declare(strict_types=1);

// Update these for your environment
const DB_HOST = '127.0.0.1';
const DB_NAME = 'ecom_db';
const DB_USER = 'root';
const DB_PASS = '';
const BASE_URL = '/Ecom'; // Adjust if your folder name differs
const APP_NAME = 'MASTER PRINTER';

// Email (mail())
// On Windows, PHP mail() uses php.ini settings: SMTP, smtp_port. Please set them in php.ini.
// These are used for From headers.
const SMTP_FROM = 'no-reply@example.com';
const SMTP_FROM_NAME = 'MyStore';

// Set default timezone
@date_default_timezone_set('Asia/Kolkata');

// Sessions
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Error reporting (dev)
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
