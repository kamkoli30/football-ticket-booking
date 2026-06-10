<?php

include 'connect.php';

if(isset($_POST['signup'])){
    $fName=$_POST['fName'];
    $lName=$_POST['lName'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $password=md5($password);

    $checkEmail="SELECT * FROM users WHERE email='$email'";
    $result=$conn->query($checkEmail);
    if($result->num_rows>0){
        echo "Email already exists  !";
    }
    else{
        $insetQuery="INSERT INTO users (firstName,lastName,email,password) 
                      VALUES ('$fName','$lName','$email','$password')";
            if($conn->query($insetQuery)===TRUE){
                header("Location: index.php");
            }
            else{
                echo "Error:".$conn->error;
            }
    }


}
if(isset($_POST['signIn'])){
    $email=$_POST['email'];
    $password=$_POST['password'];
    $password=md5($password);

    $sql="SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result=$conn->query($sql);
    if($result->num_rows>0){
        session_start();
        $row=$result->fetch_assoc();
        $_SESSION['email']=$row['email'];
        header("Location: homepage.php");
        exit();
    }
    else{
        echo "Not Found, Incorrect Email or Password ";
    }
}

?>
          