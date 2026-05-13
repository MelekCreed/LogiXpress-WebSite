<?php
require_once '../../../vendor/autoload.php';
require_once "../../../config/config.php"; 
require_once "../../../config/env.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();

    $mail->Host = app_env('MAIL_HOST', 'smtp.gmail.com');
    $mail->SMTPAuth = true;
    $mail->Username = app_env_required('MAIL_USERNAME');
    $mail->Password = app_env_required('MAIL_PASSWORD');
    $mail->SMTPSecure = app_env('MAIL_ENCRYPTION', PHPMailer::ENCRYPTION_STARTTLS);
    $mail->Port = (int) app_env('MAIL_PORT', '587');

    $mail->setFrom(
        app_env('MAIL_FROM_ADDRESS', $mail->Username),
        app_env('MAIL_FROM_NAME', 'Logixpress HR')
    );
    $mail->addAddress(
        app_env_required('MAIL_TEST_RECIPIENT'),
        app_env('MAIL_TEST_RECIPIENT_NAME', 'Test Recipient')
    );

    $mail->isHTML(true);
    $mail->Subject = 'Test Email';
    $mail->Body = '<p>This is a test email from PHPMailer using Outlook.</p>';

    $mail->send();
    echo 'Email sent successfully.';
} catch (Exception $e) {
    echo "Email failed. Error: {$mail->ErrorInfo}";
}
?>
