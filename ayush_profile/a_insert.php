<?php 

include('connect.php');

$pname     = $_POST['name'] ?? '';
$psurname  = $_POST['surname'] ?? '';
$pemail    = $_POST['email'] ?? '';
$pgender   = $_POST['gender'] ?? '';
$pcity     = $_POST['city'] ?? '';
$ppassword = $_POST['password'] ?? '';
$pimg      = $_POST['img'] ?? '';

if(
    $pname=="" || 
    $psurname=="" || 
    $pemail=="" || 
    $pgender=="" || 
    $pcity=="" || 
    $ppassword=="" || 
    $pimg==""
){
    echo '0';   // missing data
}
else{
    $query = "INSERT INTO ayush_profile
    (name, surname, email, gender, city, password, img)
    VALUES
    ('$pname', '$psurname', '$pemail', '$pgender', '$pcity', '$ppassword', '$pimg')";

    if(mysqli_query($con,$query)){
        echo '1';   // success
    }else{
        echo '2';   // db error
    }
    print_r($_POST);
}

?>