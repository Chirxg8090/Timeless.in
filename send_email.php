	<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date = $_POST['date'];
    $time = $_POST['time'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $subject_text = $_POST['subject'];

    $to = "forstudy6978@gmail.com"; // Your email
    $subject = "New Meeting Booking from $name";
    $message = "
    A new meeting has been booked:\n
    Date: $date
    Time: $time
    Name: $name
    Email: $email
    Phone: $phone
    Subject: $subject_text
    ";

    $headers = "From: $email";

    if (mail($to, $subject, $message, $headers)) {
        echo "Booking successful! We'll contact you soon.";
    } else {
        echo "Error sending booking details.";
    }
}
?>