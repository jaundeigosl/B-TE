<?php
require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$formEmail = $_ENV["FORM_EMAIL"];
$formPass = $_ENV["FORM_EMAIL_PASS"];
$destinyEmail = $_ENV["CONTACT_EMAIL"];
$clienteNombre  = htmlspecialchars($_POST['nombre'] ?? 'Cliente');
$clienteEmail   = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
$clienteMensaje = htmlspecialchars($_POST['mensaje'] ?? 'Sin mensaje');

if (empty($clienteNombre) || empty($clienteEmail) || empty($clienteMensaje)) {
    http_response_code(400); 
    echo "Por favor, completa todos los campos requeridos.";
    exit;
}

$mail = new PHPMailer(true);

//

try {
    //Server settings
    $mail->SMTPDebug = SMTP::DEBUG_OFF;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'mail.b-te.com.mx';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = $formEmail;                     //SMTP username
    $mail->Password   = $formPass;                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom( $formEmail, 'Formulario de Contacto');
    $mail->addAddress($destinyEmail, "B-TE");     

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'Contacto de cliente';
    $mail->Body    = "
        <h2>Nuevo mensaje desde el formulario web</h2>
        <p><b>Nombre:</b> {$clienteNombre}</p>
        <p><b>Email:</b> {$clienteEmail}</p>
        <p><b>Mensaje:</b><br>" . nl2br($clienteMensaje) . "</p>
    ";
    
    $mail->AltBody = "Nuevo mensaje de: {$clienteNombre}\nEmail: {$clienteEmail}\nMensaje: {$clienteMensaje}";

    $mail->send();
    echo '¡Mensaje enviando! Nos pondremos en contacto contigo lo antes posible.';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
