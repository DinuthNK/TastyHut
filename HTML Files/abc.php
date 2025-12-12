<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "tastyhutdb";

//Create Conection
$conn = mysqli_connect($servername,$username,$password,$database);

//Check Conection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_erroe());
}
 
    $firstname=mysqli_real_escape_string($conn, $_POST['firstname']);
    $lastname=mysqli_real_escape_string($conn, $_POST['lastname']);
    $email=mysqli_real_escape_string($conn, $_POST['email']);
    $pass=mysqli_real_escape_string($conn, $_POST['pass']);

$sql=" INSERT INTO tastyhutusers(firstname,lastname,email,pass) Values('$firstname' , '$lastname' , '$email' ,'$pass')";

if (mysqli_query($conn, $sql) === TRUE) {
 echo "<script>alert('Signup Successfully');windows.location.href='signup.php';</script";
} else {

        echo "Error;" . $sql . "<br>" . mysqli_error($conn);
}
mysqli_close($conn);





?>