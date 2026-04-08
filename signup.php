
<?php 
    include 'header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>SING UP</title>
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
<style>
.error {
    color: red;
    font-size: 13px;
    margin-top: 15px;
    display: block;
}

input.error-border {
    border: 1px solid red;
}
</style>
<body>
    <!-- sign-up Start -->
    <div class="container-fluid">
        <h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4"><span class="bg-secondary pr-3">Register</span></h2>
        <div class="row px-xl-5">
            <div class="col-lg-7 mb-5">
                <div class="contact-form bg-light p-30">
                    <div id="success"></div>
                    <form method="post" action="register2.php" onsubmit="return validateForm()" novalidate>

                        <div class="control-group">
                            <input type="text" name="name" class="form-control" id="name" placeholder="Your Name">
                            <span class="error" id="nameError"></span>
                        </div>

                        <div class="control-group">
                            <input type="email" name="email" class="form-control" id="email" placeholder="Your Email">
                            <span class="error" id="emailError"></span>
                        </div>

                        <div class="control-group">
                            <input type="text" name="phone" class="form-control" id="phone" placeholder="Your Mobile">
                            <span class="error" id="phoneError"></span>
                        </div>

                        <div class="control-group">
                            <input type="password" name="password" class="form-control" id="password" placeholder="Your password">
                            <span class="error" id="passwordError"></span>
                        </div>

                        <div class="control-group">
                            <input type="text" name="address" class="form-control" id="address" placeholder="Your address">
                            <span class="error" id="addressError"></span>
                        </div>

                        <button name="register" class="btn btn-primary py-2 px-4" type="submit">Register</button>

                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- sign-up End -->
    
</body>
<script>
function validateForm() {

    let valid = true;

    let name = document.getElementById("name");
    let email = document.getElementById("email");
    let phone = document.getElementById("phone");
    let password = document.getElementById("password");
    let address = document.getElementById("address");

    let phoneRegex = /^[6-9]\d{9}$/;
    let nameRegex = /^[A-Za-z ]+$/;

    // reset
    document.querySelectorAll(".error").forEach(e => e.innerText = "");
    document.querySelectorAll("input").forEach(i => i.classList.remove("error-border"));

    // Name
    if (name.value.trim() === "" || !nameRegex.test(name.value)) {
        document.getElementById("nameError").innerText = "Enter valid name (letters only)";
        name.classList.add("error-border");
        valid = false;
    }

    // Email
    if (email.value.trim() === "") {
        document.getElementById("emailError").innerText = "Email is required";
        email.classList.add("error-border");
        valid = false;
    }

    // Phone
    if (!phoneRegex.test(phone.value.trim())) {
        document.getElementById("phoneError").innerText = "Please enter a valid 10-digit Indian mobile number.";
        phone.classList.add("error-border");
        valid = false;
    }

    // Password
    if (password.value.length < 8) {
        document.getElementById("passwordError").innerText = "Password must be at least 8 characters.";
        password.classList.add("error-border");
        valid = false;
    }

    // Address
    if (address.value.trim().length < 5) {
        document.getElementById("addressError").innerText = "Enter valid address";
        address.classList.add("error-border");
        valid = false;
    }

    return valid;
}
</script>
</html>
<?php
    include 'footer.php';
?>