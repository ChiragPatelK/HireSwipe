<?php
/**
 * Centralised PDO MySQL Configuration & Connection for HireSwipe
 */
define('TP_DB_HOST', getenv('TP_DB_HOST') ?: '127.0.0.1');
define('TP_DB_PORT', getenv('TP_DB_PORT') ?: '3306');
define('TP_DB_NAME', getenv('TP_DB_NAME') ?: 'hireswipe_db');
define('TP_DB_USER', getenv('TP_DB_USER') ?: 'root');
define('TP_DB_PASS', getenv('TP_DB_PASS') !== false ? (string)getenv('TP_DB_PASS') : '');
define('TP_DB_CHARSET', 'utf8mb4');
define('TP_DEMO_MODE', getenv('TP_DEMO_MODE') !== '0' && in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1','::1'], true));
define('TP_RESET_BASE_URL', getenv('TP_RESET_BASE_URL') ?: 'http://localhost/HireSwipe');
define('TP_DEV_FIXED_OTP', getenv('TP_DEV_FIXED_OTP') ?: '123456');

// SMS Gateway Configuration for Mobile OTP Login ('twilio' | 'fast2sms' | 'msg91')
define('TP_SMS_PROVIDER', getenv('TP_SMS_PROVIDER') ?: '');
define('TP_TWILIO_SID', getenv('TP_TWILIO_SID') ?: '');
define('TP_TWILIO_TOKEN', getenv('TP_TWILIO_TOKEN') ?: '');
define('TP_TWILIO_FROM', getenv('TP_TWILIO_FROM') ?: '');
define('TP_FAST2SMS_API_KEY', getenv('TP_FAST2SMS_API_KEY') ?: '');
define('TP_MSG91_AUTHKEY', getenv('TP_MSG91_AUTHKEY') ?: '');
define('TP_MSG91_TEMPLATE_ID', getenv('TP_MSG91_TEMPLATE_ID') ?: '');


function tp_db(): PDO {
    date_default_timezone_set("Asia/Kolkata");
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=%s',
        TP_DB_HOST,
        TP_DB_PORT,
        TP_DB_NAME,
        TP_DB_CHARSET
    );

    $opts = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $pdo = new PDO($dsn, TP_DB_USER, TP_DB_PASS, $opts);
        $pdo->exec("SET time_zone = '+05:30'");
        return $pdo;
    } catch (PDOException $e) {
        error_log('HireSwipe PDO connection error: ' . $e->getMessage());
        throw new RuntimeException('Unable to connect to MySQL database "' . TP_DB_NAME . '". Please start MySQL in XAMPP and import database/hireswipe.sql.', 0, $e);
    }
}
