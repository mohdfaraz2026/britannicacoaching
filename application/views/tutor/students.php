<?php
$branchid = $this->uri->segment(2);
$classid = $this->uri->segment(3);
$batch_id = $this->uri->segment(4);
?>
<style>
	div.ex3 {
		/*width: 110px;*/
		height: 555px;
		overflow: auto;
	}
</style>
<main class="content">
	<div class="container-fluid p-0">
		<?php if ($this->session->flashdata('smsg')) { ?>
			<div class="alert alert-success alert-outline-coloured alert-dismissible" role="alert">
				<div class="alert-icon"><i class="far fa-fw fa-bell"></i></div>
				<div class="alert-message">
					<strong><?php echo $this->session->flashdata('smsg'); ?></strong>
				</div>
				<button type="button" class="close" data-dismiss="alert" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
		<?php } ?>
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="<?php echo base_url('tutor-dashboard'); ?>">Dashboard</a></li>
				<li class="breadcrumb-item"><a href="<?php echo base_url('tutor-classes'); ?>">Classes</a></li>
				<li class="breadcrumb-item active" aria-current="page">Student List</li>
			</ol>
		</nav>
		<div class="row">
			<div class="col-md-3 col-sm-12">
				<div class="card ex3">
					<?php
					$tbl = 'tbl_asignclass';
					$tut_id = $this->session->userdata('tutorloginid');
					$where = array('tut_id' => $tut_id);
					$classes = $this->mm->getAllData7($where, $tbl);
					foreach ($classes as $row) {
						$bd = $this->mm->getDataById($row->branch_id, 'tbl_branch');
						$cd = $this->mm->getDataById($row->cls_id, 'tbl_classes');
						$btd = $this->mm->getDataById($row->batch_id, 'tbl_batches');
					?>
						<div class="list-group" style="font-weight:bold;color:#fff!important">
							<a href="<?php echo base_url("tutor-students/" . $row->branch_id . '/' . $row->cls_id) ?>" class="list-group-item" style="background-color:<?php echo $this->uri->segment(2) == $row->branch_id && $this->uri->segment(3) == $row->cls_id ? '#ffff66' : ''; ?>;">
								<div class="row no-gutters align-items-center">
									<div class="col-12">
										<div class="text-dark">
											<?php echo ucwords($bd->name); ?>(<?php echo ucwords($cd->name); ?>)
											<br>
											<small><?php echo ucwords($btd->name); ?> | <?php echo $btd->start_time; ?> to <?php echo $btd->end_time; ?></small>
										</div>
									</div>
								</div>
							</a>
						</div>
					<?php } ?>
				</div>
			</div>
			<div class="col-md-9 col-sm-12" style="display:<?php echo $this->uri->segment(2) != '' ? 'block' : 'none'; ?>">

				<div class="col-md-12 col-sm-12">
					<div class="card">
						<div class="card-header" style="background-color:#fff">
							<h5 style="display:inline-block;font-size:20px;color:#990100" class="card-title">
								<?php
								$bd = $this->mm->getDataById($branchid, 'tbl_branch');
								$cd = $this->mm->getDataById($classid, 'tbl_classes');
								echo $bd->name . ' (' . $cd->name . ') ';
								?>
							</h5>
						</div>
					</div>
				</div>
				<div class="col-md-12 col-sm-12">
					<div class="card">
						<div class="card-header">
							<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Student List</h5>
						</div>
						<div class="card-body">
							<table style="font-size:small" id="datatables-basic" class="table table-striped">
								<thead>
									<tr>
										<th>S.No.</th>
										<th>Name</th>
										<th>Logid Id</th>
										<th>Contact Detail</th>
										<!-- <th>Branch</th>
										<th>Class</th> -->
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$i = 1;
									$where = array(
										'branchid' => $branchid,
										'classid' => $classid,
										'batchid' => $batch_id,
									);
									$std = $this->mm->getAllData7($where, 'tbl_users');
									foreach ($std as $row) {
										$bd = $this->mm->getDataById($row->branchid, 'tbl_branch');
										$cd = $this->mm->getDataById($row->classid, 'tbl_classes');
									?>
										<tr id="row<?php echo $row->id; ?>">
											<td><?php echo $i;
													$i++; ?></td>
											<td><?php echo $row->name; ?></td>
											<td><?php echo $row->loginid; ?></td>
											<td>
												Email : <b><?php echo $row->email; ?></b><br>
												Mobile : <b><?php echo $row->mobile; ?></b><br>
											</td>
											<!-- <td><?php echo $bd->name; ?></td>
										<td>
											<?php echo $cd->name; ?><br>
											<b>(<?php echo date('h:i A', strtotime($cd->start_time)); ?> - <?php echo date('h:i A', strtotime($cd->end_time)); ?>)</b>
										</td> -->
											<td>
												<a href="<?php echo base_url("tutor-student/" . $row->loginid) ?>" data-toggle="tooltip" class="btn btn-outline-warning btn-sm" title="Go to Profile"><i class="align-middle" data-feather="user"></i></a>
											</td>
										</tr>
									<?php } ?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</main>

