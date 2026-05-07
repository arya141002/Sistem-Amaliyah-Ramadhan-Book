<!DOCTYPE html>
<html lang="en">

<head>
    <title>Amaliah Ramadhan CIS</title>
    <!-- HTML5 Shim and Respond.js IE10 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 10]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
      <![endif]-->
      <!-- Meta -->
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
      <meta http-equiv="X-UA-Compatible" content="IE=edge" />

      <meta name="keywords" content="bootstrap, bootstrap admin template, admin theme, admin dashboard, dashboard template, admin template, responsive" />
      <meta name="author" content="Codedthemes" />
      <!-- Favicon icon -->

      <link rel="icon" href="<?= BASEURLKU?>material/images/favicon.ico" type="image/x-icon">
      <!-- Google font-->
      <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700" rel="stylesheet">
      <!-- Required Fremwork -->
      <link rel="stylesheet" type="text/css" href="<?= BASEURLKU?>material/css/bootstrap/css/bootstrap.min.css">
      <!-- waves.css -->
      <link rel="stylesheet" href="<?= BASEURLKU?>material/pages/waves/css/waves.min.css" type="text/css" media="all">
      <!-- themify-icons line icon -->
      <link rel="stylesheet" type="text/css" href="<?= BASEURLKU?>material/icon/themify-icons/themify-icons.css">
      <!-- ico font -->
      <link rel="stylesheet" type="text/css" href="<?= BASEURLKU?>material/icon/icofont/css/icofont.css">
      <!-- Font Awesome -->
      <link rel="stylesheet" type="text/css" href="<?= BASEURLKU?>material/icon/font-awesome/css/font-awesome.min.css">
      <!-- Style.css -->
      <link rel="stylesheet" type="text/css" href="<?= BASEURLKU?>material/css/style.css">
      <script type="text/javascript" src="<?= BASEURLKU?>material/js/jquery/jquery.min.js "></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
      <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
  </head>

  <body themebg-pattern="theme1">
  <!-- Pre-loader start -->
  <div class="theme-loader">
      <div class="loader-track">
          <div class="preloader-wrapper">
              <div class="spinner-layer spinner-blue">
                  <div class="circle-clipper left">
                      <div class="circle"></div>
                  </div>
                  <div class="gap-patch">
                      <div class="circle"></div>
                  </div>
                  <div class="circle-clipper right">
                      <div class="circle"></div>
                  </div>
              </div>
              <div class="spinner-layer spinner-red">
                  <div class="circle-clipper left">
                      <div class="circle"></div>
                  </div>
                  <div class="gap-patch">
                      <div class="circle"></div>
                  </div>
                  <div class="circle-clipper right">
                      <div class="circle"></div>
                  </div>
              </div>

              <div class="spinner-layer spinner-yellow">
                  <div class="circle-clipper left">
                      <div class="circle"></div>
                  </div>
                  <div class="gap-patch">
                      <div class="circle"></div>
                  </div>
                  <div class="circle-clipper right">
                      <div class="circle"></div>
                  </div>
              </div>

              <div class="spinner-layer spinner-green">
                  <div class="circle-clipper left">
                      <div class="circle"></div>
                  </div>
                  <div class="gap-patch">
                      <div class="circle"></div>
                  </div>
                  <div class="circle-clipper right">
                      <div class="circle"></div>
                  </div>
              </div>
          </div>
      </div>
  </div>
  <!-- Pre-loader end -->

    <section class="login-block">
        <!-- Container-fluid starts -->
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <!-- Authentication card start -->

                        <form class="md-float-material form-material">
                            <div class="text-center">
                                <img src="<?= BASEURLKU?>CIS_Logo_no_shadow.png" alt="logo.png" style="width: 100px">
                            </div>
                            <div class="auth-box card">
                                <div class="card-block">
                                    <div class="row m-b-20">
                                        <div class="col-md-12">
                                            <h3 class="text-center">Sign In</h3>
                                        </div>
                                    </div>
                                    <div class="form-group form-primary">
                                        <input type="text" id="username" name="username" class="form-control">
                                        <span class="form-bar"></span>
                                        <label class="float-label">Username</label>
                                    </div>
                                    <div class="form-group form-primary">
                                        <input type="password" id="password" name="password" class="form-control">
                                        <span class="form-bar"></span>
                                        <label class="float-label">Password</label>

                                        <span id="togglePassword" 
                                            style="position: absolute; right: 10px; top: 10px; cursor: pointer;">
                                            👁
                                        </span>
                                    </div>
                                    <div class="row m-t-25 text-left">
                                        <div class="col-12">
                                            <div class="checkbox-fade fade-in-primary d-">
                                                <label>
                                                    <input type="checkbox" id="remember" name="remember" value="1">
                                                    <span class="cr"><i class="cr-icon icofont icofont-ui-check txt-primary"></i></span>
                                                    <span class="text-inverse">Remember me</span>
                                                </label>
                                            </div>
                                            <div class="forgot-phone text-right f-right">
                                                <a href="auth-reset-password.html" class="text-right f-w-600"> Forgot Password?</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row m-t-30">
                                        <div class="col-md-12">
                                            <button type="button" id="btnLogin" onclick="login()" class="btn btn-primary btn-md btn-block waves-effect waves-light text-center m-b-20">Sign in</button>
                                        </div>
                                        <div id="error" style="color:red; margin-top:10px;"></div>
                                    </div>
                                    <hr/>
                                    <div class="row">
                                        <div class="col-md-10">
                                            <p class="text-inverse text-left m-b-0">Thank you.</p>
                                            <p class="text-inverse text-left"><a href="/"><b>Back to website</b></a></p>
                                        </div>
                                        <div class="col-md-2">
                                            <img src="<?= BASEURLKU?>material/images/auth/Logo-small-bottom.png" alt="small-logo.png">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <!-- end of form -->
                </div>
                <!-- end of col-sm-12 -->
            </div>
            <!-- end of row -->
        </div>
        <!-- end of container-fluid -->
    </section>
