<?php
if (isset($_SESSION['bu_limit_per_page'])) {
  $limit_per_page = $_SESSION['bu_limit_per_page'];
} else {
  $limit_per_page = '10';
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
    <div class="row">
      <div class="col-md-12">
        <div class="card" style="display: none;">
          <div class="card-header" style="background-color:#fff">
            <h5 style="font-size:20px;color:#cd2122" class="card-title">
              <?php
              echo $this->uri->segment(3) == 'update' ? 'Update' : 'Add';
              ?> Word
              <div style="display:block;float:right;" class="mb-3">
                <button id="show" data-toggle="tooltip" class="btn btn-outline-danger btn-sm plus" title="Maximize"><i class="align-middle" data-feather="maximize"></i></button>
                <button style="display:none;" id="hide" data-toggle="tooltip" class="btn btn-outline-danger btn-sm minus" title="Minimize"><i class="align-middle" data-feather="minimize"></i></button>
              </div>
            </h5>
          </div>
          <div class="card-body mydiv" style="display:none;">
            <form action="<?php echo base_url() ?>/<?php echo $this->uri->segment(3) == 'update' ? 'Admin/updateUniversities/' . $this->uri->segment(5) : 'Admin/addUniversities'; ?>" method="post" enctype="multipart/form-data">
              <?php if ($this->uri->segment(3) == 'update') { ?>
                <input type="hidden" name="id" value="<?php echo $this->uri->segment(4); ?>">
              <?php } ?>
              <div class="row">
                <div class="form-group col-md-3">
                  <label class="form-label " for="name">Name</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="name" name="name" placeholder="Enter Name" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->name : ''; ?>" required>
                </div>
                <div class="form-group col-md-3">
                  <label class="form-label sr-onl" for="intake">Intake</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="intake" name="intake" placeholder="Enter Intake" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->intake : ''; ?>" required>
                </div>
                <div class="form-group col-md-3">
                  <label class="form-label" for="files">Upload Logo</label>
                  <input type="file" onChange="validateLogo(this.value)" class="form-control mb-2 mr-sm-2 files" id="files" name="files" value="" multiple <?php echo $this->uri->segment(3) == 'update' ? '' : 'required'; ?>>
                  <span id="logoSizeError" style="color:#000;font-weight:700"></span><span id="logoExtError" style="color:#000;font-weight:700"></span>
                </div>
                <div class="form-group col-md-3">
                  <label class="form-label " for="location">Location</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="location" name="location" placeholder="Enter location" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->location : ''; ?>">
                </div>
                <div class="form-group col-md-3">
                  <label class="form-label " for="founded">Founded</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="founded" name="founded" placeholder="Enter founded" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->founded : ''; ?>">
                </div>
                <div class="form-group col-md-3">
                  <label class="form-label sr-onl" for="rank">Rank</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="rank" name="rank" placeholder="Enter Rank" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->rank : ''; ?>">
                </div>
              </div>
              <div class="row">
                <div class="form-group col-md-4">
                  <button type="submit" class="btn btn-primary mb-2">
                    <?php
                    echo $this->uri->segment(3) == 'update' ? 'Update' : 'Add';
                    ?>
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>
        <div class="card">
          <div class="card-body">
            <form action="<?php echo base_url($this->uri->segment(1) . '/Dictionary'); ?>" method="get">
              <div class="row">
                <div class="form-group col-md-6 col-sm-12">
                  <label class="form-label sr-only" for="search">Keyword</label>
                  <input placeholder="search by word" type="text" name="search" id="search" class="form-control" value="<?php echo $_GET['search'] == true ? $_GET['search'] : ''; ?>" required="">
                </div>
                <div class="form-group col-md-6 col-sm-12">
                  <button type="submit" class="btn btn-primary mb-2">Search</button>
                  <button onclick="window.location.href = '<?php echo base_url($this->uri->uri_string()); ?>';" type="button" class="btn btn-warning mb-2">Reset</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Dictionary</h5>
          </div>
          <div class="card-header">
            <label>
              Show
              <select name="limit_per_page" id="limit_per_page" class=" ">
                <option value="10" <?php echo $limit_per_page == '10' ? 'selected' : ''; ?>>10</option>
                <option value="25" <?php echo $limit_per_page == '25' ? 'selected' : ''; ?>>25</option>
                <option value="50" <?php echo $limit_per_page == '50' ? 'selected' : ''; ?>>50</option>
                <option value="100" <?php echo $limit_per_page == '100' ? 'selected' : ''; ?>>100</option>
                <option value="200" <?php echo $limit_per_page == '200' ? 'selected' : ''; ?>>200</option>
              </select>
              entries
            </label>
            <div style="float:right;" class="mb-0">
              <input onkeyup="myNewF()" type="text" id="myInput" placeholder="Search" class="form-control mb-2 mr-sm-2 select2">
            </div>
          </div>
          <div class="card-body">
            <table id="" class="table table-striped" style="width:100%">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Word</th>
                  <th>Word-type</th>
                  <th>Definition</th>
                </tr>
              </thead>
              <tbody>
                <?php
                if (isset($_GET['search'])) {
                  $key = $_GET['search'];
                  $wd = '(word like"%' . $key . '%")';
                } else {
                  $wd['id !='] = 0;
                }
                $tbl = 'tbl_dictionary';
                $oc = 'id';
                $ov = 'ASC';
                if (isset($_SESSION['bu_page_number'])) {
                  $page_number = $_SESSION['bu_page_number'];
                } else {
                  $page_number = 1;
                }


                $count = $this->mm->getCount($wd, $tbl);
                if ($page_number > 1) {
                  if ($page_number > ($count / $limit_per_page)) {
                    $page_number = $_SESSION['bu_page_number'] = 1;
                  }
                }
                $page = is_numeric($page_number) ? ($page_number - 1) : 0;
                //$sl = $this->mm->getAllData9PerPage($limit_per_page, $page*$limit_per_page,$wd,$tbl);
                $sl = $this->mm->getAllData9PerPageByO($limit_per_page, $page * $limit_per_page, $wd, $tbl, $oc, $ov);


                $pn =  $page_number;
                $start = ((($pn - 1) * $limit_per_page) + 1);
                $tp = intval(($count / $limit_per_page));
                if ($pn > $tp) {
                  $end = $count;
                } else {
                  $end = $start + ($limit_per_page - 1);
                }
                $i = $start;
                foreach ($sl as $row) {
                ?>
                  <tr>
                    <td><?php echo $i;
                        $i++; ?></td>
                    <td><?php echo $row->word; ?></td>
                    <td><?php echo $row->wordtype; ?></td>
                    <td><?php echo $row->definition; ?></td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>
          <div class="card-body">
            <div style="float:left;" class="mb-3">
              <?php echo 'Showing ' . $start . ' to ' . $end . ' of ' . $count . ' entries'; ?>
            </div>
            <div style="float:right;" class="mb-3">
              <?php
              if ($page_number == '') {
                $segment4 = 1;
              } else {
                $segment4 = $page_number;
              }
              $count;
              $tp = intval(($count / $limit_per_page) + 1);

              $b1 = $segment4 - 2;
              $ppage = $b1 - 1;
              $b2 = $segment4 - 1;
              $b3 = $segment4;
              $b4 = $segment4 + 1;
              $b5 = $segment4 + 2;
              $npage = $b5 + 1;
              ?>
              <ul class="pagination pagination-md">
                <?php if ($ppage > 0) { ?>
                  <li class="page-item"><a class="page-link loaderClass" href="javascript:void()" onclick="setPageNumberForAll(<?php echo $ppage; ?>)"><i class="fas fa-angle-left"></i></a></li>
                <?php } ?>

                <?php if ($b1 > 0) { ?>
                  <li class="page-item"><a class="page-link loaderClass" href="javascript:void()" onclick="setPageNumberForAll(<?php echo $b1; ?>)"><?php echo $b1; ?></a></li>
                <?php } ?>
                <?php if ($b2 > 0) { ?>
                  <li class="page-item"><a class="page-link loaderClass" href="javascript:void()" onclick="setPageNumberForAll(<?php echo $b2; ?>)"><?php echo $b2; ?></a></li>
                <?php } ?>
                <?php if ($b3 > 0) { ?>
                  <li class="page-item active"><a class="page-link loaderClass" href="javascript:void()" onclick="setPageNumberForAll(<?php echo $b3; ?>)"><?php echo $b3; ?></a></li>
                <?php } ?>
                <?php if ($b4 <= $tp) { ?>
                  <li class="page-item"><a class="page-link loaderClass" href="javascript:void()" onclick="setPageNumberForAll(<?php echo $b4; ?>)"><?php echo $b4; ?></a></li>
                <?php } ?>
                <?php if ($b5 <= $tp) { ?>
                  <li class="page-item"><a class="page-link loaderClass" href="javascript:void()" onclick="setPageNumberForAll(<?php echo $b5; ?>)"><?php echo $b5; ?></a></li>
                <?php } ?>
                <?php if ($npage <= $tp) { ?>
                  <li class="page-item"><a class="page-link loaderClass" href="javascript:void()" onclick="setPageNumberForAll(<?php echo $npage; ?>)"><i class="fas fa-angle-right"></i></a></li>
                <?php } ?>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
<script>
  function setPageNumberForAll(val) {
    var name = 'bu_page_number';
    if (val != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Common/setPageNumberForAll",
        method: "POST",
        data: {
          name: name,
          val: val
        },
        success: function(data) {
          location.reload(true);
        }
      });
    }
  }
  $(document).ready(function() {
    $('#limit_per_page').change(function() {
      var name = 'bu_limit_per_page';
      var pnn = 'bu_page_number';
      var lpp = $('#limit_per_page').val();
      if (lpp != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Common/setLimitPerPage",
          method: "POST",
          data: {
            lpp: lpp,
            pnn: pnn,
            name: name
          },
          success: function(data) {
            location.reload(true);
          }
        });
      }
    });
  });
</script>