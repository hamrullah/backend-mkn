<!DOCTYPE html>
<html>
<?php $this->load->library('session'); ?>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>iBAPANG - 2024</title>
  <link rel="icon" href="<?php echo base_url(); ?>assets/image/bulok/bansos_icon_t.png">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/testing/plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Tempusdominus Bbootstrap 4 -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/testing/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/testing/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- JQVMap -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/testing/plugins/jqvmap/jqvmap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/testing/dist/css/adminlte.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/testing/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/testing/plugins/daterangepicker/daterangepicker.css">
  <!-- summernote -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/testing/plugins/summernote/summernote-bs4.css">
  <!-- Google Font: Source Sans Pro -->
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">

  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/jquery-ui.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/testing/plugins/select2/css/select2.min.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/testing/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
  <link href='https://fonts.googleapis.com/css?family=Poppins' rel='stylesheet'>
  <style>
    body {
      font-family: 'Poppins';
      font-size: small;
    }

    .table_color {
      background: #2dbac3;
      color: white;
      font-family: 'Poppins';
      font-size: small;
    }
    .elevation-4 {
      box-shadow: 0 0px 0px rgba(0, 0, 0, 0.25), 0 0px 0px rgba(0, 0, 0, 0.22) !important;
    }
    .btn-color-1{
        background: #2dbac3; color:white;
        border-radius: 6px;
    }
    [class*=sidebar-light-] .nav-sidebar>.nav-item.menu-open>.nav-link, [class*=sidebar-light-] .nav-sidebar>.nav-item:hover>.nav-link{
      background-color:rgb(178 229 232 / 100%);
      color:#212529;
    }
    .bottomleft {
      position: absolute;
      bottom: 15px;
      left: 25px;
      font-size: 18px;
      z-index: 999;
    }
    .bottomleft:hover {
      display: none;
      z-index: -1;
      visibility: hidden;
    }
  </style>
</head>
 
