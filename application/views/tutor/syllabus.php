<?php
$bid = $_GET['b_id'];
$bd = $this->mm->getDataById($bid, 'tbl_booksdetails');
$class_id = $bd->class_id;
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
        <li class="breadcrumb-item"><a href="#"><?php echo $bd->name; ?></a></li>
        <li class="breadcrumb-item active">Test <?php echo $_GET['test']; ?></li>
        <li class="breadcrumb-item active"><?php echo ucwords($_GET['m_type']); ?></li>
        <?php if ($_GET['sec']) { ?>
          <li class="breadcrumb-item active"><?php echo ucwords($_GET['sec']); ?></li>
        <?php } ?>
      </ol>
    </nav>
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header" style="background-color:#fff">
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title">
              <?php
              echo $this->uri->segment(3) == 'update' ? 'Update' : 'Add New';
              ?> Question</h5>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="card-body">
                <form action="<?php echo base_url($this->uri->segment(3) == 'update' ? 'Tutor/updateSyllabus/' : 'Tutor/addSyllabus/'); ?>" method="post" enctype="multipart/form-data">
                  <input type="hidden" name="b_id" value="<?php echo $_GET['b_id']; ?>">
                  <input type="hidden" name="test" value="<?php echo $_GET['test']; ?>">
                  <input type="hidden" name="m_type" value="<?php echo $_GET['m_type']; ?>">
                  <input type="hidden" name="sec" value="<?php echo $_GET['sec']; ?>">
                  <input type="hidden" name="class_id" value="<?php echo $class_id; ?>">
                  <?php
                  if ($this->uri->segment(3) == 'update') {
                  ?>
                    <input type="hidden" name="id" id="rowid" value="<?php echo $this->uri->segment(4); ?>">
                  <?php } ?>
                  <div class="row">
                    <div class="form-group col-md-3 col-sm-12">
                      <label class="form-label" for="name">Class Day</label>
                      <input name="class_day" placeholder="Enter Class Day" class="form-control" type="number" id="class_day" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->class_day : ''; ?>" required>
                    </div>
                    <?php if ($this->uri->segment(3) != 'update') { ?>
                      <div class="form-group col-md-3">
                        <label class="form-label" for="files1">Upload Audio</label>
                        <input type="file" onChange="validateAdio(this.value)" class="form-control mb-2 mr-sm-2 files1" id="files1" name="files1[]" multiple>
                        <span id="audSizeError" style="color:#000;font-weight:700"></span><span id="audExtError" style="color:#000;font-weight:700"></span>
                      </div>
                      <div class="form-group col-md-3">
                        <label class="form-label" for="files2">Upload File</label>
                        <input type="file" onChange="validateBanner(this.value)" class="form-control mb-2 mr-sm-2 files2" id="files2" name="files2[]" multiple>
                        <span id="bannerSizeError" style="color:#000;font-weight:700"></span><span id="bannerExtError" style="color:#000;font-weight:700"></span>
                      </div>
                    <?php } ?>
                    <!-- <div class="form-group col-md-3 col-sm-12 ">
                      <label class="form-label" for="start_time">Question No</label>
                      <input name="start_time" placeholder="Enter Time Slot" class="form-control" type="time" id="start_time" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->start_time : ''; ?>" required>
                    </div> -->
                    <div class="form-group col-md-12 col-sm-12 ">
                      <label class="form-label" for="end_time">Remark</label>
                      <textarea name="question" placeholder="Enter Remark" class="form-control" id="question" required rows="3"><?php echo $this->uri->segment(3) == 'update' ? $rec->question : ''; ?></textarea>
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
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Question List</h5>
          </div>
          <div class="card-body">
            <table style="font-size:small" id="datatables-basic" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Class</th>
                  <th>Class Day</th>
                  <th>Remark</th>
                  <th>Audio</th>
                  <th>File</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                $whr = $_GET;
                $st = $this->mm->getAllData7($whr, 'tbl_syllabus');
                foreach ($st as $row) {
                  $class = $this->mm->getDataById($row->class_id, 'tbl_classes');
                  $auds = $this->mm->getAllData7(['syl_id' => $row->id], 'tbl_audios');
                  $docs = $this->mm->getAllData7(['syl_id' => $row->id], 'tbl_docs');
                ?>
                  <tr id="row<?php echo $row->id; ?>">
                    <td><?php echo $i;
                        $i++; ?></td>
                    <td><?php echo $class->name; ?></td>
                    <td><?php echo $row->class_day; ?></td>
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
                              <p class="mb-0"><?php echo $row->question; ?></p>
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>

                            </div>
                          </div>
                        </div>
                      </div>
                    </td>
                    <td>
                      <?php if ($auds == FALSE) { ?>
                        No Audio Exist
                      <?php } else { ?>
                        <?php foreach ($auds as $aud) { ?>
                          <span id="tbl_audios<?php echo $aud->id ?>">
                            <audio controls>
                              <source src="<?php echo base_url($aud->filepath); ?>" type="audio/mp3">
                              <source src="<?php echo base_url($aud->filepath); ?>" type="audio/mp3">
                              Your browser does not support the audio element.
                            </audio>
                            <a onclick="deleteFile('<?php echo $aud->id; ?>','<?php echo $aud->filepath; ?>','tbl_audios')" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm" title="Delete"><i class="align-middle" data-feather="trash-2"></i></a>
                          </span>
                        <?php } ?>
                      <?php } ?>
                    </td>
                    <td>
                      <?php if ($docs == FALSE) { ?>
                        <p>No File exist</p>
                      <?php } else { ?>
                        <?php foreach ($docs as $doc) { ?>
                          <span id="tbl_docs<?php echo $doc->id ?>">
                            <a href="<?php echo base_url($doc->filepath); ?>" target="_blank">View</a> | <a href="<?php echo base_url($doc->filepath); ?>" download>Download</a><a onclick="deleteFile('<?php echo $doc->id; ?>','<?php echo $doc->filepath; ?>','tbl_docs')" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm" title="Delete"><i class="align-middle" data-feather="trash-2"></i></a>
                          </span>
                          <br>
                        <?php } ?>
                      <?php } ?>
                    </td>
                    <td>
                      <a onclick="deleteAjax('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
                      <a href="<?php echo base_url("Tutor/Syllabus/update/" . $row->id . '/?b_id=' . $_GET['b_id'] . '&test=' . $_GET['test'] . '&m_type=' . $_GET['m_type'] . '&sec=' . $_GET['sec']); ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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
    var tbl = 'tbl_syllabus';
    var deleteConfirm = confirm("Are you sure ? All audio and files wil be delete too.");
    if (deleteConfirm == true) {
      if (id != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Common/deleteSyllabus",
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