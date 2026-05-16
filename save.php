<?php

include 'db.php';


$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$age = $_POST['age'];
$gender = $_POST['gender'];
$class = $_POST['class'];
if(isset($_POST['hobbies'])) {
    $hobbies = implode(", ", $_POST['hobbies']);
} else {
    $hobbies = "";
}
$dob = $_POST['dob'];
$image = $_FILES['profile_picture']['name'];
$tmp = $_FILES['profile_picture']['tmp_name'];

move_uploaded_file($tmp, "uploads/" . $image);
$message = $_POST['msg'];

$sql = "INSERT INTO students (name, email, password , age, gender, class, hobbies, dob, profile_picture, msg) VALUES ('$name', '$email', '$password', '$age', '$gender', '$class', '$hobbies', '$dob', '$image', '$message')";

if (mysqli_query($conn, $sql)) {
    echo "<div style='
    max-width:500px;
    margin:50px auto;
    padding:20px;
    background:#e8f9f0;
    border:1px solid #2ecc71;
    border-radius:10px;
    text-align:center;
    font-family:Arial;
'>
    <h2 style='color:#2ecc71; margin-bottom:10px;'>
        Form Submitted Successfully
    </h2>
    <p style='color:#2c3e50; font-size:16px;'>
        Thank you <b>$name</b>, your registration has been completed successfully.
    </p>
</div>";

} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}

mysqli_close($conn);
?>