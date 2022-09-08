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
      <div class="col-md-12">
        <div class="card">
          <div class="card-header" style="background-color:#fff">
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title">
              <?php echo $this->uri->segment(3) == 'update' ? 'Update Class Branch' : 'Add New Class Branch'; ?>
            </h5>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="card-body">
                <form action="<?php echo base_url($this->uri->segment(3) == 'update' ? 'Admin/updateClassBranch/' : 'Admin/addClassBranch/'); ?>" method="post" enctype="multipart/form-data">
                  <?php if ($this->uri->segment(3) == 'update') { ?>
                    <input type="hidden" name="id" id="rowid" value="<?php echo $this->uri->segment(4); ?>">
                  <?php } ?>
                  <div class="row">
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
                      <label class="form-label sr-onl" for="name">Class Branch</label>
                      <input list="class_branch_list" name="class_branch" placeholder="Enter word for" class="form-control" type="text" id="class_branch" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->class_branch : ''; ?>" required>
                      <datalist id="class_branch_list">
                        <?php
                        $allwordfor = $this->mm->getDataByOWG('class_branch', 'ASC', ['id !=' => 0], 'class_branch', 'tbl_classbranch');
                        printArray($allwordfor);
                        foreach ($allwordfor as $row) {
                        ?>
                          <option value="<?php echo $row->class_branch; ?>">
                          <?php } ?>
                      </datalist>
                    </div>
                  </div>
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
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Class Branch</h5>
          </div>
          <div class="card-body">
            <table style="font-size:small" id="datatables-basic" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Class</th>
                  <th>Class Branch</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                foreach ($classes as $row) {
                  $class = $this->mm->getDataById($row->class_id, 'tbl_classes');
                ?>
                  <tr id="row<?php echo $row->id; ?>">
                    <td><?php echo $i;
                        $i++; ?></td>
                    <td><?php echo $class->name; ?></td>
                    <td><?php echo $row->class_branch; ?></td>
                    <td>
                      <!-- <a onclick="DeleteAjax('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a> -->
                      <a href="<?php echo base_url("Admin/ClassBranch") ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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

  function DeleteAjax() {
    var tbl = 'tbl_classes';
    var deleteConfirm = confirm("Are you sure?");
    if (deleteConfirm == true) {
      if (id != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Common/DeleteAjax",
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