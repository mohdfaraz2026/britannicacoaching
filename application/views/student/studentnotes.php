<?php
	$col1 = 'loginid';
	$val1 = $this->session->userdata('studentloginid');
	$tbl1 = 'tbl_enrolstudents';
	$student = $this->mm->getAllData3($col1,$val1,$tbl1);
	$bd = $this->mm->getDataById($student->branchid,'tbl_branch');
	$cd = $this->mm->getDataById($student->classid,'tbl_classes');
?>
<main class="content">
	<div class="container-fluid p-0">
		<?php
			if($this->session->flashdata('smsg')){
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
		<!-- <nav aria-label="breadcrumb">
		  <ol class="breadcrumb">
		    <li class="breadcrumb-item"><a href="<?php echo base_url('tutor-dashboard'); ?>">Dashboard</a></li>
		    <li class="breadcrumb-item"><a href="<?php echo base_url('tutor-classes'); ?>">Classes</a></li>
		    <li class="breadcrumb-item active" aria-current="page">Upload</li>
		  </ol>
		</nav> -->
		<div class="row">
			<div class="col-md-12 col-sm-12">
				<div class="row">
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
											<th>Title</th>
											<th>File type</th>
											<th>Date</th>
											<th>Action</th>
										</tr>
									</thead>
									<tbody>
										<?php
											$i=1;
											$where = array(
												'branch_id' => $student->branchid,
												'cls_id' => $student->classid
											);
											$upload = $this->mm->getAllData7($where,'tbl_tutorupload');
											foreach($upload as $row){
										?>
										<tr id ="row<?php echo $row->id; ?>">
											<td><?php echo $i; $i++; ?></td>
											<td><?php echo $row->title; ?></td>
											<td><?php echo $row->file_type; ?></td>
											<td><?php echo date('d M Y',strtotime($row->created_on)); ?></td>
											<td>
												<a href="<?php echo $row->filepath; ?>" target="_blank">view</a> | <a href="<?php echo $row->filepath; ?>" download>download</a>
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
	function deleteNotes(id,img){
		//alert(id);
		var tbl = 'tbl_tutorupload';
		//var deleteConfirm = confirm("Are you sure?");
		//if (deleteConfirm == true) {
	    if(id != ''){
	     	$.ajax({
		      url:"<?php echo base_url(); ?>Tutor/deleteNotes",
		      method:"POST",
		      data:{id:id,img:img,tbl:tbl},
		      success:function(data)
		      {
		      	$('#row'+id).fadeOut(500);
		      }
	     	});
	    }
	  //}
	}
  function validate(file) {
    var ext = file.split(".");
    ext = ext[ext.length-1].toLowerCase();      
    var arrayExtensions = ["jpg" , "jpeg" , "png" , "pdf" , "gif" , "doc" , "docx" , "mp4"];

    if (arrayExtensions.lastIndexOf(ext) == -1) {
        //alert("Wrong extension type.");
        $("#imageFileError2").html("<p style='color:#FF0000'>Wrong extension type. Only jpg , jpeg and png allowed.</p>");
        $(".files").val("");
    }else{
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

	function showLoad(){
		$('#filterBtn').html('Loading....');
	}  
	$(document).ready(function () {   
		$('#filterBtn').on('click', function () {   
			var myForm = $("#filterForm");   
			if (myForm) {   
				$(this).prop('disabled', true);   
				$(myForm).submit();   
			}   
		});   
	});   
</script>