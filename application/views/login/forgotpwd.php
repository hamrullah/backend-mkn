<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>ASTRID - JPL</title>
  <link rel="icon" href="<?php echo base_url(); ?>assets/image/bulok/bansos_icon_t.png">
  <!-- Tell the browser to be responsive to screen width -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/testing/plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/testing/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/testing/dist2/css/adminlte.min.css">
  <!-- Google Font: Source Sans Pro -->
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
  <link href='https://fonts.googleapis.com/css?family=Poppins' rel='stylesheet'>
  <style>
    body {
      font-family: 'Poppins';
    }

    #logo {
      max-width: 250px;
      margin: 2vw 0 6vh 2vw;
    }

    #bansos-logo {
      max-width: 350px;
      display: block;
      margin: 1vh auto;
    }

    #login-box {
      width: 50%;
      text-align: center;
    }

    #div-login-form {
      text-align: left;
      margin: auto;
      display: inline-block;
    }

    label {
      margin-left: 1em;
    }

    input {
      border-bottom: none;
      padding-top: 1em;
    }

    .input-box {
      position: relative;
      border-radius: 0.5em;
      border: solid 2px #F2F2F2;
      width: 100%;
      padding: 1em 1em;
      margin: 0 auto 1vh;
    }

    h6 {
      color: #BCBCBC;
      margin-bottom: 2vh;
    }

    #check-remember {
      width: auto;
    }

    #btn-login {
      max-width: 200px;
      width: 100%;
      background-color: #2DBAC3;
      color: #fff;
      border: none;
      border-radius: 0.25em;
      padding: 1em 0;
      font-size: 1em;
      float: right;
    }

    #arrow {
      position: absolute;
      top: 50%;
      right: 50%;
      transform: translate(50%, -50%);
      max-width: 70px;
      width: 5vw;
      filter: drop-shadow(6px 6px 7px rgba(0, 0, 0, 0.5));
    }

    #background-right {
      position: absolute;
      top: 0;
      right: 0;
      width: 50%;
      height: 100%;
      object-fit: cover;
    }

    #footer {
      position: absolute;
      bottom: 0;
      text-align: right;
      width: 100%;
      color: #BCBCBC;
    }

    #footer hr {
      height: 1em;
      color: #ECC114;
      background-color: #ECC114;
      margin: 0;
    }

    @media only screen and (max-width: 600px) {
      #background-right {
        display: none;
      }

      #arrow {
        display: none;
      }

      #login-box {
        width: 100%;
        padding: 0 4vw;
      }
    }
  </style>

</head>

<body style="overflow:hidden;">
  <img id="logo" src="<?php echo base_url(); ?>assets/image/bulok/logo_jpl.png" />
  <div id="login-box">
    <img id="bansos-logo" src="<?php echo base_url(); ?>assets/image/bulok/bansos_logo.png" />
    <div id="div-login-form">
      <h1>Selamat Datang kembali!</h1>
      <h6>Silahkan masuk dalam akun anda.</h6>
      <div class=" mb-2">
        <?php echo $this->session->flashdata('notice'); ?>
      </div>
      <form action="<?php echo base_url('Login/send') ?>" method="post" id="login-form" autocomplete="off">
        <div class="input-box">
          <label for="username">Email</label>
          <input type="email" style="width:480px" name="email_penerima" placeholder="Masukkan Email" />
        </div>

        <div>
          <button type="submit" id="btn-login"><b>Submit</b></button>
        </div>
      </form>
    </div>
  </div>
  <img id="background-right" src="<?php echo base_url(); ?>assets/image/bulok/background_kanan.png" />
  <img id="arrow" src="<?php echo base_url(); ?>assets/image/bulok/panah_kuning.png" />
  <div id="footer">
    <span>Copyright &copy; 2023 <?= getenv('NAME_APPS') ?>. All right reserved&nbsp;&nbsp;</span>
    <hr />
  </div>
  <!-- jQuery -->
  <script src="<?php echo base_url(); ?>assets/testing/plugins/jquery/jquery.min.js"></script>
  <!-- Bootstrap 4 -->
  <script src="<?php echo base_url(); ?>assets/testing/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <!-- AdminLTE App -->
  <script src="<?php echo base_url(); ?>assets/testing/dist2/js/adminlte.min.js"></script>


</body>

</html>