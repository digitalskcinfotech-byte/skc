<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

header('Content-Type: application/json'); // Set JSON response header

if (isset($_POST["send"])) {
    $mail = new PHPMailer(true);

    try {
        // SMTP settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'skcinfotech@gmail.com';
        $mail->Password = 'magmlboagrusbxhb';
        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;

        // Email settings
        $mail->setFrom('skcinfotech@gmail.com', 'Website Enquiry Form');
        $mail->addAddress('skcinfotech@gmail.com');
        $mail->addAddress('soumodeep.official20@gmail.com');
        $mail->isHTML(true);
        $mail->Subject = htmlspecialchars($_POST["subject"]) ?: "Website Enquiry Form"; // Use subject from form

        // Define company details
        $companyName = "Skc Infotech";
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        $websiteUrl = $protocol . '://' . $_SERVER['HTTP_HOST'];

        // Email body with form data and footer
        $mail->Body = "<b>Name:</b> " . htmlspecialchars($_POST["name"]) . "<br>" .
                      "<b>Mobile:</b> " . htmlspecialchars($_POST["mob_no"]) . "<br>" .
                      "<b>Email:</b> " . htmlspecialchars($_POST["email"]) . "<br>" .
                      "<b>Subject:</b> " . htmlspecialchars($_POST["subject"]) . "<br>" .
                      "<b>Message:</b> " . htmlspecialchars($_POST["message"]) . "<br><br>" .
                      "<hr>" .
                      "<p style='font-size: 14px; color: #555;'>Best Regards,<br>" .
                      $companyName . "<br>" .
                      "<a href='" . $websiteUrl . "'>" . $websiteUrl . "</a></p>";

        if ($mail->send()) {
            echo json_encode(['status' => 'success', 'message' => 'Form submitted successfully. Owner will be contact you soon...']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error: Unable to send email. Please try again.']);
        }
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'Error: ' . $mail->ErrorInfo]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
}
?>
