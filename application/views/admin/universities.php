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
		<?php
		if ($this->uri->segment(3) == 'update') {
			$formv->form = 1;
		} else {
			$col = 'uri';
			$val = $this->uri->segment(2);
			$tbl = 'tbl_uri';
			$formv = $this->mm->getAllData3($col, $val, $tbl);
		}
		?>
		<div class="row">
			<div class="col-md-12">
				<div class="card">
					<div class="card-header" style="background-color:#fff">
						<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"><?php
																																															echo $this->uri->segment(3) == 'update' ? 'Update' : 'Add';
																																															?> University</h5>
						<div style="display:<?php echo $this->uri->segment(3) == 'update' ? 'none' : 'inline-block' ?>;float:right;" class="mb-3">
							<?php if ($formv->form == 0) { ?>
								<a href="<?php echo base_url("Admin/updateForm1/"); ?><?php echo $formv->form == 0 ? 1 : 0 ?>/<?php echo $this->uri->segment(2); ?>" data-toggle="tooltip" class="btn btn-outline-danger plus" title="Maximize"><i class="align-middle" data-feather="plus"></i></a>
							<?php } elseif ($formv->form == 1) { ?>
								<a href="<?php echo base_url("Admin/updateForm1/"); ?><?php echo $formv->form == 0 ? 1 : 0 ?>/<?php echo $this->uri->segment(2); ?>" data-toggle="tooltip" class="btn btn-outline-danger minus" title="Minimize"><i class="align-middle" data-feather="minus"></i></a>
							<?php } ?>
						</div>
					</div>
					<div class="card-body mydiv" style="display:<?php if ($formv->form == 0) {
																												echo 'none';
																											} ?>;">
						<form action="<?php echo base_url() ?>/<?php echo $this->uri->segment(3) == 'update' ? 'Admin/updateUniversities/' . $this->uri->segment(5) : 'Admin/addUniversities'; ?>" method="post" enctype="multipart/form-data">
							<?php if ($this->uri->segment(3) == 'update') { ?>
								<input type="hidden" name="id" value="<?php echo $this->uri->segment(4); ?>">
							<?php } ?>
							<div class="row">
								<div class="form-group col-md-4">
									<label class="form-label sr-only" for="name">Name</label>
									<input type="text" class="form-control mb-2 mr-sm-2" id="name" name="name" placeholder="Enter Name" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->name : ''; ?>" required>
								</div>
								<!-- <div class="form-group col-md-4" style="display: none">
									<label class="form-label sr-only" for="code">Code/ID</label>
									<input type="text" class="form-control mb-2 mr-sm-2" id="code" name="code" placeholder="Enter Code" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->code : ''; ?>" >
								</div>
								<div class="form-group col-md-4">
									<label class="form-label sr-only" for="views">views</label>
									<input type="number" class="form-control mb-2 mr-sm-2" id="views" name="views" placeholder="Enter Views" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->views : ''; ?>" >
								</div>
								<div class="form-group col-md-4">
									<label class="form-label sr-only" for="city">city</label>
									<input type="text" class="form-control mb-2 mr-sm-2" id="city" name="city" placeholder="Enter City" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->city : ''; ?>" required>
								</div>
								<div class="form-group col-md-4">
									<label class="form-label sr-only" for="rank">rank</label>
									<input type="text" class="form-control mb-2 mr-sm-2" id="rank" name="rank" placeholder="Enter Rank" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->rank : ''; ?>" >
								</div>
								<div class="form-group col-md-4">
									<label class="form-label sr-only" for="inst_type">Institute type</label>
									<select class="form-control mb-2 mr-sm-2" id="inst_type" name="inst_type" placeholder="Select Institute Type" required>
										<option value="">Select University Type..</option>
										<option <?php $cls = $this->uri->segment(3) == 'update' ? $rec->inst_type : '';
														if ($cls == 'Public University') {
															echo 'Selected';
														} ?>>Public University</option>
										<option <?php $cls = $this->uri->segment(3) == 'update' ? $rec->inst_type : '';
														if ($cls == 'Private University') {
															echo 'Selected';
														} ?>>Private University</option>
										<option <?php $cls = $this->uri->segment(3) == 'update' ? $rec->inst_type : '';
														if ($cls == 'Foreign University') {
															echo 'Selected';
														} ?>>Foreign University</option>
									</select>
								</div>


								<div class="form-group col-md-12">
									<label class="form-label sr-only" for="shortnote">Short Note </label>
									<textarea rows="6" class="form-control mb-2 mr-sm-2" id="shortnote" name="shortnote" placeholder="Enter Shortnote"><?php echo $this->uri->segment(3) == 'update' ? $rec->shortnote : ''; ?></textarea>
								</div>
								

								<div class="form-group col-md-4">
									<label class="form-label" for="files">Upload Logo</label>
									<input type="file" onChange="validateLogo(this.value)" class="form-control mb-2 mr-sm-2 files" id="files" name="files" value="" multiple <?php echo $this->uri->segment(3) == 'update' ? '' : 'required'; ?>>
									<span id="logoSizeError" style="color:#000;font-weight:700"></span><span id="logoExtError" style="color:#000;font-weight:700"></span>
								</div>

								<div class="form-group col-md-4">
									<label class="form-label" for="files2">Upload Banner</label>
									<input type="file" onChange="validateBanner(this.value)" class="form-control mb-2 mr-sm-2 files2" id="files2" name="files2" value="" multiple >
									<span id="bannerSizeError" style="color:#000;font-weight:700"></span><span id="bannerExtError" style="color:#000;font-weight:700"></span>
								</div> -->

								<div class="form-group col-md-4">

									<button type="submit" class="btn btn-primary mb-2">
										<?php
										echo $this->uri->segment(3) == 'update' ? 'Update' : 'Add';
										?>
									</button>

								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Universities List</h5>
						<div style="float:right;" class="mb-3">
							<a onclick="return confirm('Are you sure?')" href="<?php echo base_url("Admin/Delete/tbl_universities/" . $this->uri->segment(2)) ?>" data-toggle="tooltip" class="btn btn-outline-danger" title="Delete"><i class="fas fa-trash"></i> Empty Table</a>
						</div>
					</div>
					<form name="actionForm" action="<?php echo base_url('Admin/BulkAction/'); ?>" method="post" enctype="multipart/form-data" id="bigForm" />
					<div class="card-body">
						<table id="" class="table table-striped" style="width:100%">
							<thead>
								<tr>
									<th><input type="checkbox" name="check_all" id="check_all" value="" /></th>
									<th>S.No.</th>
									<th>Name</th>
									<!-- 
										<th>Views</th>
										<th>City</th>
										<th>Rank</th>
										<th>Logo</th>
										<th>Banner</th>
										<th>Inst Type</th>
										<th>Short Note</th>
										<th>Home View</th>
										<th>Status</th> -->
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$i = 1;
								foreach ($Universities as $row) {
								?>
									<tr>
										<td><input type="checkbox" name="selected_id[]" class="checkbox" value="<?php echo $row->id; ?>" /></td>
										<td><?php echo $i;
												$i++; ?></td>
										<td><?php echo $row->name; ?></td>
										<!-- <td><?php echo $row->views; ?></td>
										<td><?php echo $row->city; ?></td>
										<td><?php echo $row->rank; ?></td>
										<td><img src="<?php echo base_url('assets/uploadFiles/study') ?>/<?php echo $row->imgpath; ?>" height="100" width="100"></td>
										<td>
											<img src="<?php echo base_url('assets/uploadFiles/study') ?>/<?php echo $row->bannerpath; ?>" height="100" width="100">
											
										</td>
										<td><?php echo $row->inst_type; ?></td>
										<td>
											<button type="button" class="btn btn-outline-warning btn-sm" data-toggle="modal" title="Click to view" data-target="#courseOverview<?php echo $row->id; ?>">
					              view
					            </button>
											<div class="modal fade" id="courseOverview<?php echo $row->id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
												<div class="modal-dialog modal-dialog-centered" role="document">
													<div class="modal-content">
														<div class="modal-header">
															<h5 class="modal-title">Short Note</h5>
															<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					                      <span aria-hidden="true">&times;</span>
					                    </button>
														</div>
														<div class="modal-body m-3">
															<p class="mb-0"><?php echo $row->shortnote; ?></p>
														</div>
														<div class="modal-footer">
															<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
															
														</div>
													</div>
												</div>
											</div>
										</td>
										<td>
											<a href="<?php echo base_url("Admin/changeHomeView") ?>/<?php echo $row->id; ?>/<?php echo $row->homeview == '1' ? '0' : '1'; ?>" data-toggle="tooltip" title="Click to Change Status">
											<?php if ($row->homeview == 1) { ?>
											<span class="badge badge-success">On</span>
											<?php } elseif ($row->homeview == 0) { ?>
											<span class="badge badge-danger">Off</span>
											<?php } ?>
											</a>
										</td> -->
										<td>
											<a onclick="return confirm('Are you sure?')" href="<?php echo base_url("Admin/DeleteUniversities/") ?><?php echo $row->id; ?>/<?php echo $row->imgpath; ?>" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
											<a href="<?php echo base_url("Admin/Universities") ?>/update/<?php echo $row->id; ?>/<?php echo $row->imgpath; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
											<a href="<?php echo base_url("Admin/Brochure/" . $row->id) ?>" data-toggle="tooltip" class="btn btn-outline-faraz btn-sm" title="Upload files."><i class="align-middle" data-feather="plus"></i></a>
										</td>
									</tr>
								<?php } ?>
							</tbody>
						</table>
					</div>
					<div class="card-body">
						<div style="display:none;float:left;" class="mb-3" id="submitBtn">

							<!-- <button onclick="return confirm('Are you sure?')" type="submit" data-toggle="tooltip" class="btn btn-outline-faraz" name="btn_delete1" value="delete" title="Click to delete"><i class="align-middle" data-feather="trash-2"></i> Delete</button> -->

							<!-- <button type="submit" data-toggle="tooltip" class="btn btn-outline-faraz" name="btn_delete1" value="view" title="Send Email">Send Email</button> -->

							<button type="submit" data-toggle="tooltip" class="btn btn-outline-faraz" name="btn_delete1" title="Asign To Agent" value="asignbrochure">Asign to Agent</button>
							<button type="submit" data-toggle="tooltip" class="btn btn-outline-faraz" name="btn_delete1" title="Asign To Agent" value="asignbrochuretoc">Asign to Counsellor</button>

						</div>
					</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</main>
