<?php
include_once("db/conn.php");
include('db/sequre-site.php');

// Handle delete action
if (isset($_POST['delete'])) {
    $id = $_POST['id'];
    $query = mysqli_query($conn, "DELETE FROM job_postings WHERE job_id='$id'");
    if ($query) {
        header("location:job_management.php?err=Successfully deleted");
    } else {
        header("location:job_management.php?err=Deletion failed: " . mysqli_error($conn));
    }
}

// Handle submit action
if (isset($_POST['submit'])) {
    $job_title = $_POST['job_title'];
    $location = $_POST['location'];
    $job_type = $_POST['job_type'];
    $experience = $_POST['experience'];
    $description = $_POST['description'];
    $status = $_POST['status'];
    $posted_date = date('Y-m-d');

    $sql = "INSERT INTO `job_postings`(`job_title`, `location`, `job_type`, `experience`, `description`, `posted_date`, `status`) VALUES ('$job_title', '$location', '$job_type', '$experience', '$description', '$posted_date', '$status')";
    $query = mysqli_query($conn, $sql);
    if ($query) {
        header("Location:job_management.php?msg=New record submitted successfully");
    } else {
        echo "Failed: " . mysqli_error($conn);
    }
}

// Handle update action
if (isset($_POST['update'])) {
    $id = trim($_POST['id']);
    $job_title = $_POST['job_title'];
    $location = $_POST['location'];
    $job_type = $_POST['job_type'];
    $experience = $_POST['experience'];
    $description = $_POST['description'];
    $status = $_POST['status'];

    $update = mysqli_query($conn, "UPDATE job_postings SET job_title='$job_title', location='$location', job_type='$job_type', experience='$experience', description='$description', status='$status' WHERE job_id='$id'");
    if ($update) {
        $err = "Successfully updated";
    } else {
        $err = mysqli_error($conn);
    }
    header("location:job_management.php?err=" . $err);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SKC INFOTECH - Job Management</title>
    <link rel="shortcut icon" href="../assets/img/favicon.png" type="image/x-icon">
    <link href="dashboard-source/assets/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="dashboard-source/assets/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet" />
    <link href="dashboard-source/assets/vendors/themify-icons/css/themify-icons.css" rel="stylesheet" />
    <link href="dashboard-source/assets/vendors/jvectormap/jquery-jvectormap-2.0.3.css" rel="stylesheet" />
    <link href="dashboard-source/assets/css/main.min.css" rel="stylesheet" />
    <link href="dashboard-source/assets/css/main.css" rel="stylesheet" />
    <link href="dashboard-source/assets/css/dashboard.css" rel="stylesheet" />
    <link href="css/admin-responsive.css" rel="stylesheet" />
    <style>
        .important-field {
            font-weight: bold;
        }
        .visitors-table tbody tr td:last-child {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
            padding: 10px;
            margin-top: 10px;
            border-radius: 4px;
        }
        .alert-danger {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
            padding: 10px;
            margin-top: 10px;
            border-radius: 4px;
        }
    </style>
    <script language="javascript">
        function myFunction() {
            if (confirm("Are you sure to delete?") == true) {
                return true;
            } else {
                return false;
            }
        }
    </script>
</head>

<body class="fixed-navbar">
    <?php
    if (isset($_REQUEST['xedit'])) {
        $id = $_REQUEST['id'];
        $qre = mysqli_query($conn, "SELECT * FROM job_postings WHERE job_id=$id");
        if ($fetch = mysqli_fetch_array($qre)) {
            $id = $fetch['job_id'];
            $job_title = $fetch['job_title'];
            $location = $fetch['location'];
            $job_type = $fetch['job_type'];
            $experience = $fetch['experience'];
            $description = $fetch['description'];
            $status = $fetch['status'];
        }
    }
    ?>
    <div class="page-wrapper">
        <?php include 'dashboard_header.php'; ?>
        <div class="content-wrapper">
            <div class="row pt-2 text-center" style="background-color:#00a7f3; color:#fff; font-weight:700;">
                <div class="col-lg-12">
                    <h4 style="text-transform: uppercase;">Job Management</h4>
                </div>
            </div>
            <div class="page-content fade-in-up">
                <div class="row">
                    <div class="col-md-12">
                        <div class="ibox">
                            <div class="ibox-head">
                                <div class="ibox-title">Job Postings</div>
                                <div class="ibox-tools">
                                    <a class="ibox-collapse"><i class="fa fa-minus"></i></a>
                                </div>
                            </div>
                            <div class="ibox-body">
                                <?php
                                if (isset($_GET["msg"])) {
                                    $msg = $_GET["msg"];
                                    echo '
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <strong>' . htmlspecialchars($msg) . '</strong>
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">×</span>
                                            </button>
                                        </div>';
                                }
                                if (isset($_GET["err"])) {
                                    $err = $_GET["err"];
                                    $alertClass = strpos($err, "Successfully") !== false ? "alert-success" : "alert-danger";
                                    echo '
                                        <div class="alert ' . $alertClass . ' alert-dismissible fade show" role="alert">
                                            <strong>' . htmlspecialchars($err) . '</strong>
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">×</span>
                                            </button>
                                        </div>';
                                }
                                ?>
                                <form action="" method="POST">
                                    <input type="hidden" id="id" name="id" readonly="readonly" value="<?php if (isset($_REQUEST['xedit'])) { echo $id; } ?>" />
                                    <div class="row">
                                        <div class="col-sm-3 form-group">
                                            <label>Job Title <span class="text-danger">*</span></label>
                                            <input class="form-control" type="text" name="job_title" value="<?php if (isset($_REQUEST['xedit'])) { echo strtoupper($job_title); } ?>" placeholder="Enter Job Title" style="text-transform:uppercase;" required oninput="this.value = this.value.toUpperCase();">
                                        </div>
                                        <div class="col-sm-2 form-group">
                                            <label>Location <span class="text-danger">*</span></label>
                                            <input class="form-control" type="text" name="location" value="<?php if (isset($_REQUEST['xedit'])) { echo $location; } ?>" placeholder="Enter Location" required>
                                        </div>
                                        <div class="col-sm-2 form-group">
                                            <label>Job Type <span class="text-danger">*</span></label>
                                            <select class="form-control" name="job_type" required>
                                                <option value="" disabled <?php if (!isset($_REQUEST['xedit'])) { echo 'selected'; } ?>>Select Job Type</option>
                                                <option value="Full-Time" <?php if (isset($_REQUEST['xedit']) && $job_type == 'Full-Time') { echo 'selected'; } ?>>Full-Time</option>
                                                <option value="Part-Time" <?php if (isset($_REQUEST['xedit']) && $job_type == 'Part-Time') { echo 'selected'; } ?>>Part-Time</option>
                                                <option value="Contract" <?php if (isset($_REQUEST['xedit']) && $job_type == 'Contract') { echo 'selected'; } ?>>Contract</option>
                                                <option value="Internship" <?php if (isset($_REQUEST['xedit']) && $job_type == 'Internship') { echo 'selected'; } ?>>Internship</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-3 form-group">
                                            <label>Experience <span class="text-danger">*</span></label>
                                            <input class="form-control" type="text" name="experience" value="<?php if (isset($_REQUEST['xedit'])) { echo $experience; } ?>" placeholder="Enter Experience" required>
                                        </div>
                                        <div class="col-sm-2 form-group">
                                            <label>Status <span class="text-danger">*</span></label>
                                            <select class="form-control" name="status" required>
                                                <option value="Open" <?php if (isset($_REQUEST['xedit']) && $status == 'Open') { echo 'selected'; } ?>>Open</option>
                                                <option value="Closed" <?php if (isset($_REQUEST['xedit']) && $status == 'Closed') { echo 'selected'; } ?>>Closed</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-12 form-group">
                                            <label>Description <span class="text-danger">*</span></label>
                                            <textarea class="form-control" name="description" cols="30" rows="3" placeholder="Enter Description" required><?php if (isset($_REQUEST['xedit'])) { echo $description; } ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <?php if (isset($_REQUEST['xedit'])) { ?>
                                            <button class="btn btn-success" type="submit" name="update">Update</button>
                                        <?php } else { ?>
                                            <button class="btn btn-success" type="submit" name="submit">Submit</button>
                                        <?php } ?>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="page-content fade-in-up">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="ibox">
                            <div class="ibox-head">
                                <div class="ibox-title">Job Details</div>
                                <div class="ibox-tools">
                                    <a class="ibox-collapse"><i class="fa fa-minus"></i></a>
                                </div>
                            </div>
                            <div class="ibox-body">
                                <div class="table-responsive">
                                <table class="table table-striped table-hover visitors-table">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Job Title</th>
                                            <th>Location</th>
                                            <th>Job Type</th>
                                            <th>Experience</th>
                                            <th class="job-desc-col">Description</th>
                                            <th>Posted Date</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $sql = "SELECT `job_id`, `job_title`, `location`, `job_type`, `experience`, `description`, `posted_date`, `status` FROM `job_postings` WHERE 1 ORDER BY job_id DESC";
                                        $query = mysqli_query($conn, $sql);
                                        while ($row = mysqli_fetch_array($query)) {
                                            ?>
                                            <tr>
                                                <td class="important-field"><?php echo htmlspecialchars($row['job_id']); ?></td>
                                                <td class="important-field"><?php echo htmlspecialchars($row['job_title']); ?></td>
                                                <td><?php echo htmlspecialchars($row['location']); ?></td>
                                                <td><?php echo htmlspecialchars($row['job_type']); ?></td>
                                                <td><?php echo htmlspecialchars($row['experience']); ?></td>
                                                <td><?php echo htmlspecialchars($row['description']); ?></td>
                                                <td><?php echo htmlspecialchars(date('jS F Y', strtotime($row['posted_date']))); ?></td>
                                                <td><?php echo htmlspecialchars($row['status']); ?></td>
                                                <td class="d-flex">
                                                    <a href="job_management.php?xedit=1&id=<?php echo $row['job_id']; ?>" class="btn btn-warning btn-sm">
                                                            <i class="fa fa-pencil-square" aria-hidden="true"></i>
                                                        </a>
                                                    <form method="post" action="" onsubmit="return myFunction();" style="display:inline;">
                                                        <input type="hidden" name="id" value="<?php echo $row['job_id']; ?>" />
                                                        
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