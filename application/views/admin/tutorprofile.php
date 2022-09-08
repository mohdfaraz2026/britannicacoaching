<?php
$col1 = 'loginid';
$val1 = $this->uri->segment(3);
$tbl1 = 'tbl_admin';
$tutor = $this->mm->getAllData3($col1, $val1, $tbl1);
$tutor_page_tab = $_SESSION['tutor_page_tab'];
?>
<style>
	div.ex3 {
		background-color: lightblue;
		/*width: 110px;*/
		height: 555px;
		overflow: auto;
	}

	/*div.card:hover {
	  background-color:#fff0b3;
	  border: 1px solid orange;
	  border-radius: 5px;
	  box-shadow: 1px 1px;
	}*/
	div.card {
		background-color: #fff;
		border: 1px solid orange;
	}

	div.adminBox {
		/*background-color:#fff!important;*/
		border: 1px solid #80ffaa !important;
		border-radius: 0px 30px 0px 0px !important;
	}

	div.adminBox:hover {
		/*background-color:#006600!important;*/
		color: #000 !important;
		font-weight: bold !important;
		border: 1px solid #99ff66 !important;
		border-radius: 30px 0px 30px 30px !important;
	}

	img.adminImg {
		/*background-color:#006600!important;*/
		/*color:#000!important;
	  font-weight: bold!important;*/
		border: 1px solid #80ffaa !important;
		/*border-radius: 30px 0px 30px 30px!important;*/
	}

	div.signBox {
		/*background-color:#fff!important;*/
		border: 1px solid #cc3300 !important;
		/*border-radius: 0px 30px 0px 30px!important;*/
	}

	div.userBox {
		/*background-color:#fff!important;*/
		/*border: 1px solid #80ffaa!important;*/
		border-radius: 10px 0px 0px 0px !important;
	}
