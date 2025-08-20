<?php
$host = "localhost";      
$user = "root";
$pass = "";
$con = mysql_connect($host,$user,$pass) or die ("could not connect to local host");
mysql_select_db("lodb",$con) or die ("could not connect to Db");
$email = $_POST['email'];
$password = $_POST['password'];

if($email == "" || $password ==""){
    echo "Oops!all field are required.";
}else{
    $record = "INSERT INTO logtbl(email,password) values ('$email','$password')";
    $result = mysql_query($record) or die ("could not execute query.");
    if(ISSET($result)){
        echo "EMAIL: " . $email . "<br/>";
        echo "PASSWORD: " . $password. "<br/>";
        echo "success";
 
    }
}

?>