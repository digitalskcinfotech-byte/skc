<?php
include_once("db/conn.php");
include('db/sequre-site.php');

// Handle delete action
if (isset($_POST['delete'])) {
    $id = $_POST['id'];
    // Get the resume filename before deleting the record
    $resumeQuery = mysqli_query($conn, "SELECT resume FROM job_applications WHERE application_id='$id'");
    $resumeRow = mysqli_fetch_assoc($resumeQuery);
    if ($resumeRow && !empty($resumeRow['resume'])) {
        $resumePath = "../Uploads/Resumes/" . $resumeRow['resume'];
        if (file_exists($resumePath)) {
            unlink($resumePath);
        }
    }
    $query = mysqli_query($conn, "DELETE FROM job_applications WHERE application_id='$id'");
    if ($query) {
        header("location:job_applications.php?err=Successfully deleted");
    } else {
        header("location:job_applications.php?err=Deletion failed: " . mysqli_error($conn));
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SKC INFOTECH - Job Applications</title>
    <link rel="shortcut icon" href="../assets/img/favicon.png" type="image/x-icon">
    <link href="dashboard-source/assets/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="dashboard-source/assets/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet" />
    <link href="dashboard-source/assets/vendors/themify-icons/css/themify-icons.css" rel="stylesheet" />
    <link href="dashboard-source/assets/vendors/jvectormap/jquery-jvectormap-2.0.3.css" rel="stylesheet" />
    <link href="dashboard-source/assets/css/main.min.css" rel="stylesheet" />
    <link href="dashboard-source/assets/css/dashboard.css" rel="stylesheet" />
    <link href="css/admin-responsive.css" rel="stylesheet" />
    <style>
        .important-field { font-weight: bold; }
        .visitors-table tbody tr td:last-child { display: flex; align-items: center; gap: 10px; }
        .alert-success { color: #155724; background-color: #d4edda; border-color: #c3e6cb; padding: 10px; margin-top: 10px; border-radius: 4px; }
        .alert-danger { color: #721c24; background-color: #f8d7da; border-color: #f5c6cb; padding: 10px; margin-top: 10px; border-radius: 4px; }
    </style>
    <script language="javascript">
        function myFunction() {
            return confirm("Are you sure to delete?");
        }
    </script>
</head>

<body class="fixed-navbar">
    <div class="page-wrapper">
        <?php include 'dashboard_header.php'; ?>
        <div class="content-wrapper">
            <div class="row pt-2 text-center" style="background-color:#00a7f3; color:#fff; font-weight:700;">
                <div class="col-lg-12">
                    <h4 style="text-transform: uppercase;">Job Applications</h4>
                </div>
            </div>
            <div class="page-content fade-in-up">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="ibox">
                            <div class="ibox-head">
                                <div class="ibox-title">Job Applications</div>
                                <div class="ibox-tools">
                                    <a class="ibox-collapse"><i class="fa fa-minus"></i></a>
                                </div>
                            </div>
                            <div class="ibox-body">
                                <?php
                                if (isset($_GET["msg"])) {
                                    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <strong>' . htmlspecialchars($_GET["msg"]) . '</strong>
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">×</span>
                                            </button>
                                        </div>';
                                }
                                if (isset($_GET["err"])) {
                                    $alertClass = strpos($_GET["err"], "Successfully") !== false ? "alert-success" : "alert-danger";
                                    echo '<div class="alert ' . $alertClass . ' alert-dismissible fade show" role="alert">
                                            <strong>' . htmlspecialchars($_GET["err"]) . '</strong>
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">×</span>
                                            </button>
                                        </div>';
                                }
                                ?>
                                <div class="table-responsive">
                                <table class="table table-striped table-hover visitors-table">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Job Title</th>
                                            <th>Full Name</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Resume</th>
                                            <th>Cover Letter</th>
                                            <th>Application Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $sql = "SELECT `application_id`, `job_title`, `full_name`, `email`, `phone`, `resume`, `cover_letter`, `application_date` FROM `job_applications` WHERE 1 ORDER BY application_id DESC";
                                        $query = mysqli_query($conn, $sql);
                                        while ($row = mysqli_fetch_array($query)) {
                                            ?>
                                            <tr>
                                                <td class="important-field"><?php echo htmlspecialchars($row['application_id']); ?></td>
                                                <td class="important-field"><?php echo htmlspecialchars($row['job_title']); ?></td>
                                                <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                                <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                                <td><a href="../Uploads/Resumes/<?php echo htmlspecialchars($row['resume']); ?>" target="_blank">View Resume</a></td>
                                                <td><?php echo htmlspecialchars($row['cover_letter']); ?></td>
                                                <td><?php echo htmlspecialchars(date('jS F Y', strtotime($row['application_date']))); ?></td>
                                                <td class="d-flex">
                                                    <form method="post" action="" onsubmit="return myFunction();" style="display:inline;">
                                                        <input type="hidden" name="id" value="<?php echo $row['application_id']; ?>" />
                                                        <button type="submit" name="delete" class="btn btn-danger btn-sm">
                                                            <i class="fa fa-trash" aria-hidden="true"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php include 'dashboard_footer.php'; ?>
        </div>
    </div>
    <div class="sidenav-backdrop backdrop"></div>
    <div class="preloader-backdrop">
        <div class="page-preloader">Loading</div>
    </div>
    <script src="dashboard-source/assets/vendors/jquery/dist/jquery.min.js" type="text/javascript"></script>
    <script src="dashboard-source/assets/vendors/popper.js/dist/umd/popper.min.js" type="text/javascript"></script>
    <script src="dashboard-source/assets/vendors/bootstrap/dist/js/bootstrap.min.js" type="text/javascript"></script>
    <script src="dashboard-source/assets/vendors/metisMenu/dist/metisMenu.min.js" type="text/javascript"></script>
    <script src="dashboard-source/assets/vendors/jquery-slimscroll/jquery.slimscroll.min.js" type="text/javascript"></script>
    <script src="dashboard-source/assets/vendors/chart.js/dist/Chart.min.js" type="text/javascript"></script>
    <script src="dashboard-source/assets/vendors/jvectormap/jquery-jvectormap-2.0.3.min.js" type="text/javascript"></script>
    <script src="dashboard-source/assets/vendors/jvectormap/jquery-jvectormap-world-mill-en.js" type="text/javascript"></script>
    <script src="dashboard-source/assets/vendors/jvectormap/jquery-jvectormap-us-aea-en.js" type="text/javascript"></script>
    <script src="dashboard-source/assets/js/app.min.js" type="text/javascript"></script>
    <script src="dashboard-source/assets/js/scripts/dashboard_1_demo.js" type="text/javascript"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
</body>
</html>