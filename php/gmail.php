<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load PHPMailer classes
require 'phpmailer/Exception.php';
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';

$server_email = 'solarinventory01@gmail.com';
$server_email_password = 'cyai gsky iazg nnnn';
$server_name = 'Solar System';

// Send email function
function sendMail($toEmail, $toName, $subject, $bodyHtml) {
    global $server_email, $server_email_password, $server_name;
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;

        // Replace these with your Gmail credentials
        $mail->Username   = $server_email;
        $mail->Password   = $server_email_password; // NOT your Gmail password – use Gmail App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Sender and recipient
        $mail->setFrom($server_email, $server_name);
        $mail->addAddress($toEmail, $toName);

        // Email content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $bodyHtml;
        $mail->AltBody = strip_tags($bodyHtml); // Plain-text fallback

        $mail->send();
        return true;

    } catch (Exception $e) {
        error_log("Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}

function confirmationemail($email, $name, $price, $units, $plates, $username) {
    global $server_email, $server_email_password, $server_name;

    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;

        // Replace these with your Gmail credentials
        $mail->Username   = $server_email;
        $mail->Password   = $server_email_password; // Use Gmail App Password, not your Gmail password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Sender and recipient
        $mail->setFrom($server_email, $server_name);
        $mail->addAddress($email, $username);

        // Subject of the email
        $subject = "Thank you for your order - Solar Plan Confirmation";

        // HTML email body
        $bodyHtml = "
            <h2>Hello $username,</h2>
            <p>Thank you for choosing our solar system plan. Your order has been confirmed, and we are processing it. Below are the details of your selected package:</p>
            <ul>
                <li><strong>Package Name:</strong> $name</li>
                <li><strong>Price:</strong> PKR $price</li>
                <li><strong>Units:</strong> $units</li>
                <li><strong>Solar Plates:</strong> $plates</li>
            </ul>
            <p>If you have any questions about your order or need assistance, feel free to contact us.</p>
            <p><strong>Thank you for your trust in Solar System!</strong><br>Best regards,<br>Solar System Team</p>
            <hr>
            <p><small>This is an automated message, please do not reply to this email.</small></p>
        ";

        // Set the email content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $bodyHtml;
        $mail->AltBody = strip_tags($bodyHtml); // Plain-text fallback for non-HTML email clients

        // Send the email
        $mail->send();
        return true;

    } catch (Exception $e) {
        // Log error if email fails
        error_log("Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}