<script>
	$(document).ready(function() {
		$('#check_all').on('click', function() {
			if (this.checked) {
				$('.checkbox').each(function() {
					this.checked = true;
				});
			} else {
				$('.checkbox').each(function() {
					this.checked = false;
				});
			}
		});

		$('.checkbox').on('click', function() {
			if ($('.checkbox:checked').length == $('.checkbox').length) {
				$('#check_all').prop('checked', true);
			} else {
				$('#check_all').prop('checked', false);
			}
		});

		$('.checkbox').on('click', function() {
			if ($('.checkbox:checked').length > 0) {
				$('#submitBtn').show();
			} else {
				$('#submitBtn').hide();
			}
		});

		$('#check_all').on('click', function() {
			if ($('.checkbox:checked').length > 0) {
				$('#submitBtn').show();
			} else {
				$('#submitBtn').hide();
			}
		});

	});
</script>
<script>
	function validateLogo(file) {
		var ext = file.split(".");
		ext = ext[ext.length - 1].toLowerCase();
		var arrayExtensions = ["jpg", "jpeg", "png"];

		if (arrayExtensions.lastIndexOf(ext) == -1) {
			//alert("Wrong extension type.");
			$("#logoExtError").html("<p style='color:#FF0000'>Wrong extension type. Only jpg , jpeg and png allowed.</p>");
			$(".files").val("");
		} else {
			$("#logoExtError").html("");
		}
	}

	function validateBanner(file) {
		var ext = file.split(".");
		ext = ext[ext.length - 1].toLowerCase();
		var arrayExtensions = ["jpg", "jpeg", "png"];

		if (arrayExtensions.lastIndexOf(ext) == -1) {
			//alert("Wrong extension type.");
			$("#bannerExtError").html("<p style='color:#FF0000'>Wrong extension type. Only jpg , jpeg and png allowed.</p>");
			$(".files").val("");
		} else {
			$("#bannerExtError").html("");
		}
	}
</script>
<script>
	$(document).ready(function() {
		$("#files").change(function() {
			$("#logoSizeError").html("");
			$(".files").css("border-color", "#F0F0F0");
			var file_size = $('#files')[0].files[0].size;
			if (file_size > 204800) {
				$("#logoSizeError").html("<p style='color:#FF0000'>File should not be more than of 200kb.</p>");
				$(".files").css("border-color", "#FF0000");
				$(".files").val("");
				return false;
			}
			return true;
		});
		$("#files2").change(function() {
			$("#bannerSizeError").html("");
			$(".files2").css("border-color", "#F0F0F0");
			var file_size = $('#files2')[0].files[0].size;
			if (file_size > 512000) {
				$("#bannerSizeError").html("<p style='color:#FF0000'>File should not be more than of 500kb.</p>");
				$(".files2").css("border-color", "#FF0000");
				$(".files2").val("");
				return false;
			}
			return true;
		});
	});
</script>