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
        <li class="breadcrumb-item"><a href="<?php echo base_url('ExamTest/' . $this->uri->segment(3)); ?>"><?php echo strtoupper($this->uri->segment(3)); ?> (<?php echo strtoupper($this->uri->segment(4)); ?>)</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?php echo strtoupper($this->uri->segment(5)); ?></li>
        <li class="breadcrumb-item active" aria-current="page">Tests</li>
      </ol>
    </nav>
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header" style="background-color:#fff">
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title">
              <?php
              echo $this->uri->segment(6) == 'update' ? 'Update' : 'Create New';
              ?> Test</h5>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="card-body">
                <form action="<?php echo base_url($this->uri->segment(6) == 'update' ? 'ExamTest/updateTest/' : 'ExamTest/addTest/'); ?>" method="post" enctype="multipart/form-data">
                  <input type="hidden" name="program" value="<?php echo $this->uri->segment(3); ?>">
                  <input type="hidden" name="program_branch" value="<?php echo $this->uri->segment(4); ?>">
                  <input type="hidden" name="section" value="<?php echo $this->uri->segment(5); ?>">
                  <?php if ($this->uri->segment(6) == 'update') { ?>
                    <input type="hidden" name="id" id="rowid" value="<?php echo $this->uri->segment(7); ?>">
                  <?php } ?>
                  <div class="row">
                    <div class="form-group col-md-4 col-sm-12">
                      <label class="form-label" for="test_no">Test No</label>
                      <input name="test_no" placeholder="Enter Test No" class="form-control" type="number" id="test_no" value="<?php echo $this->uri->segment(6) == 'update' ? $rec->test_no : ''; ?>" required>
                    </div>
                    <div class="form-group col-md-8 col-sm-12">
                      <label class="form-label" for="title">Title / Book Name</label>
                      <input name="title" placeholder="Enter Title" class="form-control" type="text" id="title" value="<?php echo $this->uri->segment(6) == 'update' ? $rec->title : ''; ?>">
                    </div>
                    <div class="form-group col-md-4 col-sm-12">
                      <button type="submit" class="btn btn-primary mb-2">
                        <?php echo $this->uri->segment(6) == 'update' ? 'Update' : 'Save'; ?>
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
                  <th>Test No</th>
                  <th>Title / Book Name</th>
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
                    <td>Test <?php echo $row->test_no; ?></td>
                    <td><?php echo $row->title; ?></td>
                    <td>
                      <a href="<?php echo base_url("ExamTest/test_description/" . $row->id); ?>" data-toggle="tooltip" class="btn btn-outline-faraz btn-sm" title="Add Question"><i class="align-middle" data-feather="plus"></i></a>
                      <a target="_blank" href="<?php echo base_url("ExamTest/view_test/" . $row->id); ?>" data-toggle="tooltip" class="btn btn-outline-ahmed btn-sm" title="view test"><i class="align-middle" data-feather="eye"></i></a>
                      <br>
                      <a onclick="deleteAjax('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
                      <a href="<?php echo base_url("ExamTest/tests/" . $this->uri->segment(3) . "/" . $this->uri->segment(4) . "/" . $this->uri->segment(5) . "/update/" . $row->id); ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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

  function deleteAjax(id) {
    var tbl = 'tbl_tests';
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
</script>