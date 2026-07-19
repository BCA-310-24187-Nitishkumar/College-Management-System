<?php session_start();

include_once 'database.php';
if (!isset($_SESSION['user'])) {
  header('Location:./login.php');
  exit;
}

function getRowCount($conn, $tableName) {
  $safeTable = preg_replace('/[^a-zA-Z0-9_]/', '', $tableName);
  if (empty($safeTable)) {
    return 0;
  }

  // SQL example: SELECT COUNT(*) AS count FROM `table_name`
  $sql = "SELECT COUNT(*) AS count FROM `{$safeTable}`";
  $result = $conn->query($sql);
  if ($result && $row = $result->fetch_assoc()) {
    return (int) ($row['count'] ?? 0);
  }
  return 0;
}

$stats = [
  'teachers' => getRowCount($conn, 'teacher'),
  'students' => getRowCount($conn, 'student'),
  'subjects' => getRowCount($conn, 'subject'),
  'parents' => getRowCount($conn, 'parent')
];
?>

<!DOCTYPE html>

<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title> Dashboard</title><link rel="icon" href="../img/favicon2.png">
  <?php include_once 'header.php'; ?>
  <style>
    .dashboard-stat-grid {
      margin-top: 18px;
    }

    .stat-card {
      position: relative;
      overflow: hidden;
      min-height: 150px;
      padding: 22px 18px;
      border-radius: 18px;
      background: rgba(255, 230, 110, 0.18);
      border: 1px solid rgba(255, 245, 185, 0.35);
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      color: #5a4a00;
    }

    .stat-card::before {
      content: '';
      position: absolute;
      inset: auto -20% -60% auto;
      width: 90px;
      height: 90px;
      background: rgba(255, 255, 255, 0.12);
      border-radius: 50%;
      pointer-events: none;
    }

    .stat-card .stat-icon {
      font-size: 2rem;
      margin-bottom: 10px;
      color: #8a6a00;
    }

    .stat-card h3 {
      margin: 0;
      font-size: 2rem;
      font-weight: 700;
    }

    .stat-card p {
      margin: 6px 0 0;
      font-size: 0.95rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      opacity: 0.82;
    }
  </style>
</head>

<body class="nav-md">
  <div class="container body">
    <div class="main_container">
      <div class="col-md-3 left_col">
        <?php include_once 'sidebar.php'; ?>

      </div>

      <?php include_once 'nav-menu.php'; ?>

      <!-- page content -->
      <div class="right_col" role="main">
        <div class="row">
          <div class="col-md-12">
            <div class="">
              <div class="x_content">

                <div class="row g-3 dashboard-stat-grid">
                  <div class="col-12 col-sm-6 col-xl-3">
                    <div class="stat-card text-center">
                      <i class="fa fa-user stat-icon"></i>
                      <h3><?php echo (int)$stats['students']; ?></h3>
                      <p>Total Students</p>
                    </div>
                  </div>
                  <div class="col-12 col-sm-6 col-xl-3">
                    <div class="stat-card text-center">
                      <i class="fa fa-black-tie stat-icon"></i>
                      <h3><?php echo (int)$stats['teachers']; ?></h3>
                      <p>Total Teachers</p>
                    </div>
                  </div>
                  <div class="col-12 col-sm-6 col-xl-3">
                    <div class="stat-card text-center">
                      <i class="fa fa-book stat-icon"></i>
                      <h3><?php echo (int)$stats['subjects']; ?></h3>
                      <p>Total Subjects</p>
                    </div>
                  </div>
                  <div class="col-12 col-sm-6 col-xl-3">
                    <div class="stat-card text-center">
                      <i class="fa fa-users stat-icon"></i>
                      <h3><?php echo (int)$stats['parents']; ?></h3>
                      <p>Registered Parents</p>
                    </div>
                  </div>
                </div>


              </div>
            </div>
          </div>
        </div>




















      </div>
      <!-- /page content -->

      <!-- footer content -->
      <footer>
        <div class="pull-right">
          Gentelella - Bootstrap Admin Template by <a href="https://colorlib.com">Colorlib</a>
        </div>
        <div class="clearfix"></div>
      </footer>
      <!-- /footer content -->
    </div>
  </div>
  <?php include_once 'footer.php'; ?>

</body>

</html>