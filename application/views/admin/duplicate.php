	<?php $by = $this->uri->segment(3); ?>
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
				<div class="col-12">
					<div class="card">
						<div class="card-header">
							<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title">
								<a href="<?php echo base_url('Admin/duplicate/email') ?>" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete">By Email</a>
								<a href="<?php echo base_url('Admin/duplicate/mobile') ?>" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete">By Mobile</a>
							</h5>
						</div>
						<div class="card-body">
							<table id="datatables-basic" class="table table-striped">
								<thead>
									<tr>
										<th><input type="checkbox" name="check_all" id="check_all" value="" /></th>
										<th>S.No.</th>
										<th>Name</th>
										<th>Email</th>
										<th>mobile</th>
										<th>Comment</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$i = 1;
									$whereA = array($by . ' !=' => '');
									$agent = $this->mm->getAllDupData($whereA, $by, 'tbl_users');
									foreach ($agent as $row) {
										if ($by == 'email') {
											$wr = array('email' => $row->email);
										} else {
											$wr = array('mobile' => $row->mobile);
										}
										$countLead = $this->mm->getCount($wr, 'tbl_users');
										if ($countLead > 1) {
									?>
											<tr id="row<?php echo $row->id ?>">
												<td><input type="checkbox" name="selected_id[]" class="checkbox" value="<?php echo $row->id; ?>" /></td>
												<td><?php echo $i;
														$i++; ?></td>
												<td><?php echo $row->name; ?></td>
												<td><?php echo $row->email; ?></td>
												<td><?php echo $row->mobile; ?></td>
												<td>
													<?php
													$cwhr = array(
														'userid' => 'admin',
														'std_id' => $row->id
													);
													$ucmnt = $this->mm->getAllData10($cwhr, 'tbl_comment');
													echo $ucmnt->comment;
													?>
												</td>
												<td>
													<a href="<?php echo base_url("Admin/Communication/") ?><?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-warning btn-sm" title="Go to Profile"><i class="align-middle" data-feather="user"></i></a>

													<a onclick="DeleteAjax('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
												</td>
											</tr>
									<?php }
									} ?>
								</tbody>
							</table>
						</div>
						<div class="card-body">
							<div style="display:none;float:left;" class="mb-3" id="submitBtn">
								<a onclick="ajaxBulkDelete()" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-faraz" value="delete" title="Click to delete" id="deleteBulkBtn"><i class="align-middle" data-feather="trash-2"></i> Delete</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</main>
	<script>
		function ajaxBulkUpdate(col, val) {
			if (val == 'trash') {
				var deleteConfirm = confirm("Are you sure?");
			} else {
				var deleteConfirm = true;
			}
			if (deleteConfirm == true) {
				var tbl = 'tbl_users';
				var users_arr = [];
				$(".checkbox:checked").each(function() {
					var userid = $(this).val();
					//$('#showImgPath').text(userid);
					users_arr.push(userid);
				});
				$.ajax({
					url: '<?= base_url() ?>/Admin/ajaxBulkUpdate',
					type: 'post',
					data: {
						ids: users_arr,
						val: val,
						col: col,
						tbl: tbl
					},
					success: function(response) {
						location.reload(true);
					}
				});
			}
		}

		function ajaxBulkDelete() {
			var deleteConfirm = confirm("Are you sure?");
			if (deleteConfirm == true) {
				$('#deleteBulkBtn').html('Deleting...');
				var tbl = 'tbl_users';
				var users_arr = [];
				$(".checkbox:checked").each(function() {
					var userid = $(this).val();
					//$('#showImgPath').text(userid);
					users_arr.push(userid);
				});
				$.ajax({
					url: '<?= base_url() ?>/Admin/ajaxBulkDelete',
					type: 'post',
					data: {
						ids: users_arr,
						tbl: tbl
					},
					success: function(response) {
						location.reload(true);
					}
				});
			}
		}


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

		function DeleteAjax(id) {
			//alert(id);
			var tbl = 'tbl_users';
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
						location.reload(true);
						//$('#row'+id).remove();
					}
				});
			}
			//}
		}
	</script>