<?php
$cvFolder = "cvs";
if (!file_exists($cvFolder)) {
    mkdir($cvFolder, 0777, true);
}
$cvFiles = glob($cvFolder . "/*.html");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>All CVs</title>
  <style>
    body { font-family: 'Poppins', sans-serif; background: #f9f9f9; padding: 40px; }
    h1 { text-align: center; color: #2575fc; margin-bottom: 30px; }
    .cv-list { max-width: 700px; margin: auto; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    .cv-item { display: flex; justify-content: space-between; padding: 12px; border-bottom: 1px solid #eee; }
    .cv-item:last-child { border: none; }
    a { text-decoration: none; color: #2575fc; font-weight: 600; }
    a:hover { color: #000; }
    .no-cv { text-align: center; color: gray; font-size: 18px; }
    .back { display: block; width: fit-content; margin: 20px auto; background: #2575fc; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; }
    .back:hover { background: #6a11cb; }
  </style>
</head>
<body>

<h1>📄 All Generated CVs</h1>
<div class="cv-list">
  <?php
  if (empty($cvFiles)) {
      echo "<p class='no-cv'>No CVs found yet.</p>";
  } else {
      foreach ($cvFiles as $cv) {
          $cvName = basename($cv);
          echo "<div class='cv-item'>
                  <span>$cvName</span>
                  <a href='cvs/$cvName' target='_blank'>Open</a>
                </div>";
      }
  }
  ?>
</div>

<a href="CV_maker.html" class="back">⬅ Back to CV Maker</a>

</body>
</html>
