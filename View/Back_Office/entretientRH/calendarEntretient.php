<!--
=========================================================
* Material Dashboard 2 PRO - v3.1.0
=========================================================

* Product Page:  https://www.creative-tim.com/product/material-dashboard-pro 
* Copyright 2024 Creative Tim (https://www.creative-tim.com)
* Coded by Creative Tim

=========================================================

* The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.
-->









<?php
require_once "../../../config/config.php";

require_once "../../../controller/entretienrhC.php";
$entretienC = new entretienC();


function fetchInterviews($entretienC)
{
  $tab = $entretienC->listeEntretien();
  $interviews = [];
  foreach ($tab as $entretien) {
    $interviews[] = [
      'title' => $entretien['nom'] . ' ' . $entretien['prenom'],
      'start' => $entretien['date_entretien'],
      'link' => $entretien['lien_entretien'], // This is what goes into extendedProps

      'className' => 'bg-gradient-info'

    ];
  }
  return $interviews;
}




//----------------------------------------next event--------------------------






function getUpcomingInterviews($entretienC, $limit = 5)
{
  $tab = $entretienC->listeEntretien();
  $upcomingInterviews = [];
  $currentDateTime = new DateTime();

  foreach ($tab as $entretien) {
    $interviewDateTime = new DateTime($entretien['date_entretien']);
    if ($interviewDateTime > $currentDateTime) {
      $upcomingInterviews[] = $entretien;
    }
  }

  usort($upcomingInterviews, function ($a, $b) {
    return strtotime($a['date_entretien']) - strtotime($b['date_entretien']);
  });

  return array_slice($upcomingInterviews, 0, $limit);
}


function countInterviewsByStatus($entretienC)
{
  $tab = $entretienC->listeEntretien();
  $statusCounts = [
    'planifié' => 0,
    'effectué' => 0,
    'annulé' => 0
  ];

  foreach ($tab as $entretien) {
    $status = strtolower($entretien['Statut']);
    if (array_key_exists($status, $statusCounts)) {
      $statusCounts[$status]++;
    }
  }

  error_log("Status Counts: " . print_r($statusCounts, true));
  return $statusCounts;
}




$initialInterviews = fetchInterviews($entretienC);

$upcomingInterviews = getUpcomingInterviews($entretienC);

$statusCounts = countInterviewsByStatus($entretienC);
$totalInterviews = array_sum($statusCounts);

$planifiePercent = $totalInterviews > 0 ? round(($statusCounts['planifié'] / $totalInterviews) * 100) : 0;
$effectuePercent = $totalInterviews > 0 ? round(($statusCounts['effectué'] / $totalInterviews) * 100) : 0;
$annulePercent = $totalInterviews > 0 ? round(($statusCounts['annulé'] / $totalInterviews) * 100) : 0;


error_log("Total Interviews: $totalInterviews");
error_log("Percentages - Planifié: $planifiePercent, Effectué: $effectuePercent, Annulé: $annulePercent");

?>

<!DOCTYPE html>
<style>/* General FullCalendar button styles with #2ecc71 green */
.fc-button {
    background-color: #2ecc71 !important; /* Green background */
    border-color: #27ae60 !important;
    color: #fff !important;
    font-weight: bold;
    border-radius: 0.375rem;
    padding: 6px 12px;
    margin: 2px;
    transition: background-color 0.2s ease-in-out;
}

/* Hover state */
.fc-button:hover:not(:disabled) {
    background-color: #27ae60 !important; /* Darker green */
    border-color: #229954 !important;
}

/* Active (selected) view button */
.fc-button-active {
    background-color: #229954 !important;
    border-color: #1e8449 !important;
}

/* Disabled state (e.g. today button when you're on today) */
.fc-button:disabled {
    background-color: #a9dfbf !important;
    border-color: #a9dfbf !important;
    color: #fff !important;
    opacity: 0.65;
}
</style>
<html lang="en">
<?php require_once '../includes/header.php'; ?>
<!-- FullCalendar CSS and JS -->
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js'></script>

<body class="">
  <?php require_once '../includes/configurator.php'; ?>
  <?php require_once '../includes/sidenav.php'; ?>
  <div class="main-panel">
    <?php require_once '../includes/navbar.php'; ?>
    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-9 col-md-12">
            <div class="card">
              <div class="card-header card-header-unigreen card-header-icon">
                <div class="card-icon">
                  <i class="material-icons">calendar_today</i>
                </div>
                <h2 class="card-title">Interviews calendar</h2>
              </div>
              <div class="card-body">
                <div class="toolbar">
                  <!-- Here you can write extra buttons/actions for the toolbar -->
                </div>
                <div id="calendar"></div>
              </div>
            </div>
          </div>

          <!-- --------------------------------Next Events--------------------->
          <div class="col-lg-3 col-md-12">
            <div class="card next-events-card">
              <div class="card-header card-header-unigreen card-header-icon">
                <div class="card-icon">
                  <i class="material-icons">notifications</i>
                </div>
                <h4 class="card-title">Next Interviews</h4>
              </div>
              <div class="card-body border-radius-lg p-3">
                <?php if ($upcomingInterviews): ?>
                  <?php foreach ($upcomingInterviews as $interview): ?>
                    <div class="d-flex mt-4 ">
                      <div class="icon icon-shape bg-gradient-dark shadow text-center">
                        <i class="material-icons">notifications</i>
                      </div>
                      <div class="ms-5">
                        <div class="numbers">
                          <h6 class="mb-1 text-dark text-sm">Interview with <?php echo htmlspecialchars($interview['nom'] . ' ' . $interview['prenom']); ?></h6>
                          <span class="text-sm"><?php echo date('d F Y, \a\t H:i A', strtotime($interview['date_entretien'])); ?></span>
                        </div>
                      </div>
                    </div>
                  <?php endforeach; ?>
                <?php else: ?>
                  <div class="d-flex">

                    <div class="ms-5">
                      <div class="numbers">
                        <h6 class="mb-1 text-dark text-sm">No upcoming interviews</h6>
                      </div>
                    </div>
                  </div>
                <?php endif; ?>
              </div>
            </div>
            <!-- Pie Chart Section -->
            <div class="card card-chart">
              <div class="card-header card-header-unigreen card-header-icon">
                <div class="card-icon">
                  <i class="material-icons">pie_chart</i>
                </div>
                <h4 class="card-title">Interviews Chart</h4>
              </div>
              <div class="card-body">
                <div id="chartPreferences" class="ct-chart"></div>
              </div>
              <div class="card-footer">
                <div class="row">
                  <div class="col-md-12">
                    <h6 class="card-category">Legend</h6>
                  </div>
                  <div class="col-md-12">
                    <i class="fa fa-circle text-info"></i> Planned
                    <i class="fa fa-circle text-warning"></i> Performed
                    <i class="fa fa-circle text-danger"></i> Canceled
                  </div>
                </div>
              </div>
            </div>



          </div>
        </div>
      </div>
    </div>
    <?php require_once '../includes/footer.php'; ?>

    <script src="../../../Public/assets/js/plugins/dragula/dragula.min.js"></script>
    <script src="../../../Public/assets/js/plugins/jkanban/jkanban.min.js"></script>
    <!--   Core JS Files   -->
    <script src="../../../Public/assets/js/core/jquery.min.js"></script>
    <script src="../../../Public/assets/js/core/popper.min.js"></script>
    <script src="../../../Public/assets/js/core/bootstrap-material-design.min.js"></script>
    <script src="../../../Public/assets/js/plugins/perfect-scrollbar.min.js"></script>
    <<!-- DataTables.net Plugin, full documentation here: https://datatables.net/ -->
      <script src="../../../Public/assets/js/plugins/jquery.dataTables.min.js"></script>
      <!-- Control Center for Material Dashboard: parallax effects, scripts for the example pages etc -->
      <script src="../../../Public/assets/js/material-dashboard.min6c54.js?v=2.2.2" type="text/javascript"></script>
      <!-- Material Dashboard DEMO methods, don't include it in your project! -->


      <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js'></script>





      <!-- Colorful Interview Modal -->
      <div class="modal fade" id="interviewModal" tabindex="-1" aria-labelledby="interviewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content shadow-lg border-0 rounded-4">
            <div class="modal-header bg-gradient-primary text-white rounded-top-4">
              <h5 class="modal-title" id="interviewModalLabel">
                <i class="material-icons me-2">event</i> Interview Details
              </h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body bg-light p-4">
              <div class="mb-3">
                <i class="material-icons text-primary me-2">person</i>
                <strong>Candidate:</strong> <span id="modalCandidateName" class="text-dark"></span>
              </div>
              <div class="mb-3">
                <i class="material-icons text-success me-2">schedule</i>
                <strong>Date:</strong> <span id="modalInterviewDate" class="text-dark"></span>
              </div>
              <div class="mb-3">
                <i class="material-icons text-danger me-2">link</i>
                <strong>Meeting Link:</strong>
                <a href="#" target="_blank" id="modalInterviewLink" class="text-decoration-underline text-danger"></a>
              </div>
            </div>

            <div class="modal-footer bg-gradient-light border-0 rounded-bottom-4">
              <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
              <!-- Inside your Bootstrap Modal body or footer -->
              <a id="modalInterviewLink" class="btn btn-unigreen" href="#" target="_blank">Join Interview</a>
            </div>
          </div>
        </div>
      </div>


      <script>
        document.addEventListener('DOMContentLoaded', function() {
          var calendarEl = document.getElementById('calendar');

          var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            events: <?php echo json_encode($initialInterviews); ?>,
            eventClick: function(info) {
              // Candidate name & date
              document.getElementById('modalCandidateName').textContent = info.event.title;
              document.getElementById('modalInterviewDate').textContent = new Date(info.event.start).toLocaleString();

              // Get and assign interview link
              const link = info.event.extendedProps.link || '#';
              const modalLink = document.getElementById('modalInterviewLink');
              modalLink.href = link;
              modalLink.textContent = "Click to Join the Interview";
              modalLink.target = "_blank"; // Open in new tab
              modalLink.classList.remove("disabled"); // Ensure button is active
              if (link === "#") {
                modalLink.classList.add("disabled");
              }

              // Show modal
              var interviewModal = new bootstrap.Modal(document.getElementById('interviewModal'));
              interviewModal.show();
            },
            headerToolbar: {
              left: 'prev,next today',
              center: 'title',
              right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            eventTimeFormat: {
              hour: '2-digit',
              minute: '2-digit',
              hour12: false
            }
          });

          calendar.render();
        });
      </script>





      <script src="../../../Public/assets/js/plugins/chartist.min.js"></script>







      <!-----------------------------------stat----------------------------------------->
      <script>
        $(document).ready(function() {
          var planifiePercent = <?php echo $planifiePercent; ?>;

          var annulePercent = <?php echo $annulePercent; ?>;
          var effectuePercent = <?php echo $effectuePercent; ?>;


          if (planifiePercent === 0 && annulePercent === 0 && effectuePercent === 0) {
            var dataPreferences = {
              labels: ['No Data'],
              series: [100]
            };
          } else {

            var labels = [];
            var series = [];

            if (planifiePercent > 0) {
              labels.push('' + planifiePercent + '%');
              series.push(planifiePercent);
            }

            if (annulePercent > 0) {
              labels.push('' + annulePercent + '%');
              series.push(annulePercent);
            }
            if (effectuePercent > 0) {
              labels.push(' ' + effectuePercent + '%');
              series.push(effectuePercent);
            }

            var dataPreferences = {
              labels: labels,
              series: series
            };
          }

          var optionsPreferences = {
            height: '230px',
            labelInterpolationFnc: function(value) {
              if (value === 'No Data') {
                return 'No Data';
              }
              return value;
            }
          };

          new Chartist.Pie('#chartPreferences', dataPreferences, optionsPreferences);
        });
      </script>

      <!-----------------------------------end----------------------------------------->


      <script>
        $(document).ready(function() {
          $().ready(function() {
            $sidebar = $('.sidebar');

            $sidebar_img_container = $sidebar.find('.sidebar-background');

            $full_page = $('.full-page');

            $sidebar_responsive = $('body > .navbar-collapse');

            window_width = $(window).width();

            fixed_plugin_open = $('.sidebar .sidebar-wrapper .nav li.active a p').html();

            if (window_width > 767 && fixed_plugin_open == 'Dashboard') {
              if ($('.fixed-plugin .dropdown').hasClass('show-dropdown')) {
                $('.fixed-plugin .dropdown').addClass('open');
              }

            }

            $('.fixed-plugin a').click(function(event) {
              // Alex if we click on switch, stop propagation of the event, so the dropdown will not be hide, otherwise we set the  section active
              if ($(this).hasClass('switch-trigger')) {
                if (event.stopPropagation) {
                  event.stopPropagation();
                } else if (window.event) {
                  window.event.cancelBubble = true;
                }
              }
            });

            $('.fixed-plugin .active-color span').click(function() {
              $full_page_background = $('.full-page-background');

              $(this).siblings().removeClass('active');
              $(this).addClass('active');

              var new_color = $(this).data('color');

              if ($sidebar.length != 0) {
                $sidebar.attr('data-color', new_color);
              }

              if ($full_page.length != 0) {
                $full_page.attr('filter-color', new_color);
              }

              if ($sidebar_responsive.length != 0) {
                $sidebar_responsive.attr('data-color', new_color);
              }
            });

            $('.fixed-plugin .background-color .badge').click(function() {
              $(this).siblings().removeClass('active');
              $(this).addClass('active');

              var new_color = $(this).data('background-color');

              if ($sidebar.length != 0) {
                $sidebar.attr('data-background-color', new_color);
              }
            });

            $('.fixed-plugin .img-holder').click(function() {
              $full_page_background = $('.full-page-background');

              $(this).parent('li').siblings().removeClass('active');
              $(this).parent('li').addClass('active');


              var new_image = $(this).find("img").attr('src');

              if ($sidebar_img_container.length != 0 && $('.switch-sidebar-image input:checked').length != 0) {
                $sidebar_img_container.fadeOut('fast', function() {
                  $sidebar_img_container.css('background-image', 'url("' + new_image + '")');
                  $sidebar_img_container.fadeIn('fast');
                });
              }

              if ($full_page_background.length != 0 && $('.switch-sidebar-image input:checked').length != 0) {
                var new_image_full_page = $('.fixed-plugin li.active .img-holder').find('img').data('src');

                $full_page_background.fadeOut('fast', function() {
                  $full_page_background.css('background-image', 'url("' + new_image_full_page + '")');
                  $full_page_background.fadeIn('fast');
                });
              }

              if ($('.switch-sidebar-image input:checked').length == 0) {
                var new_image = $('.fixed-plugin li.active .img-holder').find("img").attr('src');
                var new_image_full_page = $('.fixed-plugin li.active .img-holder').find('img').data('src');

                $sidebar_img_container.css('background-image', 'url("' + new_image + '")');
                $full_page_background.css('background-image', 'url("' + new_image_full_page + '")');
              }

              if ($sidebar_responsive.length != 0) {
                $sidebar_responsive.css('background-image', 'url("' + new_image + '")');
              }
            });

            $('.switch-sidebar-image input').change(function() {
              $full_page_background = $('.full-page-background');

              $input = $(this);

              if ($input.is(':checked')) {
                if ($sidebar_img_container.length != 0) {
                  $sidebar_img_container.fadeIn('fast');
                  $sidebar.attr('data-image', '#');
                }

                if ($full_page_background.length != 0) {
                  $full_page_background.fadeIn('fast');
                  $full_page.attr('data-image', '#');
                }

                background_image = true;
              } else {
                if ($sidebar_img_container.length != 0) {
                  $sidebar.removeAttr('data-image');
                  $sidebar_img_container.fadeOut('fast');
                }

                if ($full_page_background.length != 0) {
                  $full_page.removeAttr('data-image', '#');
                  $full_page_background.fadeOut('fast');
                }

                background_image = false;
              }
            });

            $('.switch-sidebar-mini input').change(function() {
              $body = $('body');

              $input = $(this);

              if (md.misc.sidebar_mini_active == true) {
                $('body').removeClass('sidebar-mini');
                md.misc.sidebar_mini_active = false;

                if ($(".sidebar").length != 0) {
                  var ps = new PerfectScrollbar('.sidebar');
                }
                if ($(".sidebar-wrapper").length != 0) {
                  var ps1 = new PerfectScrollbar('.sidebar-wrapper');
                }
                if ($(".main-panel").length != 0) {
                  var ps2 = new PerfectScrollbar('.main-panel');
                }
                if ($(".main").length != 0) {
                  var ps3 = new PerfectScrollbar('main');
                }

              } else {

                if ($(".sidebar").length != 0) {
                  var ps = new PerfectScrollbar('.sidebar');
                  ps.destroy();
                }
                if ($(".sidebar-wrapper").length != 0) {
                  var ps1 = new PerfectScrollbar('.sidebar-wrapper');
                  ps1.destroy();
                }
                if ($(".main-panel").length != 0) {
                  var ps2 = new PerfectScrollbar('.main-panel');
                  ps2.destroy();
                }
                if ($(".main").length != 0) {
                  var ps3 = new PerfectScrollbar('main');
                  ps3.destroy();
                }


                setTimeout(function() {
                  $('body').addClass('sidebar-mini');

                  md.misc.sidebar_mini_active = true;
                }, 300);
              }


              var simulateWindowResize = setInterval(function() {
                window.dispatchEvent(new Event('resize'));
              }, 180);


              setTimeout(function() {
                clearInterval(simulateWindowResize);
              }, 1000);

            });
          });
        });
      </script>

      <script>
        $(document).ready(function() {

          if (!$.fn.DataTable.isDataTable('#datatables')) {
            $('#datatables').DataTable({
              "pagingType": "full_numbers",
              "lengthMenu": [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
              ],
              responsive: true,
              language: {
                search: "_INPUT_",
                searchPlaceholder: "Search records",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                paginate: {
                  first: "First",
                  last: "Last",
                  next: "Next",
                  previous: "Previous"
                }
              },
              columnDefs: [{
                targets: -1,
                orderable: false
              }]
            });


            $('.dataTables_filter input').addClass('form-control');
            $('.dataTables_length select').addClass('form-control');
          }
        });
      </script>
      <script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015" integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ==" data-cf-beacon='{"rayId":"926215487d4a5bca","version":"2025.3.0","serverTiming":{"name":{"cfExtPri":true,"cfL4":true,"cfSpeedBrain":true,"cfCacheStatus":true}},"token":"1b7cbb72744b40c580f8633c6b62637e","b":1}' crossorigin="anonymous"></script>

      <script>
        if (document.getElementById('TableEntretien')) {
          const dataTableSearch = new simpleDatatables.DataTable("#TableEntretien", {
            searchable: true,
            fixedHeight: false,

          });

          document.querySelectorAll(".export").forEach(function(el) {
            el.addEventListener("click", function(e) {
              var type = el.dataset.type;

              var data = {
                type: type,
                filename: "Interviews-" + type,
              };

              if (type === "csv") {
                data.columnDelimiter = " | ";
              }

              dataTableSearch.export(data);
            });
          });
        };
      </script>

      <script>
        if (document.getElementById('TableEntretien')) {
          const dataTableSearch = new simpleDatatables.DataTable("#TableEntretien", {
            searchable: true,
            fixedHeight: false,

          });

          document.querySelectorAll(".export").forEach(function(el) {
            el.addEventListener("click", function(e) {
              var type = el.dataset.type;

              var data = {
                type: type,
                filename: "Interviews-" + type,
              };

              if (type === "csv") {
                data.columnDelimiter = " | ";
              }

              dataTableSearch.export(data);
            });
          });
        };
      </script>
      <!-- Kanban scripts -->
      <script src="../../../Public/assets/js/plugins/dragula/dragula.min.js"></script>
      <script src="../../../Public/assets/js/plugins/jkanban/jkanban.min.js"></script>
      <script>
        var win = navigator.platform.indexOf('Win') > -1;
        if (win && document.querySelector('#sidenav-scrollbar')) {
          var options = {
            damping: '0.5'
          }
          Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
        }
      </script>
<script>document.addEventListener('DOMContentLoaded', function () {
    // Delay to ensure the button is rendered
    setTimeout(() => {
        const todayButton = document.querySelector('.fc-today-button');
        if (todayButton) {
            todayButton.style.backgroundColor = '#2ecc71';
            todayButton.style.borderColor = '#2ecc71';
            todayButton.style.color = '#2ecc71';
            todayButton.style.fontWeight = 'bold';
        }
    }, 50);
});
</script>
</body>


<!-- Mirrored from demos.creative-tim.com/material-dashboard-pro-bs4/examples/tables/datatables.net.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 25 Mar 2025 23:11:05 GMT -->

</html>