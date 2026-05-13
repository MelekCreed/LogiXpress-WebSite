<?php
session_start();

// Dummy user data for demo
$user = [
    'Nom' => 'Doe',
    'Prénom' => 'John',
    'Email' => 'john@example.com',
    'phone_number' => '123456789',
    'email_notifications' => true,
    'language' => 'en'
];

// Toggle dark mode logic
$isDark = isset($_SESSION['dark_mode']) ? $_SESSION['dark_mode'] : false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_dark_mode'])) {
    $_SESSION['dark_mode'] = !$isDark;
    $isDark = $_SESSION['dark_mode'];
}

// Other POST actions like password update, etc., are handled in their own scripts
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="<?= $isDark ? 'dark' : 'light' ?>">
<head>
    <meta charset="UTF-8">
    <title>Settings Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="<?= $isDark ? 'bg-dark text-white' : 'bg-light' ?>">

<div class="container mt-5">
    <div class="card shadow mx-auto" style="max-width: 800px;">
        <div class="card-body">
            <h3 class="card-title mb-4">Account Settings</h3>

            <!-- Appearance -->
            <h5>Appearance</h5>
            <form method="post" class="mb-4">
                <input type="hidden" name="toggle_dark_mode" value="1">
                <button type="submit" class="btn btn-secondary">
                    <?= $isDark ? 'Disable Dark Mode' : 'Enable Dark Mode' ?>
                </button>
            </form>

            <!-- Change Password -->
            <h5>Change Password</h5>
            <form method="post" action="change_password.php" class="mb-4">
                <div class="mb-2">
                    <label for="current_password" class="form-label">Current Password</label>
                    <input type="password" class="form-control" id="current_password" name="current_password" required>
                </div>
                <div class="mb-2">
                    <label for="new_password" class="form-label">New Password</label>
                    <input type="password" class="form-control" id="new_password" name="new_password" required>
                </div>
                <div class="mb-3">
                    <label for="confirm_password" class="form-label">Confirm New Password</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                </div>
                <button type="submit" class="btn btn-primary">Change Password</button>
            </form>

            <!-- Email Notifications -->
            <h5>Email Notifications</h5>
            <form method="post" action="update_notifications.php" class="mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="email_notifications" name="email_notifications" <?= $user['email_notifications'] ? 'checked' : '' ?>>
                    <label class="form-check-label" for="email_notifications">Enable Email Notifications</label>
                </div>
                <button type="submit" class="btn btn-primary mt-2">Save Settings</button>
            </form>

            <!-- Language Preferences -->
            <h5>Language Preferences</h5>
            <form method="post" action="update_language.php" class="mb-4">
                <label for="language" class="form-label">Select Language</label>
                <select class="form-select" id="language" name="language">
                    <option value="en" <?= $user['language'] === 'en' ? 'selected' : '' ?>>English</option>
                    <option value="fr" <?= $user['language'] === 'fr' ? 'selected' : '' ?>>French</option>
                    <option value="es" <?= $user['language'] === 'es' ? 'selected' : '' ?>>Spanish</option>
                </select>
                <button type="submit" class="btn btn-primary mt-2">Save Settings</button>
            </form>

            <!-- Profile Information -->
            <h5>Profile Information</h5>
            <ul>
                <li>Name: <?= htmlspecialchars($user['Nom']) . ' ' . htmlspecialchars($user['Prénom']) ?></li>
                <li>Email: <?= htmlspecialchars($user['Email']) ?></li>
                <li>Phone: <?= htmlspecialchars($user['phone_number']) ?></li>
            </ul>
            <form action="update_profile_picture.php" method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="profile_picture" class="form-label">Upload Profile Picture</label>
                    <input type="file" class="form-control" id="profile_picture" name="profile_picture">
                </div>
                <button type="submit" class="btn btn-primary">Update Profile Picture</button>
            </form>

            <a href="view_profile.php" class="btn btn-outline-secondary mt-4">Back to Profile</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
