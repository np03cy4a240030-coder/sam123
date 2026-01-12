<?php
$host = "localhost";
$dbname = "library_db";
$user = "root";
$pass = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Database connected successfully";
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
<?php
$host="localhost";
$dbname="samsad";
$user="root";
$pass="";
try{
    $con= new PDO("mysql:host=$host;dbname=$dbname",
$user, $pass);
    $con->setAttribute(PDO::ATTR_ERRMODE, PDO:: ERRMODE_EXCEPTION);
}
?>
<?php
$host="localhost";
$dbname="samy";
$user="root";
$pass="";
try{
    $conn= new PDO("mysql:host=$host;dbname=$dbname",$user,$pass);
    $con->setAttribute(PDO::ATTR_ERRMODE,PDO:: ERRMODE_EXCEPTION);
} catch(PDOException $e){
    die("connection failed:" . $->getMessage());
}
?>