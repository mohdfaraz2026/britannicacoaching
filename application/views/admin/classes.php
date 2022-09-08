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
							?> Class</h5>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="card-body">
								<form action="<?php echo base_url($this->uri->segment(3) == 'update' ? 'Admin/updateClass/' : 'Admin/addClass/'); ?>" method="post" enctype="multipart/form-data">
									<?php
									if ($this->uri->segment(3) == 'update') {
									?>
										<input type="hidden" name="id" id="rowid" value="<?php echo $this->uri->segment(4); ?>">
									<?php } ?>
									<div class="row">
										<div class="form-group col-md-4 col-sm-12">
											<label class="form-label" for="name">Class Title</label>
											<input name="name" placeholder="Enter Class Title" class="form-control" type="text" id="name" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->name : ''; ?>" required>
										</div>
										<div class="form-group col-md-4 col-sm-12">
											<label class="form-label" for="test">Test Number</label>
											<input name="test" placeholder="Enter Test Number" class="form-control" type="number" id="test" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->test : ''; ?>" min="1" required>
										</div>
									</div>
									<?php if ($this->uri->segment(3) == 'update') { ?>
										<?php
										$oth = $this->mm->getAllData7(['class_id' => $this->uri->segment(4)], 'tbl_question_count');
										foreach ($oth as $ot) {
										?>
											<div class="row">
												<div class="form-group col-md-3 col-sm-12">
													<label class="form-label" for="m_id">Material Id</label>
													<input name="m_id[]" placeholder="Enter Material Type" class="form-control" type="text" id="m_id" value="<?php echo $ot->id; ?>" required readonly>
												</div>
												<div class="form-group col-md-3 col-sm-12">
													<label class="form-label" for="m_type">Material Type</label>
													<input name="m_type[]" placeholder="Enter Material Type" class="form-control" type="text" id="m_type" value="<?php echo $ot->m_type; ?>" required readonly>
												</div>
												<div class="form-group col-md-3 col-sm-12">
													<label class="form-label" for="section_name">Section name</label>
													<input name="section_name[]" placeholder="Enter Section name" class="form-control" type="text" id="section_name" value="<?php echo $ot->section_name; ?>" required>
												</div>
												<div class="form-group col-md-2 col-sm-12">
													<label class="form-label" for="section_count">Section Count</label>
													<input name="section_count[]" placeholder="Enter Section name" class="form-control" type="number" id="section_count" value="<?php echo $ot->section_count; ?>" min="1" required>
												</div>
											</div>
										<?php } ?>
									<?php } else { ?>
										<?php
										$mt = ['listening', 'reading', 'writing', 'speaking'];
										foreach ($mt as $mt) {
										?>
											<div class="row">
												<div class="form-group col-md-3 col-sm-12">
													<label class="form-label" for="m_type">Material Type</label>
													<input name="m_type[]" placeholder="Enter Material Type" class="form-control" type="text" id="m_type" value="<?php echo $mt; ?>" required readonly>
												</div>
												<div class="form-group col-md-3 col-sm-12">
													<label class="form-label" for="section_name">Section name</label>
													<input name="section_name[]" placeholder="Enter Section name" class="form-control" type="text" id="section_name" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->section_name : ''; ?>" required>
												</div>
												<div class="form-group col-md-2 col-sm-12">
													<label class="form-label" for="section_count">Section Count</label>
													<input name="section_count[]" placeholder="Enter Section name" class="form-control" type="number" id="section_count" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->section_count : ''; ?>" min="1" required>
												</div>
											</div>
										<?php } ?>
									<?php } ?>
									<div class="row">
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
						<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Classes</h5>
					</div>
					<div class="card-body">
						<table style="font-size:small" id="datatables-basic" class="table table-striped">
							<thead>
								<tr>
									<th>S.No.</th>
									<th>Name</th>
									<th>Test</th>
									<th>Other</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$i = 1;
								foreach ($classes as $row) {
									$oth = $this->mm->getAllData7(['class_id' => $row->id], 'tbl_question_count');
								?>
									<tr id="row<?php echo $row->id; ?>">
										<td><?php echo $i;
												$i++; ?></td>
										<td><?php echo $row->name; ?></td>
										<td><?php echo $row->test; ?></td>
										<td>
											<table class="table table-striped table-inverse table-responsive">
												<thead class="thead-inverse">
													<tr>
														<th>Material Type</th>
														<th>Section Name</th>
														<th>Section Number</th>
													</tr>
												</thead>
												<tbody>
													<?php foreach ($oth as $ot) { ?>
														<tr>
															<td><?php echo $ot->m_type; ?></td>
															<td><?php echo $ot->section_name; ?></td>
															<td><?php echo $ot->section_count ?></td>
														</tr>
													<?php } ?>
												</tbody>
											</table>
										</td>
										<td>
											<a onclick="DeleteAjax('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
											<a href="<?php echo base_url("Admin/Classes") ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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
	$(".select2").select2({
		placeholder: "Select a state"
	});

	function DeleteAjax(id) {
		var tbl = 'tbl_classes';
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
						$('#row' + id).fadeOut(500);
					}
				});
			}
		}
	}
</script>