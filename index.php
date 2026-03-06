
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        
        body{
            justify-content: center;
            align-items: center;
           
        }
        form{
            margin-top: 200px;
            background-color: pink;
            
        }
        form>label,input{
            margin: 7px;
        }

    </style>

</head>
<body style="display:flex">
    <form action="profile.php" method="post" enctype="multipart/form-data">
        <label for="fname">FullName :</label>
        <input type="text" name="fname"><br>
        <label for="age">Age :</label>
        <input type="number" name="age"><br>
        <label for="course">Course :</label>   
        <input type="text" name="course"><br>
        <label for="email">Email :</label>
        <input type="email" name="email" id=""><br>
        <label for="gender">Gender :</label><br>
        <input type="radio" name="gender" value="Male">Male <br>
        <input type="radio" name="gender" value="Female">Female<br>
        <label for="hubbies">Hubbies :</label><br>
        <input type="checkbox" name="hubbies" value="basketball">basketball<br>
        <input type="checkbox" name="hubbies" value="board games">board games<br>
        <input type="checkbox" name="hubbies" value="swimming">swimming<br>
        <input type="checkbox" name="hubbies" value="soccer">soccer<br>
        <input type="checkbox" name="hubbies" value="football">football<br>
        <label for="biography">Short biography</label><br>
        <textarea name="biography"></textarea><br>
        <label for="file"></label>
        <input type="file" name="file"><br>
        <input type="submit" value="submit"><a href="profile.php">go to profile</a>
        
    
    </form><br>
    
</body>
</html>
<?php
   

?>