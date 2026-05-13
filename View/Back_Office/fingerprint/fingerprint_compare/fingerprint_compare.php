<?php
// fingerprint_compare.php

// Ensure these folders exist and are writable
if (!is_dir('uploads')) {
  mkdir('uploads', 0777, true);
}

// Function to run Python comparison and return boolean if match
function pythonCompare($uploadedPath, $dbImagePath)
{
  $cmd = escapeshellcmd("python compare_fingerprint.py " . escapeshellarg($uploadedPath) . " " . escapeshellarg($dbImagePath));
  exec($cmd, $output, $return_var);
  return ($return_var === 0 && !empty($output) && trim($output[0]) === "MATCH");
}

$matchedUserIds = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['fingerprint'])) {
  // Save uploaded fingerprint to uploads/
  $uploadedTmpPath = $_FILES['fingerprint']['tmp_name'];
  $uploadedFilename = 'uploaded_' . uniqid() . '_' . basename($_FILES['fingerprint']['name']);
  $uploadedPath = 'uploads/' . $uploadedFilename;

  if (!move_uploaded_file($uploadedTmpPath, $uploadedPath)) {
    echo "<div class='alert alert-danger'>Failed to save uploaded fingerprint file.</div>";
    exit;
  }

  // Connect to DB (change credentials as needed)
  $pdo = new PDO('mysql:host=localhost;dbname=db', 'root', '');
  $stmt = $pdo->prepare("SELECT id_utilisateur, fingerprint FROM utilisateurs WHERE fingerprint IS NOT NULL");
  $stmt->execute();

  while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $dbFingerprintBlob = $row['fingerprint'];

    // Save DB blob to temp file
    $tempDbImage = tempnam(sys_get_temp_dir(), 'dbfp_') . '.png';
    file_put_contents($tempDbImage, $dbFingerprintBlob);

    // Compare uploaded image with DB image using Python script
    if (pythonCompare($uploadedPath, $tempDbImage)) {
      $matchedUserIds[] = $row['id_utilisateur'];
    }

    // Delete temp file
    unlink($tempDbImage);
  }

  // Delete uploaded image after comparison
  unlink($uploadedPath);

  if (!empty($matchedUserIds)) {
    echo "<div class='alert alert-success'>Match found for User ID(s): " . implode(', ', $matchedUserIds) . "</div>";
  } else {
    echo "<div class='alert alert-danger'>No match found.</div>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>Fingerprint Compare</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body class="p-4">
  <div class="container" style="max-width: 480px;">
    <h2 class="mb-4">Upload Fingerprint to Compare</h2>
    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <input type="file" name="fingerprint" accept="image/*" class="form-control" required />
      </div>
      <button type="submit" class="btn btn-primary">Compare</button>
    </form>
  </div>
</body>
</html>