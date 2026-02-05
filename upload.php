<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

/* ---------- DEFAULT VALUES (Prevents Undefined Errors) ---------- */
$disease = "Not Detected";
$confidence = "0";
$cause = "Not available";
$solution = "Not available";

/* ---------- IMAGE UPLOAD ---------- */
if (!isset($_FILES['image'])) {
    die("No image uploaded");
}

$uploadDir = "uploads/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$fileName = time() . "_" . basename($_FILES["image"]["name"]);
$targetFile = $uploadDir . $fileName;

if (!move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
    die("Image upload failed");
}

/* ---------- CALL PYTHON AI ---------- */

$python = "C:\\Users\\yashk\\AppData\\Local\\Programs\\Python\\Python313\\python.exe";

$command = "\"$python\" ai\\detect.py " . escapeshellarg($targetFile) . " 2>&1";

$output = shell_exec($command);

/* ---------- SAFE PARSE OUTPUT ---------- */
if ($output) {

    // Remove TensorFlow logs & keep last line
    $lines = explode("\n", trim($output));
    $lastLine = trim(end($lines));

    $result = explode("|", $lastLine);

    if (count($result) == 2) {
        $disease = trim($result[0]);
        $confidence = trim($result[1]);
    }
}

/* ---------- CAUSES ---------- */

$causes = [

"Pepper__bell___Bacterial_spot" =>
"Bacterial infection spread by water splash and contaminated tools.",

"Pepper__bell___healthy" =>
"No disease detected.",

"Potato___Early_blight" =>
"Fungal infection caused by Alternaria fungus.",

"Potato___healthy" =>
"No disease detected.",

"Potato__Late_blight" =>
"Caused by Phytophthora infestans fungus-like organism.",

"Tomato__Target_Spot" =>
"Fungal disease caused by Corynespora cassiicola.",

"Tomato__Tomato_mosaic_virus" =>
"Virus spread by infected seeds and human handling.",

"Tomato__Tomato_YellowLeaf__Curl_Virus" =>
"Spread by whiteflies insect.",

"Tomato_Bacterial_spot" =>
"Bacterial infection caused by Xanthomonas.",

"Tomato_Early_blight" =>
"Fungal disease caused by Alternaria solani.",

"Tomato_healthy" =>
"No disease detected.",

"Tomato_Late_blight" =>
"Fungal-like pathogen thrives in wet conditions.",

"Tomato_Leaf_Mold" =>
"Caused by fungus in humid environment.",

"Tomato_Septoria_leaf_spot" =>
"Fungal infection from Septoria lycopersici.",

"Tomato_Spider_mites_Two_spotted_spider_mite" =>
"Insect pest attack sucking plant sap."
];

/* ---------- SOLUTIONS ---------- */

$solutions = [

"Pepper__bell___Bacterial_spot" =>
"Apply copper fungicide. Remove infected leaves and avoid overhead watering.",

"Pepper__bell___healthy" =>
"Maintain proper irrigation and nutrient balance.",

"Potato___Early_blight" =>
"Use fungicides like chlorothalonil and remove infected leaves.",

"Potato___healthy" =>
"Maintain good soil health and irrigation.",

"Potato__Late_blight" =>
"Apply metalaxyl fungicide and avoid excessive moisture.",

"Tomato__Target_Spot" =>
"Remove infected plant parts and apply fungicide.",

"Tomato__Tomato_mosaic_virus" =>
"Remove infected plants and disinfect tools.",

"Tomato__Tomato_YellowLeaf__Curl_Virus" =>
"Control whiteflies using insecticides and remove infected plants.",

"Tomato_Bacterial_spot" =>
"Use copper-based bactericide and avoid water splash.",

"Tomato_Early_blight" =>
"Remove infected leaves and apply fungicides regularly.",

"Tomato_healthy" =>
"Crop is healthy. Maintain watering and monitoring.",

"Tomato_Late_blight" =>
"Apply chlorothalonil fungicide and improve drainage.",

"Tomato_Leaf_Mold" =>
"Improve air circulation and reduce humidity.",

"Tomato_Septoria_leaf_spot" =>
"Remove infected leaves and apply fungicides.",

"Tomato_Spider_mites_Two_spotted_spider_mite" =>
"Spray neem oil or miticide and maintain humidity."
];

$cause = $causes[$disease] ?? "Cause information not available.";
$solution = $solutions[$disease] ?? "Consult agriculture expert.";
?>

<!DOCTYPE html>
<html>
<head>
<title>CropGuard | Result</title>

<style>

body{
    margin:0;
    font-family:"Segoe UI", Arial, sans-serif;
    background:#f4f6f5;
}

/* NAVBAR */
.navbar{
    background:#ffffff;
    display:flex;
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
}

.nav-links a:hover{
    color:#2f6f44;
}

/* HERO BACKGROUND */
.hero{
    min-height:85vh;
    background:linear-gradient(rgba(20,80,40,0.55), rgba(20,80,40,0.55)),
    url("https://images.unsplash.com/photo-1500937386664-56f7b4d4f0e6");
    background-size:cover;
    display:flex;
    align-items:center;
    justify-content:center;
}

/* RESULT CARD */
.card{
    max-width:650px;
    margin:40px auto; /* adds top + bottom spacing */
    background:white;
    padding:35px;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}


h2{
    color:#2f6f44;
}

.label{
    font-weight:bold;
    margin-top:18px;
}

img{
    margin-top:15px;
    border-radius:10px;
    width:100%;
}

</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">🌱 CropGuard</div>
    <div class="nav-links">
        <a href="dashboard.html">Home</a>
        <a href="about.php">About Us</a>
        <a href="upload.html">Upload Image</a>
        <a href="feedback.html">Feedback</a>
        <a href="index.html">Logout</a>
    </div>
</div>

<!-- RESULT SECTION -->
<section class="hero">

<div class="card">

<h2>Disease Detection Result</h2>

<p class="label">Detected Disease</p>
<p><strong><?php echo htmlspecialchars($disease); ?></strong></p>

<p class="label">Confidence</p>
<p><?php echo htmlspecialchars($confidence); ?>%</p>

<p class="label">Cause</p>
<p><?php echo htmlspecialchars($cause); ?></p>

<p class="label">Solution</p>
<p><?php echo htmlspecialchars($solution); ?></p>

<p class="label">Uploaded Image</p>
<img src="<?php echo $targetFile; ?>">

<br><br>
<a href="upload.html">⬅ Analyze Another Image</a>

</div>

</section>

</body>
</html>
