<?php 
    include 'header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>CHANGE PASSWORD</title>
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
</head>
<body>
<!-- Contact Start -->
<div class="container-fluid">
    <h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4"><span class="bg-secondary pr-3">Change password</span></h2>
    <div class="row px-xl-5">
        <div class="col-lg-7 mb-5">
            <div class="contact-form bg-light p-30">
                <div id="success"></div>
                <form method="post" action="change.php" name="sentMessage" novalidate="novalidate">
                    
                    <div class="control-group">
                        <input name="phone" type="phone" class="form-control" id="Mobile" placeholder="Your Mobile"
                            required="required" data-validation-required-message="Please enter a mobile no" />
                        <p class="help-block text-danger"></p>
                    </div>
                    <div class="control-group">
                        <input name="oldpassword" type="password" class="form-control" id="password" placeholder="old password"
                            required="required" data-validation-required-message=" new password" />
                        <p class="help-block text-danger"></p>
                    </div>
                    <div class="control-group">
                        <input name="password" type="password" class="form-control" id="password" placeholder="new password"
                            required="required" data-validation-required-message=" new password" />
                        <p class="help-block text-danger"></p>
                    </div>
                    <div class="control-group">
                        <input name="npassword" type="password" class="form-control" id="password" placeholder="conform password"
                            required="required" data-validation-required-message="conform password" />
                        <p class="help-block text-danger"></p>
                    </div>
                    <div>
                        <button name="login" class="btn btn-primary py-2 px-4" type="submit" id="sendMessageButton">Submit</button>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Contact End -->
</body>
</html>
<?php
    include 'footer.php';
?>