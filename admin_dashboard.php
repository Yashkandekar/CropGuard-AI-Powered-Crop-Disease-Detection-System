<?php
session_start();
include "connect.php";

/* Total Users */
$userQuery = "SELECT COUNT(*) as total FROM register";
$userResult = mysqli_query($conn, $userQuery);
$userData = mysqli_fetch_assoc($userResult);

/* Total Feedback */
$feedbackQuery = "SELECT COUNT(*) as total FROM feedback";
$feedbackResult = mysqli_query($conn, $feedbackQuery);
$feedbackData = mysqli_fetch_assoc($feedbackResult);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>CropGuard | Admin Dashboard</title>

<style>

*{
    box-sizing:border-box;
    font-family:"Segoe UI", Arial, sans-serif;
}

body{
    margin:0;
    background:#f4f6f5;
}

/* NAVBAR */
.navbar{
    background:#ffffff;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 50px;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
}

.logo{
    font-size:22px;
    font-weight:600;
    color:#2f6f44;
}

.nav-links a{
    margin-left:25px;
    text-decoration:none;
    color:#333;
    font-size:15px;
}

.nav-links a:hover{
    color:#2f6f44;
}

/* HERO BACKGROUND */
.hero{
    min-height:90vh;
    background:
        linear-gradient(rgba(20,80,40,0.55), rgba(20,80,40,0.55)),
        url("img/Background.png");
    background-size:cover;
    background-position:center;
    padding:60px;
}

/* DASHBOARD CONTENT */
.dashboard-container{
    max-width:1100px;
    margin:auto;
}

/* HEADING */
.dashboard-container h1{
    color:white;
    margin-bottom:40px;
}

/* CARDS */
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:30px;
}

.card{
    background:#e8f5e9;
    padding:35px;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,0.15);
    text-align:center;
}

.card h2{
    color:#2f6f44;
}

.card h1{
    color:#1f3d2b;
    margin:10px 0;
}

.card a{
    display:inline-block;
    margin-top:15px;
    padding:12px 25px;
    background:#2f6f44;
    color:white;
    text-decoration:none;
    border-radius:8px;
}

.card a:hover{
    background:#245a36;
}

</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">🌱 CropGuard Admin</div>

    <div class="nav-links">
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="view_users.php">Users</a>
        <a href="view_feedback.php">Feedback</a>
        <a href="index.html">Logout</a>
    </div>
</div>

<!-- HERO SECTION -->
<section class="hero">

<div class="dashboard-container">

<h1>Admin Dashboard</h1>

<div class="cards">

<!-- USERS CARD -->
<div class="card">
<h2>Total Users</h2>
<h1><?php echo $userData['total']; ?></h1>
<a href="view_users.php">Manage Users</a>
</div>

<!-- FEEDBACK CARD -->
<div class="card">
<h2>Total Feedback</h2>
<h1><?php echo $feedbackData['total']; ?></h1>
<a href="view_feedback.php">View Feedback</a>
</div>

</div>

</div>

</section>

</body>
</html>
