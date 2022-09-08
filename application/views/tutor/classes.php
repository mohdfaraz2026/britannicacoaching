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
						<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Classes</h5>
					</div>
					<div class="card-body">
						<table style="font-size:small" id="datatables-basic" class="table table-striped">
							<thead>
								<tr>
									<th>S.No.</th>
									<th>Branch</th>
									<th>Class</th>
									<!-- <th>Status</th> -->
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$i = 1;
								foreach ($classes as $row) {
									$bd = $this->mm->getDataById($row->branch_id, 'tbl_branch');
									$cd = $this->mm->getDataById($row->cls_id, 'tbl_classes');
								?>
									<tr id="row<?php echo $row->id; ?>">
										<td><?php echo $i;
												$i++; ?></td>
										<td><?php echo $bd->name; ?></td>
										<td><?php echo $cd->name; ?><br>
											<?php echo date('h:i A', strtotime($cd->start_time)) . ' - ' . date('h:i A', strtotime($cd->end_time)); ?></td>
										<!-- <td>
										<a onclick="myfunction('<?php echo $row->id; ?>','<?php echo $row->ub; ?>')" href="javascript:void()" data-toggle="tooltip" title="Click to Change Status">
										<?php if ($row->ub == 1) { ?>
										<span class="badge badge-success" id="perOn<?php echo $row->id; ?>">On</span>
										<?php } elseif ($row->ub == 0) { ?>
										<span class="badge badge-danger" id="perOff<?php echo $row->id; ?>">Off</span>
										<?php } ?>
										</a>
										<a onclick="myfunction('<?php echo $row->id; ?>','1')" href="javascript:void()" data-toggle="tooltip" title="Click to Change Status"><span class="badge badge-success" id="tempOn<?php echo $row->id; ?>" style="display:none;">On</span></a>
										<a onclick="myfunction('<?php echo $row->id; ?>','0')" href="javascript:void()" data-toggle="tooltip" title="Click to Change Status"><span class="badge badge-danger" id="tempOff<?php echo $row->id; ?>" style="display:none;">Off</span></a>
									</td> -->
										<td>
											<a href="<?php echo base_url("tutor-students/" . $row->branch_id . '/' . $row->cls_id . '/' . $row->batch_id) ?>" data-toggle="tooltip" class="btn btn-outline-faraz btn-sm" title="view student"><i class="align-middle" data-feather="user-check"></i></a>
											<a href="<?php echo base_url("tutor-upload/" . $row->id) ?>" data-toggle="tooltip" class="btn btn-outline-faraz btn-sm" title="Upload"><i class="align-middle" data-feather="upload"></i></a>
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