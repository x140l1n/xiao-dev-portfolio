<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;
use Monolog\Logger;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;
use Monolog\Processor\UidProcessor;
use Monolog\Handler\RotatingFileHandler;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

error_reporting($_ENV['APP_ENV'] === 'local' ? E_ALL : E_ERROR & ~E_DEPRECATED & ~E_STRICT & ~E_NOTICE);

ini_set('display_errors', 0);

// CORS headers - allow all origins since API returns no sensitive data
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit();
}

const RESPONSES = [
    'success' => [
        'status' => 1,
        'message' => 'Sent successfully. Thank you for contacting me! 😊',
        'http_code' => 200
    ],
    'error' => [
        'status' => 0,
        'message' => 'Error sending the message.',
        'http_code' => 500
    ],
    'empty' => [
        'status' => -1,
        'message' => 'There are empty fields.',
        'http_code' => 422
    ],
    'invalid_email' => [
        'status' => -1,
        'message' => 'The email is invalid.',
        'http_code' => 422
    ],
    'invalid_recaptcha' => [
        'status' => -2,
        'message' => 'The reCAPTCHA is invalid.',
        'http_code' => 422
    ],
    'recaptcha_not_completed' => [
        'status' => -2,
        'message' => 'The reCAPTCHA has not been completed.',
        'http_code' => 422
    ],
    'invalid_request' => [
        'status' => -1,
        'message' => 'Invalid request.',
        'http_code' => 400
    ]
];

const RECAPTCHA_ACTION = 'contactme';

const RECAPTCHA_DEFAULT_MIN_SCORE = 0.5;

$logs_dir = __DIR__ . '/logs';

// Create logs directory if it doesn't exist
if (!is_dir($logs_dir)) {
    mkdir($logs_dir, 0755, true);
}

$settings_logger = [
    'name' => $_ENV['APP_NAME'],
    'path' => $logs_dir . '/app.log',
    'maxFiles' => 5,
    'level' => $_ENV['APP_ENV'] === 'local' ? Logger::DEBUG : Logger::ERROR
];

$logger = new Logger($settings_logger['name']);
$logger->pushProcessor(new UidProcessor());
$logger->pushHandler(new RotatingFileHandler($settings_logger['path'], $settings_logger['maxFiles'], $settings_logger['level']));

set_error_handler(function ($errno, $errstr, $errfile, $errline) {
    return handleErrorException($errno, 'From error handler: ' . $errstr, $errfile, $errline);
});

set_exception_handler(function ($exception) {
    return handleErrorException($exception->getCode(), 'From exception handler: ' . $exception->getMessage(), $exception->getFile(), $exception->getLine());
});

function handleErrorException($errno, $errstr, $errfile, $errline)
{
    global $logger;

    while (ob_get_level()) {
        ob_end_clean();
    }

    $logger->error('Error: ' . $errstr, ['file' => $errfile, 'line' => $errline]);

    http_response_code(RESPONSES['error']['http_code']);

    echo json_encode(RESPONSES['error'], JSON_UNESCAPED_UNICODE);

    exit();
}

$response = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send'])) {
    $response = sendEmail();
} else {
    $response = RESPONSES['invalid_request'];
}

/**
 * Escape a value so it is rendered as text inside the email HTML body.
 *
 * @param string $value
 * @return string
 */
function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Verify a reCAPTCHA v3 token with Google.
 *
 * @param string $token
 * @return bool|null True if the token is valid, false if it is not, null if it could not be verified.
 */
