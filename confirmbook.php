<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer files using absolute path
require __DIR__ . '/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';
require __DIR__ . '/dbconnect.php';


// Get form data
$name = $_POST['fullname'];
$email = $_POST['email'];
$date = $_POST['date'];
$time = $_POST['time'];
$guests = $_POST['guests'];

// Insert booking into database
$sql = "INSERT INTO bookings (fullname, email, date, time, guests) VALUES ('$name', '$email', '$date', '$time', '$guests')";

if ($conn->query($sql) === TRUE) {

    // Email setup
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'ppoudel551@gmail.com'; 
        $mail->Password = 'gkdjspkmggennwti';   
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('ppoudel551@gmail.com', 'Online Booking system');
        $mail->addAddress($email, $name);
        $mail->isHTML(true);
        $mail->Subject = 'Booking Confirmation';
        $mail->Body = "
            <h3>Dear $name,</h3>
            <p>Your booking has been successfully confirmed.</p>
            <ul>
                <li><b>Date:</b> $date</li>
                <li><b>Time:</b> $time</li>
                <li><b>Guests:</b> $guests</li>
            </ul>
            <p>We look forward to seeing you!</p>
        ";

        $mail->send();
        echo "<script>alert('Booking confirmed and email sent successfully!'); window.location.href='book.html';</script>";

    } catch (Exception $e) {
        echo "Booking saved, but email could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }

} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
