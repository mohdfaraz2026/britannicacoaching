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
						<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"><?php
																																															echo $this->uri->segment(3) == 'update' ? 'Update' : 'New';
																																															?> Branch</h5>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="card-body">
								<form action="<?php if ($this->uri->segment(3) == 'update') {
																echo base_url('Admin/updateBranch/');
															} else {
																echo base_url('Admin/addBranch/');
															} ?>" method="post" enctype="multipart/form-data">
									<?php if ($this->uri->segment(3) == 'update') { ?>
										<input type="hidden" name="id" value="<?php echo $this->uri->segment(4); ?>">
									<?php } ?>
									<div class="row">

										<div class="form-group col-md-3 col-sm-12">
											<label class="form-label sr-only" for="name"></label>
											<input name="name" placeholder="Enter name" class="form-control" type="text" id="name" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->name : ''; ?>" required>
										</div>
										<div class="form-group col-md-3 col-sm-12">
											<label class="form-label sr-only" for="address"></label>
											<input name="address" placeholder="Enter address" class="form-control" type="text" id="address" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->address : ''; ?>" required>
										</div>
										<div class="form-group col-md-3 col-sm-12">
											<label class="form-label sr-only" for="email"></label>
											<input name="email" placeholder="Enter email" class="form-control" type="text" id="email" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->email : ''; ?>">
										</div>
										<div class="form-group col-md-3 col-sm-12">
											<label class="form-label sr-only" for="mobile"></label>
											<input name="mobile" placeholder="Enter mobile" class="form-control" type="text" id="mobile" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->mobile : ''; ?>" pattern="([0-9]){10,16}">
										</div>

										<div class="form-group col-md-4">

											<button type="submit" class="btn btn-primary mb-2">
												<?php
												echo $this->uri->segment(3) == 'update' ? 'Update' : 'Save';
												?>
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
						<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Branch List</h5>

					</div>
					<div class="card-body">
						<table style="font-size:small" id="datatables-basic" class="table table-striped">
							<thead>
								<tr>
									<th>S.No.</th>
									<th>Name</th>
									<th>Address</th>
									<th>Email</th>
									<th>Mobile</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$i = 1;
								foreach ($branch as $row) {
									// $tbl2d = 'tbl_users';
									// $where = array('lead_type' => $row->slug );
									// $numoflead = $this->mm->getCount($where,$tbl2d);
								?>
									<tr id="row<?php echo $row->id; ?>">
										<td><?php echo $i;
												$i++; ?></td>
										<td><?php echo $row->name; ?></td>
										<td><?php echo $row->address; ?></td>
										<td><?php echo $row->email; ?></td>
										<td><?php echo $row->mobile; ?></td>
										<td>
											<!-- <a href="<?php echo base_url("Admin/StudentLeads/" . $row->slug) ?>" data-toggle="tooltip" class="btn btn-github btn-sm" title="Go to table"><i class="align-middle" data-feather="list"></i></a> -->
											<a onclick="DeleteAjax('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
											<a href="<?php echo base_url("Admin/branch") ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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
	function DeleteAjax(id) {
		//alert(id);
		var tbl = 'tbl_branch';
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
					$('#row' + id).remove();
				}
			});
		}
		//}
	}
</script>
<script>
	// $(function(){
	//     $("#comment").submit(function(){
	//         dataString = $("#comment").serialize();

	//         $.ajax({
	//             type: "POST",
	//             url: "home/contact",
	//             data: dataString,
	//             success: function(data){
	//                 // alert('Successful!');
	//                 $("#result").html('Successfully updated record!'); 
	//                 $("#result").addClass("alert alert-success");
	//             }

	//         });

	//         return false;  //stop the actual form post !important!

	//     });
	// });
</script>