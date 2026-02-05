<?php
include "connect.php";

/* Get form data */
$email    = $_POST['email'];
$password = $_POST['password'];

/* Hash the password (VERY IMPORTANT) */
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

/* Check if email already exists */
$check = "SELECT * FROM register WHERE email='$email'";
$result = mysqli_query($conn, $check);

if (mysqli_num_rows($result) > 0) {
    echo "<script>
            alert('Email already registered!');
            window.location.href='register.html';
          </script>";
    exit();
}

/* Insert new user */
$sql = "INSERT INTO register (email, password)
        VALUES ('$email', '$hashedPassword')";

if (mysqli_query($conn, $sql)) {
    echo "<script>
            alert('Registration successful!');
            window.location.href='index.html';
          </script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