<script>
	$(".select2").select2({
		placeholder: "Select a state"
	});

	function emailMobileValidation(val, type) {
		//alert(val+' , '+type);
		tbl = 'tbl_tutors';
		uri = '<?php echo $this->uri->segment(3); ?>';
		col = type;
		if (val != '') {
			if (uri == 'update') {
				var id = $('#rowid').val();
				$.ajax({
					url: "<?php echo base_url(); ?>Admin/emailMobileValidation",
					method: "POST",
					data: {
						val: val,
						tbl: tbl,
						col: col,
						id: id
					},
					success: function(data) {
						//alert(data);
						if (data > 0) {
							$('#' + type).val('');
							$('#' + type + 'Error').show();
						} else {
							$('#' + type + 'Error').hide();
						}
						//location.reload(true);
					}
				});
			} else {
				$.ajax({
					url: "<?php echo base_url(); ?>Admin/emailMobileValidation",
					method: "POST",
					data: {
						val: val,
						tbl: tbl,
						col: col
					},
					success: function(data) {
						//alert(data);
						if (data > 0) {
							$('#' + type).val('');
							$('#' + type + 'Error').show();
						} else {
							$('#' + type + 'Error').hide();
						}
						//location.reload(true);
					}
				});
			}
		}
	}

	function myfunction(id, val) {
		if (val == 0) {
			val = 1;
		} else if (val == 1) {
			val = 0;
		}
		//alert(id+' , '+val);
		tbl = 'tbl_tutors';
		col = 'ub';
		if (id != '') {
			$.ajax({
				url: "<?php echo base_url(); ?>Admin/ajaxUpdate",
				method: "POST",
				data: {
					id: id,
					val: val,
					tbl: tbl,
					col: col
				},
				success: function(data) {
					if (val == 0) {
						$('#perOff' + id).fadeOut(500);
						$('#perOn' + id).fadeOut(500);
						$('#tempOff' + id).fadeIn(500);
						$('#tempOn' + id).fadeOut(500);
					} else if (val == 1) {
						$('#perOff' + id).fadeOut(500);
						$('#perOn' + id).fadeOut(500);
						$('#tempOff' + id).fadeOut(500);
						$('#tempOn' + id).fadeIn(500);
					}
					//location.reload(true);
				}
			});
		}
	}

	function DeleteAjax(id) {
		//alert(id);
		var tbl = 'tbl_classes';
		//var deleteConfirm = confirm("Are you sure?");
		//if (deleteConfirm == true) {
		if (id != '') {
			$.ajax({
				url: "<?php echo base_url(); ?>Admin/DeleteAjax",
				method: "POST",
				data: {
					id: id,
					tbl: tbl
				},
				success: function(data) {
					$('#row' + id).fadeOut(500);
				}
			});
		}
		//}
	}
</script>