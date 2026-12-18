<?php ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <div class="div1">
        <p style="padding-left: 1px;">
            <b>CREATE TABLE</b> <i>autos</i> (   <br>
            <i>auto_id</i> INT UNSIGNED NOT NULL AUTO_INCREMENT,<br>
            <i>make</i> VARCHAR(128),<br>
            <i>'year'</i> INTEGER,<br>
            <i>mileage</i> INTEGER,<br>
            PRIMARY KEY(auto_id) <br>
            ); <br>
        </p>

        <p>
            1_Create login1213.php <br>
            &emsp;&boxur;screenshot of rejecting acct w/o @ symbol &check;<br>
            &emsp;&boxur;screenshot of error_log() -- showing both success|unsuccess login attempts <br>
            &emsp;&boxur;send a get request to autos1213.php &check; <br><br>
            
            2_redirect to auto1213.php  <br>
            &emsp;&boxur;protect the database from mods unless logged in,<br>
            &emsp;&boxur;check the $_GET variable to see if users name is set, <br>
            &emsp;&boxur;stop load using die() function if not logged in  <br>
            &emsp;&boxur;screenshot of message for 'Name parameter missing' <br>
            &emsp;&boxur;autos table with 3 vehicles, <br>
            &emsp;&boxur;error message shown for year not having number input <br>
            &emsp;&boxur;shot showing database having 3 entries, phpmyadmin screen 

        </p>

    </div>

</body>
</html>