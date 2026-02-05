<?php

// Database connection
$conn = new mysqli("localhost", "root", "", "cropguard");

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Get form data safely
$name = trim($_POST['name']);
$email = trim($_POST['email']);
$rating = intval($_POST['rating']);
$message = trim($_POST['message']);

// Validation
if (empty($name) || empty($email) || empty($rating) || empty($message)) {
    die("All fields are required.");
}

// Prepare SQL (Prevents SQL Injection)
$stmt = $conn->prepare("INSERT INTO feedback (name, email, rating, message) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssis", $name, $email, $rating, $message);

// Execute
if ($stmt->execute()) {
    
    // Success Message
    echo "<script>
            alert('✅ Feedback submitted successfully!');
            window.location.href='dashboard.html';
          </script>";

} else {
    echo "Error saving feedback.";
}

$stmt->close();
$conn->close();

?>
