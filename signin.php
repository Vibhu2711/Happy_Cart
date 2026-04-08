<?php 
    include 'header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>SIG IN</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">  

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">

    <link rel="shortcut icon" href="favicon.ico" />
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>
    <!-- sign-in Start -->
    <div class="container-fluid">
        <h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4"><span class="bg-secondary pr-3">Login</span></h2>
        <div class="row px-xl-5">
            <div class="col-lg-7 mb-5">
                <div class="contact-form bg-light p-30">
                    <div id="success"></div>
                    <form method="post" action="welcomeuser.php" name="sentMessage" novalidate="novalidate">
                        
                        <?php
                            if(isset($_SESSION['msg1']))
                            {
                            ?>
                            <div class="alert alert-danger">
                                <strong><?php echo $_SESSION['msg1'];?></strong>
                            </div>
                            <?php
                            }
                            unset($_SESSION['msg1']);
                            ?>

                        <div class="control-group">
                            <input name="phone" type="text" class="form-control" id="Mobile" 
                            placeholder="Your Mobile"
                            required
                            pattern="[6-9]{1}[0-9]{9}"
                            title="Mobile number must be 10 digits and start with 6, 7, 8, or 9" />
                            <p class="help-block text-danger"></p>
                        </div>

                        <div class="control-group">
                            <input name="password" type="password" class="form-control" id="password" 
                            placeholder="Your password"
                            required
                            minlength="8"
                            title="Password must be at least 8 characters" />
                            <p class="help-block text-danger"></p>
                        </div>

                        <div class="control-group">
					        <div class="g-recaptcha" data-sitekey="6Lfv950sAAAAAPLGseF-KGwkZgGACGX7YpSsE7to"></div>
				        </div>  
                        <div class="control-group">
                            <div class="form-group">
                                <a href="forgot.php">forget Password?</a>
                            </div>
                        </div>
                        
                        <div>
                            <button name="login" class="btn btn-primary py-2 px-4" type="submit" id="sendMessageButton">login</button>
                        </div>
                        <div class="control-group">
                            <p></p>
                            <p>Don"t have account ? 	
                                <a href="signup.php">Register</a>
                            </p>
                    </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-5 mb-5">
               
            </div>
        </div>
    </div>
    <!-- sign-in End -->
</body>
<script>
document.querySelector("form").addEventListener("submit", function(e) {

    let phone = document.getElementById("Mobile").value.trim();
    let password = document.getElementById("password").value.trim();

    let phoneRegex = /^[6-9]\d{9}$/;

    if (!phoneRegex.test(phone)) {
        alert("Mobile number must be 10 digits and start with 6, 7, 8, or 9");
        e.preventDefault();
        return;
    }

    if (password.length < 8) {
        alert("Password must be at least 8 characters");
        e.preventDefault();
        return;
    }

});
</script>
</html>
<?php
    include 'footer.php';
?>