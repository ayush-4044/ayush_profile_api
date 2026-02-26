<?php 

    include 'connect.php';

    $id=$_POST['id']??'';
    $pname     = $_POST['name'] ?? '';
    $psurname  = $_POST['surname'] ?? '';
    $pemail    = $_POST['email'] ?? '';
    $pgender   = $_POST['gender'] ?? '';
    $pcity     = $_POST['city'] ?? '';
    $ppassword = $_POST['password'] ?? '';
    $pimg      = $_POST['img'] ?? '';


    $sql = "UPDATE ayush_profile SET 
            name='$pname',
            surname='$psurname',
            email='$pemail',
            gender='$pgender',
            city='$pcity',
            password='$ppassword',
            img='$pimg'
            WHERE id='$id'";

    if(mysqli_query($con,$sql)){
        if(mysqli_affected_rows($con) > 0){
            echo "1";   // updated successfully
        }else{
            echo "2";   // id not found / no change
        }
    }else{
        echo "3";   // database error
    }

?>