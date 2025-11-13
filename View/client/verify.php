<?php
require_once("../../Model/donation.php");
require_once('../../Controller/donationcontroller.php');

session_start();
include_once "../client/top_codr.php";

// Automatically process the donation without verification
if (isset($_SESSION['verflag']) && $_SESSION['verflag'] == 1) {
    $don = new donation();
    $obj = new donationcontroller();

    $don->setName($_SESSION["name"]);
    $don->setPhone($_SESSION["number"]);
    $don->setEmail($_SESSION["email"]);
    $don->setAmount($_SESSION["amount"]);
    $don->setPaymentmethod($_SESSION["payment_method"]);
    $don->setPaymentplan($_SESSION["paymentplan"]);
    $don->setAddress($_SESSION["address"]);
    $don->setProject_id($_SESSION["proj_id"]);
    $don->setOrgId($_SESSION["org_id"]);
    $don->setUser_id($_SESSION["userId"]);

    $obj->donate($don);
    $_SESSION['verflag'] = 0;
    $_SESSION['donationcompleted'] = 1;

    // Display success message
    echo '<div class="container">
        <div class="alert alert-success alert-dismissible fade in" style="margin-top:20px">
            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
            <strong>Success!</strong> Your donation has been processed successfully.
        </div>
    </div>';

    // Redirect to project page after a short delay
    echo '<script>
        setTimeout(function() {
            window.location.href = "project.php";
        }, 3000);
    </script>';
} else {
    // If verflag is not set, redirect to the payment page
    header("Location: payment.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.0.2/css/bootstrap.min.css" rel="stylesheet">
    <title>Donation Processed</title>
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">Thank you for your donation!</h1>
        <p class="text-center">Your generosity is greatly appreciated.</p>
    </div>
</body>
</html>