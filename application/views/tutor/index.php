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
					<div class="card flex-fill carda" onclick="window.location.href = '<?php echo base_url('Tutor/demoStudent') ?>';">
						<div class="card-body py-4">
							<div class="row">
								<div class="col-8">
									<h3 class="mb-2">
										<?php
										$wr = array('demo' => '1');
										echo $countu = $this->mm->getCount($wr, 'tbl_users');
										?>
									</h3>
									<div class="mb-0">Total Demo</div>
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
				<?php
				$wr = array('demo' => '1', 'demo_attendence' => 'ongoing');
				$od = $this->mm->getCount($wr, 'tbl_users');
				$wr = array('demo' => '1', 'demo_attendence' => 'reschedule');
				$rd = $this->mm->getCount($wr, 'tbl_users');
				$wr = array('demo' => '1', 'demo_attendence' => 'attended');
				$ad = $this->mm->getCount($wr, 'tbl_users');
				$wr = array('demo' => '1', 'demo_attendence' => 'not-attended');
				$nad = $this->mm->getCount($wr, 'tbl_users');
				?>
				<div class="col-md-3 col-sm-6 col-xl-3 d-flex">
					<div class="card flex-fill carda" onclick="window.location.href = '<?php echo base_url('Tutor/demoStudent') ?>';">
						<div class="card-body py-4">
							<div class="row">
								<div class="col-8">
									<div class="mb-0">Ongoing Demo : <b><?php echo $od; ?></b></div>
									<div class="mb-0">Reschedule Demo : <b><?php echo $rd; ?></b></div>
									<div class="mb-0">Attended Demo : <b><?php echo $ad; ?></b></div>
									<div class="mb-0">Not-Attended Demo : <b><?php echo $nad; ?></b></div>
								</div>
							</div>
						</div>
					</div>
				</div>

			</div>
		</div>
	</main>