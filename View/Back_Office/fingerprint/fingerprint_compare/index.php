<?php
// Ensure directories exist
if (!is_dir('temp')) {
    mkdir('temp', 0777, true);
}

if (!is_dir('uploads')) {
    mkdir('uploads', 0777, true);
}

// More tolerant image comparison function
function compareImages($imgData1, $imgData2, $tolerance = 50, $maxDifferentPixelsPercent = 20) {
    $img1 = imagecreatefromstring($imgData1);
    $img2 = imagecreatefromstring($imgData2);

    if (!$img1 || !$img2) {
        return false;
    }

    $width1 = imagesx($img1);
    $height1 = imagesy($img1);
    $width2 = imagesx($img2);
    $height2 = imagesy($img2);

    // Use smallest dimension to avoid size mismatch issues
    $width = min($width1, $width2);
    $height = min($height1, $height2);

    $differentPixels = 0;
    $totalPixels = $width * $height;

    for ($x = 0; $x < $width; $x++) {
        for ($y = 0; $y < $height; $y++) {
            $rgb1 = imagecolorat($img1, $x, $y);
            $r1 = ($rgb1 >> 16) & 0xFF;
            $g1 = ($rgb1 >> 8) & 0xFF;
            $b1 = $rgb1 & 0xFF;

            $rgb2 = imagecolorat($img2, $x, $y);
            $r2 = ($rgb2 >> 16) & 0xFF;
            $g2 = ($rgb2 >> 8) & 0xFF;
            $b2 = $rgb2 & 0xFF;

            $diff = sqrt(
                pow($r1 - $r2, 2) +
                pow($g1 - $g2, 2) +
                pow($b1 - $b2, 2)
            );

            if ($diff > $tolerance) {
                $differentPixels++;
            }
        }
    }

    imagedestroy($img1);
    imagedestroy($img2);

    $percentDiff = ($differentPixels / $totalPixels) * 100;

    return $percentDiff <= $maxDifferentPixelsPercent;
}

$matchedUserIds = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['fingerprint'])) {
    $uploadedTmpPath = $_FILES['fingerprint']['tmp_name'];
    $uploadedName = 'uploaded_' . uniqid() . '_' . basename($_FILES['fingerprint']['name']);
    $uploadedPath = 'uploads/' . $uploadedName;

    if (!move_uploaded_file($uploadedTmpPath, $uploadedPath)) {
        echo "<div class='alert alert-danger'>Failed to save uploaded file.</div>";
        exit;
    }

    $uploadedData = file_get_contents($uploadedPath);

    try {
        $pdo = new PDO('mysql:host=localhost;dbname=db', 'root', '');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->prepare("SELECT id_utilisateur, fingerprint FROM utilisateurs WHERE fingerprint IS NOT NULL");
        $stmt->execute();

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $dbFingerprint = $row['fingerprint'];

            if (is_resource($dbFingerprint)) {
                $dbFingerprint = stream_get_contents($dbFingerprint);
            }

            // Use the tolerant compare here:
            if (compareImages($uploadedData, $dbFingerprint, 50, 20)) {
                $matchedUserIds[] = $row['id_utilisateur'];
            }
        }
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Database error: " . htmlspecialchars($e->getMessage()) . "</div>";
    }

    if (!empty($matchedUserIds)) {
        echo "<div class='alert alert-success'>Match found for User ID(s): " . implode(', ', $matchedUserIds) . "</div>";
    } else {
        echo "<div class='alert alert-danger'>No match found.</div>";
    }

    if (file_exists($uploadedPath)) {
        unlink($uploadedPath);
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
