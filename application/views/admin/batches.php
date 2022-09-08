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

    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header" style="background-color:#fff">
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title">
              <?php
              echo $this->uri->segment(3) == 'update' ? 'Update' : 'Add New';
              ?> Batch</h5>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="card-body">
                <form action="<?php echo base_url($this->uri->segment(3) == 'update' ? 'Admin/updateBatches/' : 'Admin/addBatches/'); ?>" method="post" enctype="multipart/form-data">
                  <?php
                  if ($this->uri->segment(3) == 'update') {
                  ?>
                    <input type="hidden" name="id" id="rowid" value="<?php echo $this->uri->segment(4); ?>">
                  <?php } ?>
                  <div class="row">
                    <div class="form-group col-md-3 col-sm-12">
                      <label class="form-label" for="branch">Branch</label>
                      <select name="branch_id" class="form-control select2 mb-2 mr-sm-2" id="branch_id" required>
                        <option value="">Select</option>
                        <?php
                        $branch = $this->mm->getAllData('tbl_branch');
                        foreach ($branch as $br) {
                        ?>
                          <option value="<?php echo $br->id; ?>" <?php echo $rec->branch_id == $br->id ? 'Selected' : ''; ?>><?php echo $br->name; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-3 col-sm-12">
                      <label class="form-label" for="branch">Class</label>
                      <select name="class_id" class="form-control select2 mb-2 mr-sm-2" id="class_id" required>
                        <option value="">Select</option>
                        <?php
                        $branch = $this->mm->getAllData('tbl_classes');
                        foreach ($branch as $br) {
                        ?>
                          <option value="<?php echo $br->id; ?>" <?php echo $rec->class_id == $br->id ? 'Selected' : ''; ?>><?php echo $br->name; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-3 col-sm-12">
                      <label class="form-label" for="name">Batch Name/Title</label>
                      <input name="name" placeholder="Enter Batch Name/Title" class="form-control" type="text" id="name" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->name : ''; ?>" required>
                    </div>
                    <div class="form-group col-md-3 col-sm-12 ">
                      <label class="form-label" for="start_time">Start Time</label>
                      <input name="start_time" placeholder="Enter Time Slot" class="form-control" type="time" id="start_time" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->start_time : ''; ?>" required>
                    </div>
                    <div class="form-group col-md-3 col-sm-12 ">
                      <label class="form-label" for="end_time">End Time</label>
                      <input name="end_time" placeholder="Enter Time Slot" class="form-control" type="time" id="end_time" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->end_time : ''; ?>" required>
                    </div>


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
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Batches</h5>
          </div>
          <div class="card-body">
            <table style="font-size:small" id="datatables-basic" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Name</th>
                  <th>Time</th>
                  <th>Branch/Class</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                foreach ($batches as $row) {
                  $branch = $this->mm->getDataById($row->branch_id, 'tbl_branch');
                  $class = $this->mm->getDataById($row->class_id, 'tbl_classes');
                ?>
                  <tr id="row<?php echo $row->id; ?>">
                    <td><?php echo $i;
                        $i++; ?></td>
                    <td><?php echo $row->name; ?></td>
                    <td><?php echo date('h:i:s A', strtotime($row->start_time)) . ' to ' . date('h:i:s A', strtotime($row->end_time)); ?></td>
                    <td>
                      <b>Branch : </b><?php echo $branch->name; ?><br>
                      <b>Class : </b><?php echo $class->name; ?>
                    </td>
                    <td>
                      <a onclick="DeleteAjax('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
                      <a href="<?php echo base_url("Admin/Batches") ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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
    placeholder: "Select Value"
  });

  function DeleteAjax(id) {
    //alert(id);
    var tbl = 'tbl_batches';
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