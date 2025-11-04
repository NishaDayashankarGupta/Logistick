<?php
if ($_SERVER["REQUEST_METHOD"] == 'POST') {

    $servername = "localhost";
    $username = "root";
    $password = "";             // Your database passward
    $dbname = "logistickdata"; // Your database name

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed.");
    }

    $name=$_POST['name'];
    $email=$_POST['email'];
    $contact=$_POST['contact'];
    $message=$_POST['message'];

    $sqlq="INSERT INTO userinfo (id, name, email, contact, message) VALUES (Null ,'$name', '$email', '$contact', '$message')";


    if ($conn->query($sqlq) === true) {
        // to Send mail
        $to = "info.nexusservices001@gmail.com";
        $subject = "New User Request";
        $email_message = "Name : $name\nEmail: $email\nContact: $contact\nMessage: $message";
        $headers = "From: info.nexusservices001@gmail.com";

        if (mail($to, $subject, $email_message, $headers)) {
            header("Location:thankYouPage.html");
            exit;
        } else {
            echo "Email failed to send.";
        }
    } else {
        echo "Error saving to database.";
    }

    $conn->close();
}
?>
