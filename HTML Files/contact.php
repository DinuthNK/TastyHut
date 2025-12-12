<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "tastyhutdb";

//Create Conection
$conn = mysqli_connect($servername,$username,$password,$database);

//Check Conection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
 
    $cname=mysqli_real_escape_string($conn, $_POST['cname']);
    $email=mysqli_real_escape_string($conn, $_POST['email']);
    $phone=mysqli_real_escape_string($conn, $_POST['phone']);
    $msg=mysqli_real_escape_string($conn, $_POST['msg']);

$sql=" INSERT INTO tastyhutcontactus(cname,email,phone,msg) Values('$cname' , '$email' , '$phone' ,'$msg')";

if (mysqli_query($conn, $sql) === TRUE) {
 echo "<script>alert('Message Sent Successfully')</script";
} else {

        echo "Error;" . $sql . "<br>" . mysqli_error($conn);
}
mysqli_close($conn);





?>