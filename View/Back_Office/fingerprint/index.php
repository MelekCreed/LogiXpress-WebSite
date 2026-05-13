<!DOCTYPE html>
<html lang="en">
<?php require_once '../includes/header.php'; ?>

<body>
  <div class="wrapper">
    <?php require_once '../includes/configurator.php'; ?>
    <?php require_once '../includes/sidenav.php'; ?>

    <div class="main-panel">
      <?php require_once '../includes/navbar.php'; ?>

      <div class="content">
        <div class="container-fluid">

          <div class="card mx-auto" style="max-width: 600px;">
            <div class="card-header bg-primary text-white text-center">
              <h4><i class="material-icons">fingerprint</i> Fingerprint Authentication</h4>
            </div>
            <div class="card-body text-center">
              <a href="http://localhost:8888/launch" target="_blank" class="btn btn-lg btn-success">
                <i class="material-icons">play_arrow</i> Launch Fingerprint App
              </a>
              <p class="text-muted mt-3">This will open the fingerprint app on <code>fingerprint</code>.</p>
            </div>
          </div>

          <?php
          // Handle the upload and update logic
          if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['fingerprint']) && isset($_POST['id_utilisateur'])) {
            $id = intval($_POST['id_utilisateur']);
            $imgData = file_get_contents($_FILES['fingerprint']['tmp_name']);

            $pdo = new PDO('mysql:host=localhost;dbname=db', 'root', '');
            $stmt = $pdo->prepare("UPDATE utilisateurs SET fingerprint = :fp WHERE id_utilisateur = :id");
            $stmt->bindParam(':fp', $imgData, PDO::PARAM_LOB);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            echo "<div class='alert alert-success mt-3'>Fingerprint image updated for ID $id.</div>";
          }
          ?>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_fingerprint_id'])) {
  $idToDelete = intval($_POST['delete_fingerprint_id']);
  $pdo = new PDO('mysql:host=localhost;dbname=db', 'root', '');
  $stmt = $pdo->prepare("UPDATE utilisateurs SET fingerprint = NULL WHERE id_utilisateur = :id");
  $stmt->bindParam(':id', $idToDelete, PDO::PARAM_INT);
  $stmt->execute();

  echo "<div class='alert alert-warning mt-3'>Fingerprint deleted for ID $idToDelete.</div>";
}
?>

          <!-- Fingerprint Upload Form -->
          <div class="card mt-4">
            <div class="card-header bg-info text-white">Upload Fingerprint</div>
            <div class="card-body">
              <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                  <label for="id_utilisateur">User ID:</label>
                  <input type="number" name="id_utilisateur" class="form-control" required>
                </div>
                <div class="mb-3">
                  <label for="fingerprint" class="form-label text-white">Select Fingerprint Image:</label>
                  <input class="form-control bg-dark text-white border-secondary" type="file" id="fingerprint" name="fingerprint" accept="image/*" required>
                </div>

                <button type="submit" class="btn btn-primary mt-2">Upload & Save</button>
              </form>
            </div>
          </div>

          <!-- Display Admin Users and Fingerprints -->
          <div class="card mt-5">
            <div class="card-header bg-secondary text-white">Admin Users with Fingerprints</div>
            <div class="card-body table-responsive">
              <table class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>ID Utilisateur</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Fingerprint</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $pdo = new PDO('mysql:host=localhost;dbname=db', 'root', '');
                  $stmt = $pdo->prepare("SELECT id_utilisateur, Nom, Email, fingerprint FROM utilisateurs WHERE Type = 'Admin'");
                  $stmt->execute();
                  $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);

                  foreach ($admins as $admin):
                  ?>
                    <tr>
                      <td><?= htmlspecialchars($admin['id_utilisateur']) ?></td>
                      <td><?= htmlspecialchars($admin['Nom'] ?? '-') ?></td>
                      <td><?= htmlspecialchars($admin['Email'] ?? '-') ?></td>
                      <td>
                        <?php if (!empty($admin['fingerprint'])): ?>
                          <img src="data:image/png;base64,<?= base64_encode($admin['fingerprint']) ?>" width="60" height="60" style="object-fit: cover; border-radius: 8px;" />
                        <?php else: ?>
                          <em>No fingerprint</em>
                        <?php endif; ?>
                      </td>
                      <td>
                        <?php if (!empty($admin['fingerprint'])): ?>
                          <a
                            href="data:image/png;base64,<?= base64_encode($admin['fingerprint']) ?>"
                            download="fingerprint_user_<?= $admin['id_utilisateur'] ?>.png"
                            class="btn btn-sm btn-success me-1">
                            <i class="material-icons">download</i>
                          </a>

                          <form method="POST" style="display:inline;">
                            <input type="hidden" name="delete_fingerprint_id" value="<?= $admin['id_utilisateur'] ?>">
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete fingerprint for user <?= $admin['id_utilisateur'] ?>?')">
                              <i class="material-icons">delete</i>
                            </button>
                          </form>
                        <?php else: ?>
                          <span class="text-muted">N/A</span>
                        <?php endif; ?>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

      </div>

      <?php require_once '../includes/footer.php'; ?>
    </div>
  </div>
</body>

</html>