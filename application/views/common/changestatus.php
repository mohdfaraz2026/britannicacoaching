<div class="modal fade" id="changeStatusModel" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Change Status</h5>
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
                    <form id="changestatusForm" method="post">
                      <input type="hidden" id="changestatusId" name="std_id">
                      <input type="hidden" name="retpath" value="<?php echo $this->uri->uri_string(); ?>">
                      <div class="row">
                        <div class="form-group col-md-6 col-sm-12">
                          <label class="form-label" for="demo_attendence">Status</label>
                          <select id="demo_attendence" name="demo_attendence" class="form-control select2" required>
                            <option value="">Select</option>
                            <option value="attended">Attended</option>
                            <option value="not-attended">Not Attended</option>
                            <option value="reschedule">Reschedule</option>
                          </select>
                        </div>
                      </div>
                      <div class="row" style="display:none;" id="rsdiv">
                        <div class="form-group col-md-12 col-sm-12">
                          <label class="form-label" for="demo_date">Demo Date</label>
                          <input name="demo_date" placeholder="Enter Date" class="form-control rsfields" type="date" id="demo_date" min="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="form-group col-md-12 col-sm-12">
                          <label class="form-label" for="demo_time">Demo Time</label>
                          <input name="demo_time" placeholder="Enter Date" class="form-control rsfields" type="time" id="demo_time">
                        </div>
                      </div>
                      <div class="row" id="cmntdiv" style="display:none;">
                        <div class="form-group col-md-12 col-sm-12">
                          <label class="form-label sr-only" for="commentfield">comment </label>
                          <textarea rows="6" class="form-control mb-2 mr-sm-2" id="commentfield" name="comment" placeholder="Add Comment"></textarea>
                        </div>
                      </div>
                      <div class="row">
                        <div class="form-group col-md-4">
                          <button type="submit" class="btn btn-primary mb-2">Save</button>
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
    $('#demo_attendence').change(function() {
      var demo_attendence = $('#demo_attendence').val();
      if (demo_attendence === 'not-attended') {
        $('#cmntdiv').show();
        $('#commentfield').attr('required', 'required');
        $('.rsfields').removeAttr('required');
        $('#rsdiv').hide();
      }
      if (demo_attendence === 'reschedule') {
        $('#cmntdiv').show();
        $('#rsdiv').show();
        $('#commentfield').removeAttr('required');
        $('.rsfields').attr('required', 'required');
      }
      if (demo_attendence === 'attended') {
        $('#cmntdiv').show();
        $('#rsdiv').hide();
        $('#commentfield').removeAttr('required');
        $('.rsfields').removeAttr('required');
      }
    });
  });

  $(document).ready(function() {
    $('#changestatusForm').on('submit', function(event) {
      event.preventDefault();
      var std_id = $('#changestatusId').val();
      //alert(std_id);
      $.ajax({
        url: "<?php echo base_url(); ?>Common/changeDemoStatus",
        method: "POST",
        data: new FormData(this),
        contentType: false,
        cache: false,
        processData: false,
        success: function(data) {
          var msg = 'Status has been changed successfully.';
          var ty = 'success';
          showToast(msg, ty);
          $('#changestatusForm')[0].reset();
          $("#changeStatusModel").modal('hide');
          location.reload(true);
          //alert(this);
        }
      })
    });
  });
</script>