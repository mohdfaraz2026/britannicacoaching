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
		
		<div class="row">
			<div class="col-md-12">
				<div class="card">
					<div class="card-header" style="background-color:#fff">
						<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"><?php 
							echo $this->uri->segment(3)=='update'? 'Update' :'Add New';
						?> Counsellor</h5>
						
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="card-body">
	  						<form action="<?php echo base_url($this->uri->segment(3)=='update'?'Admin/updateTutors/':'Admin/addTutors/'); ?>" method="post" enctype="multipart/form-data">
	  							<?php 
										if($this->uri->segment(3)=='update'){
									?>
		 							<input type="hidden" name="id" id="rowid" value="<?php echo $this->uri->segment(4);?>">
									<?php } ?>
									<div class="row">
										<div class="form-group col-md-4 col-sm-12">
											<label class="form-label sr-only" for="name"></label>
											<input name="name" placeholder="Enter name" class="form-control" type="text" id="name" value="<?php echo $this->uri->segment(3)=='update'? $rec->name :'';?>" required>
										</div>
										<div class="form-group col-md-4 col-sm-12">
											<label class="form-label sr-only" for="email"></label>
											<input onchange="emailMobileValidation(this.value,'email')" name="email" placeholder="Enter email" class="form-control" type="email" id="email" value="<?php echo $this->uri->segment(3)=='update'? $rec->email :'';?>" required>
											<label style="color:red;display:none;" id="emailError">This is email is already registered.</label>
										</div>
										<div class="form-group col-md-4 col-sm-12">
											<label class="form-label sr-only" for="mobile"></label>
											<input onchange="emailMobileValidation(this.value,'mobile')" name="mobile" placeholder="Enter mobile" class="form-control" type="text" id="mobile" value="<?php echo $this->uri->segment(3)=='update'? $rec->mobile :'';?>" pattern="([0-9]){10,16}" required>
											<label style="color:red;display:none;" id="mobileError">This is mobile is already registered.</label>
										</div>
										<?php if($this->uri->segment(3)!='update'){ ?>
										<div class="form-group col-md-4 col-sm-12">
											<label class="form-label" for="branch">Select branch</label>
											<select name="branch[]" class="form-control select2" id="branch" multiple required>
												<?php
													$allbranch = $this->mm->getAllData('tbl_branch');
													foreach($allbranch as $branch){
												?>
												<option value="<?php echo $branch->id; ?>" <?php if($this->uri->segment(3)=='update'){if($rw->branchid==$branch->name){echo "Selected";}} ?>><?php echo $branch->name; ?></option>
												<?php } ?>
											</select>
										</div>
										<?php } ?>
										<?php if($this->uri->segment(3)!='update'){ ?>
										<div class="form-group col-md-4 col-sm-12 mb-2">
											<label class="custom-control custom-checkbox d-block mb-2">
					              <input type="checkbox" class="custom-control-input" name="sendemail" value="yes">
					              <span class="custom-control-label">Send Mail</span>
					            </label>
										</div>
										<?php } ?>

										<div class="form-group col-md-12 col-sm-12">
											<button type="submit" class="btn btn-primary mb-2">
												<?php echo $this->uri->segment(3)=='update'?'Update':'Save';?>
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
						<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Tutors</h5>

					</div>
					<div class="card-body">
						<table style="font-size:small" id="datatables-basic" class="table table-striped">
							<thead>
								<tr>
									<th>S.No.</th>
									<th>Login Details</th>
									<th>Name</th>
									<th>Email</th>
									<th>Mobile</th>
									<th>Brochure</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
									$i=1;
									foreach($tutors as $row){
								?>
								<tr id="row<?php echo $row->id; ?>">
									<td><?php echo $i; $i++; ?></td>
									<td>
										Loging Id : <b><?php echo $row->loginid; ?></b><br>
										Password : <b><?php echo $row->password; ?></b><br>
									</td>
									<td><?php echo $row->name; ?></td>
									<td><?php echo $row->email; ?></td>
									<td><?php echo $row->mobile; ?></td>
									<td>
										<a onclick="myfunction('<?php echo $row->id; ?>','<?php echo $row->ub; ?>')" href="javascript:void()" data-toggle="tooltip" title="Click to Change Status">
										<?php if($row->ub == 1){ ?>
										<span class="badge badge-success" id="perOn<?php echo $row->id; ?>">On</span>
										
										<?php }elseif($row->ub == 0){ ?>
										<span class="badge badge-danger" id="perOff<?php echo $row->id; ?>">Off</span>
										<?php } ?>
										
										</a>
										<a onclick="myfunction('<?php echo $row->id; ?>','1')" href="javascript:void()" data-toggle="tooltip" title="Click to Change Status"><span class="badge badge-success" id="tempOn<?php echo $row->id; ?>" style="display:none;">On</span></a>
										<a onclick="myfunction('<?php echo $row->id; ?>','0')" href="javascript:void()" data-toggle="tooltip" title="Click to Change Status"><span class="badge badge-danger" id="tempOff<?php echo $row->id; ?>" style="display:none;">Off</span></a>
									</td>
									<td>
										<a href="#" data-toggle="tooltip" class="btn btn-outline-warning btn-sm" title="Go to Profile"><i class="align-middle" data-feather="user"></i></a>
										<a onclick="DeleteAjax('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
										<a href="<?php echo base_url("Admin/tutors") ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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
	function emailMobileValidation(val,type){
		//alert(val+' , '+type);
		tbl = 'tbl_tutors';
		uri = '<?php echo $this->uri->segment(3); ?>';
		col = type;
    if(val != ''){
    	if(uri=='update'){
    		var id = $('#rowid').val();
    		$.ajax({
		      url:"<?php echo base_url(); ?>Admin/emailMobileValidation",
		      method:"POST",
		      data:{val:val,tbl:tbl,col:col,id:id},
		      success:function(data)
		      {
		      	//alert(data);
		      	if(data>0){
		      		$('#'+type).val('');
		      		$('#'+type+'Error').show();
		      	}else{
		      		$('#'+type+'Error').hide();
		      	}
		      	//location.reload(true);
		      }
		   	});
    	}else{
		   	$.ajax({
		      url:"<?php echo base_url(); ?>Admin/emailMobileValidation",
		      method:"POST",
		      data:{val:val,tbl:tbl,col:col},
		      success:function(data)
		      {
		      	//alert(data);
		      	if(data>0){
		      		$('#'+type).val('');
		      		$('#'+type+'Error').show();
		      	}else{
		      		$('#'+type+'Error').hide();
		      	}
		      	//location.reload(true);
		      }
		   	});
    	}
    }
	}
	function myfunction(id,val){
		if(val==0){
			val = 1;
		}else if(val==1){
			val = 0;
		}
		//alert(id+' , '+val);
		tbl = 'tbl_tutors';
		col = 'ub';
    if(id != ''){
     $.ajax({
      url:"<?php echo base_url(); ?>Admin/ajaxUpdate",
      method:"POST",
      data:{id:id,val:val,tbl:tbl,col:col},
      success:function(data)
      {
      	if(val==0){
      		$('#perOff'+id).fadeOut(500);
      		$('#perOn'+id).fadeOut(500);
      		$('#tempOff'+id).fadeIn(500);
      		$('#tempOn'+id).fadeOut(500);
      	}else if(val==1){
      		$('#perOff'+id).fadeOut(500);
      		$('#perOn'+id).fadeOut(500);
      		$('#tempOff'+id).fadeOut(500);
      		$('#tempOn'+id).fadeIn(500);
      	}
      	//location.reload(true);
      }
     });
    }
	}
	function DeleteAjax(id){
		//alert(id);
		var tbl = 'tbl_tutors';
		//var deleteConfirm = confirm("Are you sure?");
		//if (deleteConfirm == true) {
	    if(id != ''){
	     $.ajax({
	      url:"<?php echo base_url(); ?>Admin/DeleteAjax",
	      method:"POST",
	      data:{id:id,tbl:tbl},
	      success:function(data)
	      {
	      	$('#row'+id).fadeOut(500);
	      }
	     });
	    }
	  //}
	}
</script>