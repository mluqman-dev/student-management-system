<?php

$fullName = trim($_POST["fullName"]);
$email = trim($_POST["email"]);
$address = trim($_POST["address"]);
$cellNo = trim($_POST["cellNo"]);
 
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // NAME
    $fullName = ($_POST["fullName"]);
    if (empty($fullName)) {
        $errors[] = "Name is required";
    }

    elseif(!preg_match("/^[a-z A-Z-'. ]*$/", $fullName)) {
        $errors[] = "Only letters and white space allowed";
    }

    //Address
    $address = ($_POST["address"]);

    if(empty($address)){
        $errors[] = "Address is required empty Address in not allowed";
    }
    
        elseif(strlen($address) < 10 || strlen($address) > 50){
            $errors[] = "Address must be between 10 and 50 characters";
        }
        elseif (!preg_match("/^[A-Za-z0-9 ]+$/", $address)) {
            $errors[] = "Only letters, numbers and spaces are allowed";
        }
        elseif (preg_match_all("/[0-9]/", $address) > 5) {
            $errors[] = "Address can contain maximum 5 digits";
        }


    //CellNo
    $cellNo = ($_POST["cellNo"]);

    if(empty($cellNo)){
        $errors[] = "Empty cell No is not allowed";
    }
    elseif(!preg_match("/^03[0-9]{9}$/", $cellNo)){
        $errors[] = "Phone No must be exactly 11 digits like this 03XXXXXXXXX";

    }

    // EMAIL
    $email = ($_POST["email"]);
    if (empty($email)) {
        $errors[] = "Email is required";    
    }
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid Email Address"; 

}

}
?>