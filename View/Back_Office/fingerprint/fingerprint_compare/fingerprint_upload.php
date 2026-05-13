<?php
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['fingerprint'])) {
    // Ensure uploads dir exists
    if (!is_dir('uploads')) {
        mkdir('uploads', 0777, true);
    }

    $uploadedTmpPath = $_FILES['fingerprint']['tmp_name'];
    $uploadedName = 'uploaded_' . uniqid() . '_' . basename($_FILES['fingerprint']['name']);
    $uploadedPath = 'uploads/' . $uploadedName;

    if (!move_uploaded_file($uploadedTmpPath, $uploadedPath)) {
        $message = '<div class="alert alert-danger">Failed to save uploaded file.</div>';
    } else {
        // Escape filepath for command line
        $escapedPath = escapeshellarg($uploadedPath);

        // Use correct python command (change if needed)
        $scriptPath = __DIR__ . '/compare_fingerprint.py';
        $pythonPath = 'C:\\Users\\youss\\AppData\\Local\\Programs\\Python\\Python310\\python.exe';
        $command = "\"$pythonPath\" \"$scriptPath\" $escapedPath 2>&1";


        exec($command, $output, $returnVar);

        if ($returnVar === 0) {
            // Python script successful
            $message = '<div class="alert alert-success">' . nl2br(htmlspecialchars(implode("\n", $output))) . '</div>';
        } else {
            // Error running Python script
            $message = '<div class="alert alert-danger">Error running fingerprint comparison:<br>' . nl2br(htmlspecialchars(implode("\n", $output))) . '</div>';
        }

        // Cleanup uploaded file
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
        <?php echo $message; ?>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <input type="file" name="fingerprint" accept="image/*" class="form-control" required />
            </div>
            <button type="submit" class="btn btn-primary">Compare</button>
        </form>
    </div>
    <script src="https://www.gstatic.com/firebasejs/9.22.2/firebase-app-compat.js"></script>
<script src="https://www.gstatic.com/firebasejs/9.22.2/firebase-database-compat.js"></script>
</body>

</html>