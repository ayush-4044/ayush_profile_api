<?php 

    include 'connect.php';

    $query="Select * from ayush_profile";
    $result=mysqli_query($con,$query);
    $response=array();

    while($row=mysqli_fetch_array($result)){
        $value["id"]=$row["id"];
        $value["pname"]=$row["name"];
        $value["psurname"]=$row["surname"];
        $value["pemail"]=$row["email"];
        $value["pgender"]=$row["gender"];
        $value["pcity"]=$row["city"];
        $value["ppassword"]=$row["password"];
        $value["pimg"]=$row["img"];
        array_push($response,$value);
        
    }

    echo json_encode($response);
    mysqli_close($con);

?>