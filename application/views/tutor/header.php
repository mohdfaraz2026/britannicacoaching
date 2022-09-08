<?php error_reporting(0); ?>
<?php
$consdet = $this->mm->getAllData3('id', $this->session->userdata('userid'), 'tbl_admin');
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="">
	<meta name="author" content="">
	<title>Britannica Coaching - Tutor Dashboard</title>
	<link rel="icon" href="img/icon/xm.png" type="image/x-icon">
	<link href="<?php echo base_url("assets/admin/") ?>css/app.css" rel="stylesheet">
	<link href="<?php echo base_url("assets/admin/") ?>css/faraz.css" rel="stylesheet">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
	<script src="<?php echo base_url('assets/') ?>ckeditor/ckeditor.js"></script>
	<script src="<?php echo base_url("assets/admin/"); ?>jquery-3.0.0.js"></script>
	<style>
		@media(min-width:768px) {
			.hidden-lg {
				display: none;
			}
		}

		div.card {
			border: 1px solid #f0f000;
		}

		a.pt {
			font-weight: bold;
		}

		a.pt:hover {
			font-size: 20px;
			text-shadow: 1px 1px;
		}

		a.sidebar-link:hover {
			font-size: 16px;
			text-shadow: 1px 1px;
		}
	</style>
</head>

