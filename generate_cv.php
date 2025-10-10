<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $skills = $_POST['skills'];
    $experience = $_POST['experience'];
    $style = $_POST['style'];

    // ইমেজ আপলোড
    $imagePath = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $targetDir = "uploads/";
        if (!file_exists($targetDir)) {
            mkdir($targetDir);
        }
        $fileName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            $imagePath = $targetFile;
        } else {
            echo "<script>alert('❌ Image upload failed!'); window.history.back();</script>";
            exit;
        }
    }

    // ডাটাবেসে ইনসার্ট করা
    $sql = "INSERT INTO cvs (name, email, phone, skills, experience, style, image)
            VALUES ('$name', '$email', '$phone', '$skills', '$experience', '$style', '$imagePath')";

    if ($conn->query($sql) === TRUE) {
        // ফাইল তৈরি
        if (!file_exists("cvs")) {
            mkdir("cvs");
        }

        $fileName = "cvs/" . preg_replace('/\s+/', '_', strtolower($name)) . "_cv.html";

        $content = "
        <html>
        <head><title>$name - CV</title>
        <style>
          body { font-family: Arial; padding: 20px; }
          h2 { color: #2575fc; }
          .cv-style1 { border-left: 8px solid #2575fc; padding-left: 20px; }
          .cv-style2 { background: #f0f7ff; border: 2px dashed #2575fc; padding: 10px; }
          .cv-style3 { font-family: Courier; background: #fafafa; padding: 10px; }
          img { width: 150px; border-radius: 50%; margin-bottom: 20px; }
        </style></head>
        <body class='$style'>
          <img src='../$imagePath' alt='Profile Picture'>
          <h2>$name</h2>
          <p><strong>Email:</strong> $email</p>
          <p><strong>Phone:</strong> $phone</p>
          <h3>Skills</h3>
          <p>$skills</p>
          <h3>Experience</h3>
          <p>$experience</p>
        </body></html>";

        file_put_contents($fileName, $content);

        echo "<script>alert('✅ CV saved successfully with image!'); window.history.back();</script>";
    } else {
        echo "❌ Error: " . $conn->error;
    }
}

$conn->close();
?>
