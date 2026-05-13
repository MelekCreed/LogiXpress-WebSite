<?php include '../../../config/path.php'; ?>
<div class="sidebar" data-color="white" data-background-color="rose" data-image="../../../public/assets/img/sidebar-1.jpg">
  <div class="logo" style="display: flex; justify-content: center; align-items: center; height: 100px;">
    <a href="../Réclamations/dashboard.php" class="simple-text logo-normal">
      <img src="<?php echo BASE_URL; ?>/public/assets/img/logo.png" alt="LogiXpress Logo" style="width: 150px;"><span>LX</span>
    </a>
  </div>
  <div class="sidebar-wrapper">
    <ul class="nav">
      <!-- Dashboard -->
      <li class="nav-item <?= (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>">
        <a class="nav-link" href="<?php echo BASE_URL; ?>/View/Back_Office/Réclamations/dashboard.php">
          <i class="material-icons">dashboard</i>
          <p>Dashboard</p>
        </a>
      </li>

      <!-- Forms (Collapsible) -->
      <?php
      $formPages = ['dashboard.php', 'ajouterlivraison.php', 'extended.html', 'validation.html', 'map.php', 'ListeLiv.php', 'stats.php'];
      $isFormsActive = in_array(basename($_SERVER['PHP_SELF']), $formPages);
      ?>
      <li class="nav-item <?= $isFormsActive ? 'active' : ''; ?>">
        <a class="nav-link" data-toggle="collapse" href="#formsMenu" <?= $isFormsActive ? 'aria-expanded="true"' : ''; ?>>
          <i class="material-icons">content_paste</i>
          <p>Delivery Management <b class="caret"></b></p>
        </a>
        <div class="collapse <?= $isFormsActive ? 'show' : ''; ?>" id="formsMenu">
          <ul class="nav">
            <li class="nav-item <?= (basename($_SERVER['PHP_SELF']) == 'ajouterlivraison.php') ? 'active' : ''; ?>">
              <a class="nav-link" href="<?php echo BASE_URL; ?>/View/Back_Office/livraison/ajouterlivraison.php">
                <i class="material-icons">local_shipping</i>
                <p>Add a Delivery</p>
              </a>
            </li>
            <li class="nav-item <?= (basename($_SERVER['PHP_SELF']) == 'ListeLiv.php') ? 'active' : ''; ?>">
              <a class="nav-link" href="<?php echo BASE_URL; ?>/View/Back_Office/livraison/ListeLiv.php">
                <i class="material-icons">liste</i>
                <p>List Of Deliveries</p>
              </a>
            </li>
            <li class="nav-item <?= (basename($_SERVER['PHP_SELF']) == 'map.php') ? 'active' : ''; ?>">
              <a class="nav-link" href="<?php echo BASE_URL; ?>/View/Back_Office/livraison/map.php">
                <i class="material-icons">map</i>
                <p>Deliveries Route</p>
              </a>
            </li>
            <li class="nav-item <?= (basename($_SERVER['PHP_SELF']) == 'stats.php') ? 'active' : ''; ?>">

              <a class="nav-link" href="<?php echo BASE_URL; ?>/View/Back_Office/livraison/stats.php">
                <i class="material-icons">map</i>
                <p>statistics</p>
              </a>
            </li>
            <!-- More form links here -->
          </ul>
        </div>
      </li>
      <?php
      $userPages = ['client_management.php', 'Couriers_Management.php'];
      $isUserActive = in_array(basename($_SERVER['PHP_SELF']), $userPages);
      ?>
      <li class="nav-item <?= $isUserActive ? 'active' : ''; ?>">
        <a class="nav-link" data-toggle="collapse" href="#userMenu" <?= $isUserActive ? 'aria-expanded="true"' : ''; ?>>
          <i class="material-icons">group</i>
          <p>User Management <b class="caret"></b></p>
        </a>
        <div class="collapse <?= $isUserActive ? 'show' : ''; ?>" id="userMenu">
          <ul class="nav">
            <li class="nav-item <?= (basename($_SERVER['PHP_SELF']) == 'client_management.php') ? 'active' : ''; ?>">
              <a class="nav-link" href="<?php echo BASE_URL; ?>/View/Back_Office/user/client_management.php">
                <i class="material-icons">person</i>
                <p>Client Management</p>
              </a>
            </li>
            <li class="nav-item <?= (basename($_SERVER['PHP_SELF']) == 'Couriers_Management.php') ? 'active' : ''; ?>">
              <a class="nav-link" href="<?php echo BASE_URL; ?>/View/Back_Office/user/Couriers_Management.php">
                <i class="material-icons">two_wheeler</i>
                <p>Drivers Management</p>
              </a>
            </li>
          </ul>
        </div>
      </li>
      <?php
      $vehiclePages = ['add.php', 'listevehicules.php'];
      $isVehicleActive = in_array(basename($_SERVER['PHP_SELF']), $vehiclePages);
      ?>
      <li class="nav-item <?= $isVehicleActive ? 'active' : ''; ?>">
        <a class="nav-link" data-toggle="collapse" href="#vehicleMenu" <?= $isVehicleActive ? 'aria-expanded="true"' : ''; ?>>
          <i class="material-icons">directions_car</i>
          <p>Vehicle Management <b class="caret"></b></p>
        </a>
        <div class="collapse <?= $isVehicleActive ? 'show' : ''; ?>" id="vehicleMenu">
          <ul class="nav">
            <li class="nav-item <?= (basename($_SERVER['PHP_SELF']) == 'add.php') ? 'active' : ''; ?>">
              <a class="nav-link" href="<?php echo BASE_URL; ?>/View/Back_Office/vehicule/add.php">
                <i class="material-icons">add_circle</i>
                <p>Add a Vehicle</p>
              </a>
            </li>
            <li class="nav-item <?= (basename($_SERVER['PHP_SELF']) == 'listevehicules.php') ? 'active' : ''; ?>">
              <a class="nav-link" href="<?php echo BASE_URL; ?>/View/Back_Office/vehicule/listevehicules.php">
                <i class="material-icons">list</i>
                <p>Liste of Vehicles</p>
              </a>


          </ul>
        </div>
      </li>
      <?php
      $maintenancePages = ['addE.php', 'listeentretiens.php', 'sms.php'];
      $isMaintenanceActive = in_array(basename($_SERVER['PHP_SELF']), $maintenancePages);
      ?>
      <li class="nav-item <?= $isMaintenanceActive ? 'active' : ''; ?>">
        <a class="nav-link" data-toggle="collapse" href="#maintenanceMenu" <?= $isMaintenanceActive ? 'aria-expanded="true"' : ''; ?>>
          <i class="material-icons">build</i>
          <p>Maintenance Management<b class="caret"></b></p>
        </a>
        <div class="collapse <?= $isMaintenanceActive ? 'show' : ''; ?>" id="maintenanceMenu">
          <ul class="nav">
            <li class="nav-item <?= (basename($_SERVER['PHP_SELF']) == 'addE.php') ? 'active' : ''; ?>">
              <a class="nav-link" href="<?php echo BASE_URL; ?>/View/Back_Office/Entretien/addE.php">
                <i class="material-icons">add_circle</i>
                <p>Add a Maintenance</p>
              </a>
            </li>
            <li class="nav-item <?= (basename($_SERVER['PHP_SELF']) == 'listeentretiens.php') ? 'active' : ''; ?>">
              <a class="nav-link" href="<?php echo BASE_URL; ?>/View/Back_Office/entretien/listeentretiens.php">
                <i class="material-icons">list</i>
                <p>List of Maintenances</p>
              </a>
            </li>
            <li class="nav-item <?= (basename($_SERVER['PHP_SELF']) == 'sms.php') ? 'active' : ''; ?>">
              <a class="nav-link" href="<?php echo BASE_URL; ?>/View/Back_Office/sms/sms.php">
                <i class="material-icons">sms</i>
                <p>SMS</p>
              </a>
            </li>
          </ul>
        </div>
      </li>
      <?php
      $videoChatPages = ['../video_chat/admin.php'];
      $isVideoChatActive = in_array(basename($_SERVER['PHP_SELF']), $videoChatPages);
      ?>
      <li class="nav-item <?= $isVideoChatActive ? 'active' : ''; ?>">
        <a class="nav-link" data-toggle="collapse" href="#videoChatMenu" <?= $isVideoChatActive ? 'aria-expanded="true"' : ''; ?>>
          <i class="material-icons">video_call</i>
          <p>Video Chat <b class="caret"></b></p>
        </a>
        <div class="collapse <?= $isVideoChatActive ? 'show' : ''; ?>" id="videoChatMenu">
          <ul class="nav">
            <li class="nav-item <?= (basename($_SERVER['PHP_SELF']) == 'admin.php') ? 'active' : ''; ?>">
              <a class="nav-link" href="<?php echo BASE_URL; ?>/View/Back_Office/video_chat/admin.php">
                <i class="material-icons">call</i>
                <p>Broadcast To Clients</p>
              </a>
            </li>
          </ul>
        </div>
      </li>
      <?php
      $reclamationPages = ['Réclamations/claims.php'];
      $isReclamationActive = in_array(basename($_SERVER['PHP_SELF']), $reclamationPages);
      ?>
      <li class="nav-item <?= $isReclamationActive ? 'active' : ''; ?>">
        <a class="nav-link" data-toggle="collapse" href="#reclamationMenu" <?= $isReclamationActive ? 'aria-expanded="true"' : ''; ?>>
          <i class="material-icons">report_problem</i>
          <p>Reclamations <b class="caret"></b></p>
        </a>
        <div class="collapse <?= $isReclamationActive ? 'show' : ''; ?>" id="reclamationMenu">
          <ul class="nav">
            <li class="nav-item <?= (basename($_SERVER['PHP_SELF']) == 'claims.php') ? 'active' : ''; ?>">
              <a class="nav-link" href="<?php echo BASE_URL; ?>/View/Back_Office/Réclamations/claims.php">
                <i class="material-icons">list</i>
                <p>All Reclamations</p>
              </a>
            </li>
          </ul>
        </div>
      </li>
      <?php
      $interviewsPages = ['entretientRH/TableEntretien.php', 'entretientRH/calendarEntretient.php', 'entretientRH/TableCandidat.php']; // List of pages related to interviews
      $isInterviewsActive = in_array(basename($_SERVER['PHP_SELF']), $interviewsPages); // Check if current page is one of the interview pages
      ?>
      <li class="nav-item <?= $isInterviewsActive ? 'active' : ''; ?>">
        <a class="nav-link" data-toggle="collapse" href="#interviewsMenu" <?= $isInterviewsActive ? 'aria-expanded="true"' : ''; ?>>
          <i class="material-icons">assignment_ind</i> <!-- Change the icon as needed -->
          <p>Interviews <b class="caret"></b></p>
        </a>
        <div class="collapse <?= $isInterviewsActive ? 'show' : ''; ?>" id="interviewsMenu">
          <ul class="nav">
            <li class="nav-item <?= (basename($_SERVER['PHP_SELF']) == 'TableEntretien.php') ? 'active' : ''; ?>">
              <a class="nav-link" href="<?php echo BASE_URL; ?>/View/Back_Office/entretientRH/TableEntretien.php">
                <i class="material-icons">assignment_ind</i>
                <p>Interviews List</p>
              </a>
            </li>
            <li class="nav-item <?= (basename($_SERVER['PHP_SELF']) == 'TableCandidat.php') ? 'active' : ''; ?>">
              <a class="nav-link" href="<?php echo BASE_URL; ?>/View/Back_Office/entretientRH/TableCandidat.php">
                <i class="material-icons">person</i>
                <p>Candidats List</p>
              </a>
            </li>
            <li class="nav-item <?= (basename($_SERVER['PHP_SELF']) == 'calendarEntretient.php') ? 'active' : ''; ?>">
              <a class="nav-link" href="<?php echo BASE_URL; ?>/View/Back_Office/entretientRH/calendarEntretient.php">
                <i class="material-icons">calendar_today</i>
                <p>Calendar</p>
              </a>
            </li>
            <!-- You can add more menu items here if needed -->
          </ul>

        </div>
      </li>
      <?php
      $ordersPages = [
        'ordersPackaging/BackEmballage.php',
      ]; // List of pages related to packaging orders

      $isOrdersActive = in_array(basename($_SERVER['PHP_SELF']), $ordersPages); // Check if current page is one of the orders pages
      ?>
      <li class="nav-item <?= $isOrdersActive ? 'active' : ''; ?>">
        <a class="nav-link" data-toggle="collapse" href="#ordersMenu" <?= $isOrdersActive ? 'aria-expanded="true"' : ''; ?>>
          <i class="material-icons">local_shipping</i>
          <p>Packaging Orders <b class="caret"></b></p>
        </a>
        <div class="collapse <?= $isOrdersActive ? 'show' : ''; ?>" id="ordersMenu">
          <ul class="nav">
            <li class="nav-item <?= (basename($_SERVER['PHP_SELF']) == 'BackEmballage.php') ? 'active' : ''; ?>">
              <a class="nav-link" href="<?php echo BASE_URL; ?>/View/Back_Office/livraison/BackEmballage.php">
                <i class="material-icons">list_alt</i>
                <g>Packaging List</p>
              </a>
            </li>
          </ul>
        </div>
      </li>
      <?php
      $fingerprintPages = [
        'index.php', // Example of the fingerprint authentication page
      ]; // List of pages related to fingerprint authentication

      $isFingerprintActive = in_array(basename($_SERVER['PHP_SELF']), $fingerprintPages); // Check if current page is one of the fingerprint authentication pages
      ?>
      <li class="nav-item <?= $isFingerprintActive ? 'active' : ''; ?>">
        <a class="nav-link" data-toggle="collapse" href="#fingerprintMenu" <?= $isFingerprintActive ? 'aria-expanded="true"' : ''; ?>>
          <i class="material-icons">fingerprint</i>
          <p>Fingerprint Authentication <b class="caret"></b></p>
        </a>
        <div class="collapse <?= $isFingerprintActive ? 'show' : ''; ?>" id="fingerprintMenu">
          <ul class="nav">
            <li class="nav-item <?= (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>">
              <a class="nav-link" href="<?php echo BASE_URL; ?>/View/Back_Office/fingerprint/index.php">
                <i class="material-icons">fingerprint</i>
                <p>Fingerprint</p>
              </a>
            </li>
          </ul>
        </div>
      </li>

    </ul>
  </div>
  <div class="sidebar-background"></div>
</div>