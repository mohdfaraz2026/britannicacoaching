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
              ?> Book</h5>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="card-body">
                <form action="<?php echo base_url($this->uri->segment(3) == 'update' ? 'Admin/updateBooks/' : 'Admin/addBooks/'); ?>" method="post" enctype="multipart/form-data">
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
                      <label class="form-label">Class Branch</label>
                      <select class="form-control mb-2 mr-sm-2 select2" data-toggle="select2" name="classbranchid" id="classbranchid" required="">
                        <option value="">Select...</option>
                        <?php
                        $cb2 = $this->mm->getAllData('tbl_classbranch');
                        foreach ($cb2 as $br) {
                        ?>
                          <option value="<?php echo $br->id; ?>" <?php echo $rec->classbranchid == $br->id ? 'Selected' : ''; ?>><?php echo $br->class_branch; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-3 col-sm-12">
                      <label class="form-label" for="name">Book Name</label>
                      <input name="name" placeholder="Enter Name" class="form-control" type="text" id="name" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->name : ''; ?>" required>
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
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Book List</h5>
          </div>
          <div class="card-body">
            <table style="font-size:small" id="datatables-basic" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Class</th>
                  <th>Class Branch</th>
                  <th>Name</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                $whr = ['id !=' => 0];
                $st = $this->mm->getAllData7($whr, 'tbl_booksdetails');
                foreach ($st as $row) {
                  $class = $this->mm->getDataById($row->class_id, 'tbl_classes');
                  $cb = $this->mm->getDataById($row->classbranchid, 'tbl_classbranch');
                ?>
                  <tr id="row<?php echo $row->id; ?>">
                    <td><?php echo $i;
                        $i++; ?></td>
                    <td><?php echo $class->name; ?></td>
                    <td><?php echo $cb->class_branch; ?></td>
                    <td><?php echo $row->name; ?></td>
                    <td>
                      <a href="<?php echo base_url("Admin/Book/" . $row->id); ?>" data-toggle="tooltip" class="btn btn-outline-faraz btn-sm" title="Go To book"><i class="align-middle" data-feather="user"></i></a>
                      <a onclick="DeleteAjax('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
                      <a href="<?php echo base_url("Admin/Books") ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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
  $(document).ready(function() {
    $('#class_id').change(function() {
      var class_id = $('#class_id').val();
      $.ajax({
        url: "<?php echo base_url(); ?>Common/getClassBranch",
        method: "POST",
        data: {
          classid: class_id
        },
        success: function(data) {
          $('#classbranchid').html(data);
        }
      });
    });
  });
  <?php if ($this->uri->segment(3) == 'update') { ?>
    ChangeClassBranch();
  <?php } ?>

  function ChangeClassBranch() {
    var class_id = $('#class_id').val();
    $.ajax({
      url: "<?php echo base_url(); ?>Common/getClassBranch",
      method: "POST",
      data: {
        classid: class_id
      },
      success: function(data) {
        $('#classbranchid').html(data);
      }
    });
  }

  function DeleteAjax(id) {
    //alert(id);
    var tbl = 'tbl_booksdetails';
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

  function validateBanner(file) {
    var ext = file.split(".");
    ext = ext[ext.length - 1].toLowerCase();
    var arrayExtensions = ["jpg", "jpeg", "png", "pdf"];

    if (arrayExtensions.lastIndexOf(ext) == -1) {
      //alert("Wrong extension type.");
      $("#bannerExtError").html("<p style='color:#FF0000'>Wrong extension type. Only jpg , jpeg, pdf and png allowed.</p>");
      $(".files").val("");
    } else {
      $("#bannerExtError").html("");
    }
  }
  // $(document).ready(function() {
  //   $("#files2").change(function() {
  //     $("#bannerSizeError").html("");
  //     $(".files2").css("border-color", "#F0F0F0");
  //     var file_size = $('#files2')[0].files[0].size;
  //     if (file_size > 512000) {
  //       $("#bannerSizeError").html("<p style='color:#FF0000'>File should not be more than of 500kb.</p>");
  //       $(".files2").css("border-color", "#FF0000");
  //       $(".files2").val("");
  //       return false;
  //     }
  //     return true;
  //   });
  // });
</script>