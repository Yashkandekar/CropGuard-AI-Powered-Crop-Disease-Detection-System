<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>CropGuard | About Us</title>

<style>
*{
    box-sizing:border-box;
    font-family:"Segoe UI", Arial, sans-serif;
}

body{
    margin:0;
    background:#f4f6f5;
}

/* ================= NAVBAR ================= */
.navbar{
    background:#ffffff;
    display:flex;
    align-items:center;
    justify-content:space-between;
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

/* ================= HERO ================= */
.hero{
    min-height:90vh;
    background:
        linear-gradient(rgba(20,80,40,0.55), rgba(20,80,40,0.55)),
        url("https://images.unsplash.com/photo-1500937386664-56f7b4d4f0e6");
    background-size:cover;
    background-position:center;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:60px;
    animation: zoomBg 15s infinite alternate;
}
@keyframes zoomBg{
    from { background-size:100%; }
    to { background-size:110%; }
}

/* ================= ABOUT CARD ================= */
.about-card{
    background:rgba(255,255,255,0.93);
    max-width:850px;
    padding:45px;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

.about-card h1{
    color:#2f6f44;
    margin-bottom:20px;
}

.about-card p{
    font-size:16px;
    color:#555;
    line-height:1.7;
}

.developer{
    margin-top:30px;
    padding-top:20px;
    border-top:1px solid #ddd;
    font-size:17px;
    font-weight:600;
    color:#2f6f44;
}

/* ================= RESPONSIVE ================= */
@media(max-width:900px){
    .hero{
        padding:30px;
    }
    .nav-links{
        display:none;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">🌱 CropGuard</div>
    <div class="nav-links">
        <a href="dashboard.html">Home</a>
        <a href="about.html">About Us</a>
        <a href="upload.html">Upload Image</a>
        <a href="feedback.html">Feedback</a>
        <a href="index.html">Logout</a>
    </div>
</div>

<!-- HERO SECTION -->
<section class="hero">

<div class="about-card">

<h1>About CropGuard</h1>

<p>
CropGuard is an AI-powered web application developed to help farmers detect crop diseases quickly and accurately. The platform allows users to upload crop images, which are analyzed using machine learning algorithms to identify plant diseases, pest attacks, and plant health issues.
</p>

<p>
The system provides instant diagnosis along with possible causes and recommended treatment solutions. CropGuard helps farmers take early preventive action, reduce crop loss, and improve agricultural productivity using smart technology.
</p>

<p>
This web application integrates artificial intelligence, image processing, and modern web technologies to deliver reliable crop monitoring solutions.
</p>

<div class="developer">
👨‍💻 Developed By: <strong>Yash Kandekar</strong>
</div>

</div>

</section>

</body>
</html>
