<?php
if(isset($_FILES['image'])){

    $targetDir = "uploads/";
    if(!file_exists($targetDir)){
        mkdir($targetDir, 0777, true);
    }

    $imageName = basename($_FILES["image"]["name"]);
    $targetFile = $targetDir . time() . "_" . $imageName;

    if(move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)){

        // Run Python AI script
        $command = escapeshellcmd("python ai/detect.py " . $targetFile);
        $output = shell_exec($command);

        $result = explode("\n", trim($output));

        $disease  = $result[0];
        $cause    = $result[1];
        $solution = $result[2];

        session_start();
        $_SESSION['disease']  = $disease;
        $_SESSION['cause']    = $cause;
        $_SESSION['solution'] = $solution;

        header("Location: result.php");
        exit();
    }
}
?>
