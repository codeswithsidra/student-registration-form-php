
<?php 

$servername = "localhost";
$username = "root";
$password = "";
$dbname= "student_registration_form";


if ($conn = mysqli_connect($servername, $username, $password, $dbname)) {
    echo "";
} else {
    echo "connection failed". mysqli_connect_error();
}




?>