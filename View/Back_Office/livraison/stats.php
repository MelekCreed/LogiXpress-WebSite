<!DOCTYPE html>
<html lang="en">
<?php require_once '../includes/header.php'; ?>
<style>
  iframe {
    width: 100%;
    height: 800px;
    border: none;
  }
</style>



<body class="">

  <div class="wrapper">
    <?php require_once '../includes/configurator.php'; ?>
    <?php require_once '../includes/sidenav.php'; ?>
    <div class="main-panel">
      <?php require_once '../includes/navbar.php'; ?>
      <div class="content">
        <div class="container-fluid">
          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div class="card-header card-header-unigreen card-header-icon">
                  <div class="card-icon">
                    <i class="material-icons">insights</i> <!-- Or 'show_chart', 'analytics' -->
                  </div>
                </div>
                <div class="card-body">
                  <h1 class="mb-0 text-center">Cashflow Predictions</h1>

                </div>

                <iframe src="http://127.0.0.1:8050/"></iframe>

              </div>
            </div>
            <?php require_once '../includes/footer.php'; ?>
          </div>
        </div>



</body>

</html>