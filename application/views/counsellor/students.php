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
						<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Students List</h5>

					</div>
					<div class="card-body">
						<table style="font-size:small" id="datatables-basic" class="table table-striped">
							<thead>
								<tr>
									<th>S.No.</th>
									<th>Student</th>
									<th>Class</th>
									<th>Fees</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$i = 1;
								foreach ($students as $row) {
									$bd = $this->mm->getDataById($row->branchid, 'tbl_branch');
									$cd = $this->mm->getDataById($row->classid, 'tbl_classes');
									$cb = $this->mm->getDataById($row->classbranchid, 'tbl_classbranch');
									$btc = $this->mm->getDataById($row->batchid, 'tbl_batches');
								?>
									<tr id="row<?php echo $row->id; ?>">
										<td><?php echo $i;
												$i++; ?></td>
										<td>
											Name : <?php echo $row->name; ?></b><br>
											Loging Id : <b><?php echo $row->loginid; ?></b><br>
											Password : <b><?php echo $row->password; ?></b><br>
											Email : <b><?php echo $row->email; ?></b><br>
											Mobile : <b><?php echo $row->mobile; ?></b><br>
										</td>
										<td>
											Branch : <b><?php echo $bd->name; ?></b><br>
											Class Name : <b><?php echo $cd->name; ?></b><br>
											Class Time : <b><?php echo $btc->name; ?> - (<?php echo date('h:i A', strtotime($btc->start_time)); ?> - <?php echo date('h:i A', strtotime($btc->end_time)); ?>)</b>
										</td>
										<td>
											Total Fees : <b><?php echo number_format($row->total_fees); ?></b><br>
											Deposit Fees : <b><?php echo number_format($row->total_deposit_fees); ?></b><br>
											Balance Fees : <b><?php echo number_format($row->balance_fees); ?></b><br>
											Next Deposit Date : <b><?php echo date('d M , Y', strtotime($row->next_fee_date)); ?></b><br>
										</td>
										<td>
											<a target="_blank" href="<?php echo base_url("Admin/User/" . $row->id) ?>" data-toggle="tooltip" class="btn btn-outline-warning btn-sm" title="Go to Profile">
												<i class="align-middle" data-feather="user"></i>
											</a>
											<a onclick="DeleteAjax('<?php echo $row->id ?>','<?php echo $row->leadid ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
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
	function DeleteAjax(id, leadid) {
		//alert(id);
		var tbl = 'tbl_enrolstudents';
		//var deleteConfirm = confirm("Are you sure?");
		//if (deleteConfirm == true) {
		if (id != '') {
			$.ajax({
				url: "<?php echo base_url(); ?>Admin/deleteEnrollStudent",
				method: "POST",
				data: {
					id: id,
					leadid: leadid,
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