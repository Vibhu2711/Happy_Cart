<?php
session_start();
include 'conn.php';

$phone = trim($_POST['phone']);
$password = $_POST['password'];

if (isset($_POST['g-recaptcha-response'])) {

    $response = $_POST["g-recaptcha-response"];

    $data = [
        'secret' => '6Lfv950sAAAAACx1goQuU9dDXExuAlsZQDfnAcFS',
        'response' => $response
    ];

    $options = [
        'http' => [
            'header'  => "Content-Type: application/x-www-form-urlencoded\r\n",
            'method'  => 'POST',
            'content' => http_build_query($data)
        ]
    ];

    $context  = stream_context_create($options);
    $verify = file_get_contents('https://www.google.com/recaptcha/api/siteverify', false, $context);
    $captcha_success = json_decode($verify);

    if ($captcha_success->success == false) {
        $_SESSION['msg1'] = "Captcha incorrect!";
        header('Location: signin.php');
        exit();
    }

    // ================= LOGIN CHECK =================
    $stmt = $conn->prepare("SELECT * FROM res_customer_master WHERE custphone = ?");
    $stmt->bind_param("s", $phone);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();

        // ✅ VERIFY PASSWORD (IMPORTANT)
        if (password_verify($password, $row['custpassword'])) {

            $_SESSION['custid'] = $row["custid"];
            $_SESSION['custname'] = $row["custname"];
            $_SESSION['custphone'] = $row["custphone"];
            $_SESSION['custemail'] = $row["custemail"];
            $_SESSION['custaddress'] = $row["custaddress"];

            header("Location: index.php");
            exit();

        } else {
            $_SESSION['msg1'] = "Invalid Mobile or Password";
            header('Location: signin.php');
            exit();
        }

    } else {
        $_SESSION['msg1'] = "User not found";
        header('Location: signin.php');
        exit();
    }
}

$conn->close();
?>