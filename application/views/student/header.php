<?php error_reporting(0); ?>
<?php
$std = $this->mm->getAllData3('id', $this->session->userdata('userid'), 'tbl_users');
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
	<title>Britannica Coaching - Student Dashboard</title>
	<link rel="icon" href="img/icon/xm.png" type="image/x-icon">
	<link href="<?php echo base_url("assets/admin/") ?>css/app.css" rel="stylesheet">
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
				<a style="font-family:Comic Sans MS;" class="sidebar-brand pt" href="<?php echo base_url('student-dashboard'); ?>">
					<!-- <img src="img/icon/avatar.jpg" style="height:60px;width:50px"> -->
					<span class="align-middle" style="color:#ff9705">Britanica Coaching</span>
				</a>
				<ul class="sidebar-nav">
					<li class="sidebar-item active">
						<a href="<?php echo base_url('student-dashboard'); ?>" style="color:<?php echo $this->uri->segment(1) == 'student-dashboard' ? '#e62e00' : ''; ?>" class="font-weight-bold sidebar-link"><i style="color:#055e0b" class="align-middle" data-feather="home"></i> <span class="align-middle">Dashboard</span>
						</a>
					</li>
					<li class="sidebar-item active">
						<a href="<?php echo base_url('student-profile'); ?>" style="color:<?php echo $this->uri->segment(1) == 'student-profile' ? '#e62e00' : ''; ?>" class="font-weight-bold sidebar-link"><i style="color:#09b540" class="align-middle" data-feather="home"></i> <span class="align-middle">Profile</span>
						</a>
					</li>
					<li class="sidebar-item active">
						<a href="<?php echo base_url('student-notes'); ?>" style="color:<?php echo $this->uri->segment(1) == 'student-notes' ? '#e62e00' : ''; ?>" class="font-weight-bold sidebar-link"><i style="color:#0eee0b" class="align-middle" data-feather="edit-3"></i> <span class="align-middle">Notes</span>
						</a>
					</li>
					<!-- <li class="sidebar-item active">
						<a href="#" style="color:<?php echo $this->uri->segment(1) == 'student-upload' ? '#e62e00' : ''; ?>" class="font-weight-bold sidebar-link"><i style="color:#d6870f" class="align-middle" data-feather="upload"></i> <span class="align-middle">Upload</span>
						</a>
					</li> -->
					<li class="sidebar-item active">
						<a href="<?php echo base_url('Student/Book/'); ?>" style="color:<?php echo $this->uri->segment(2) == 'Book' ? '#e62e00' : ''; ?>" class="font-weight-bold sidebar-link"><i style="color:#d6870f" class="align-middle" data-feather="book"></i> <span class="align-middle">Study Material</span>
						</a>
					</li>
					<li class="sidebar-item active">
						<a href="<?php echo base_url('Student/Dictionary/'); ?>" style="color:<?php echo $this->uri->segment(2) == 'Dictionary' ? '#e62e00' : ''; ?>" class="font-weight-bold sidebar-link"><i style="color:#d6870f" class="align-middle" data-feather="book"></i> <span class="align-middle">Dictionary</span>
						</a>
					</li>
					<li class="sidebar-item active">
						<a href="<?php echo base_url('Student/Subsitution/'); ?>" style="color:<?php echo $this->uri->segment(2) == 'Subsitution' ? '#e62e00' : ''; ?>" class="font-weight-bold sidebar-link"><i style="color:#d6870f" class="align-middle" data-feather="book"></i> <span class="align-middle">Subsitution</span>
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
								<img src="<?php echo base_url('assets/admin/') ?>img/icon/avatar.jpg" class="avatar img-fluid rounded mr-1" alt="Kathy Davis" /> <span class="text-dark"><?php echo $std->name; ?></span>
							</a>
							<div class="dropdown-menu dropdown-menu-right">
								<a class="dropdown-item" href="<?php echo base_url('student-profile'); ?>"><i class="align-middle" data-feather="user"></i> Profile</a>

								<a class="dropdown-item" href="<?php echo base_url('StudentLogin/logout'); ?>"><i class="align-middle" data-feather="log-out"></i> Logout</a>
							</div>
						</li>
						<!-- <li class="nav-item dropdown">
								<a class="nav-icon dropdown-toggle ml-2" href="#" data-toggle="dropdown">
									<div class="position-relative">
										<i class="align-middle" data-feather="message-square"></i>
										<span class="indicator">4</span>
									</div>
								</a>
								<div class="dropdown-menu dropdown-menu-lg dropdown-menu-right py-0">
									<div class="dropdown-menu-header">
										<div class="position-relative">
											4 New Messages
										</div>
									</div>
									<div class="list-group">
										<a href="#" class="list-group-item">
											<div class="row no-gutters align-items-center">
												<div class="col-2">
													<img src="img/avatars/avatar-5.jpg" class="avatar img-fluid rounded-circle" alt="Kathy Davis">
												</div>
												<div class="col-10 pl-2">
													<div class="text-dark">Kathy Davis</div>
													<div class="text-muted small mt-1">Nam pretium turpis et arcu. Duis arcu tortor.</div>
													<div class="text-muted small mt-1">15m ago</div>
												</div>
											</div>
										</a>
										<a href="#" class="list-group-item">
											<div class="row no-gutters align-items-center">
												<div class="col-2">
													<img src="img/avatars/avatar-2.jpg" class="avatar img-fluid rounded-circle" alt="John Smith">
												</div>
												<div class="col-10 pl-2">
													<div class="text-dark">John Smith</div>
													<div class="text-muted small mt-1">Curabitur ligula sapien euismod vitae.</div>
													<div class="text-muted small mt-1">2h ago</div>
												</div>
											</div>
										</a>
										<a href="#" class="list-group-item">
											<div class="row no-gutters align-items-center">
												<div class="col-2">
													<img src="img/avatars/avatar-4.jpg" class="avatar img-fluid rounded-circle" alt="Marie Salter">
												</div>
												<div class="col-10 pl-2">
													<div class="text-dark">Marie Salter</div>
													<div class="text-muted small mt-1">Pellentesque auctor neque nec urna.</div>
													<div class="text-muted small mt-1">4h ago</div>
												</div>
											</div>
										</a>
										<a href="#" class="list-group-item">
											<div class="row no-gutters align-items-center">
												<div class="col-2">
													<img src="img/avatars/avatar-3.jpg" class="avatar img-fluid rounded-circle" alt="Teresa Lessard">
												</div>
												<div class="col-10 pl-2">
													<div class="text-dark">Teresa Lessard</div>
													<div class="text-muted small mt-1">Aenean tellus metus, bibendum sed, posuere ac, mattis non.</div>
													<div class="text-muted small mt-1">5h ago</div>
												</div>
											</div>
										</a>
									</div>
									<div class="dropdown-menu-footer">
										<a href="#" class="text-muted">Show all messages</a>
									</div>
								</div>
							</li> -->

					</ul>
				</div>
			</nav>