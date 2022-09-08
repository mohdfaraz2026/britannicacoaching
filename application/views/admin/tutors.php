<main class="content">
	<div class="container-fluid p-0">
		<?php
		if ($this->session->flashdata('smsg')) {
		?>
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

		<div class="row">
			<div class="col-md-12">
				<div class="card">
					<div class="card-header" style="background-color:#fff">
						<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title">
							<?php
							echo $this->uri->segment(3) == 'update' ? 'Update' : 'Add New';
							?> Tutor</h5>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="card-body">
								<form action="<?php echo base_url($this->uri->segment(3) == 'update' ? 'Admin/updateTutors/' : 'Admin/addTutors/'); ?>" method="post" enctype="multipart/form-data">
									<?php
									if ($this->uri->segment(3) == 'update') {
									?>
										<input type="hidden" name="id" id="rowid" value="<?php echo $this->uri->segment(4); ?>">
									<?php } ?>
									<div class="row">
										<div class="form-group col-md-4 col-sm-12">
											<label class="form-label sr-only" for="name"></label>
											<input name="name" placeholder="Enter name" class="form-control" type="text" id="name" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->name : ''; ?>" required>
										</div>
										<div class="form-group col-md-4 col-sm-12">
											<label class="form-label sr-only" for="email"></label>
											<input onchange="emailMobileValidation(this.value,'email')" name="email" placeholder="Enter email" class="form-control" type="email" id="email" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->email : ''; ?>" required>
											<label style="color:red;display:none;" id="emailError">This is email is already registered.</label>
										</div>
										<div class="form-group col-md-4 col-sm-12">
											<label class="form-label sr-only" for="mobile"></label>
											<input onchange="emailMobileValidation(this.value,'mobile')" name="mobile" placeholder="Enter mobile" class="form-control" type="text" id="mobile" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->mobile : ''; ?>" pattern="([0-9]){10,16}" required>
											<label style="color:red;display:none;" id="mobileError">This is mobile is already registered.</label>
										</div>
										<?php if ($this->uri->segment(3) != 'update') { ?>
											<div class="form-group col-md-4 col-sm-12 mb-2">
												<label class="custom-control custom-checkbox d-block mb-2">
													<input type="checkbox" class="custom-control-input" name="sendemail" value="yes">
													<span class="custom-control-label">Send Mail</span>
												</label>
											</div>
										<?php } ?>

										<div class="form-group col-md-12 col-sm-12">
											<button type="submit" class="btn btn-primary mb-2">
												<?php echo $this->uri->segment(3) == 'update' ? 'Update' : 'Save'; ?>
											</button>
										</div>
									</div>
								</form>
							</div>
						</div>
					</div>

				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Tutors</h5>
					</div>
					<div class="card-body">
						<table style="font-size:small" id="datatables-basic" class="table table-striped">
							<thead>
								<tr>
									<th>S.No.</th>
									<th>Login Details</th>
									<th>Contact</th>
									<th>Permission</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$i = 1;
								foreach ($tutors as $row) {
								?>
									<tr id="row<?php echo $row->id; ?>">
										<td><?php echo $i;
												$i++; ?></td>
										<td>
											Loging Id : <b><?php echo $row->loginid; ?></b><br>
											Password : <b><?php echo $row->password; ?></b><br>
											Role : <b><?php echo $row->role; ?></b>
										</td>
										<td>
											Name : <?php echo $row->name; ?><br>
											Email : <?php echo $row->email; ?><br>
											Mobile : <?php echo $row->mobile; ?>
										</td>
										<td>
											<span id="mail_template<?php echo $row->id; ?>">
												Mail Template :
												<a id="org_mail_template_<?php echo $row->id; ?>" onclick="onOffAjax('<?php echo $row->id; ?>','<?php echo $row->mail_template == 0 ? 1 : 0; ?>','mail_template')" data-toggle="tooltip" title="Click to Change Status"><span class="badge badge-<?php echo $row->mail_template == 0 ? 'danger' : 'success'; ?>"><?php echo $row->mail_template == 0 ? 'Inctive' : 'Active'; ?></span></a>

												<a id="temp_mail_template_on_<?php echo $row->id; ?>" style="display:none;" onclick="onOffAjax('<?php echo $row->id; ?>','0','mail_template')" data-toggle="tooltip" title="Click to Change Status"><span class="badge badge-success">Active</span></a>
												<a id="temp_mail_template_off_<?php echo $row->id; ?>" style="display:none;" onclick="onOffAjax('<?php echo $row->id; ?>','1','mail_template')" data-toggle="tooltip" title="Click to Change Status"><span class="badge badge-danger">Inactive</span></a>
											</span>
											<br>
											<span id="ub<?php echo $row->id; ?>" class="hidden-btn">
												Brochure :
												<a id="org_ub_<?php echo $row->id; ?>" onclick="onOffAjax('<?php echo $row->id; ?>','<?php echo $row->ub == 0 ? 1 : 0; ?>','ub')" data-toggle="tooltip" title="Click to Change Status"><span class="badge badge-<?php echo $row->ub == 0 ? 'danger' : 'success'; ?>"><?php echo $row->ub == 0 ? 'Inctive' : 'Active'; ?></span></a>

												<a id="temp_ub_on_<?php echo $row->id; ?>" style="display:none;" onclick="onOffAjax('<?php echo $row->id; ?>','0','ub')" data-toggle="tooltip" title="Click to Change Status"><span class="badge badge-success">Active</span></a>
												<a id="temp_ub_off_<?php echo $row->id; ?>" style="display:none;" onclick="onOffAjax('<?php echo $row->id; ?>','1','ub')" data-toggle="tooltip" title="Click to Change Status"><span class="badge badge-danger">Inactive</span></a>
											</span>
											<br>
											<span id="exam_test<?php echo $row->id; ?>">
												Exams :
												<a id="org_exam_test_<?php echo $row->id; ?>" onclick="onOffAjax('<?php echo $row->id; ?>','<?php echo $row->exam_test == 0 ? 1 : 0; ?>','exam_test')" data-toggle="tooltip" title="Click to Change Status"><span class="badge badge-<?php echo $row->exam_test == 0 ? 'danger' : 'success'; ?>"><?php echo $row->exam_test == 0 ? 'Inctive' : 'Active'; ?></span></a>

												<a id="temp_exam_test_on_<?php echo $row->id; ?>" style="display:none;" onclick="onOffAjax('<?php echo $row->id; ?>','0','exam_test')" data-toggle="tooltip" title="Click to Change Status"><span class="badge badge-success">Active</span></a>
												<a id="temp_exam_test_off_<?php echo $row->id; ?>" style="display:none;" onclick="onOffAjax('<?php echo $row->id; ?>','1','exam_test')" data-toggle="tooltip" title="Click to Change Status"><span class="badge badge-danger">Inactive</span></a>
											</span>
										</td>
										<td>
											<a target="_blank" href="<?php echo base_url("Admin/tutor/" . $row->loginid) ?>" data-toggle="tooltip" class="btn btn-outline-warning btn-sm" title="Go to Profile"><i class="align-middle" data-feather="user"></i></a>
											<a onclick="DeleteAjax('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
											<a href="<?php echo base_url("Admin/tutors") ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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
</main>
<script>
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


	function DeleteAjax(id) {
		//var tbl = 'tbl_admin';
		var deleteConfirm = confirm("Are you sure?");
		if (deleteConfirm == true) {
			if (id != '') {
				$.ajax({
					url: "<?php echo base_url(); ?>Admin/DeleteAjax",
					method: "POST",
					data: {
						id: id,
						tbl: tbl
					},
					success: function(data) {
						$('#row' + id).remove();
					}
				});
			}
		}
	}

	function onOffAjax(id, val, col) {
		//alert(id + ' , ' + val);
		var tbl = 'tbl_admin';
		if (id != '') {
			$.ajax({
				url: "<?php echo base_url(); ?>Common/onOffAjax",
				method: "POST",
				data: {
					id: id,
					tbl: tbl,
					col: col,
					val: val
				},
				success: function(data) {
					if (val == 0) {
						$('#org_' + col + '_' + id).hide();
						$('#temp_' + col + '_on_' + id).hide();
						$('#temp_' + col + '_off_' + id).show();
					}
					if (val == 1) {
						$('#org_' + col + '_' + id).hide();
						$('#temp_' + col + '_on_' + id).show();
						$('#temp_' + col + '_off_' + id).hide();
					}
				}
			});
		}
	}

	function myfunction(id, val) {
		//alert(id+,+val);
		if (id != '') {
			$.ajax({
				url: "<?php echo base_url(); ?>Admin/setuB",
				method: "POST",
				data: {
					id: id,
					val: val
				},
				success: function(data) {
					location.reload(true);
				}
			});
		}
	}
</script>