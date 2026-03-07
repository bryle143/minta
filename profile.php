 <?php
    echo "output";

    try {
        $name = $_POST["fname"];
        $age = $_POST['age'];
        $course = $_POST['course'];
        $email = $_POST['email'];

        $gender = $_POST["gender"];

        $selected_hobbies = [];

        if (isset($_POST['hubbies'])) {
            if (is_array($_POST['hubbies'])) {
                $selected_hobbies = $_POST['hubbies'];
            } else {
                $selected_hobbies = [$_POST['hubbies']];
            }
        }



        $bio = $_POST['biography'];
       
        if(isset($_FILES['file'])) {
    $file = $_FILES['file'];
    $uploadDir = 'uploads/';
    if(!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    $destination = $uploadDir . $file['name'];
}
    } catch (Exception $e) {
        $error = $e->getMessage();
    }

    ?>

 <!DOCTYPE html>

 <html lang="en">

 <head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Document</title>
     <style>
         body {
             align-items: center;
             text-align: center;
         }

         #box1 {
             display: flex;
             justify-content: center;
             margin-bottom: 100%;
             height: 120%;

         }

         #box2 {
          
             background-color:rgb(64, 224, 208);
             width: 50%;
             border-radius: 25px;
         }

         #box2>h3 {
             margin: 7px;
             padding: 10px;
         }
         ul{
            list-style-type: none;
         }
         img{
            margin-top: 20px;
            height: auto;
            width: 50%;
         }
     </style>
 </head>

 <body style="background-color:black;">
     <div id="box1">
         <div id="box2">
            <img src="<?= $destination ?>" alt="profile">
             <h3>Hello i am <?= $name ?> </h3>
             <h3>I am <?= $age ?> years old</h3>
             <h3>I currenly taking <?= $course ?></h3>
             <h3>Email : <?= $email ?></h3>
             <h3>Gender :<?= $gender ?></h3>
             <h3>My hobbies:</h3>
             <ul>
                 <?php
                    foreach ($selected_hobbies as $hub) {
                        echo "<li>" . htmlspecialchars($hub) . "</li><br>";
                    }
                    ?>
             </ul>
             <h3>Bio :</h3>
             <h3><?= $bio ?></h3>
             <button type="button"><a href="index.php">go to index</a></button>
         </div>
     </div>


 </body>

 </html>