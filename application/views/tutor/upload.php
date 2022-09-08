<style>
	div.ex3 {
		/*width: 110px;*/
		height: 555px;
		overflow: auto;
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
				<li class="breadcrumb-item"><a href="<?php echo base_url('tutor-dashboard'); ?>">Dashboard</a></li>
				<li class="breadcrumb-item"><a href="<?php echo base_url('tutor-classes'); ?>">Classes</a></li>
				<li class="breadcrumb-item active" aria-current="page">Upload</li>
			</ol>
		</nav>
		<div class="row">
			<div class="col-md-3 col-sm-12">
				<div class="card ex3">
					<?php
					$tbl = 'tbl_asignclass';
					$tut_id = $this->session->userdata('tutorloginid');
					$where = array('tut_id' => $tut_id);
					$classes = $this->mm->getAllData7($where, $tbl);
					foreach ($classes as $row) {
						$bd = $this->mm->getDataById($row->branch_id, 'tbl_branch');
						$cd = $this->mm->getDataById($row->cls_id, 'tbl_classes');
					?>
						<div class="list-group" style="font-weight:bold;color:#fff!important">
							<a href="<?php echo base_url('tutor-upload/' . $row->id) ?>" class="list-group-item" style="background-color:<?php echo $this->uri->segment(2) == $row->id ? '#ffff66' : ''; ?>;">
								<div class="row no-gutters align-items-center">
									<div class="col-12">
										<div class="text-dark"><?php echo ucwords($bd->name); ?></div>
										<div class="text-dark"><?php echo ucwords($cd->name); ?></div>
									</div>
								</div>
							</a>
						</div>
					<?php } ?>
				</div>
			</div>
			<div class="col-md-9 col-sm-12" style="display:<?php echo $this->uri->segment(2) != '' ? 'block' : 'none'; ?>">
				<div class="row">
					<div class="col-md-12">
						<div class="card">
							<div class="card-header" style="background-color:#fff">
								<h5 style="display:inline-block;font-size:20px;color:#990100" class="card-title">
									<?php
									$bnc = $this->mm->getDataById($this->uri->segment(2), 'tbl_asignclass');
									$bd = $this->mm->getDataById($bnc->branch_id, 'tbl_branch');
									$cd = $this->mm->getDataById($bnc->cls_id, 'tbl_classes');
									echo $bd->name . ' (' . $cd->name . ') ';
									?>
								</h5>
							</div>
						</div>
					</div>
					<div class="col-md-12 col-sm-12">
						<div class="card">
							<div class="card-header" style="background-color:#fff">
								<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title">
									<?php
									echo $this->uri->segment(3) == 'update' ? 'Update' : 'Upload';
									?> Notes</h5>
								<div style="float:right;" class="mb-3">
									<button style="display:none;" id="show" data-toggle="tooltip" class="btn btn-outline-danger btn-sm plus" title="Maximize"><i class="align-middle" data-feather="maximize"></i></button>
									<button id="hide" data-toggle="tooltip" class="btn btn-outline-danger btn-sm minus" title="Minimize"><i class="align-middle" data-feather="minimize"></i></button>
								</div>
							</div>
							<div class="card-body mydiv">
								<form action="<?php echo base_url(); ?><?php echo $this->uri->segment(3) == 'update' ? 'Tutor/updateNotes' : 'Tutor/addNotes'; ?>/<?php echo $this->uri->segment(2); ?>" id="filterForm" method="post" enctype="multipart/form-data">
									<?php if ($this->uri->segment(3) == 'update') { ?>
										<input type="hidden" name="id" value="<?php echo $this->uri->segment(4); ?>">
									<?php } ?>
									<input type="hidden" name="branch_id" value="<?php echo $bnc->branch_id; ?>">
									<input type="hidden" name="cls_id" value="<?php echo $bnc->cls_id; ?>">
									<div class="row">
										<div class="form-group col-md-4 col-sm-12">
											<label class="form-label sr-only" for="title">Title</label>
											<input type="text" class="form-control mb-2 mr-sm-2" id="title" name="title" placeholder="Enter title" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->title : ''; ?>" required>
										</div>
										<div class="form-group col-md-4 col-sm-12">
											<label class="form-label sr-only" for="files">Upload Image</label>
											<input type="file" class="form-control mb-2 mr-sm-2 files" id="files" name="<?php echo $this->uri->segment(3) == 'update' ? 'upload_Files' : 'upload_Files[]'; ?>" multiple <?php echo $this->uri->segment(3) == 'update' ? '' : 'required'; ?>>
											<span id="imageFileError" style="color:#000;font-weight:700"></span><span id="imageFileError2" style="color:#000;font-weight:700"></span>
										</div>
										<div class="form-group col-md-4">
											<button type="submit" id="filterBtn" onclick="showLoad()" class="btn btn-primary mb-2">
												<?php
												echo $this->uri->segment(3) == 'update' ? 'Update' : 'Upload';
												?>
											</button>
										</div>
									</div>
								</form>
							</div>
						</div>
					</div>
					<div class="col-md-12 col-sm-12">
						<div class="card">
							<div class="card-header">
								<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Notes</h5>
							</div>
							<div class="card-body">
								<table id="datatables-basic" class="table table-striped" style="width:100%">
									<thead>
										<tr>
											<th>S.No.</th>
											<!-- 	<th>university</th> -->
											<th>Title</th>
											<th>File type</th>
											<th>File</th>
											<th>Action</th>
										</tr>
									</thead>
									<tbody>
										<?php
										$i = 1;
										$tut_id = $this->session->userdata('tutorloginid');
										$where = array(
											'tut_id' => $tut_id,
											'branch_id' => $bnc->branch_id,
											'cls_id' => $bnc->cls_id
										);
										$upload = $this->mm->getAllData7($where, 'tbl_tutorupload');
										// $tbl = 'tbl_tutorupload';
										// if($this->uri->segment(2)!='' || $this->uri->segment(2)!='update'){
										// 	$where = array('uid' => $this->uri->segment(3) );
										// 	$Brochure=$this->mm->getAllData7($where,$tbl);
										// }
										// if($this->uri->segment(3)=='all' || $this->uri->segment(3)=='update' || $this->uri->segment(3)==''){
										// 	$Brochure=$this->mm->getAllData($tbl);
										// }
										foreach ($upload as $row) {
										?>
											<tr id="row<?php echo $row->id; ?>">
												<td><?php echo $i;
														$i++; ?></td>
												<td><?php echo $row->title; ?></td>
												<td><?php echo $row->file_type; ?></td>
												<td>
													<a href="<?php echo $row->filepath; ?>" target="_blank">view</a> | <a href="<?php echo $row->filepath; ?>" download>download</a>
												</td>
												<td>
													<a onclick="deleteNotes('<?php echo $row->id ?>','<?php echo $row->filename ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
													<a href="<?php echo base_url("tutor-upload/" . $this->uri->segment(2)) ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-faraz btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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
		</div>

	</div>
</main>
<script>
	function deleteNotes(id, img) {
		//alert(id);
		var tbl = 'tbl_tutorupload';
		//var deleteConfirm = confirm("Are you sure?");
		//if (deleteConfirm == true) {
		if (id != '') {
			$.ajax({
				url: "<?php echo base_url(); ?>Tutor/deleteNotes",
				method: "POST",
				data: {
					id: id,
					img: img,
					tbl: tbl
				},
				success: function(data) {
					$('#row' + id).fadeOut(500);
				}
			});
		}
		//}
	}

	function validate(file) {
		var ext = file.split(".");
		ext = ext[ext.length - 1].toLowerCase();
		var arrayExtensions = ["jpg", "jpeg", "png", "pdf", "gif", "doc", "docx", "mp4", "mp3"];

		if (arrayExtensions.lastIndexOf(ext) == -1) {
			//alert("Wrong extension type.");
			$("#imageFileError2").html("<p style='color:#FF0000'>Wrong extension type. Only jpg , jpeg and png allowed.</p>");
			$(".files").val("");
		} else {
			$("#imageFileError2").html("");
		}
	}
	// $(document).ready(function(){
	//   $("#files").change(function(){
	//     $("#imageFileError").html("");
	//     $(".files").css("border-color","#F0F0F0");
	//     var file_size = $('#files')[0].files[0].size;
	//     if(file_size>2097152) {
	//       $("#imageFileError").html("<p style='color:#FF0000'>File should be maximum of 2MB.</p>");
	//       $(".files").css("border-color","#FF0000");
	//       $(".files").val("");
	//       return false;
	//     }
	//     return true;
	//   });
	// });

	function showLoad() {
		$('#filterBtn').html('Loading....');
	}
	$(document).ready(function() {
		$('#filterBtn').on('click', function() {
			var myForm = $("#filterForm");
			if (myForm) {
				$(this).prop('disabled', true);
				$(myForm).submit();
			}
		});
	});
</script>