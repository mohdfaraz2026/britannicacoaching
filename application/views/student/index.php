	<style>
		div.card:hover {
			background-color: #fff0b3;
			border: 1px solid orange;
			border-radius: 5px;
			box-shadow: 1px 1px;
		}

		div.card {
			background-color: #fff;
			border: 1px solid orange;
		}

		div.carda {
			cursor: pointer;
		}
	</style>
	<main class="content">
		<div class="container-fluid p-0">
			<div class="row">

				<div class="col-md-3 col-sm-6 col-xl-3 d-flex">
					<div class="card flex-fill carda" onclick="window.location.href = '<?php echo base_url('Admin/ContactInfoLeads') ?>';">
						<div class="card-body py-4">
							<div class="row">
								<div class="col-8">
									<h3 class="mb-2">
										<?php
										$wr = array('lead_type' => 'contact-info');
										echo $countu = $this->mm->getCount($wr, 'tbl_users');
										?>
									</h3>
									<div class="mb-0">New Lead from Contact info</div>
								</div>
								<div class="col-4 ml-auto text-right">
									<div class="d-inline-block mt-2">
										<i class="feather-lg text-primary" data-feather="user"></i>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-3 col-sm-6 col-xl-3 d-flex">
					<div class="card flex-fill carda" onclick="window.location.href = '<?php echo base_url('Admin/StudentLeads/new') ?>';">
						<div class="card-body py-4">
							<div class="row">
								<div class="col-8">
									<h3 class="mb-2">
										<?php
										$wr = array('lead_type' => 'new');
										echo $countu = $this->mm->getCount($wr, 'tbl_users');
										?>
									</h3>
									<div class="mb-0">New Lead</div>
								</div>
								<div class="col-4 ml-auto text-right">
									<div class="d-inline-block mt-2">
										<i class="feather-lg text-primary" data-feather="user"></i>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-3 col-sm-6 col-xl-3 d-flex">
					<div class="card flex-fill carda" onclick="window.location.href = '<?php echo base_url('Admin/Counsellor') ?>';">
						<div class="card-body py-4">
							<div class="row">
								<div class="col-8">
									<h3 class="mb-2">
										<?php
										echo $countc = $this->mm->getTotalCount('tbl_admin');
										?>
									</h3>
									<div class="mb-0">Counsellor</div>
								</div>
								<div class="col-4 ml-auto text-right">
									<div class="d-inline-block mt-2">
										<i class="feather-lg text-warning" data-feather="user-plus"></i>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- ********** -->
				<div class="col-ms-12 col-lg-12 col-xl-12">
					<div class="card flex-fill w-100">
						<div class="card-header">
							<div class="card-actions float-right">
							</div>
							<h5 class="card-title mb-0">Announcement</h5>
						</div>
						<?php
						$whr = array('role' => 'student');
						//$whr = '(role = "employee" or role = "other" or role = "counsellor" )';
						$ann = $this->mm->getDataByOW('id', 'DESC', $whr, 'tbl_announcements');
						foreach ($ann as $row) {
						?>
							<div class="p-4 border-bottom">
								<span style="float:left;text-decoration:underline;"><?php echo date('d M , Y - h:i A', strtotime($row->created_on)); ?></span>&nbsp;
								<h3 class="">
									<?php echo $row->message; ?>
								</h3>
							</div>
						<?php } ?>
						<div class="card-body">
							<ul class="timeline ">

							</ul>
						</div>
					</div>
				</div>
				<!-- ********** -->

			</div>
		</div>
	</main>