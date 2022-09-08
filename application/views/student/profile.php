<?php
$col1 = 'loginid';
$val1 = $this->session->userdata('studentloginid');
$tbl1 = 'tbl_users';
$student = $this->mm->getAllData3($col1, $val1, $tbl1);
$bd = $this->mm->getDataById($student->branchid, 'tbl_branch');
$cd = $this->mm->getDataById($student->classid, 'tbl_classes');
$clb = $this->mm->getDataById($student->classbranchid, 'tbl_classbranch');
$btcd = $this->mm->getDataById($student->batchid, 'tbl_batches');
if (isset($_SESSION['my_profile_tab'])) {
	$my_profile_tab = $_SESSION['my_profile_tab'];
} else {
	$my_profile_tab = 'info';
}
?>
<style>
	div.card {
		background-color: #fff;
		border: 1px solid orange;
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
		<div class="row">
			<div class="col-lg-12 col-xl-12 col-sm-12 order-3 order-lg-1">
				<div class="card">
					<div class="card-header">
						<div>
							<a data-toggle="tooltip" onclick="updStudentTab('info')" href="javascript:void()" class="btn <?php echo $my_profile_tab == 'info' ? 'btn-success' : 'btn-outline-faraz'; ?> btn-sm" title="View Details" id="info"><i class="align-middle" data-feather="user"></i> Info</a>
							<a data-toggle="tooltip" onclick="updStudentTab('password')" href="javascript:void()" class="btn <?php echo $my_profile_tab == 'password' ? 'btn-success' : 'btn-outline-faraz'; ?> btn-sm" title="View Classes" id="cls"><i class="align-middle" data-feather="file"></i> Password</a>
						</div>
					</div>
				</div>
				<div class="card" style="display:<?php echo $my_profile_tab == 'info' ? 'block' : 'none'; ?>">
					<div class="card-header">
						<h3 class="card-title mb-1">Personal detail
							<!-- <div style="float:right">
								<button onclick="showForm();" data-toggle="tooltip" class="btn btn-outline-success btn-sm updbtn" title="Upload Document"><i class="align-middle" data-feather="upload"></i> Add Class</button>
								<button style="display:none;" onclick="showForm4();" data-toggle="tooltip" class="btn btn-outline-warning btn-sm updphotobtn" title="Update Photo"><i class="align-middle" data-feather="x"></i></button>
							</div> -->
						</h3>
					</div>
					<div class="card-body h-100">
						<table class="table table-striped" id="dtlF">
							<tbody>
								<tr>
									<th><b>Login Id</b></th>
									<td><?php echo ucwords($student->loginid); ?></td>

									<td><b>Password</b></td>
									<td><?php echo $student->password; ?></td>
								</tr>
								<tr>
									<td><b>Name</b></td>
									<td><?php echo ucwords($student->name); ?></td>

									<td><b>Email</b></td>
									<td><?php echo $student->email; ?></td>
								</tr>
								<tr>
									<td><b>Phone</b></td>
									<td><?php echo ucwords($student->mobile); ?></td>
								</tr>

							</tbody>
						</table>
						<table class="table" id="edtF" style="display:none;">
							<tbody>
								<tr>
									<td>Name</td>
									<td><input type="text" id="e_name" value="<?php echo ucwords($student->name); ?>"></td>
									<td>Email</td>
									<td>
										<input type="text" id="e_email" value="<?php echo ucwords($student->email); ?>">
									</td>
								</tr>
								<tr>
									<td>Phone</td>
									<td>
										<input type="text" id="e_mobile" value="<?php echo ucwords($student->mobile); ?>">
									</td>
								</tr>
								<tr>
									<td colspan="2" align="right"><a href="javascript:void()" onclick="updateDtl()" data-toggle="tooltip" class="btn btn-outline-success btn-sm" title="Submit"><i class="align-middle" data-feather="check"></i> Update</a></td>
								</tr>

							</tbody>
						</table>
					</div>
					<div class="card-header">
						<h4 class="card-title mb-1">Other</h4>
					</div>
					<div class="card-body h-100">
						<table class="table table-striped" id="dtlF">
							<tbody>
								<tr>
									<td><b>Branch</b></td>
									<td><?php echo $bd->name; ?></td>
									<td><b>Class</b></td>
									<td><?php echo $cd->name; ?></td>
								</tr>
								<tr>
									<td><b>Class Branch</b></td>
									<td><?php echo $clb->class_branch; ?></td>
									<td><b>Batch</b></td>
									<td><?php echo $btcd->name; ?> (<?php echo date('h:i A', strtotime($btcd->start_time)); ?> - <?php echo date('h:i A', strtotime($btcd->end_time)); ?>)</td>
								</tr>
							</tbody>
						</table>
						<table class="table" id="edtF" style="display:none;">
							<tbody>
								<tr>
									<td>Name</td>
									<td><input type="text" id="e_name" value="<?php echo ucwords($student->name); ?>"></td>
									<td>Email</td>
									<td>
										<input type="text" id="e_email" value="<?php echo ucwords($student->email); ?>">
									</td>
								</tr>
								<tr>
									<td>Phone</td>
									<td>
										<input type="text" id="e_mobile" value="<?php echo ucwords($student->mobile); ?>">
									</td>
								</tr>
								<tr>
									<td colspan="2" align="right"><a href="javascript:void()" onclick="updateDtl()" data-toggle="tooltip" class="btn btn-outline-success btn-sm" title="Submit"><i class="align-middle" data-feather="check"></i> Update</a></td>
								</tr>

							</tbody>
						</table>
					</div>
				</div>
				<div style="display:<?php echo $my_profile_tab == 'password' ? 'block' : 'none'; ?>">
					<div class="card">
						<div class="card-header" style="background-color:#fff">
							<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title">Change Password</h5>
						</div>
						<div class="card-body">
							<input type="hidden" name="id" value="<?php echo $this->uri->segment(4); ?>">
							<div class="row">
								<div class="form-group col-md-4 col-sm-12"></div>
								<div class="form-group col-md-4 col-sm-12 op">
									<label class="form-label" for="oldpass">Old Password</label>
									<input onchange="checkOldPass(this.value)" placeholder="Enter password" class="form-control" type="password" id="oldpass">
									<label class="form-label" style="color:red;display:none;" id="oldpasserror">Entered Wrong Password</label>
								</div>
								<div class="form-group col-md-4 col-sm-12"></div>
								<div class="form-group col-md-4 col-sm-12"></div>
								<div class="form-group col-md-4 col-sm-12">
									<label class="form-label" for="newpass">New Password</label>
									<input onchange="checkLength(this.value)" placeholder="Enter password" class="form-control" type="password" id="newpass" disabled>
									<label class="form-label" style="color:red;display:none;" id="newpasserror">min 8 character</label>
								</div>
								<div class="form-group col-md-4 col-sm-12"></div>
								<div class="form-group col-md-4 col-sm-12"></div>
								<div class="form-group col-md-4 col-sm-12">
									<label class="form-label" for="newpass2">Confirm Password</label>
									<input onchange="matchPass(this.value)" onkeypress="matchPass(this.value)" onkeyup="matchPass(this.value)" onkeydown="matchPass(this.value)" placeholder="Enter password" class="form-control" type="password" id="newpass2" disabled>
									<label class="form-label" style="color:red;display:none;" id="newpass2error">Password not matched</label>
								</div>
								<div class="form-group col-md-4 col-sm-12"></div>
								<div class="form-group col-md-4 col-sm-12"></div>
								<div class="form-group col-md-4 col-sm-12">
									<button style="display:none;" onclick="changePassword()" type="button" class="btn btn-primary mb-2" id="passsave">
										Save
									</button>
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
	function checkOldPass(inputoldpass) {
		//alert(inputoldpass);
		var oldpass = '<?php echo $student->password; ?>';
		//alert(oldpass);
		if (inputoldpass != oldpass) {
			$('#oldpass').val('');
			$('#oldpasserror').show();
			$('#newpass,#newpass2').prop('disabled', true);
		} else {
			$('#oldpasserror').hide();
			$('#newpass,#newpass2').prop('disabled', false);
		}
	}

	function checkLength(newpass) {
		var h = newpass.length;
		if (h < 8) {
			$('#newpasserror').show();
			$('#newpass2').prop('disabled', true);
		} else {
			$('#newpasserror').hide();
			$('#newpass2').prop('disabled', false);
		}
	}

	function matchPass(newpass2) {
		//alert(inputoldpass);
		var newpass = $('#newpass').val();
		//alert(oldpass);
		if (newpass == newpass2) {
			$('#passsave').show();
			$('#newpass2error').hide();
		} else {
			$('#passsave').hide();
			$('#newpass2error').show();
		}
	}

	function changePassword() {
		//alert(id);
		var tbl = 'tbl_users';
		var id = '<?php echo $student->id; ?>';
		var password = $('#newpass2').val();
		if (id != '') {
			$.ajax({
				url: "<?php echo base_url(); ?>Student/changePassword",
				method: "POST",
				data: {
					id: id,
					tbl: tbl,
					password: password
				},
				success: function(data) {
					location.reload(true);
				}
			});
		}
	}

	function DeleteAjax(id) {
		//alert(id);
		var tbl = 'tbl_asignclass';
		//var deleteConfirm = confirm("Are you sure?");
		//if (deleteConfirm == true) {
		if (id != '') {
			$.ajax({
				url: "<?php echo base_url(); ?>Student/DeleteAjax",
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

	function updStudentTab(val) {
		if (val != '') {
			$.ajax({
				url: "<?php echo base_url(); ?>Student/updStudentTab",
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