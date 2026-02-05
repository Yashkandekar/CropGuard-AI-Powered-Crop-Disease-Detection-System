<?php
session_start();

if(!isset($_SESSION['disease'])){
    header("Location: upload.html");
    exit();
}

$disease = $_SESSION['disease'];
$cause   = $_SESSION['cause'] ?? "";
$solution = $_SESSION['solution'] ?? "";

/* Detect healthy crop */
$isHealthy = stripos($disease, "healthy") !== false;
?>

<!DOCTYPE html>
<html>
<head>
<title>CropGuard | Result</title>

<!-- Bootstrap Theme -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f8f9fa;
}

.result-card{
    max-width:600px;
    margin:auto;
    margin-top:60px;
    border-radius:15px;
    box-shadow:0 8px 20px rgba(0,0,0,0.15);
}

.header-success{
    color:#2f6f44;
    font-weight:bold;
}

.header-danger{
    color:#c0392b;
    font-weight:bold;
}
</style>
</head>

<body>

<div class="container">
    <div class="card result-card p-4">

        <!-- Title -->
        <?php if($isHealthy){ ?>
            <h2 class="header-success">✅ Crop is Healthy</h2>
        <?php } else { ?>
            <h2 class="header-danger">⚠ Disease Detected</h2>
        <?php } ?>

        <hr>

        <!-- Disease Name -->
        <h5>Result</h5>
        <p><strong><?php echo htmlspecialchars($disease); ?></strong></p>

        <!-- Cause (Only if disease exists) -->
        <?php if(!$isHealthy && !empty($cause)){ ?>
            <h5>Cause</h5>
            <p><?php echo htmlspecialchars($cause); ?></p>
        <?php } ?>

        <!-- Solution -->
        <h5>Solution</h5>
        <p>
        <?php
        if($isHealthy){
            echo "Maintain proper irrigation, nutrient balance and crop monitoring.";
        } else {
            echo htmlspecialchars($solution);
        }
        ?>
        </p>

        <a href="upload.html" class="btn btn-success mt-3">
            Analyze Another Image
        </a>

    </div>
</div>

</body>
</html>
