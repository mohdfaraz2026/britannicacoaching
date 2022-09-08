<?php error_reporting(0); ?>
<?php
$id = $this->session->userdata('userid');
$user = $this->mm->getUserDetails($id);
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
	<title>Britannica Coaching - Admin Dashboard</title>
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

		.card {
			margin-left: -1.2rem;
			margin-right: -1.2rem;
		}
	</style>
</head>

<body>
	<div class="wrapper">
		<nav class="sidebar sidebar-sticky">
			<div class="sidebar-content js-simplebar">
				<a style="font-family:Comic Sans MS;" class="sidebar-brand pt" href="<?php echo base_url('admin-profile'); ?>">
					<span class="align-middle" style="color:#ff9705">Britannica Coaching</span>
				</a>
				<ul class="sidebar-nav">
					<li class="sidebar-item active">
						<a href="<?php echo base_url('admin-dashboard'); ?>" class="font-weight-bold sidebar-link"><i style="color:#055e0b" class="align-middle" data-feather="home"></i> <span class="align-middle">Dashboard</span>
						</a>
					</li>
					<li class="sidebar-item active">
						<a href="#student" data-toggle="collapse" class="font-weight-bold sidebar-link collapsed">
							<i style="color:orange" class="align-middle" data-feather="user"></i> <span class="align-middle">Leads</span>
						</a>
						<ul id="student" class="sidebar-dropdown list-unstyled collapse ">
							<li class="sidebar-item <?php echo $this->uri->segment(2) == 'StudentLeads' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('Admin/StudentLeads/new'); ?>" style="color:<?php echo $this->uri->segment(2) == 'StudentLeads' ? '#e62e00' : ''; ?>">leads</a></li>
							<?php
							$whr = array('quick' => 1,);
							$lt = $this->mm->getAllData7($whr, 'tbl_leadtype');
							foreach ($lt as $lt) {
							?>
								<li class="sidebar-item <?php echo $this->uri->segment(3) == $lt->title ? 'active' : ''; ?>">
									<a class="sidebar-link" href="<?php echo base_url('Admin/StudentLeads/' . $lt->slug); ?>" style="color:<?php echo $this->uri->segment(3) == $lt->title ? '#e62e00' : ''; ?>"><?php echo ucwords($lt->title); ?></a>
								</li>
							<?php } ?>
							<li class="sidebar-item <?php echo $this->uri->segment(2) == 'Reminder' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('Admin/Reminder'); ?>" style="color:<?php echo $this->uri->segment(2) == 'Reminder' ? '#e62e00' : ''; ?>">Reminder</a></li>
							<li class="sidebar-item <?php echo $this->uri->segment(2) == 'Comment' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('Admin/Comment'); ?>" style="color:<?php echo $this->uri->segment(2) == 'Comment' ? '#e62e00' : ''; ?>">Comment</a></li>
							<li class="sidebar-item <?php echo $this->uri->segment(2) == 'leadtype' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('Admin/leadtype'); ?>" style="color:<?php echo $this->uri->segment(2) == 'leadtype' ? '#e62e00' : ''; ?>">Leadtype</a></li>
							<li class="sidebar-item <?php echo $this->uri->segment(2) == 'duplicate' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('Admin/duplicate/email'); ?>" style="color:<?php echo $this->uri->segment(2) == 'duplicate' ? '#e62e00' : ''; ?>">Duplicate</a></li>
							<li class="sidebar-item <?php echo $this->uri->segment(2) == 'Trash' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('Admin/Trash'); ?>" style="color:<?php echo $this->uri->segment(2) == 'Trash' ? '#e62e00' : ''; ?>">Trash</a></li>
						</ul>
					</li>
					<li class="sidebar-item active">
						<a href="#leadstatus" data-toggle="collapse" class="font-weight-bold sidebar-link collapsed">
							<i style="color:#320052" class="align-middle" data-feather="menu"></i> <span class="align-middle">Lead Status</span>
						</a>
						<ul id="leadstatus" class="sidebar-dropdown list-unstyled collapse ">
							<li class="sidebar-item <?php echo $this->uri->segment(2) == 'leadstatus' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('Admin/leadstatus'); ?>" style="color:<?php echo $this->uri->segment(2) == 'leadstatus' ? '#e62e00' : ''; ?>">Status</a></li>
							<li class="sidebar-item <?php echo $this->uri->segment(2) == 'leadsubstatus' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('Admin/leadsubstatus'); ?>" style="color:<?php echo $this->uri->segment(2) == 'leadsubstatus' ? '#e62e00' : ''; ?>">Sub Status</a></li>
						</ul>
					</li>
					<li class="sidebar-item active">
						<a href="<?php echo base_url('Admin/Students'); ?>" class="font-weight-bold sidebar-link" style="color:<?php echo $this->uri->segment(2) == 'Students' ? '#e62e00' : ''; ?>"><i style="color:#8a2216" class="align-middle" data-feather="user-check"></i> <span class="align-middle">Student Enrolled</span>
						</a>
					</li>
					<li class="sidebar-item active">
						<a href="<?php echo base_url('Admin/demoStudent'); ?>" class="font-weight-bold sidebar-link" style="color:<?php echo $this->uri->segment(2) == 'demoStudent' ? '#e62e00' : ''; ?>"><i style="color:#8a2216" class="align-middle" data-feather="user-check"></i> <span class="align-middle">Demo Student</span>
						</a>
					</li>
					<li class="sidebar-item active">
						<a href="#Emailtemplate" data-toggle="collapse" class="font-weight-bold sidebar-link collapsed">
							<i style="color:#e33a0b" class="align-middle" data-feather="mail"></i> <span class="align-middle">Email Template</span>
						</a>
						<ul id="Emailtemplate" class="sidebar-dropdown list-unstyled collapse ">
							<li class="sidebar-item <?php echo $this->uri->segment(2) == 'EmailHeader' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('Admin/EmailHeader/'); ?>" style="color:<?php echo $this->uri->segment(2) == 'EmailHeader' ? '#e62e00' : ''; ?>">Headers</a></li>
							<li class="sidebar-item <?php echo $this->uri->segment(2) == 'EmailTemplate' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('Admin/EmailTemplate/'); ?>" style="color:<?php echo $this->uri->segment(2) == 'EmailTemplate' ? '#e62e00' : ''; ?>">Templates</a></li>
							<li class="sidebar-item <?php echo $this->uri->segment(2) == 'EmailSignature' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('Admin/EmailSignature/'); ?>" style="color:<?php echo $this->uri->segment(2) == 'EmailSignature' ? '#e62e00' : ''; ?>">Signature</a></li>
							<li class="sidebar-item <?php echo $this->uri->segment(2) == 'SenderEmail' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('Admin/SenderEmail/'); ?>" style="color:<?php echo $this->uri->segment(2) == 'SenderEmail' ? '#e62e00' : ''; ?>">Sender Email</a></li>
						</ul>
					</li>
					<li class="sidebar-item active">
						<a href="<?php echo base_url('admin-counsellor'); ?>" class="font-weight-bold sidebar-link" style="color:<?php echo $this->uri->segment(1) == 'admin-counsellor' ? '#e62e00' : ''; ?>"><i style="color:#1500ff" class="align-middle" data-feather="users"></i> <span class="align-middle">Employee</span>
						</a>
					</li>
					<li class="sidebar-item active">
						<a href="<?php echo base_url('Admin/tutors'); ?>" class="font-weight-bold sidebar-link" style="color:<?php echo $this->uri->segment(2) == 'tutors' ? '#e62e00' : ''; ?>"><i style="color:#0e2e18" class="align-middle" data-feather="type"></i> <span class="align-middle">Tutors</span>
						</a>
					</li>
					<li class="sidebar-item active">
						<a href="<?php echo base_url('Admin/branch'); ?>" class="font-weight-bold sidebar-link" style="color:<?php echo $this->uri->segment(2) == 'branch' ? '#e62e00' : ''; ?>"><i style="color:#59112d" class="align-middle" data-feather="package"></i> <span class="align-middle">Branch</span>
						</a>
					</li>
					<li class="sidebar-item active">
						<a href="<?php echo base_url('Admin/Classes'); ?>" class="font-weight-bold sidebar-link" style="color:<?php echo $this->uri->segment(2) == 'Classes' ? '#e62e00' : ''; ?>"><i style="color:#19700b" class="align-middle" data-feather="edit-3"></i> <span class="align-middle">Classes</span>
						</a>
					</li>
					<li class="sidebar-item active">
						<a href="<?php echo base_url('Admin/ClassBranch'); ?>" class="font-weight-bold sidebar-link" style="color:<?php echo $this->uri->segment(2) == 'ClassBranch' ? '#e62e00' : ''; ?>"><i style="color:#19700b" class="align-middle" data-feather="edit-3"></i> <span class="align-middle">Class Branch</span>
						</a>
					</li>
					<li class="sidebar-item active">
						<a href="<?php echo base_url('Admin/Books'); ?>" style="color:<?php echo $this->uri->segment(2) == 'Books' ? '#e62e00' : ''; ?>" class="font-weight-bold sidebar-link"><i style="color:#a10a4e" class="align-middle" data-feather="book"></i> <span class="align-middle">Books</span>
						</a>
					</li>
					<li class="sidebar-item active">
						<a href="<?php echo base_url('Admin/Batches'); ?>" class="font-weight-bold sidebar-link" style="color:<?php echo $this->uri->segment(2) == 'Batches' ? '#e62e00' : ''; ?>"><i style="color:#19700b" class="align-middle" data-feather="edit-3"></i> <span class="align-middle">Batches</span>
						</a>
					</li>
					<li class="sidebar-item active">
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
									<a class="sidebar-link" href="<?php echo base_url('Admin/Book/' . $row->id); ?>" style="color:<?php echo $this->uri->segment(3) == $row->id ? '#e62e00' : ''; ?>"><?php echo $row->name; ?></a>
								</li>
							<?php } ?>
						</ul>
					</li>
					<li class="sidebar-item active">
						<a href="<?php echo base_url('ExamTest/Programs/'); ?>" style="color:<?php echo $this->uri->segment(2) == 'Programs' ? '#e62e00' : ''; ?>" class="font-weight-bold sidebar-link"><i style="color:#d6870f" class="align-middle" data-feather="book"></i> <span class="align-middle">Exam Test</span>
						</a>
					</li>
					<li class="sidebar-item active">
						<a href="<?php echo base_url('Admin/Dictionary/'); ?>" style="color:<?php echo $this->uri->segment(2) == 'Dictionary' ? '#e62e00' : ''; ?>" class="font-weight-bold sidebar-link"><i style="color:#d6870f" class="align-middle" data-feather="book"></i> <span class="align-middle">Dictionary</span>
						</a>
					</li>
					<li class="sidebar-item active">
						<a href="<?php echo base_url('Admin/Subsitution/'); ?>" style="color:<?php echo $this->uri->segment(2) == 'Subsitution' ? '#e62e00' : ''; ?>" class="font-weight-bold sidebar-link"><i style="color:#d6870f" class="align-middle" data-feather="book"></i> <span class="align-middle">Subsitution</span>
						</a>
					</li>
					<li class="sidebar-item active">
						<a target="_blank" href="<?php echo base_url('Fullcalendar'); ?>" class="font-weight-bold sidebar-link" style="color:<?php echo $this->uri->segment(1) == 'to-do-list' ? '#e62e00' : ''; ?>"><i style="color:#48a80c" class="align-middle" data-feather="calendar"></i> <span class="align-middle">Events</span>
						</a>
					</li>
					<li class="sidebar-item active">
						<a href="<?php echo base_url('Admin/Announcements'); ?>" class="font-weight-bold sidebar-link" style="color:<?php echo $this->uri->segment(2) == 'Announcements' ? '#e62e00' : ''; ?>"><i style="color:#754373" class="align-middle" data-feather="volume-2"></i> <span class="align-middle" title="Announcement" data-toggle="tooltip">Announc..</span>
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
						$flagCount = $this->mm->getCount(array('flag_rcv' => 1, 'lead_type !=' => 'trash'), 'tbl_users');
						?>
						<li class="nav-item dropdown">
							<a class="nav-icon dropdown-toggle ml-2" href="javascript:void()" onclick="viewFlag()">
								<div class="position-relative" data-toggle="tooltip" title="Today's follow up">
									<i style="color:orange" class="align-middle" data-feather="flag"></i>
									<span class="indicator" style="background-color:green"><?php echo $flagCount; ?></span>
								</div>
							</a>
						</li>
						<?php
						$leads = $this->mm->getAllData('tbl_users');
						$tf = 0;
						$today = date("Y-m-d");
						foreach ($leads as $row) {
							$whr = array('std_id' => $row->id);
							$al = $this->mm->getAllData10($whr, 'tbl_followup');
							if ($al != false) {
								if ($al->followup_date == $today) {
									$tf = $tf + 1;
								}
							}
						}
						$al = $tf;
						?>
						<li class="nav-item dropdown">
							<a class="nav-icon dropdown-toggle ml-2" href="javascript:void()" onclick="viewTodayFup()">
								<div class="position-relative" data-toggle="tooltip" title="Today's follow up">
									<i style="color:orange" class="align-middle" data-feather="activity"></i>
									<span class="indicator" style="background-color:red"><?php echo $al; ?></span>
								</div>
							</a>
						</li>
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
								<img src="<?php echo base_url('assets/admin/') ?>img/icon/avatar.jpg" class="avatar img-fluid rounded mr-1" alt="Kathy Davis" /> <span class="text-dark"><?php echo $user->name; ?></span>
							</a>
							<div class="dropdown-menu dropdown-menu-right">
								<a class="dropdown-item" href="<?php echo base_url('Admin/Profile'); ?>"><i class="align-middle" data-feather="user"></i> Profile</a>

								<a class="dropdown-item" href="<?php echo base_url('AdminLogin/logout'); ?>"><i class="align-middle" data-feather="log-out"></i> Logout</a>
							</div>
						</li>
					</ul>
				</div>
			</nav>
			<script>
				function viewTodayFup() {
					var cntrlr = '<?php echo $this->uri->segment(1); ?>';
					$.ajax({
						url: "<?php echo base_url(); ?>Common/viewTodayFup",
						method: "POST",
						data: {
							cntrlr: cntrlr
						},
						success: function(data) {
							window.open('<?php echo base_url(); ?>' + cntrlr + '/StudentLeads/new', '_SELF');
						}
					});
				}

				function viewFlag() {
					var cntrlr = '<?php echo $this->uri->segment(1); ?>';
					var flag_field = 'flag_rcv';
					$.ajax({
						url: "<?php echo base_url(); ?>Common/viewFlag",
						method: "POST",
						data: {
							cntrlr: cntrlr,
							flag_field: flag_field
						},
						success: function(data) {
							window.open('<?php echo base_url(); ?>' + cntrlr + '/StudentLeads/new', '_SELF');
						}
					});
				}
			</script>