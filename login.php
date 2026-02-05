<?php
session_start();
include "connect.php";

$email    = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM register WHERE email='$email'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 1) {

    $row = mysqli_fetch_assoc($result);

    if (password_verify($password, $row['password'])) {

        $_SESSION['email'] = $row['email'];
        $_SESSION['role']  = $row['role'];

        /* Redirect based on role */
        if ($row['email'] == 'admin143@gmail.com') {
            header("Location: admin_dashboard.php");
        } else {
            header("Location: dashboard.html");
        }
        exit();

    } else {
        echo "<script>
                alert('Incorrect password');
                window.location.href='index.html';
              </script>";
    }

} else {
    echo "<script>
            alert('User not found');
            window.location.href='index.html';
          </script>";
}
?>