</style>
<main class="content">
	<div class="container-fluid p-0">
		<?php if ($this->session->flashdata('smsg')) { ?>
			<div class="alert alert-success alert-outline-coloured alert-dismissible" role="alert">
				<div class="alert-icon">
					<i class="far fa-fw fa-bell"></i>
				</div>
				<div class="alert-message">
					<strong>
						<?php echo $this->session->flashdata('smsg'); ?>
					</strong>
				</div>
				<button type="button" class="close" data-dismiss="alert" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
		<?php } ?>
		<?php if ($this->session->flashdata('emsg')) { ?>
			<div class="alert alert-danger alert-outline-coloured alert-dismissible" role="alert">
				<div class="alert-icon">
					<i class="far fa-fw fa-bell"></i>
				</div>
				<div class="alert-message">
					<strong>
						<?php echo $this->session->flashdata('emsg'); ?>
					</strong>
				</div>
				<button type="button" class="close" data-dismiss="alert" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
		<?php } ?>
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="<?php echo base_url('Admin'); ?>">Dashboard</a></li>
				<li class="breadcrumb-item"><a href="<?php echo base_url('Admin/tutors'); ?>">Tutor List</a></li>
				<li class="breadcrumb-item active" aria-current="page">Profile</li>
			</ol>
		</nav>

		<div class="row" id="btnsDiv">
			<div class="col-lg-12 col-xl-12 col-sm-12 order-2 order-lg-1">
				<div class="card">
					<div class="card-header">
						<div style="float:left;color:#a10f05">
							<?php echo $tutor->name; ?> (<?php echo $tutor->loginid; ?>)
						</div>
						<div style="float:left;display:none;">
							<button onclick="showMoveToDiv()" class="btn mb-1 btn-twitter" title="Move To" data-toggle="tooltip"><i class="align-middle" data-feather="move"></i></button>

							<?php if ($tutor->called == 0) { ?>
								<button onclick="window.location.href = '<?php echo base_url('Admin/MarkAs/' . $tutor->id . '/1/' . $this->uri->segment(2) . '/' . $this->uri->segment(3)) ?>';" class="btn mb-1 btn-facebook" data-toggle="tooltip" title="Click to Mark as called"><i class="align-middle fas fa-fw fa-phone-slash"></i></button>
							<?php } elseif ($tutor->called == 1) { ?>
								<button onclick="window.location.href = '<?php echo base_url('Admin/MarkAs/' . $tutor->id . '/0/' . $this->uri->segment(2) . '/' . $this->uri->segment(3)) ?>';" class="btn mb-1 btn-success" data-toggle="tooltip" title="click to Mark as not called"><i class="align-middle fas fa-fw fa-phone"></i></button>
							<?php } ?>
							<button class="btn mb-1 btn-twitter" title="Add Reminder" data-toggle="modal" data-target="#sizedModalMd"><i class="align-middle fas fa-fw fa-calendar-alt"></i></button>

							<button class="btn mb-1 btn-instagram" title="Add Comment" data-toggle="modal" data-target="#commentModel"><i class="align-middle fas fa-fw fa-marker"></i></button>


							<a href="https://api.whatsapp.com/send?phone=<?php echo $tutor->mobile; ?>" target="_blank" class="btn mb-1 btn-success"><i class="align-middle fab fa-fw fa-whatsapp"></i></a>

							<!-- 
							<button class="btn mb-1 btn-youtube"><i class="align-middle fab my-1 fa-youtube"></i></button>
							<button class="btn mb-1 btn-vimeo"><i class="align-middle fab my-1 fa-vimeo"></i></button>
							<button class="btn mb-1 btn-dribbble"><i class="align-middle fab my-1 fa-dribbble"></i></button>
							<button class="btn mb-1 btn-github"><i class="align-middle fab my-1 fa-github"></i></button>
							<button class="btn mb-1 btn-instagram"><i class="align-middle fab my-1 fa-instagram"></i></button>
							<button class="btn mb-1 btn-pinterest"><i class="align-middle fab my-1 fa-pinterest"></i></button>
							<button class="btn mb-1 btn-flickr"><i class="align-middle fab my-1 fa-flickr"></i></button>
							<button class="btn mb-1 btn-bitbucket"><i class="align-middle fab my-1 fa-bitbucket"></i></button> -->
						</div>
						<div style="float:right;display:none;">
							<?php
							$tblur = 'tbl_reminder';
							$where = array(
								'status' => 0,
								'std_id' => $this->uri->segment(3),
							);
							$nr = $this->mm->getCount($where, $tblur);
							?>
							<a class="nav-icon dropdown-toggle ml-2" href="#" id="alertsDropdown" data-toggle="dropdown">
								<div class="position-relative">
									<i class="align-middle" data-feather="bell"></i>
									<span class="indicator"><?php echo $nr; ?></span>
								</div>
							</a>
							<?php if ($nr > 0) { ?>
								<div class="dropdown-menu dropdown-menu-lg dropdown-menu-right py-0" aria-labelledby="alertsDropdown">
									<?php
									$today = date('Y-m-d');
									$tbl = 'tbl_reminder';
									$where = array(
										'status' => 0,
										'std_id' => $this->uri->segment(3),
									);
									$remindert = $this->mm->getAllData7($where, $tbl);
									foreach ($remindert as $row) {
									?>
										<div class="list-group">
											<a href="javascript:void()" class="list-group-item">
												<div class="row no-gutters align-items-center">
													<div class="col-2">
														<i class="text-danger" data-feather="alert-circle"></i>
													</div>
													<div class="col-8">
														<div class="text-dark"><?php echo ucwords($row->comment); ?></div>
														<div class="text-muted small mt-1">
															<?php if ($row->followup == $today) {
																echo "Today";
															} elseif ($row->followup < $today) {
																echo $row->followup . " (Expired)";
															} elseif ($row->followup > $today) {
																echo $row->followup;
															} ?>
														</div>
													</div>
													<div class="col-2">
														<span onclick="window.location.href = '<?php echo base_url('Admin/DeleteReminder/' . $row->id . '/' . $this->uri->segment(2) . '/' . $this->uri->segment(3)) ?>';"><i class="text-danger" data-feather="trash-2"></i></span>
														<span onclick="window.location.href = '<?php echo base_url('Admin/ChangeStatus/' . $row->id . '/1/tbl_reminder/' . $this->uri->segment(2) . '/' . $this->uri->segment(3)) ?>';"><i class="text-danger" data-feather="check-circle"></i></span>
													</div>
												</div>
											</a>
										</div>
									<?php } ?>
									<div class="dropdown-menu-footer">
										<a href="<?php echo base_url('Admin/Reminder/') ?>" class="text-muted">Show all reminder</a>
									</div>
								</div>
							<?php } ?>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-lg-12 col-xl-12 col-sm-12 order-3 order-lg-1">
				<div class="card">
					<div class="card-header">
						<div>
							<a data-toggle="tooltip" onclick="updtutorTab('info')" href="javascript:void()" class="btn <?php echo $tutor_page_tab == 'info' ? 'btn-success' : 'btn-outline-faraz'; ?> btn-sm" title="View Details" id="info"><i class="align-middle" data-feather="user"></i> Info</a>
							<a data-toggle="tooltip" onclick="updtutorTab('class')" href="javascript:void()" class="btn <?php echo $tutor_page_tab == 'class' ? 'btn-success' : 'btn-outline-faraz'; ?> btn-sm" title="View Classes" id="cls"><i class="align-middle" data-feather="file"></i> Classes</a>
						</div>
					</div>
				</div>
				<div class="card" style="display:<?php echo $tutor_page_tab == 'info' ? 'block' : 'none'; ?>">
					<div class="card-header">
						<h5 style="font-size:20px;color:#cd2122" class="card-title">Info
							<a style="float:right;display:none;" data-toggle="tooltip" onclick="showEditForm()" href="javascript:void()" class="btn btn-outline-faraz btn-sm" title="Edit Details"><i class="align-middle" data-feather="edit-3"></i></a>
						</h5>
					</div>
					<div class="card-body h-100">
						<table id="datatables-basic" class="table table-striped" id="dtlF">
							<tbody>
								<tr>
									<td>tutorid</td>
									<td><?php echo ucwords($tutor->loginid); ?></td>

									<td>Password</td>
									<td><?php echo $tutor->password; ?></td>
								</tr>
								<tr>
									<td>Name</td>
									<td><?php echo ucwords($tutor->name); ?></td>

									<td>Email</td>
									<td><?php echo $tutor->email; ?></td>
								</tr>
								<tr>
									<td>Phone</td>
									<td><?php echo ucwords($tutor->mobile); ?></td>
								</tr>

							</tbody>
						</table>
						<table class="table" id="edtF" style="display:none;">
							<tbody>
								<tr>
									<td>Name</td>
									<td><input type="text" id="e_name" value="<?php echo ucwords($tutor->name); ?>"></td>
									<td>Email</td>
									<td>
										<input type="text" id="e_email" value="<?php echo ucwords($tutor->email); ?>">
									</td>
								</tr>
								<tr>
									<td>Phone</td>
									<td>
										<input type="text" id="e_mobile" value="<?php echo ucwords($tutor->mobile); ?>">
									</td>
								</tr>
								<tr>
									<td colspan="2" align="right"><a href="javascript:void()" onclick="updateDtl()" data-toggle="tooltip" class="btn btn-outline-success btn-sm" title="Submit"><i class="align-middle" data-feather="check"></i> Update</a></td>
								</tr>

							</tbody>
						</table>
					</div>
				</div>
				<div class="card" style="display:<?php echo $tutor_page_tab == 'class' ? 'block' : 'none'; ?>">
					<div class="card-header">
						<h3 class="card-title mb-1">Classes
							<div style="float:right">
								<button onclick="showForm();" data-toggle="tooltip" class="btn btn-outline-success btn-sm updbtn" title="Upload Document"><i class="align-middle" data-feather="upload"></i> Add Class</button>
								<button style="display:none;" onclick="showForm4();" data-toggle="tooltip" class="btn btn-outline-warning btn-sm updphotobtn" title="Update Photo"><i class="align-middle" data-feather="x"></i></button>
							</div>
						</h3>
					</div>
					<div class="card-body text-center">
						<div class="row tblDiv" style="display:block;">
							<div class="col-12 col-lg-12 col-xl-12 col-sm-12 order-2 order-lg-1 mb-0">
								<div class="row">
									<div class="col-12 col-lg-12 col-xl-12">
										<table class="table">
											<thead>
												<tr>
													<th>S.no</th>
													<th>Branch</th>
													<th>Class</th>
													<th>Batch</th>
													<th>Action</th>
												</tr>
											</thead>
											<tbody>
												<?php
												$i = 1;
												$wh_ere = array('tut_id' => $tutor->loginid);
												$asnClass = $this->mm->getAllData7($wh_ere, 'tbl_asignclass');
												foreach ($asnClass as $row) {
													$bd = $this->mm->getDataById($row->branch_id, 'tbl_branch');
													$cd = $this->mm->getDataById($row->cls_id, 'tbl_classes');
													$btd = $this->mm->getDataById($row->batch_id, 'tbl_batches');
												?>
													<tr id="row<?php echo $row->id; ?>">
														<td><?php echo $i;
																$i++; ?></td>
														<td><?php echo $bd->name; ?></td>
														<td><?php echo $cd->name; ?></td>
														<td><?php echo $btd->name; ?>(<?php echo date('h:i A', strtotime($btd->start_time)); ?> - <?php echo date('h:i A', strtotime($btd->end_time)); ?>)</td>
														<td><a onclick="DeleteAjax('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a></td>
													</tr>
												<?php } ?>
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
						<div class="row formDiv" style="display:none;">
							<div class="col-12 col-lg-12 col-xl-12 col-sm-12 order-2 order-lg-1 mb-0">
								<div class="card-body csvDiv">
									<form id="validation-form" action="<?php echo base_url('Admin/asignClass/' . $tutor->loginid) ?>" method="post" enctype="multipart/form-data">
										<div class="row">
											<div class="form-group col-md-3">
												<label class="form-label sr-onl" for="branch">Branch</label>
												<select class="form-control select2 mb-2 mr-sm-2" id="branch" name="branch" required="">
													<option value="">Select Branch...</option>
													<?php
													$brnch = $this->mm->getAllData('tbl_branch');
													foreach ($brnch as $brnch) {
													?>
														<option value="<?php echo $brnch->id; ?>"><?php echo $brnch->name; ?></option>
													<?php } ?>
												</select>
											</div>
											<div class="form-group col-md-3">
												<label class="form-label sr-onl" for="class">Class</label>
												<select class="form-control select2 mb-2 mr-sm-2" id="class" name="class" required="">
													<option value="">Select Class...</option>
													<?php
													$cls = $this->mm->getAllData('tbl_classes');
													foreach ($cls as $cls) {
													?>
														<option value="<?php echo $cls->id; ?>"><?php echo $cls->name; ?></option>
													<?php } ?>
												</select>
											</div>
											<div class="form-group col-md-3 col-sm-12">
												<label class="form-label">Batch</label>
												<select class="form-control mb-2 mr-sm-2 select2" data-toggle="select2" name="batch" id="batch" required="">
													<option value="">Select...</option>
													<?php
													$univ = $this->mm->getAllData('tbl_batches');
													foreach ($univ as $row) {
													?>
														<option value="<?php echo $row->id; ?>"><?php echo $row->name; ?> (<?php echo date('h:i A', strtotime($row->start_time)); ?> - <?php echo date('h:i A', strtotime($row->end_time)); ?>)</option>
													<?php } ?>
												</select>
											</div>
											<div class="form-group col-md-12">
												<button type="submit" class="btn btn-primary mb-2">Add</button>
											</div>
										</div>
									</form>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</main>
