<?php
if ($test->section == 'reading') {
  $tp = 'Section';
} else if ($test->section == 'listening' || $test->section == 'speaking') {
  $tp = 'Part';
} else if ($test->section == 'writing') {
  $tp = 'Task';
}
?>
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
        <li class="breadcrumb-item"><a href="<?php echo base_url($this->uri->segment(1)); ?>">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo base_url('ExamTest/programs'); ?>">Programs</a></li>
        <li class="breadcrumb-item active"><?php echo strtoupper($test->program); ?> (<?php echo strtoupper($test->program_branch); ?> - <?php echo strtoupper($test->section); ?>)</li>
        <li class="breadcrumb-item"><a href="<?php echo base_url('ExamTest/tests/' . $test->program . '/' . $test->program_branch . '/' . $test->section); ?>">Tests <?php echo $test->test_no; ?></a></li>
        <li class="breadcrumb-item active" aria-current="page"><?php echo $tp . 's'; ?></li>
      </ol>
    </nav>
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header" style="background-color:#fff">
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title">
              <?php
              echo $this->uri->segment(4) == 'update' ? 'Update' : 'Create New';
              ?> Test</h5>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="card-body">
                <form action="<?php echo base_url($this->uri->segment(4) == 'update' ? 'ExamTest/updateTestDescription/' : 'ExamTest/addTestDescription/'); ?>" method="post" enctype="multipart/form-data">
                  <input type="hidden" name="test_id" value="<?php echo $this->uri->segment(3); ?>">
                  <?php if ($this->uri->segment(4) == 'update') { ?>
                    <input type="hidden" name="id" id="rowid" value="<?php echo $this->uri->segment(5); ?>">
                  <?php } ?>
                  <div class="row">
                    <div class="form-group col-md-2 col-sm-12">
                      <label class="form-label" for="sec_no">Sec No</label>
                      <input name="sec_no" placeholder="Enter Sec No" class="form-control" type="number" id="sec_no" value="<?php echo $this->uri->segment(4) == 'update' ? $rec->sec_no : ''; ?>" required>
                    </div>
                    <div class="form-group col-md-4 col-sm-12">
                      <label class="form-label" for="test_name">Test Title</label>
                      <input name="test_name" placeholder="Enter Test Title" class="form-control" type="text" id="test_name" value="<?php echo $this->uri->segment(4) == 'update' ? $rec->test_name : ''; ?>" required>
                    </div>
                    <?php //if ($this->uri->segment(4) == 'listening') { 
                    ?>
                    <div class="form-group col-md-3">
                      <label class="form-label" for="files1">Upload Audio</label>
                      <input type="file" onChange="validateAdio(this.value)" class="form-control mb-2 mr-sm-2 files1" id="files1" name="files1" multiple>
                      <span id="audSizeError" style="color:#000;font-weight:700"></span>
                      <span id="audExtError" style="color:#000;font-weight:700"></span>
                    </div>
                    <?php //} else { 
                    ?>
                    <div class="form-group col-md-3">
                      <label class="form-label" for="files2">Upload File</label>
                      <input type="file" onChange="validateBanner(this.value)" class="form-control mb-2 mr-sm-2 files2" id="files2" name="files2" multiple>
                      <span id="bannerSizeError" style="color:#000;font-weight:700"></span><span id="bannerExtError" style="color:#000;font-weight:700"></span>
                    </div>
                    <?php //} 
                    ?>

                    <div class="form-group col-md-12 col-sm-12 ">
                      <label class="form-label" for="test_description">Test Description</label>
                      <textarea name="test_description" placeholder="Enter Remark" class="form-control" id="test_description" required rows="3" required><?php echo $this->uri->segment(4) == 'update' ? $rec->test_description : ''; ?></textarea>
                    </div>


                    <div class="form-group col-md-12 col-sm-12">
                      <button type="submit" class="btn btn-primary mb-2">
                        <?php echo $this->uri->segment(4) == 'update' ? 'Update' : 'Save'; ?>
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
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Test List</h5>
          </div>
          <div class="card-body">
            <table style="font-size:small" id="datatables-basic" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Section No</th>
                  <th>Test Title</th>
                  <th>Description</th>
                  <th>Audio</th>
                  <th>File</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                foreach ($rows as $row) {
                ?>
                  <tr id="row<?php echo $row->id; ?>">
                    <td><?php echo $i;
                        $i++; ?></td>
                    <td><?php echo $tp; ?> <?php echo $row->sec_no; ?></td>
                    <td><?php echo $row->test_name; ?></td>
                    <td>
                      <button type="button" class="btn btn-outline-warning btn-sm" data-toggle="modal" title="Click to view" data-target="#courseOverview<?php echo $row->id; ?>">
                        view
                      </button>
                      <div class="modal fade" id="courseOverview<?php echo $row->id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title">Description</h5>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>
                            <div class="modal-body m-3">
                              <p class="mb-0"><?php echo $row->test_description; ?></p>
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>

                            </div>
                          </div>
                        </div>
                      </div>
                    </td>
                    <td>
                      <?php if ($row->aud_path == '') { ?>
                        No Audio Exist
                      <?php } else { ?>
                        <span id="tbl_audios<?php echo $row->id ?>">
                          <audio controls>
                            <source src="<?php echo base_url($row->aud_path); ?>" type="audio/mp3">
                            <source src="<?php echo base_url($row->aud_path); ?>" type="audio/mp3">
                            Your browser does not support the audio element.
                          </audio>
                        </span>
                      <?php } ?>
                    </td>
                    <td>
                      <a href="<?php echo base_url($row->file_path); ?>" target="_blank">View</a> | <a href="<?php echo base_url($row->file_path); ?>" download>Download</a>
                    </td>
                    <td>
                      <a href="<?php echo base_url("ExamTest/questions_group/" . $row->id); ?>" data-toggle="tooltip" class="btn btn-outline-faraz btn-sm" title="Add Question"><i class="align-middle" data-feather="plus"></i></a>
                      <!-- <a href="<?php echo base_url("ExamTest/view_test/" . $row->id); ?>" data-toggle="tooltip" class="btn btn-outline-ahmed btn-sm" title="view test"><i class="align-middle" data-feather="eye"></i></a> -->
                      <br>
                      <a onclick="deleteAjax('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
                      <a href="<?php echo base_url("ExamTest/test_description/" . $this->uri->segment(3) . "/update/" . $row->id); ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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
  CKEDITOR.replace("test_description");

  $(".select2").select2({
    placeholder: "Select Value"
  });

  function deleteFile(id, path, tbl) {
    var deleteConfirm = confirm("Are you sure ?");
    if (deleteConfirm == true) {
      if (id != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Common/deleteFile",
          method: "POST",
          data: {
            id: id,
            path: path,
            tbl: tbl,
          },
          success: function(data) {
            $('#' + tbl + id).remove();
          }
        });
      }
    }
  }

  function deleteAjax(id) {
    var tbl = 'tbl_test_description';
    var deleteConfirm = confirm("Are you sure ?");
    if (deleteConfirm == true) {
      if (id != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Common/deleteAjax",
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
    }
  }

  function validateAdio(file) {
    var ext = file.split(".");
    ext = ext[ext.length - 1].toLowerCase();
    var arrayExtensions = ["mp3", "ogg", "flac", "wav"];

    if (arrayExtensions.lastIndexOf(ext) == -1) {
      //alert("Wrong extension type.");
      $("#audExtError").html("<p style='color:#FF0000'>Wrong extension type. Only mp3 , ogg, flac and wav allowed.</p>");
      $(".files").val("");
    } else {
      $("#audExtError").html("");
    }
  }

  function validateBanner(file) {
    var ext = file.split(".");
    ext = ext[ext.length - 1].toLowerCase();
    var arrayExtensions = ["jpg", "jpeg", "png", "pdf", "mp3"];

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
<!-- https://takeielts.britishcouncil.org/take-ielts/prepare/free-ielts-practice-tests/reading-academic/section-1 -->