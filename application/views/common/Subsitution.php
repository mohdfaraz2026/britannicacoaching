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
    <?php if ($this->uri->segment(1) != 'Student') { ?>
      <div class="row">
        <div class="col-md-12">
          <div class="card">
            <div class="card-header" style="background-color:#fff">
              <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title">
                <?php
                echo $this->uri->segment(3) == 'update' ? 'Update' : 'Add';
                ?> Subsitution </h5>
              <div style="display:block;float:right;" class="mb-3">
                <button id="show" data-toggle="tooltip" class="btn btn-outline-danger btn-sm plus" title="Maximize"><i class="align-middle" data-feather="maximize"></i></button>
                <button style="display:none;" id="hide" data-toggle="tooltip" class="btn btn-outline-danger btn-sm minus" title="Minimize"><i class="align-middle" data-feather="minimize"></i></button>
              </div>
            </div>
            <div class="card-body csvDiv mydiv" style="display:<?php echo $this->uri->segment(3) == 'update' ? 'block' : 'none'; ?>;">
              <form method="post" id="import_csv" enctype="multipart/form-data">
                <div class="row">
                  <div class="form-group col-md-4">
                    <label class="form-label" for="csv_file">Select CSV File</label>
                    <input type="file" name="csv_file" id="csv_file" required accept=".csv" class="form-control mb-2 mr-sm-2" />
                  </div>
                  <div class="form-group col-md-4">
                    <label class="form-label sr-only" for="csv_file">&nbsp;&nbsp;</label>
                    <button style="margin-top:28px" type="submit" name="import_csv" class="btn btn-info" id="import_csv_btn">Import CSV</button>
                    <a href="<?php echo base_url('uploads/format.csv'); ?>" download style="margin-top:28px" class="btn btn-warning" id="import_csv_btn">Download Format</a>
                  </div>
                </div>
              </form>
              <hr>
            </div>
            <div class="card-body mydiv" style="display:<?php echo $this->uri->segment(3) == 'update' ? 'block' : 'none'; ?>;">
              <form id="validation-form" action="<?php echo base_url() ?><?php echo $this->uri->segment(3) == 'update' ? 'Common/updateSubsitution/' : 'Common/addSubsitution/'; ?>" method="post">

                <?php if ($this->uri->segment(3) == 'update') { ?>
                  <input type="hidden" name="id" value="<?php echo $this->uri->segment(4); ?>">
                  <input type="hidden" name="retpath" value="<?php echo $this->uri->segment(1) . '/Subsitution'; ?>">
                <?php } else { ?>
                  <input type="hidden" name="retpath" value="<?php echo $this->uri->uri_string(); ?>">

                <?php } ?>
                <div class="row">
                  <div class="form-group col-md-3 col-sm-12">
                    <label class="form-label sr-onl" for="name">Word for</label>
                    <input list="word_for_list" name="word_for" placeholder="Enter word for" class="form-control" type="text" id="word_for" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->word_for : ''; ?>" required>
                    <datalist id="word_for_list">
                      <?php
                      $allwordfor = $this->mm->getDataByOWG('word_for', 'ASC', ['id !=' => 0], 'word_for', 'tbl_subsitution');
                      printArray($allwordfor);
                      foreach ($allwordfor as $row) {
                      ?>
                        <option value="<?php echo $row->word_for; ?>">
                        <?php } ?>
                    </datalist>
                  </div>
                  <div class="form-group col-md-3">
                    <label class="form-label " for="word">Word</label>
                    <input type="text" class="form-control mb-2 mr-sm-2" id="word" name="word" placeholder="Enter word Name" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->word : ''; ?>">
                  </div>
                  <div class="form-group col-md-12 col-sm-12">
                    <label class="form-label" for="phrase">Phrase</label>
                    <textarea cols="6" class="form-control" name="phrase" placeholder="Type here"><?php echo $this->uri->segment(3) == 'update' ? $rec->phrase : ''; ?></textarea>
                  </div>
                  <div class="form-group col-md-12">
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
        </div>
      </div>
    <?php } ?>
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-body">
            <form action="<?php echo base_url($this->uri->segment(1) . '/Subsitution'); ?>" method="get">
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
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Subsitution</h5>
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
            <!-- <div style="float:right;" class="mb-0">
              <input onkeyup="myNewF()" type="text" id="myInput" placeholder="Search" class="form-control mb-2 mr-sm-2 select2">
            </div> -->
          </div>
          <div class="card-body">
            <table id="" class="table table-striped" style="width:100%">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Word</th>
                  <th>Word For</th>
                  <th>Phrase</th>
                  <?php if ($this->uri->segment(1) != 'Student') { ?>
                    <th>Action</th>
                  <?php } ?>
                </tr>
              </thead>
              <tbody>
                <?php
                if (isset($_GET['search'])) {
                  $key = $_GET['search'];
                  $wd = '(word like "%' . $key . '%" or word_for like "%' . $key . '%")';
                } else {
                  $wd['id !='] = 0;
                }
                $tbl = 'tbl_subsitution';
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
                  <tr id="row<?php echo $row->id; ?>">
                    <td><?php echo $i;
                        $i++; ?></td>
                    <td><?php echo $row->word; ?></td>
                    <td><?php echo $row->word_for; ?></td>
                    <td><?php echo $row->phrase; ?></td>
                    <?php if ($this->uri->segment(1) != 'Student') { ?>
                      <td>
                        <a onclick="DeleteAjax('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>

                        <a href="<?php echo base_url($this->uri->segment(1) . "/Subsitution"); ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
                      </td>
                    <?php } ?>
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
  function DeleteAjax(id) {
    var tbl = 'tbl_subsitution';
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Common/DeleteAjax",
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
  $(document).ready(function() {
    $('#import_csv').on('submit', function(event) {
      event.preventDefault();
      $.ajax({
        url: "<?php echo base_url(); ?>Common/importSubsitution",
        method: "POST",
        data: new FormData(this),
        contentType: false,
        cache: false,
        processData: false,
        beforeSend: function() {
          $('#import_csv_btn').html('Importing...');
        },
        success: function(data) {
          $('#import_csv')[0].reset();
          $('#import_csv_btn').attr('disabled', false);
          $('#import_csv_btn').html('Import Done');
          location.reload(true);
        }
      })
    });
  });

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