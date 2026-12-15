<?php
 
//
// YOU NEED LARAGON MAILPIT RUNNING
// To see your emails go to:
// http://localhost:8025/
//
 
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
 
require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';
 
$mail = new PHPMailer(true);
 
try {
    // Server settings for Mailpit
    $mail->isSMTP();
    $mail->Host       = '127.0.0.1';
    $mail->Port       = 1025;
    $mail->SMTPAuth   = false;
    $mail->SMTPSecure = false;
 
    // Optional: Enable verbose debug output during testing
    $mail->Timeout   = 10;
    $mail->SMTPDebug = \PHPMailer\PHPMailer\SMTP::DEBUG_SERVER;
 
    // Recipients (any test address works with Mailpit)
    $mail->setFrom('noreply@example.test', 'Test Sender');
    $mail->addAddress('student@example.test', 'Test Recipient');
 
    // Content
    $mail->isHTML(true);
    $mail->Subject = 'Mailpit Test Email via PHPMailer';
    $mail->Body    = '<p>This is a <strong>test email</strong> sent via PHPMailer to Mailpit.</p>';
    // $mail->AltBody = 'This is a test email sent via PHPMailer to Mailpit.';
 
    $mail->send();
    echo 'Test email has been sent to Mailpit.';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}