function verifyRecaptcha(string $token): ?bool
{
    global $logger;

    $ch = curl_init($_ENV['RECAPTCHA_URL_VERIFY']);

    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query([
            'secret' => $_ENV['RECAPTCHA_V3_SECRET_KEY'],
            'response' => $token
        ]),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 10
    ]);

    $response = curl_exec($ch);
    $curl_error = curl_error($ch);

    if ($response === false) {
        $logger->error('Error verifying reCAPTCHA: ' . $curl_error);

        return null;
    }

    $recaptcha = json_decode($response);

    if (!is_object($recaptcha)) {
        $logger->error('Error verifying reCAPTCHA: invalid response.');

        return null;
    }

    $min_score = is_numeric($_ENV['RECAPTCHA_MIN_SCORE'] ?? null)
        ? (float) $_ENV['RECAPTCHA_MIN_SCORE']
        : RECAPTCHA_DEFAULT_MIN_SCORE;

    $allowed_hostnames = array_filter(array_map('strtolower', array_map('trim', explode(',', $_ENV['RECAPTCHA_ALLOWED_HOSTNAMES'] ?? ''))));

    return ($recaptcha->success ?? false) === true
        && ($recaptcha->action ?? '') === RECAPTCHA_ACTION
        && (float) ($recaptcha->score ?? 0) >= $min_score
        && (!$allowed_hostnames || in_array(strtolower($recaptcha->hostname ?? ''), $allowed_hostnames, true));
}

/**
 * Send an email.
 * 
 * @return array<string, mixed>
 */
function sendEmail(): array
{
    global $logger;

    $from = $_POST['from'] ?? '';
    $firstname = $_POST['firstname'] ?? '';
    $lastname = $_POST['lastname'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $message = $_POST['message'] ?? '';
    $g_recaptcha_response = $_POST['g-recaptcha-response'] ?? '';

    if (!strlen($from) || !strlen($firstname) || !strlen($lastname) || !strlen($subject) || !strlen($message)) {
        return RESPONSES['empty'];
    }

    if (!($from = filter_var($from, FILTER_VALIDATE_EMAIL))) {
        return RESPONSES['invalid_email'];
    }

    if (!strlen($g_recaptcha_response)) {
        return RESPONSES['recaptcha_not_completed'];
    }

    $is_recaptcha_valid = verifyRecaptcha($g_recaptcha_response);

    if ($is_recaptcha_valid === null) {
        return RESPONSES['error'];
    }

    if (!$is_recaptcha_valid) {
        return RESPONSES['invalid_recaptcha'];
    }

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->SMTPDebug = SMTP::DEBUG_OFF;
        $mail->Host = $_ENV['CONTACT_MAIL_HOST'];
        $mail->SMTPAuth = $_ENV['CONTACT_MAIL_AUTH'];
        $mail->Username = $_ENV['CONTACT_MAIL_FROM'];
        $mail->Password = $_ENV['CONTACT_MAIL_PASSWORD'];
        $mail->SMTPSecure = $_ENV['CONTACT_MAIL_SECURE'];
        $mail->Port = $_ENV['CONTACT_MAIL_PORT'];
        $mail->CharSet = 'UTF-8';
        $mail->isHTML(true);
        $mail->setFrom($_ENV['CONTACT_MAIL_FROM'], $_ENV['APP_NAME']);

        foreach (explode(';', $_ENV['CONTACT_MAIL_TO']) as $email) {
            $mail->addAddress($email);
        }

        $host = escapeHtml($_SERVER['HTTP_HOST'] ?? '');

        $mail->Subject = $subject;
        $mail->Body = '
            <html>
            <body>
                <p style=\'font-family: Arial, sans-serif; font-size: 14px;\'><strong>First name:</strong><br>' . escapeHtml($firstname) . '</p>
                <p style=\'font-family: Arial, sans-serif; font-size: 14px;\'><strong>Last name:</strong><br>' . escapeHtml($lastname) . '</p>
                <p style=\'font-family: Arial, sans-serif; font-size: 14px;\'><strong>Email:</strong><br>' . escapeHtml($from) . '</p>
                <p style=\'font-family: Arial, sans-serif; font-size: 14px;\'><strong>Message:</strong><br>' . nl2br(escapeHtml(mb_convert_encoding($message, 'UTF-8', 'auto'))) . '</p>
                <p style=\'font-family: Arial, sans-serif; font-size: 14px;\'><em>This message was sent from the website \'<a href=\'' . $host . '\'>' . $host . '</a>\'.</em></p>
            </body>
            </html>
        ';

        if (!$mail->send()) {
            throw new Exception($mail->ErrorInfo);
        }
    } catch (Exception $e) {
        $logger->error('Error: ' . $e->getMessage());

        return RESPONSES['error'];
    }

    return RESPONSES['success'];
}

http_response_code($response['http_code']);

echo json_encode($response, JSON_UNESCAPED_UNICODE);