<script type="text/javascript" src="<?= BASEURLKU?>material/js/jquery-ui/jquery-ui.min.js "></script>
<script type="text/javascript" src="<?= BASEURLKU?>material/js/popper.js/popper.min.js"></script>
<script type="text/javascript" src="<?= BASEURLKU?>material/js/bootstrap/js/bootstrap.min.js "></script>
<!-- waves js -->
<script src="<?= BASEURLKU?>material/pages/waves/js/waves.min.js"></script>
<!-- jquery slimscroll js -->
<script type="text/javascript" src="<?= BASEURLKU?>material/js/jquery-slimscroll/jquery.slimscroll.js"></script>
<script type="text/javascript" src="<?= BASEURLKU?>material/js/common-pages.js"></script>
<script>
    $(document).ready(function(){
        let invalidChars = ["'", '"', ";", "--", "#", "=", "\\", "*", "(", ")", "{", "}", "<", ">"];
        $("#username, #password").on("keypress", function(e){
            let ch = String.fromCharCode(e.which);
            if(invalidChars.includes(ch)){
                toastr.warning("Karakter tidak diperbolehkan!");
                e.preventDefault();
            }
        });
        $("#username, #password").on("paste", function(e){
            let pasteData = (e.originalEvent || e).clipboardData.getData('text');
            for (let bad of invalidChars){
                if(pasteData.includes(bad)){
                    toastr.warning("Teks mengandung karakter tidak valid!");
                    e.preventDefault();
                    return false;
                }
            }
        });
    });
    document.getElementById("togglePassword").addEventListener("click", function () {
        let passwordField = document.getElementById("password");
        let type = passwordField.getAttribute("type") === "password" ? "text" : "password";
        passwordField.setAttribute("type", type);

        // Ubah ikon
        this.textContent = type === "password" ? "👁" : "🙈";
    });

    function login(){
        let username = $('#username').val();
        let password = $('#password').val();
        let remember = $('#remember').is(':checked');

        if(!username){
            toastr.error('Username wajib diisi!');
            return false;
        }
        if(!password){
            toastr.error('Password wajib diisi!');
            return false;
        }

        $.ajax({
            url: "<?= BASEURLKU;?>login",
            type: "POST",
            data: {
                username: username,
                password: password,
                remember: remember
            },
            dataType: "json",
            beforeSend: function(){
                $('#btnLogin')
                    .prop('disabled', true)
                    .html('<i class="fa fa-spinner fa-spin"></i> Loading...');
            },
            success: function(response){
                if(response.status == '001'){
                    toastr.success(response.message);
                    $('#btnLogin')
                        .prop('disabled', true)
                        .html('Login');
                    setTimeout(function(){
                        window.location.href = response.redirect;
                    }, 1500);
                } else {
                    toastr.error(response.message);
                     $('#btnLogin')
                        .prop('disabled', false)
                        .html('Login');
                }
            }, error: function(response){
                console.log(response);
            }
        })

        // toastr.success('Login berhasil!');
    }
</script>
</body>

</html>
