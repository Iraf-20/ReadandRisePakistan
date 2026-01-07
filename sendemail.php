<?php
// Email address where you want to receive messages
$to = "iramrafique@hotmail.com";

// Get form fields
$name = $_POST["name"];
$email = $_POST["email"];
$message = $_POST["message"];

// Email subject & body
$subject = "New Contact Form Message from $name";
$body = "Name: $name\nEmail: $email\n\nMessage:\n$message";

// Email headers
$headers = "From: $email";

// Send mail
mail($to, $subject, $body, $headers);

// Redirect to thank-you page
header("Location: thank-you.html");
exit();
?>
