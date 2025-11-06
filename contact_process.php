<?php
// Database connection
$servername = "localhost";
$username = "root"; // default XAMPP user
$password = ""; // leave empty unless you set one
$dbname = "company_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = htmlspecialchars($_POST['name']);
  $email = htmlspecialchars($_POST['email']);
  $message = htmlspecialchars($_POST['message']);

  // Save message to database
  $sql = "INSERT INTO messages (name, email, message) VALUES (?, ?, ?)";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("sss", $name, $email, $message);

  if ($stmt->execute()) {

    // Email notification
    $to = "yourcompanyemail@example.com"; // ← change to your email
    $subject = "New Contact Form Message from $name";
    $body = "
    You’ve received a new message from your website contact form:

    Name: $name
    Email: $email
    Message:
    $message
    ";
    $headers = "From: $email";

    // Send email
    if (mail($to, $subject, $body, $headers)) {
      echo "<script>alert('Message sent successfully and saved!'); window.location.href='contact.html';</script>";
    } else {
      echo "<script>alert('Message saved, but email could not be sent.'); window.location.href='contact.html';</script>";
    }

  } else {
    echo "<script>alert('Error saving your message.'); window.location.href='contact.html';</script>";
  }

  $stmt->close();
}

$conn->close();
?>

