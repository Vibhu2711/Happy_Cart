<?php
session_start();
include 'conn.php';

// Check if form submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get & sanitize data
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $addr = trim($_POST['address']);

    // ================= VALIDATIONS =================

    // Name
    if (!preg_match('/^[A-Za-z ]+$/', $name)) {
        $_SESSION['msg'] = "Name must contain only letters.";
        header("Location: signup.php");
        exit();
    }

    // Email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['msg'] = "Invalid email format.";
        header("Location: signup.php");
        exit();
    }

    // Phone (Indian)
    if (!preg_match('/^[6-9][0-9]{9}$/', $phone)) {
        $_SESSION['msg'] = "Please enter a valid 10-digit Indian mobile number.";
        header("Location: signup.php");
        exit();
    }

    // Password
    if (strlen($password) < 8) {
        $_SESSION['msg'] = "Password must be at least 8 characters.";
        header("Location: signup.php");
        exit();
    }

    // Address
    if (strlen($addr) < 5) {
        $_SESSION['msg'] = "Please enter a valid address.";
        header("Location: signup.php");
        exit();
    }

    // ================= DUPLICATE CHECK =================
    $stmt = $conn->prepare("SELECT custid FROM res_customer_master WHERE custemail = ? OR custphone = ?");
    $stmt->bind_param("ss", $email, $phone);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['msg'] = "Email or Mobile already registered.";
        header("Location: signup.php");
        exit();
    }

    // ================= PASSWORD HASH =================
    $pass = password_hash($password, PASSWORD_DEFAULT);

    // ================= INSERT =================
    $stmt = $conn->prepare("INSERT INTO res_customer_master 
    (custname, custphone, custaddress, custpassword, custemail) 
    VALUES (?, ?, ?, ?, ?)");

    $stmt->bind_param("sssss", $name, $phone, $addr, $pass, $email);

    if ($stmt->execute()) {
        $_SESSION['msg'] = "Registration successful!";
        header("Location: signin.php");
        exit();
    } else {
        $_SESSION['msg'] = "Something went wrong. Try again.";
        header("Location: signup.php");
        exit();
    }

    $stmt->close();
}

$conn->close();
?>