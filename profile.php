<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body style="background-color: pink;">
    
</body>
</html>


<?php

echo "output";


$name = $_POST["fname"];
$age = $_POST['age'];
$course = $_POST['course'];
$email = $_POST['email'];

$gender = $_POST["gender"];
$hubbies = $_POST['hubbies'];
$bio = $_POST['biography'];
$img = $_POST['file'];

echo" <h2>hello i am {$name}</h2><br>";
echo"<h2>I am {$age} years old</h2><br>";
echo"
<h2>Studying {$course}</h2><br>";
echo"
<h2>MY email is {$emailZ}</h2><br>";
echo"
<h2>My gender is {$gender}</h2><br>";
echo"
<h2>And my hubbies are {$hubbies}</h2><br>";
echo"
<h2>My bio {$bio}</h2><br>";
echo "<button><a href='index.php'>go back</a></button>
";
?>