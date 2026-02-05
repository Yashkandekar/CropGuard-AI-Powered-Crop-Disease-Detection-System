<?php
session_start();
include "connect.php";

/* Fetch Users */
$query = "SELECT * FROM register";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<title>CropGuard | Manage Users</title>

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
    background:white;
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

/* CONTAINER */
.container{
    max-width:850px;
    margin:60px auto;
    padding:30px;
}

/* CARD */
.card{
    background:#e8f5e9;
    padding:35px;
    border-radius:20px;
    box-shadow:0 8px 25px rgba(0,0,0,0.15);
}

.card h2{
    margin-top:0;
    color:#2f6f44;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

th{
    background:#2f6f44;
    color:white;
    padding:14px;
    text-align:left;
}

td{
    padding:14px;
    border-bottom:1px solid #ddd;
}

tr:hover{
    background:#f3faf1;
}

/* DELETE BUTTON */
.delete-btn{
    background:#ff4d4d;
    color:white;
    padding:7px 14px;
    border-radius:6px;
    text-decoration:none;
    font-size:14px;
}

.delete-btn:hover{
    background:#cc0000;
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

<!-- CONTENT -->
<div class="container">

<div class="card">

<h2>Registered Users</h2>

<table>
<tr>
    <th>Email</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>
    <td><?php echo $row['email']; ?></td>

    <td>
        <a class="delete-btn" href="delete_user.php?id=<?php echo $row['id']; ?>">
            Delete
        </a>
    </td>
</tr>

<?php } ?>

</table>

</div>
</div>

</body>
</html>
