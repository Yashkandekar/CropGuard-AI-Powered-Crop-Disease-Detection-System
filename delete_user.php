<?php
include "connect.php";

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM register WHERE id='$id'");

header("Location: view_users.php");
?>
