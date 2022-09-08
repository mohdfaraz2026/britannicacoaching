<main class="content">
	<div class="container-fluid p-0">
		<?php if ($this->session->flashdata('smsg')) { ?>
			<div class="alert alert-success alert-outline-coloured alert-dismissible" role="alert">
				<div class="alert-icon"><i class="far fa-fw fa-bell"></i></div>
				<div class="alert-message">
					<strong><?php echo $this->session->flashdata('smsg'); ?></strong>
				</div>
				<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			</div>
		<?php } ?>
		<div class="row">
			<div class="col-md-12">
				<div class="card">
					<div class="card-header" style="background-color:#fff">
						<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title">
							<?php echo $this->uri->segment(3) == 'update' ? 'Update' : 'Add';
							?> Template</h5>
						<div style="float:right;">
							<a onclick="toggleDiv()" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-danger" title="Maximize" id="addBtn"><i class="align-middle" data-feather="plus"></i></a>
							<a onclick="toggleDiv()" href="javascript:void()" data-toggle="tooltip" class="hidden-btn btn btn-sm btn-outline-danger" title="Minimize" id="viewBtn"><i class="align-middle" data-feather="minus"></i></a>
						</div>
					</div>
					<div class="card-body" style="display:<?php echo $this->uri->segment(3) == 'update' ? 'block' : 'none'; ?>;" id="formDiv">
						<?php
						if ($this->uri->segment(3) == 'update') {
							echo form_open_multipart('Common/updateEmailTemplate/');
						?>
							<input type="hidden" name="id" value="<?php echo $this->uri->segment(4); ?>">
						<?php
						} else {
							echo form_open_multipart('Common/addEmailTemplate/');
						}
						?>
						<input type="hidden" name="retpath" value="<?php echo $this->uri->segment(1) . '/' . $this->uri->segment(2); ?>">
						<div class="row">
							<div class="form-group col-md-4">
								<label class="form-label sr-onl" for="program">Template Name</label>
								<input name="program" placeholder="Enter Template Name" class="form-control" type="text" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->program : ''; ?>" id="program">
							</div>
							<div class="form-group col-md-12 col-sm-12">
								<label class="form-label sr-onl" for="template">Template </label>
								<textarea rows="6" class="form-control mb-2 mr-sm-2" id="template" name="template" placeholder="Enter Template"><?php echo $this->uri->segment(3) == 'update' ? $rec->template : ''; ?></textarea>
							</div>
							<div class="form-group col-md-4">
								<button type="submit" class="btn btn-primary mb-2">
									<?php echo $this->uri->segment(3) == 'update' ? 'Update' : 'Save'; ?>
								</button>
							</div>
						</div>
					</div>
				</div>
				<div class="card">
					<div class="card-header">
						<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Template List</h5>
					</div>
					<div class="card-body">
						<table style="font-size:small" id="datatables-basic" class="table table-striped">
							<thead>
								<tr>
									<th>S.No.</th>
									<th>Created by</th>
									<th>Program</th>
									<th>Template</th>
									<th>Status</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$i = 1;
								foreach ($rows as $row) {
									$cb = $this->mm->getUserDetails($row->created_by);
								?>
									<tr id="row<?php echo $row->id; ?>">
										<td><?php echo $i;
												$i++; ?></td>
										<td><?php echo $cb->name; ?></td>
										<td><?php echo $row->program; ?></td>
										<td>
											<button type="button" class="btn btn-outline-warning btn-sm" data-toggle="modal" title="Click to view" data-target="#courseOverview<?php echo $row->id; ?>">
												view
											</button>
											<div class="modal fade" id="courseOverview<?php echo $row->id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
												<div class="modal-dialog modal-dialog-centered" role="document">
													<div class="modal-content">
														<div class="modal-header">
															<h5 class="modal-title">Template</h5>
															<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																<span aria-hidden="true">&times;</span>
															</button>
														</div>
														<div class="modal-body m-3">
															<p class="mb-0"><?php echo $row->template; ?></p>
														</div>
														<div class="modal-footer">
															<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>

														</div>
													</div>
												</div>
											</div>
										</td>
										<td id="status<?php echo $row->id; ?>">
											<a id="org<?php echo $row->id; ?>" onclick="onOffAjax('<?php echo $row->id; ?>','<?php echo $row->status == 0 ? 1 : 0; ?>')" data-toggle="tooltip" title="Click to Change Status"><span class="badge badge-<?php echo $row->status == 0 ? 'danger' : 'success'; ?>"><?php echo $row->status == 0 ? 'Inctive' : 'Active'; ?></span></a>

											<a id="hvtempon<?php echo $row->id; ?>" style="display:none;" onclick="onOffAjax('<?php echo $row->id; ?>','0')" data-toggle="tooltip" title="Click to Change Status"><span class="badge badge-success">Active</span></a>
											<a id="hvtempoff<?php echo $row->id; ?>" style="display:none;" onclick="onOffAjax('<?php echo $row->id; ?>','1')" data-toggle="tooltip" title="Click to Change Status"><span class="badge badge-danger">Inactive</span></a>
										</td>
										<td>
											<a onclick="DeleteAjax('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
											<a href="<?php echo base_url($this->uri->segment(1) . "/EmailTemplate/update/" . $row->id); ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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
	function onOffAjax(id, val) {
		//alert(id + ' , ' + val);
		var tbl = 'tbl_template';
		var col = 'status';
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
						$('#org' + id).hide();
						$('#hvtempon' + id).hide();
						$('#hvtempoff' + id).show();
					}
					if (val == 1) {
						$('#org' + id).hide();
						$('#hvtempon' + id).show();
						$('#hvtempoff' + id).hide();
					}
				}
			});
		}
	}

	function DeleteAjax(id) {
		var tbl = 'tbl_template';
		var dltConf = confirm("Are you sure ?");
		if (dltConf == true) {
			$.ajax({
				url: "<?php echo base_url(); ?>Common/DeleteAjax",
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

	function toggleDiv() {
		$("#addBtn").toggle();
		$("#viewBtn").toggle();
		$("#formDiv").toggle();
	}

	CKEDITOR.replace('template');
</script>