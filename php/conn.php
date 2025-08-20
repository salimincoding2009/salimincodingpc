<?php
$host = "localhost";
$user = "root";
$pass = "";
$con = mysql_connect($host,$user,$pass) or die ("could not connect to local host");
mysql_select_db("signdb",$con) or die ("could not connect to Db");
$name = $_POST['fname'];
$email = $_POST['email'];
$password = $_POST['password'];
if($name == "" || $email ==""|| $password ==""){
    echo "Oops!all field are required.";
}else{
    $record = "INSERT INTO signtbl(fname,email,password) values ('$name','$sex','$password')";
    $result = mysql_query($record) or die ("could not execute query.");
    if(ISSET($result)){
        echo "FULL NAME: " . $name . "<br/>";
        echo "GENDER: " . $email. "<br/>";
        echo "PASSWORD: " . $password . "<br/>";
    }
}

?>