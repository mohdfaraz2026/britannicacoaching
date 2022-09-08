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
									$wr = array('role' => 'counsellor');
									echo $countu = $this->mm->getCount($wr, 'tbl_admin');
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

			<div class="col-md-3 col-sm-6 col-xl-3 d-flex">
				<div class="card flex-fill carda" onclick="window.location.href = '<?php echo base_url('Admin/tutors') ?>';">
					<div class="card-body py-4">
						<div class="row">
							<div class="col-8">
								<h3 class="mb-2">
									<?php
									$wr = array('role' => 'tutor');
									echo $countu = $this->mm->getCount($wr, 'tbl_admin');
									?>
								</h3>
								<div class="mb-0">Tutor</div>
							</div>
							<div class="col-4 ml-auto text-right">
								<div class="d-inline-block mt-2">
									<i class="feather-lg text-info" data-feather="user-plus"></i>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-md-3 col-sm-6 col-xl-3 d-flex">
				<div class="card flex-fill carda" onclick="window.location.href = '<?php echo base_url('Admin/branch') ?>';">
					<div class="card-body py-4">
						<div class="row">
							<div class="col-8">
								<h3 class="mb-2">
									<?php
									echo $countc = $this->mm->getTotalCount('tbl_branch');
									?>
								</h3>
								<div class="mb-0">Branch</div>
							</div>
							<div class="col-4 ml-auto text-right">
								<div class="d-inline-block mt-2">
									<!-- <i class="feather-lg text-danger" data-feather="home"></i> -->
									<i style="font-size:30px;color:#239191" class="align-middle fas fa-fw fa-door-open"></i>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-md-6 col-sm-6 col-xl-6 d-flex">
				<div class="card flex-fill carda" onclick="window.location.href = '<?php echo base_url('Admin/Classes') ?>';">
					<div class="card-body py-4">
						<div class="row">
							<div class="col-8">
								<h3 class="mb-2">
									<?php
									echo $countc = $this->mm->getTotalCount('tbl_classes');
									?>
								</h3>
								<div class="mb-0">Classes</div>
							</div>
							<div class="col-4 ml-auto text-right">
								<div class="d-inline-block mt-2">
									<i style="color:#570510" class="feather-lg" data-feather="edit"></i>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-md-6 col-sm-6 col-xl-6 d-flex">
				<div class="card flex-fill carda" onclick="window.location.href = '<?php echo base_url('Admin/Students') ?>';">
					<div class="card-body py-4">
						<div class="row">
							<div class="col-8">
								<h3 class="mb-2">
									<?php
									$wr = array('enrolled' => '1');
									echo $countu = $this->mm->getCount($wr, 'tbl_users');
									?>
								</h3>
								<div class="mb-0">Student</div>
							</div>
							<div class="col-4 ml-auto text-right">
								<div class="d-inline-block mt-2">
									<i style="color:#4d0557" class="feather-lg" data-feather="user-check"></i>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="col-12 col-lg-4 col-xl-4 d-flex">
				<div class="card flex-fill">
					<div class="card-header">
						<div class="card-actions float-right">
							<a href="<?php echo base_url('Fullcalendar'); ?>" target="_blank" class="btn btn-outline-danger btn-md">Event</a>
						</div>
						<h5 class="card-title mb-0">Calendar</h5>
					</div>
					<div class="card-body d-flex">
						<div class="align-self-center w-100">
							<div class="chart">
								<div id="datetimepicker-dashboard"></div>
							</div>
						</div>
					</div>
				</div>
				<script>
					document.addEventListener("DOMContentLoaded", function(event) {
						$('#datetimepicker-dashboard').datetimepicker({
							inline: true,
							sideBySide: false,
							format: 'L'
						});
					});
				</script>
			</div>

			<div class="col-12 col-lg-4 col-xl-4 d-flex">
				<div class="card flex-fill w-100">
					<div class="card-header">
						<div class="card-actions float-right">
						</div>
						<h5 class="card-title mb-0">Schedule</h5>
					</div>
					<div class="p-4 border-bottom">
						<h2 class="eventCountHead"></h2>
						<!-- <p class="mb-0 text-sm">Your next meeting is in 3 hours.</p> -->
					</div>
					<div class="card-body">
						<ul class="timeline eventD">

						</ul>
					</div>
				</div>
			</div>

			<div class="col-12 col-lg-4 col-xl-4 d-flex">
				<div class="card flex-fill w-100">
					<div class="card-header">
						<div class="card-actions float-right">
						</div>
						<h5 class="card-title mb-0">Schedule</h5>
					</div>
					<div class="p-4 border-bottom">
						<h2 class="ndeventCountHead"></h2>
						<!-- <p class="mb-0 text-sm">Your next meeting is in 3 hours. Check your <a href="#">schedule</a> to see the details.</p> -->
					</div>
					<div class="card-body">
						<ul class="timeline eventNd">
						</ul>
					</div>
				</div>
			</div>


		</div>
	</div>
