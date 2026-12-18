<?php 
session_start();
include_once 'ydbConnectTest1213.php';
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>26.1213 index homepage</title>
    <style>
        .div1 {    margin: 1px; border: 1px solid darkblue;    }
        .par1 {    }
        #topg {    margin: 5px 15px 5px 10px; width: fit-content; background-color: bisque;  }
    </style>
</head>

<body>
    <h2 id="topg">index1213 homepage</h2>

    <div class="div1"></div>    

    <?= include 'mod2tables1213.php'; ?>


    


    <br><br>
    <div class="div1"></div>
    <?php include 'zfooter1213.php'; ?>


</body>

</html>



