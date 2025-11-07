<?php
include("db_connect.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name = trim($_POST["name"]);
  $email = trim($_POST["email"]);
  $ticket = $_POST["ticket_type"];

  if (empty($name) || empty($email) || empty($ticket)) {
    echo "<script>alert('Please fill all fields!'); window.history.back();</script>";
    exit();
  }

  $stmt = $conn->prepare("INSERT INTO guests (name, email, ticket_type) VALUES (?, ?, ?)");
  $stmt->bind_param("sss", $name, $email, $ticket);

  if ($stmt->execute()) {
    header("Location: success.php?name=" . urlencode($name));
    exit();
  } else {
    echo "Error: " . $stmt->error;
  }

  $stmt->close();
  $conn->close();
}
?>