<body>
	<div class="wrapper">
		<nav class="sidebar sidebar-sticky">
			<div class="sidebar-content js-simplebar">
				<a style="font-family:Comic Sans MS;" class="sidebar-brand pt" href="<?php echo base_url('tutor-dashboard'); ?>">
					<!-- <img src="img/icon/avatar.jpg" style="height:60px;width:50px"> -->
					<span class="align-middle" style="color:#ff9705">Britannica Coaching</span>
				</a>
				<ul class="sidebar-nav">
					<li class="sidebar-item active">
						<a href="<?php echo base_url('tutor-dashboard'); ?>" style="color:<?php echo $this->uri->segment(1) == 'tutor-dashboard' ? '#e62e00' : ''; ?>" class="font-weight-bold sidebar-link"><i style="color:#055e0b" class="align-middle" data-feather="home"></i> <span class="align-middle">Dashboard</span>
						</a>
					</li>
					<li class="sidebar-item active">
						<a href="<?php echo base_url('Tutor/demoStudent'); ?>" class="font-weight-bold sidebar-link" style="color:<?php echo $this->uri->segment(2) == 'demoStudent' ? '#e62e00' : ''; ?>"><i style="color:#8a2216" class="align-middle" data-feather="user-check"></i> <span class="align-middle">Demo Student</span>
						</a>
					</li>
					<li class="sidebar-item active <?php echo $consdet->mail_template == '1' ? '' : 'hidden-btn'; ?>">
						<a href="#Emailtemplate" data-toggle="collapse" class="font-weight-bold sidebar-link collapsed">
							<i style="color:#32a852" class="align-middle" data-feather="mail"></i> <span class="align-middle">Email Template</span>
						</a>
						<ul id="Emailtemplate" class="sidebar-dropdown list-unstyled collapse ">
							<li class="sidebar-item <?php echo $this->uri->segment(2) == 'EmailTemplate2' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('Tutor/EmailTemplate/'); ?>" style="color:<?php echo $this->uri->segment(2) == 'EmailTemplate2' ? '#e62e00' : ''; ?>">Templates</a></li>
							<!-- <li class="sidebar-item <?php echo $this->uri->segment(2) == 'EmailSignature' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('Tutor/EmailSignature/'); ?>" style="color:<?php echo $this->uri->segment(2) == 'EmailSignature' ? '#e62e00' : ''; ?>">Signature</a></li> -->
						</ul>
					</li>
					<li class="sidebar-item active">
						<a href="<?php echo base_url('tutor-classes'); ?>" style="color:<?php echo $this->uri->segment(1) == 'tutor-classes' ? '#e62e00' : ''; ?>" class="font-weight-bold sidebar-link"><i style="color:#0eee0b" class="align-middle" data-feather="edit-3"></i> <span class="align-middle">Classes</span>
						</a>
					</li>
					<li class="sidebar-item active">
						<a href="<?php echo base_url('tutor-upload'); ?>" style="color:<?php echo $this->uri->segment(1) == 'tutor-upload' ? '#e62e00' : ''; ?>" class="font-weight-bold sidebar-link"><i style="color:#d6870f" class="align-middle" data-feather="upload"></i> <span class="align-middle">Upload</span>
						</a>
					</li>
					<li class="sidebar-item active">
						<a href="<?php echo base_url('tutor-students'); ?>" style="color:<?php echo $this->uri->segment(1) == 'tutor-students' ? '#e62e00' : ''; ?>" class="font-weight-bold sidebar-link"><i style="color:#a10a4e" class="align-middle" data-feather="user-check"></i> <span class="align-middle">Students</span>
						</a>
					</li>
					<li class="sidebar-item active">
						<a href="<?php echo base_url('Tutor/CheckAnswer'); ?>" style="color:<?php echo $this->uri->segment(2) == 'CheckAnswer' ? '#e62e00' : ''; ?>" class="font-weight-bold sidebar-link"><i style="color:#a10a4e" class="align-middle" data-feather="user-check"></i> <span class="align-middle">Check Answer</span>
						</a>
					</li>
					<!-- <li class="sidebar-item active">
						<a href="<?php echo base_url('Tutor/Books'); ?>" style="color:<?php echo $this->uri->segment(2) == 'Books' ? '#e62e00' : ''; ?>" class="font-weight-bold sidebar-link"><i style="color:#a10a4e" class="align-middle" data-feather="book"></i> <span class="align-middle">Books</span>
						</a>
					</li> -->
					<li class="sidebar-item active hidden-btn">
						<a href="#Syllabus" data-toggle="collapse" class="font-weight-bold sidebar-link collapsed">
							<i style="color:orange" class="align-middle" data-feather="book"></i> <span class="align-middle">Study Material</span>
						</a>
						<ul id="Syllabus" class="sidebar-dropdown list-unstyled collapse ">
							<?php
							$whr = ['id !=' => 0];
							$st = $this->mm->getAllData7($whr, 'tbl_booksdetails');
							foreach ($st as $row) {
							?>
								<li class="sidebar-item <?php echo $this->uri->segment(3) == $row->id ? 'active' : ''; ?>">
									<a class="sidebar-link" href="<?php echo base_url('Tutor/Book/' . $row->id); ?>" style="color:<?php echo $this->uri->segment(3) == $row->id ? '#e62e00' : ''; ?>"><?php echo $row->name; ?></a>
								</li>
							<?php } ?>
						</ul>
					</li>
					<?php if ($consdet->exam_test == 1) { ?>
						<li class="sidebar-item active">
							<a href="<?php echo base_url('ExamTest/Programs/'); ?>" style="color:<?php echo $this->uri->segment(2) == 'Programs' ? '#e62e00' : ''; ?>" class="font-weight-bold sidebar-link"><i style="color:#d6870f" class="align-middle" data-feather="book"></i> <span class="align-middle">Exam Test</span>
							</a>
						</li>
					<?php } ?>

					<li class="sidebar-item active">
						<a href="<?php echo base_url('Tutor/Dictionary/'); ?>" style="color:<?php echo $this->uri->segment(2) == 'Dictionary' ? '#e62e00' : ''; ?>" class="font-weight-bold sidebar-link"><i style="color:#d6870f" class="align-middle" data-feather="book"></i> <span class="align-middle">Dictionary</span>
						</a>
					</li>
					<li class="sidebar-item active">
						<a href="<?php echo base_url('Tutor/Subsitution/'); ?>" style="color:<?php echo $this->uri->segment(2) == 'Subsitution' ? '#e62e00' : ''; ?>" class="font-weight-bold sidebar-link"><i style="color:#d6870f" class="align-middle" data-feather="book"></i> <span class="align-middle">Subsitution</span>
						</a>
					</li>

				</ul>
			</div>
		</nav>
		<div class="main">
			<nav class="navbar navbar-expand navbar-light bg-white sticky-top">
				<a class="sidebar-toggle d-flex mr-3">
					<i class="align-self-center" data-feather="menu"></i>
				</a>
				<div class="navbar-collapse collapse">
					<ul class="navbar-nav ml-auto">
						<a target="_blank" href="<?php echo base_url('demo-schedule-calander'); ?>" style="float:right" class="btn btn-sm btn-outline-faraz">Demo Schedule Calander</a>
						<?php
						$today = date('Y-m-d');
						$tbl = 'tbl_reminder';
						$where = array(
							'followup' => $today,
							'status' => 0,
						);
						$nc = $this->mm->getCount($where, $tbl);
						?>
						<li class="nav-item dropdown">
							<a class="nav-icon dropdown-toggle ml-2" href="#" id="alertsDropdown" data-toggle="dropdown">
								<div class="position-relative">
									<i class="align-middle" data-feather="bell"></i>
									<span class="indicator"><?php echo $nc; ?></span>
								</div>
							</a>
							<div class="dropdown-menu dropdown-menu-lg dropdown-menu-right py-0" aria-labelledby="alertsDropdown">
								<div class="dropdown-menu-header">
									<?php echo $nc; ?> New Reminder
								</div>
								<div class="list-group">
									<?php
									$today = date('Y-m-d');
									$tbl = 'tbl_reminder';
									$where = array(
										'followup' => $today,
										'status' => 0,
									);
									$lmt = 4;
									$oc = 'id';
									$ov = 'desc';
									$reminder = $this->mm->getAllDataByLimit3($where, $tbl, $lmt, $oc, $ov);
									foreach ($reminder as $row) {
										$tblu = 'tbl_users';
										$std = $this->mm->getDataById($row->std_id, $tblu);
									?>
										<a href="<?php echo base_url('Admin/Communication/' . $row->std_id) ?>" class="list-group-item">
											<div class="row no-gutters align-items-center">
												<div class="col-2">
													<i class="text-danger" data-feather="alert-circle"></i>
												</div>
												<div class="col-10">
													<div class="text-dark"><?php echo ucwords($std->name); ?></div>
													<div class="text-muted small mt-1"><?php echo $row->comment; ?></div>
													<div class="text-muted small mt-1">2h ago</div>
												</div>
											</div>
										</a>
									<?php } ?>
								</div>
								<div class="dropdown-menu-footer">
									<a href="<?php echo base_url('Admin/Reminder/') ?>" class="text-muted">Show all reminder</a>
								</div>
							</div>
						</li>
						<li class="nav-item dropdown">
							<a class="nav-icon dropdown-toggle ml-2 d-inline-block d-sm-none" href="#" data-toggle="dropdown">
								<div class="position-relative">
									<i class="align-middle mt-n1" data-feather="settings"></i>
								</div>
							</a>
							<a class="nav-link nav-link-user dropdown-toggle d-none d-sm-inline-block" href="#" data-toggle="dropdown">
								<img src="<?php echo base_url('assets/admin/') ?>img/icon/avatar.jpg" class="avatar img-fluid rounded mr-1" alt="Kathy Davis" /> <span class="text-dark"><?php echo $consdet->name; ?></span>
							</a>
							<div class="dropdown-menu dropdown-menu-right">
								<a class="dropdown-item" href="<?php echo base_url('tutor-profile'); ?>"><i class="align-middle" data-feather="user"></i> Profile</a>

								<a class="dropdown-item" href="<?php echo base_url('TutorLogin/logout'); ?>"><i class="align-middle" data-feather="log-out"></i> Logout</a>
							</div>
						</li>
					</ul>
				</div>
			</nav>