<script>
	$(document).ready(function() {
		$('#class').change(function() {
			var classid = $('#class').val();
			var branchid = $('#branch').val();
			$.ajax({
				url: "<?php echo base_url(); ?>Common/getBatches",
				method: "POST",
				data: {
					classid: classid,
					branchid: branchid
				},
				success: function(data) {
					$('#batch').html(data);
				}
			});
			// $.ajax({
			// 	url: "<?php echo base_url(); ?>Common/getClassBranch",
			// 	method: "POST",
			// 	data: {
			// 		classid: classid
			// 	},
			// 	success: function(data) {
			// 		$('#classbranchid').html(data);
			// 	}
			// });
		});
	});

	function DeleteAjax(id) {
		//alert(id);
		var tbl = 'tbl_asignclass';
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

	function updtutorTab(val) {
		if (val != '') {
			$.ajax({
				url: "<?php echo base_url(); ?>Admin/updtutorTab",
				method: "POST",
				data: {
					val: val
				},
				success: function(data) {
					location.reload(true);
				}
			});
		}
	}

	function showEditForm() {
		$('#dtlF').toggle();
		$('#edtF').toggle();
	}

	function showForm() {
		$('.tblDiv').hide();
		$('.updbtn').hide();
		$('.formDiv').show();
		$('.formDiv2').hide();
		$('.xBtn').show();
		$('.updphotobtn').show();
	}

	function showForm4() {
		$('.tblDiv').show();
		$('.formDiv').hide();
		$('.updbtn').show();
		$('.updphotobtn').hide();
	}

	function showTbl() {
		$('.tblDiv').show();
		$('.formDiv').hide();
		$('.formDiv2').hide();
		$('.xBtn').hide();
		$('.updbtn').show();
		$('.updphotobtn').show();
	}

	function showMoveToDiv() {
		$('#moveBtnDiv').toggle();
	}



	function validate(file) {
		var ext = file.split(".");
		ext = ext[ext.length - 1].toLowerCase();
		var arrayExtensions = ["jpg", "jpeg", "png", "pdf"];
		if (arrayExtensions.lastIndexOf(ext) == -1) {
			//alert("Wrong extension type.");
			$("#imageFileError2").html("<p style='color:#FF0000'>Wrong extension type. Only jpg , jpeg , pdf and png allowed.</p>");
			$(".files").val("");
		} else {
			$("#imageFileError2").html("");
		}
	}
	$(document).ready(function() {
		$("#files").change(function() {
			$("#imageFileError").html("");
			$(".files").css("border-color", "#F0F0F0");
			var file_size = $('#files')[0].files[0].size;
			if (file_size > 800800) {
				$("#imageFileError").html("<p style='color:#FF0000'>File should be maximum of 800kb.</p>");
				$(".files").css("border-color", "#FF0000");
				$(".files").val("");
				return false;
			}
			return true;
		});
	});
</script>