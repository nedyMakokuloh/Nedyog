<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$country = $_POST['country'];

$mail = new PHPMailer(true);

try {

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;

    // YOUR EMAIL (SENDER)
    $mail->Username = 'laurencenedy22@gmail.com';
    $mail->Password = 'YOUR_GMAIL_APP_PASSWORD'; 
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    // RECEIVER (YOU)
    $mail->setFrom('laurencenedy22@gmail.com', 'AI Course Website');
    $mail->addAddress('laurencenedy22@gmail.com');

    $mail->Subject = "New AI Course Registration";

    $mail->Body = "
    New Student Registration:

    Name: $name
    Email: $email
    Phone: $phone
    Country: $country
    ";

    $mail->send();

    echo "Registration successful. Email sent!";

} catch (Exception $e) {
    echo "Email failed: {$mail->ErrorInfo}";
}

?>