</main>
<script>
	eventCount();

	function eventCount() {
		//alert('yes');
		var tbl = 'tbl_events';
		var start_event = '<?php echo date('Y-m-d 00:00:00'); ?>';
		var end_event = '<?php echo date('Y-m-d 00:00:00', strtotime('+1 day')); ?>';
		//alert(end_event);
		$.ajax({
			url: '<?= base_url() ?>Common/eventCount',
			type: 'post',
			data: {
				start_event: start_event,
				end_event: end_event,
				tbl: tbl
			},
			success: function(response) {
				//alert(response);
				$('.eventCountHead').text('You have ' + response + ' events today!')
				//location.reload(true);
				//eventCount();
			}
		});
	}
	eventGet();

	function eventGet() {
		//alert('yes');
		var tbl = 'tbl_events';
		var start_event = '<?php echo date('Y-m-d 00:00:00'); ?>';
		var end_event = '<?php echo date('Y-m-d 00:00:00', strtotime('+1 day')); ?>';
		//alert(end_event);
		$.ajax({
			url: '<?= base_url() ?>Common/eventGet',
			type: 'post',
			data: {
				start_event: start_event,
				end_event: end_event,
				tbl: tbl
			},
			success: function(response) {
				//alert(response);
				$('.eventD').html(response);
				//location.reload(true);
				//eventGet();
			}
		});
	}


	ndeventCount();

	function ndeventCount() {
		//alert('yes');
		var tbl = 'tbl_events';
		var start_event = '<?php echo date('Y-m-d 00:00:00', strtotime('+1 day')); ?>';
		var end_event = '<?php echo date('Y-m-d 00:00:00', strtotime('+2 day')); ?>';
		//alert(end_event);
		$.ajax({
			url: '<?= base_url() ?>Common/eventCount',
			type: 'post',
			data: {
				start_event: start_event,
				end_event: end_event,
				tbl: tbl
			},
			success: function(response) {
				//alert(response);
				$('.ndeventCountHead').text('You have ' + response + ' event tmw!')
				//location.reload(true);
				//ndeventCount();
			}
		});
	}
	ndeventGet();

	function ndeventGet() {
		//alert('yes');
		var tbl = 'tbl_events';
		var start_event = "<?php echo date('Y-m-d 00:00:00', strtotime('+1 day')); ?>";
		var end_event = "<?php echo date('Y-m-d 00:00:00', strtotime('+2 day')); ?>";
		//alert(end_event);
		$.ajax({
			url: '<?= base_url() ?>Common/eventGet',
			type: 'post',
			data: {
				start_event: start_event,
				end_event: end_event,
				tbl: tbl
			},
			success: function(response) {
				//alert(response);
				$('.eventNd').html(response);
				//location.reload(true);
				//ndeventGet();
			}
		});
	}
</script>