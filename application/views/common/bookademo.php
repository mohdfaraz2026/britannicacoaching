<div class="modal fade" id="bookdemomodel" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Book a demo</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body m-3">
        <div class="row">
          <div class="col-md-12">
            <div class="card">
              <div class="row">
                <div class="col-md-12">
                  <div class="card-body">
                    <form action="<?php echo base_url('Common/bookademo/') ?>" method="post">
                      <input type="hidden" id="demoId" name="stdid">
                      <input type="hidden" name="retpath" value="<?php echo $this->uri->uri_string(); ?>">
                      <div class="row">
                        <!-- <div class="form-group col-md-4 col-sm-12">
                          <label class="form-label">Branch</label>
                          <select class="form-control mb-2 mr-sm-2 select2" name="branchid" id="branchid" required>
                            <option value="">Select</option>
                            <?php
                            $tbl = 'tbl_branch';
                            $program = $this->mm->getAllData($tbl);
                            foreach ($program as $row) {
                            ?>
                              <option value="<?php echo $row->id; ?>"><?php echo ucwords($row->name); ?></option>
                            <?php } ?>
                          </select>
                        </div> -->
                        <div class="form-group col-md-4 col-sm-12">
                          <label class="form-label">Class</label>
                          <select class="form-control mb-2 mr-sm-2 select2" data-toggle="select2" name="classid" id="classid" required="">
                            <option value="">Select...</option>
                            <?php
                            $univ = $this->mm->getAllData('tbl_classes');
                            foreach ($univ as $row) {
                            ?>
                              <option value="<?php echo $row->id; ?>"><?php echo $row->name; ?></option>
                            <?php } ?>
                          </select>
                        </div>
                        <div class="form-group col-md-4 col-sm-12">
                          <label class="form-label">Class Branch</label>
                          <select class="form-control mb-2 mr-sm-2 select2" data-toggle="select2" name="classbranchid" id="classbranchid">
                            <option value="">Select...</option>
                          </select>
                        </div>
                        <div class="form-group col-md-4 col-sm-12">
                          <label class="form-label">Date</label>
                          <input type="date" name="demo_date" class="form-control">
                        </div>
                        <div class="form-group col-md-4 col-sm-12">
                          <label class="form-label">Time</label>
                          <input type="time" name="demo_time" class="form-control">
                        </div>
                        <div class="form-group col-md-4 mb-2 mr-sm-2">
                          <button type="submit" class="btn btn-primary mb-2">Submit</button>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
  $(document).ready(function() {
    $('#classid').change(function() {
      var classid = $('#classid').val();
      var branchid = $('#branchid').val();
      $.ajax({
        url: "<?php echo base_url(); ?>Common/getBatches",
        method: "POST",
        data: {
          classid: classid,
          branchid: branchid
        },
        success: function(data) {
          $('#batchid').html(data);
        }
      });
      $.ajax({
        url: "<?php echo base_url(); ?>Common/getClassBranch",
        method: "POST",
        data: {
          classid: classid
        },
        success: function(data) {
          $('#classbranchid').html(data);
        }
      });
    });
  });
</script>