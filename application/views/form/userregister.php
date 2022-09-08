<?php
error_reporting(0);
$error = $this->session->flashdata('val_err');
$old = $this->session->flashdata('post_value');
?>
<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="author" content="colorlib.com">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>User Registration form</title>
  <!-- CSS -->
  <link rel="stylesheet" href="<?php echo base_url('assets/student/'); ?>assets/new-form/fonts/material-icon/css/material-design-iconic-font.min.css">
  <link rel="stylesheet" href="<?php echo base_url('assets/student/'); ?>assets/new-form/vendor/boostrap/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo base_url('assets/student/'); ?>assets/new-form/vendor/acc-wizard-master/release/acc-wizard.min.css">
  <link rel="stylesheet" href="<?php echo base_url('assets/student/'); ?>assets/new-form/css/style.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
  <style>
    .rqrd {
      color: red;
    }
  </style>
  <meta name="robots" content="noindex, follow">
</head>

<body>
  <div class="main">
    <div class="container">
      <div class="acc-wizard">
        <div class="panel-group" id="accordion">
          <div class="panel panel-default ">
            <div class="panel-heading" id="headingOne">
              <h3><a href="#collapseOne" data-toggle="collapse" data-parent="#accordion">Fill All Infomation</a></h3>
            </div>
            <div id="collapseOne" class="panel-collapse collapse in">
              <div class="panel-body">
                <form method="POST" action="<?php echo base_url('Common/registeruser'); ?>" enctype="multipart/form-data">
                  <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                  <input type="hidden" name="retpath" value="<?php echo $this->uri->uri_string(); ?>">
                  <fieldset>
                    <div class="row">
                      <div class="col-md-3 form-group">
                        <label for="name" class="form-label">Your Name <span class="rqrd">*</span></label>
                        <input type="text" name="name" placeholder="Enter Full Name" value="<?php echo $old['name']; ?>">
                        <?php
                        if (!empty($error['name'])) {

                          echo '<label class="text-danger">' . $error['name'] . '</label>';
                        }

                        ?>
                      </div>
                      <div class="col-md-3 form-group">
                        <label for="email" class="form-label">Email <span class="rqrd">*</span></label>
                        <input type="email" name="email" placeholder="Enter Email address" value="<?php echo $old['email']; ?>">
                        <?php
                        if (!empty($error['email'])) {

                          echo '<label class="text-danger">' . $error['email'] . '</label>';
                        }

                        ?>
                      </div>
                      <div class="col-md-3 form-group">
                        <label for="mobile" class="form-label">Mobile <span class="rqrd">*</span></label>
                        <input type="tel" name="mobile" placeholder="Enter Mobile Number" value="<?php echo $old['mobile']; ?>">
                        <?php
                        if (!empty($error['mobile'])) {

                          echo '<label class="text-danger">' . $error['mobile'] . '</label>';
                        }
                        ?>
                      </div>
                      <div class="col-md-3 form-group">
                        <label for="preferred_destination" class="form-label">preferred Destination <span class="rqrd">*</span></label>
                        <input type="text" name="preferred_destination" placeholder="Enter preferred destination" value="<?php echo $old['preferred_destination']; ?>">
                        <?php
                        if (!empty($error['preferred_destination'])) {

                          echo '<label class="text-danger">' . $error['preferred_destination'] . '</label>';
                        }
                        ?>
                      </div>
                      <div class="col-md-3 form-group">
                        <label for="father" class="form-label">Father Name <span class="rqrd">*</span></label>
                        <input type="text" name="father" id="father" value="<?php echo $old['father']; ?>" placeholder="Enter Father Name">
                        <?php
                        if (!empty($error['father'])) {

                          echo '<label class="text-danger">' . $error['father'] . '</label>';
                        }

                        ?>
                      </div>
                      <div class="col-md-3 form-group">
                        <label for="dob" class="form-label">Date of Birth <span class="rqrd">*</span></label>
                        <input type="date" name="dob" style="line-height: normal;" value="<?php echo $old['dob']; ?>">
                        <?php
                        if (!empty($error['dob'])) {
                          echo '<label class="text-danger">' . $error['dob'] . '</label>';
                        }
                        ?>
                      </div>
                      <div class="col-md-3 form-group">
                        <label for="passport_number" class="form-label">Passport Number</label>
                        <input type="text" name="passport_number" value="<?php echo $old['passport_number']; ?>" placeholder="Enter Passport number">
                        <?php
                        if (!empty($error['passport_number'])) {
                          echo '<label class="text-danger">' . $error['passport_number'] . '</label>';
                        }
                        ?>
                      </div>
                      <div class="col-md-3 form-group">
                        <label for="home_address" class="form-label">Address <span class="rqrd">*</span></label>
                        <input type="text" name="home_address" value="<?php echo $old['home_address']; ?>" placeholder="Ex: 124/2 Mawana">
                        <?php
                        if (!empty($error['home_address'])) {
                          echo '<label class="text-danger">' . $error['home_address'] . '</label>';
                        }
                        ?>
                      </div>
                      <div class="col-md-3 form-group">
                        <label for="city" class="form-label">City <span class="rqrd">*</span></label>
                        <input type="text" name="city" value="<?php echo $old['city']; ?>" placeholder="Enter City">
                        <?php
                        if (!empty($error['city'])) {
                          echo '<label class="text-danger">' . $error['city'] . '</label>';
                        }
                        ?>
                      </div>
                      <div class="col-md-3 form-group">
                        <label for="state" class="form-label">State <span class="rqrd">*</span></label>
                        <input type="text" name="state" value="<?php echo $old['state']; ?>" placeholder="Enter State">
                        <?php
                        if (!empty($error['state'])) {
                          echo '<label class="text-danger">' . $error['state'] . '</label>';
                        }
                        ?>
                      </div>
                      <div class="col-md-3 form-group">
                        <label for="country" class="form-label">Country <span class="rqrd">*</span></label>
                        <div class="select-group">
                          <select name="country" id="country">
                            <option value="">Select Country</option>
                            <?php
                            $country = $this->mm->getAllData('tbl_country');
                            foreach ($country as $c) {
                            ?>
                              <option value="<?php echo $c->name; ?>" <?php echo $old['country'] == $c->name ? 'Selected' : ''; ?>><?php echo $c->name; ?></option>
                            <?php } ?>
                          </select>
                        </div>
                        <?php
                        if (!empty($error['country'])) {
                          echo '<label class="text-danger">' . $error['country'] . '</label>';
                        }
                        ?>
                      </div>
                      <div class="col-md-3 form-group">
                        <label for="last_exam_score" class="form-label">Last Exam Score (If Given) </label>
                        <input type="text" name="last_exam_score" value="<?php echo $old['last_exam_score']; ?>" placeholder="Enter last_exam_score">
                        <?php
                        if (!empty($error['last_exam_score'])) {
                          echo '<label class="text-danger">' . $error['last_exam_score'] . '</label>';
                        }
                        ?>
                      </div>
                      <div class="col-md-3 form-group">
                        <label for="pp" class="form-label">Payment Sleep</label>
                        <input type="file" name="pp" id="pp" onChange="validate(this.value,this.id)">
                        <span id="ppErr1" style="font-size:11px;color:red;margin-top:12px"></span>
                        <span id="ppErr2" style="font-size:11px;color:red;margin-top:12px"></span>
                      </div>
                    </div>
                  </fieldset>
                  <button class="btn btn-info" type="submit">Submit</button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script>
    $(document).ready(function() {
      $('#destination').change(function() {
        var c_name = $('#destination').val();
        if (c_name != '') {
          $.ajax({
            url: "<?php echo base_url(); ?>Common/getUniversities",
            method: "POST",
            data: {
              c_name: c_name
            },
            success: function(data) {
              $('#intrested_university').html(data);
            }
          });
        } else {
          $('#intrested_university').html('<option value="">Select Destination</option>');
        }
      });
    });

    function validate(file, id) {
      var ext = file.split(".");
      ext = ext[ext.length - 1].toLowerCase();
      var arrayExtensions = ["jpg", "jpeg", "png", "pdf"];
      if (arrayExtensions.lastIndexOf(ext) == -1) {
        //alert("Wrong extension type.");
        $("#" + id + "Err1").text("Wrong extension type. Only jpg , jpeg, pdf and png allowed.");
        $("#" + id).val("");
      } else {
        $("#" + id + "Err1").text("");
      }
      var file_size = $('#' + id)[0].files[0].size;
      if (file_size > 204800) {
        $("#" + id + "Err2").text("The file could be a maximum of only 200kb.");
        $("#" + id).css("border-color", "#FF0000");
        $("#" + id).val("");
      } else {
        $("#" + id + "Err2").text("");
      }
    }
    $(document).ready(function() {
      $("#files").change(function() {
        $("#imageFileError").html("");
        $(".files").css("border-color", "#F0F0F0");
        var file_size = $('#files')[0].files[0].size;
        if (file_size > 204800) {
          $("#imageFileError").html("<p style='color:#FF0000'>File should be maximum of 200kb.</p>");
          $(".files").css("border-color", "#FF0000");
          $(".files").val("");
          return false;
        }
        return true;
      });
    });
  </script>
  <!-- JS -->
  <script src="<?php echo base_url('assets/student/'); ?>assets/new-form/vendor/jquery/jquery.min.js"></script>
  <script src="<?php echo base_url('assets/student/'); ?>assets/new-form/vendor/boostrap/bootstrap.min.js"></script>
  <script src="<?php echo base_url('assets/student/'); ?>assets/new-form/vendor/acc-wizard-master/release/acc-wizard.min.js"></script>
  <script src="<?php echo base_url('assets/student/'); ?>assets/new-form/vendor/jquery-validation/dist/jquery.validate.min.js"></script>
  <script src="<?php echo base_url('assets/student/'); ?>assets/new-form/vendor/jquery-validation/dist/additional-methods.min.js"></script>
  <script src="<?php echo base_url('assets/student/'); ?>assets/new-form/vendor/minimalist-picker/dobpicker.js"></script>
  <script src="<?php echo base_url('assets/student/'); ?>assets/new-form/js/main.js"></script>

</html>