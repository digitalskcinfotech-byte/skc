<?php 
include('admin/db/conn.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Careers | SKC Infotech</title>
    <meta name="description" content="Explore exciting career opportunities at SKC Infotech. Join our innovative team and grow your career in technology. Apply for open positions today!">
    <meta name="keywords" content="SKC Infotech careers, jobs, technology jobs, IT jobs, software jobs, web development jobs, apply, openings, Kolkata, career opportunities">
    <meta name="author" content="SKC Infotech">
    <link rel="icon" type="image/x-icon" href="images/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400..800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Archivo:ital,wght@0,100..900;1,100..900&display=stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" integrity="sha512-tS3S5qG0BlhnQROyJXvNjeEM4UpMXHrQfTGmbQ1gKmelCxlSEBUaxhRBj/EFTzpbP4RVSrpEikbmdJobCvhE3g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" integrity="sha512-sMXtMNL1zRzolHYKEujM2AqCLUR9F2C4/05cdbxjjLSRvMQIciEPCQZo++nk7go3BtSuK9kfa/s+a4f4i5pLkw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="css/responsive.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <style>
        .job-card { border: 1px solid #ddd; border-radius: 8px; padding: 20px; margin-bottom: 20px; }
        .job-card h3 { font-family: 'Syne', sans-serif; }
        .apply-btn { background-color: var(--main); color: white; padding: 10px 20px; border-radius: 5px; border: none; text-decoration: none; cursor: pointer; }
        .apply-btn:hover { background-color: var(--green); }
        .why-us { background-color: #f8f9fa; }
        .why-us h4 { font-family: 'Syne', sans-serif; }
        .modal-content { border-radius: 8px; }
        .modal-header { background-color: var(--green); color: white; }
        .modal-title { font-family: 'Syne', sans-serif; }
        .form-label { font-family: 'Archivo', sans-serif; }
        .btn-submit { background-color: var(--main); border: none; }
        .btn-submit:hover { background-color: var(--green); }
        .error { color: red; font-size: 0.9em; display: none; }
    </style>
    <script language="javascript">
        function check_numeric(x) {
            var str = "0123456789";
            var i = 0;
            while (i < x.value.length) {
                if (str.indexOf(x.value.charAt(i)) == -1) {
                    x.value = x.value.substring(0, i);
                    return false;
                }
                i++;
            }
        }
    </script>
</head>
<body>
    <section class="top">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-12 col-sm-12">
                    <div class="top_rt">
                        <a href="tel:+919830048230"><i class="fa-solid fa-phone"></i> +91 9830048230 / +91 9674635687</a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-sm-12">
                    <div class="top_lft">
                        <a href="mailto:info@skcinfotech.in"><i class="fa-solid fa-envelope"></i> info@skcinfotech.in / support@skcinfotech.in</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <nav class="navbar navbar-expand-lg p-0">
            <div class="container">
                <a class="navbar-brand" href="index.php"><img src="images/logo.gif" alt="SKC Infotech Logo"></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNavDropdown">
                    <ul class="navbar-nav ms-auto my-nav">
                        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                        <li class="nav-item"><a class="nav-link" href="app.php">Apps</a></li>
                        <li class="nav-item"><a class="nav-link" href="software.php">Software</a></li>
                        <li class="nav-item"><a class="nav-link" href="website.php">Websites</a></li>
                        <li class="nav-item"><a class="nav-link" href="client.php">Clients</a></li>
                        <li class="nav-item"><a class="nav-link active" href="career.php">Career</a></li>
                        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </section>

    <section class="small_banner">
        <img src="images/banner/clients_ban.png" alt="Careers Banner" class="img-fluid">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-12 col-sm-12">
                    <div class="small-items">
                        <h1>CAREER OPPORTUNITIES</h1>
                        <div class="links">
                            <a href="index.php">Home / </a>
                            <a href="career.php">Career</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mt-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="app-details">
                        <h1 class="text-center">Join SKC Infotech</h1>
                        <p class="text-center">Be part of our innovative team and grow your career in technology.</p>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <?php
                $sql = "SELECT `job_id`, `job_title`, `location`, `job_type`, `description`, `posted_date`, `status` FROM `job_postings` WHERE status='Open' ORDER BY job_id DESC";
                $query = mysqli_query($conn, $sql);
                if (mysqli_num_rows($query) == 0) {
                    echo '
                    <div class="col-12 d-flex flex-column align-items-center justify-content-center" style="min-height:250px;">
                        <img src="images/no-positions-available.jpg" alt="No Jobs" style="width:120px;opacity:0.7;margin-bottom:20px;">
                        <h4 class="text-muted mb-2">No Open Positions</h4>
                        <p class="text-center  text-secondary">We currently have no open job positions.<br>
                        Please check back soon or send your resume to <a href="mailto:hr@skcinfotech.in">info@skcinfotech.in</a> for future opportunities.</p>
                    </div>';
                } else {
                    while ($row = mysqli_fetch_array($query)) {
                ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="job-card">
                            <h3><?= htmlspecialchars($row['job_title']); ?></h3>
                            <p><strong>Location:</strong> <?= htmlspecialchars($row['location']); ?></p>
                            <p><strong>Type:</strong> <?= htmlspecialchars($row['job_type']); ?></p>
                            <p><strong>Experience:</strong> <?= isset($row['experience']) ? htmlspecialchars($row['experience']) : 'N/A'; ?></p>
                            <p><?= htmlspecialchars($row['description']); ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <button class="apply-btn" data-bs-toggle="modal" data-bs-target="#applyModal<?= $row['job_id']; ?>" data-job="<?= htmlspecialchars($row['job_title']); ?>">Apply Now</button>
                                <span class="text-muted" style="font-size: 0.95em;">
                                    Post Date: <?= date('jS F Y', strtotime($row['posted_date'])); ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Modal for each job -->
                    <div class="modal fade" id="applyModal<?= $row['job_id']; ?>" tabindex="-1" aria-labelledby="applyModalLabel<?= $row['job_id']; ?>" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="applyModalLabel<?= $row['job_id']; ?>">Apply for Job: <?= htmlspecialchars($row['job_title']); ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form id="applyForm<?= $row['job_id']; ?>" method="post" enctype="multipart/form-data">
                                        <div class="mb-3">
                                            <label for="jobTitle<?= $row['job_id']; ?>" class="form-label">Job Title</label>
                                            <input type="text" class="form-control" id="jobTitle<?= $row['job_id']; ?>" name="jobTitle" value="<?= htmlspecialchars($row['job_title']); ?>" readonly>
                                            <div id="jobTitleError<?= $row['job_id']; ?>" class="error"></div>
                                        </div>
                                        <div class="mb-3">
                                            <label for="fullName<?= $row['job_id']; ?>" class="form-label">Full Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="fullName<?= $row['job_id']; ?>" name="fullName" required>
                                            <div id="fullNameError<?= $row['job_id']; ?>" class="error"></div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="email<?= $row['job_id']; ?>" class="form-label">Email Address <span class="text-danger">*</span></label>
                                                <input type="email" class="form-control" id="email<?= $row['job_id']; ?>" name="email" required>
                                                <div id="emailError<?= $row['job_id']; ?>" class="error"></div>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="phone<?= $row['job_id']; ?>" class="form-label">Phone Number <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="phone<?= $row['job_id']; ?>" name="phone" onkeyup="check_numeric(this);" required>
                                                <div id="phoneError<?= $row['job_id']; ?>" class="error"></div>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label for="resume<?= $row['job_id']; ?>" class="form-label">Upload Resume (PDF, max 5MB) <span class="text-danger">*</span></label>
                                            <input type="file" class="form-control" id="resume<?= $row['job_id']; ?>" name="resume" accept=".pdf" required>
                                            <div id="resumeError<?= $row['job_id']; ?>" class="error"></div>
                                        </div>
                                        <div class="mb-3">
                                            <label for="coverLetter<?= $row['job_id']; ?>" class="form-label">Cover Letter</label>
                                            <textarea class="form-control" id="coverLetter<?= $row['job_id']; ?>" name="coverLetter" rows="4"></textarea>
                                            <div id="coverLetterError<?= $row['job_id']; ?>" class="error"></div>
                                        </div>
                                        <button type="submit" class="apply-btn btn-submit">Submit Application</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php
                    }
                }
                ?>
            </div>
        </div>
    </section>

    <section class="why-us mt-5 py-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 class="text-center mb-3">Why Work With Us?</h2>
                </div>
                <div class="col-md-4 text-center">
                    <i class="fas fa-rocket mb-3" style="color: var(--main); font-size: 31px;"></i>
                    <h4>Innovative Projects</h4>
                    <p>Work on cutting-edge technology solutions.</p>
                </div>
                <div class="col-md-4 text-center">
                    <i class="fas fa-users mb-3" style="color: var(--main); font-size: 31px;"></i>
                    <h4>Collaborative Culture</h4>
                    <p>Join a supportive and creative team.</p>
                </div>
                <div class="col-md-4 text-center">
                    <i class="fas fa-chart-line mb-3" style="color: var(--main); font-size: 31px;"></i>
                    <h4>Career Growth</h4>
                    <p>Access training and advancement opportunities.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="media">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <img src="images/logo.gif" width="350px" alt="Company Logo" class="logo-img">
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="footer-quick-links">
                        <h4 class="footer-title">Quick Links</h4>
                        <div class="row">
                            <div class="col-6">
                                <ul>
                                    <li><a href="index.php" class="footer-link"><i class="fas fa-angle-double-right"></i> Home</a></li>
                                    <li><a href="about.php" class="footer-link"><i class="fas fa-angle-double-right"></i> About</a></li>
                                    <li><a href="app.php" class="footer-link"><i class="fas fa-angle-double-right"></i> Apps</a></li>
                                    <li><a href="software.php" class="footer-link"><i class="fas fa-angle-double-right"></i> Software</a></li>
                                </ul>
                            </div>
                            <div class="col-6">
                                <ul>
                                    <li><a href="website.php" class="footer-link"><i class="fas fa-angle-double-right"></i> Websites</a></li>
                                    <li><a href="client.php" class="footer-link"><i class="fas fa-angle-double-right"></i> Clients</a></li>
                                    <li><a href="career.php" class="footer-link"><i class="fas fa-angle-double-right"></i> Career</a></li>
                                    <li><a href="contact.php" class="footer-link"><i class="fas fa-angle-double-right"></i> Contact</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12 footer-contact">
                    <div class="contact-item">
                        <span class="footer-contact__title">Address</span>
                        <div class="contact-content">
                            <i class="fas fa-map-marker-alt"></i>
                            <a href="https://maps.google.com/?q=21/4,+K.B.Basu+Road,+Barasat,+Kolkata-700124" target="_blank" class="footer-contact__link">21/4, K.B. Basu Road, Barasat, Kolkata-700124, <br> West Bengal, India</a>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-content">
                            <i class="fas fa-phone"></i>
                            <a href="tel:+919830048230" class="footer-contact__link">+91 9830048230</a>
                            <a href="tel:+919674635687" class="footer-contact__link">+91 9674635687</a>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-content">
                            <i class="fas fa-envelope"></i>
                            <a href="mailto:info@skcinfotech.in" class="footer-contact__link">info@skcinfotech.in</a>
                            <a href="mailto:support@skcinfotech.in" class="footer-contact__link">support@skcinfotech.in</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js" integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script>
$(document).ready(function() {
    $('.apply-btn').on('click', function() {
        var jobTitle = $(this).data('job');
        var modalId = $(this).data('bs-target');
        $(modalId).find('[name="jobTitle"]').val(jobTitle);
        $(modalId).find('.modal-title').text('Apply for Job: ' + jobTitle);
        $(modalId).find('.error').hide();
        $(modalId).find('form')[0].reset();
        $(modalId).find('[name="jobTitle"]').val(jobTitle); // Ensure job title persists
    });

    $('form[id^="applyForm"]').on('submit', function(e) {
        e.preventDefault();
        var $form = $(this);
        var modal = $form.closest('.modal');
        $form.find('.error').hide();
        let isValid = true;

        // Client-side validation
        const fullName = $form.find('[name="fullName"]').val().trim();
        const email = $form.find('[name="email"]').val().trim();
        const phone = $form.find('[name="phone"]').val().trim();
        const resume = $form.find('[name="resume"]')[0].files[0];
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const phoneRegex = /^\+?[1-9]\d{1,14}$/;

        if (!fullName) {
            $form.find('#fullNameError' + $form.attr('id').replace('applyForm', '')).text('Full Name is required').show();
            isValid = false;
        }
        if (!email || !emailRegex.test(email)) {
            $form.find('#emailError' + $form.attr('id').replace('applyForm', '')).text('Valid Email is required').show();
            isValid = false;
        }
        if (!phone || !phoneRegex.test(phone)) {
            $form.find('#phoneError' + $form.attr('id').replace('applyForm', '')).text('Valid Phone Number is required').show();
            isValid = false;
        }
        if (!resume) {
            $form.find('#resumeError' + $form.attr('id').replace('applyForm', '')).text('Resume is required').show();
            isValid = false;
        } else if (resume.type !== 'application/pdf') {
            $form.find('#resumeError' + $form.attr('id').replace('applyForm', '')).text('Please upload a PDF file').show();
            isValid = false;
        } else if (resume.size > 5 * 1024 * 1024) {
            $form.find('#resumeError' + $form.attr('id').replace('applyForm', '')).text('File size must be less than 5MB').show();
            isValid = false;
        }

        if (isValid) {
            const formData = new FormData(this);
            $.ajax({
    url: 'form_validation_apply_job.php',
    type: 'POST',
    data: formData,
    contentType: false,
    processData: false,
    dataType: 'json', // <--- force parse as JSON
    success: function(res) {
        console.log('Parsed server response:', res);
        if (res.status === 'success') {
            alert('Application submitted successfully!');
            location.reload();
        } else {
            Object.keys(res.errors).forEach(key => {
                $form.find(`#${key}Error${$form.attr('id').replace('applyForm', '')}`).text(res.errors[key]).show();
            });
        }
    },
    error: function(xhr, status, error) {
        console.error('AJAX error:', status, error, xhr.responseText);
        alert('An error occurred. Please try again.');
    }
});

        }
    });
});
</script>
</body>
</html>