<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed">
  <div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-dark navbar-light" style="position: fixed; right: 0; left: 0; top: 0; z-index: 1030;">
      <!-- Left navbar links -->
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
        </li>
      </ul>
      <ul class="navbar-nav ml-auto">
        <!-- Notifications Dropdown Menu -->
        <li class="nav-item dropdown" id="get-list">
          <span class="nav-link" data-toggle="dropdown" href="#" id="bell-notification" style="cursor: pointer;">
            <i class="far fa-bell"></i>
            <a class="badge badge-warning navbar-badge" href="#" id="badge-notification" style="cursor: pointer;"></a>
          </span>
          <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
            <div id="div_list">
            </div>
            </a>
            <div class="dropdown-divider"></div>
            <a href="<?php echo base_url('Notification'); ?>" class="dropdown-item dropdown-footer">See All Notifications</a>
          </div>
        </li>

        <li class="nav-item dropdown" style="margin-right: 10px;">
          <a class="nav-link" data-toggle="dropdown" href="#">

            <?php if ($this->uri->segment(1) == "Profile") {
              echo '<i class="fas fa-user mr-2 text-primary"></i> <span class="text-primary">' . $this->session->userdata('name') . '</span>';
            } else {
              echo '<i class="fas fa-user mr-2"></i>' . $this->session->userdata('name');
            }  ?>
          </a>
          <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="border: 1px solid;">
            <!-- <a href="<?php echo base_url('Profile/') ?>" class="dropdown-item">
              Profile
            </a> -->
            <div class="dropdown-divider"></div>
            <a href="<?php echo base_url('Login/logout'); ?>" class="dropdown-item">
              Signout
            </a>
          </div>
        </li>

      </ul>
    </nav>
    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-light-primary elevation-4">
      <!-- Brand Logo -->
      <a href="#" class="brand-link" style="background-color: #343a40; border: 0; text-align:center;">
        <img src="<?php echo base_url(); ?>assets/image/logo/bansos_logo_putih.png" alt="Bansos Logo" height="26px" width="auto">

      </a>
      <?php
      $role = $this->session->userdata('role');
      $menu_list = $this->session->userdata('menu');
      ?>
      <!-- Sidebar -->
      <br>
      <div class="sidebar">
        <!-- Sidebar Menu -->
        <style>
          .nav-link {
            padding: .5rem 0.4rem;
          }
        </style>
        <nav class="mt-2">
          <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false" style="font-weight: bold;">
            <?php $in_main_menu = 0;
            foreach ($menu_list as $menu) {
              if ($menu->is_parent == '1' && $menu->module_url != '') {
                if ($in_main_menu == 1) {
                  echo '</ul></li>';
                  $in_main_menu = 0;
                }
                echo '<li class="nav-item">
                <a href="' . base_url() . $menu->module_url . '" class="nav-link ' . ($this->uri->segment(1) == $menu->module_url ? 'active' : '') . '">
                <img src="'. base_url().'assets/image/icon/'.$menu->icon.'" alt="Logo" height="12px" width="auto">&nbsp;&nbsp;&nbsp;

                  <p>' . $menu->module_name . '</p>
                </a>
              </li>';
              } else if ($menu->is_parent == '0') {
                $in_main_menu = 1;
                echo '<li class="nav-item">
                <a href="' . base_url() . $menu->module_url . '" class="nav-link ' . ($this->uri->segment(1) == $menu->module_url ? 'active' : '') . '">
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<p>' . $menu->module_name . '</p>
                </a>
              </li>';
              } else {
                if ($in_main_menu == 1) {
                  echo '</ul></li>';
                  $in_main_menu = 0;
                }
                echo '<li class="nav-item has-treeview">
                <a href="' . base_url() . $menu->module_url . '" class="nav-link ' . ($this->uri->segment(1) == $menu->module_url ? 'active' : '') . '">
                <img src="'. base_url().'assets/image/icon/'.$menu->icon.'" alt="Logo" height="12px" width="auto">&nbsp;&nbsp;&nbsp;
                  <p>' . $menu->module_name . '</p><i class="right fas fa-angle-left"></i>
                </a>
              <ul class="nav nav-treeview">';
              }
            } ?>
          </ul>
          <!-- /.sidebar-menu -->
        </nav>
        
        <!-- /.sidebar -->
      </div>
      <div class="bottomleft">
        
        <img class="logo" src="<?php echo base_url(); ?>assets/image/logo_expedisi/<?php print_r($_SESSION['logo_url']); ?>_menu.png" width="180px"/>
        </div>
    </aside>

    <div class="content-wrapper">
      <div id="overlay" style="display:none;">
        <div class="loader">Loading...</div>
        <!-- <div class="spinner"></div> -->
        <br />
        Loading...
      </div>
      <div style="border: 0; height:0px;"></div>
      <?php $this->load->view($content); ?>
    </div>
    <div>

      <!-- /.content-wrapper -->
      <footer class="main-footer">
        <strong>Copyright &copy; 2020-2024 <a href="#"><?= getenv('NAME_APPS') ?></a></strong>
        All right reserved.
        <div class="float-right d-none d-sm-inline-block">
          <b>Version</b>2.0.0
        </div>
      </footer>

    </div>
    <!-- ./wrapper -->

    <!-- jQuery -->
    <!-- <script src="<?php echo base_url(); ?>assets/testing/plugins/jquery/jquery.min.js"></script> -->
    <!-- jQuery UI 1.11.4 -->

    <script src="<?php echo base_url(); ?>assets/testing/plugins/jquery-ui/jquery-ui.min.js"></script>


    <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
    <script>
      $.widget.bridge('uibutton', $.ui.button)
    </script>
    <!-- Bootstrap 4 -->
    <script src="<?php echo base_url(); ?>assets/testing/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- Sparkline -->
    <script src="<?php echo base_url(); ?>assets/testing/plugins/sparklines/sparkline.js"></script>
    <!-- JQVMap -->
    <script src="<?php echo base_url(); ?>assets/testing/plugins/jqvmap/jquery.vmap.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/testing/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
    <!-- jQuery K<?php echo base_url(); ?>assets/testing/ob Chart -->
    <script src="<?php echo base_url(); ?>assets/testing/plugins/jquery-knob/jquery.knob.min.js"></script>
    <!-- daterangepicker -->
    <script src="<?php echo base_url(); ?>assets/testing/plugins/moment/moment.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/testing/plugins/daterangepicker/daterangepicker.js"></script>
    <!-- Tempusdominus Bootstrap 4 -->
    <script src="<?php echo base_url(); ?>assets/testing/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
    <!-- Summernote -->
    <script src="<?php echo base_url(); ?>assets/testing/plugins/summernote/summernote-bs4.min.js"></script>
    <!-- overlayScrollbars -->
    <script src="<?php echo base_url(); ?>assets/testing/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/testing/plugins/bootstrap4-duallistbox/jquery.bootstrap-duallistbox.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/testing/plugins/moment/moment.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/testing/plugins/inputmask/min/jquery.inputmask.bundle.min.js"></script>

    <script>
      $(document).ready(function() {
        $('a.nav-link.active').closest('li.has-treeview').addClass('menu-open');
        $('a.nav-link.active').closest('a.nav-link').addClass('active');
      });
    </script>
    <script type="text/javascript">
      $(document).ready(function() {
        tampil_data_barang();

        function tampil_data_barang() {

          $.ajax({

            url: '<?php echo base_url() ?>Audit/notificationWeb',
            type: 'get',
            success: function(data) {

              $('#badge-notification').text(data);


            }
          });

          setInterval(tampil_data_barang, 30000000);
        }


        $("#bell-notification").on('click', function() {
          $('#div_list').empty();

          $.ajax({

            url: '<?php echo base_url() ?>Audit/listNotificationWeb',
            type: "get",
            dataType: "json",
            success: function(response) {

              response.forEach(function(row) {
                var ket = '';
                if (row.minus == 1 && row.damage == 0) {
                  ket = ' KURANG ';
                } else if (row.minus == 0 && row.damage == 1) {
                  ket = ' RUSAK ';
                }

                $('#div_list').append('<div style="border-bottom: 1px solid #e9ecef;font-size:0.8rem;">' + row.code_bast + " " +
                  row.kelurahan + " " +
                  ket + row.difference + '</div>');

                //$('#code_bast').text(row.code_bast);
              });
            }
          });
        });
      });
    </script>

</body>

</html>