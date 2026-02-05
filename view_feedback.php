<?php
include "connect.php";

/* DELETE FEEDBACK */
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    mysqli_query($conn,"DELETE FROM feedback WHERE id=$id");
    header("Location: view_feedback.php");
    exit();
}

$feedback = mysqli_query($conn,"SELECT * FROM feedback ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>CropGuard | Feedback</title>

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
    max-width:1100px;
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
    background:#e53935;
    color:white;
    padding:8px 16px;
    border-radius:8px;
    text-decoration:none;
    font-size:14px;
}

.delete-btn:hover{
    background:#c62828;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">🌱 CropGuard</div>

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

<h2>User Feedback</h2>

<table>
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Rating</th>
    <th>Message</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($feedback)) { ?>

<tr>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['rating']; ?>/5</td>
    <td><?php echo $row['message']; ?></td>

    <td>
        <a class="delete-btn"
           href="?delete=<?php echo $row['id']; ?>"
           onclick="return confirm('Delete this feedback?');">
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
