<?php 
require("db.php");

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    // Collect form data safely
    $name = $database->real_escape_string($_POST['user_name']);
    $mail = $database->real_escape_string($_POST['user_mail']);
    $message = $database->real_escape_string($_POST['msg']);

    // Insert into database
    $insert = "INSERT INTO msg_details(Name, Email_ID, Message) VALUES ('$name', '$mail', '$message')";
    $response = $database->query($insert);

    if ($response) {
        $to = "sg4569543@gmail.com";
        $subject = "New Message from Website Contact Form";
        $headers = "From: $mail";

        if (mail($to, $subject, $message, $headers)) {
            echo "Message sent successfully.";
        } else {
            echo "Message could not be sent.";
        }
    } else {
        echo "Database insert failed: " . $database->error;
    }
}
?>
