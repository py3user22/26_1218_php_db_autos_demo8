<?php

session_start();
require_once 'ydbConnectTest1213.php';

// Demand a GET parameter (e.g., ?name=user@example.com)
if ( ! isset($_GET['name']) || strlen($_GET['name']) < 1 ) {
    die('Email parameter missing');
}

// If the user clicked Cancel/Logout, redirect back to index.php
if ( isset($_POST['logout']) ) {
    header('Location: index1213.php');
    return;
}



// --- Database connection and POST handling for adding autos go below ---

// create global variables here
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $make = trim($_POST['make'] ?? '');
    $year = trim($_POST['year'] ?? '');
    $mileage = trim($_POST['mileage'] ?? '');

    // Validate year
    if ($year === '') { $_SESSION['error'] = 'Year is required!'; } 
    elseif (!ctype_digit($year)) {$_SESSION['error'] = 'Year must be a number!'; } 

    if (isset($_SESSION['error'])) {
        header('Location: autos1213.php?name=' . urlencode($_GET['name']));
        exit;
    }

    // Insert record
    $sql = "INSERT INTO autos (make, year, mileage)
            VALUES (:make, :year, :mileage)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute(array(
        ':make' => $make,
        ':year' => $year,
        ':mileage' => $mileage
    ));

    $_SESSION['success'] = 'Auto Record added ok!';
    header('Location: autos1213.php?name=' . urlencode($_GET['name']));
    exit;
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Jesus Gomez  ----  Autos Database</title>
</head>
<body>

<?php  
if (isset($_SESSION['error'])) {
    echo '<p style="color:red;">'
        . htmlspecialchars($_SESSION['error'])
        . '</p>';

    unset($_SESSION['error']);
}

if (isset($_SESSION['success'])) {
    echo '<p style="color:green;">'
        . htmlspecialchars($_SESSION['success'])
        . '</p>';

    unset($_SESSION['success']);
}

?>

    <h1>Tracking Autos for <?= htmlentities($_GET['name']) ?></h1>
    
    <!-- Your form and auto list go here -->
        <form method="post" action="autos1213.php?name=<?= urlencode($_GET['name']) ?>">  
            <p> 
                Make:&emsp;&emsp;<input type="text" name="make"> <br><br>
                Year:&emsp;<input type="text" name="year" id="year"><br><br>
                Mileage:&emsp;<input type="text" name="mileage">
                
            </p>
            <input type="submit" value="Add New">
            <a href="autos1213.php?name=<?= urlencode($_GET['name']) ?>">Cancel</a>

        </form>
        
        
    <br><br><br>

    <h2><b>Welcome to the Automobiles Database </b></h2>
    <div class="div2">

        <?php 
        
            echo('<table border="1">'."\n");

            // Add the column headers here (outside the loop)
            echo "<tr><th>Make</th><th>Year</th><th>Mileage</th><th>Action</th></tr>\n";

            $stmt = $pdo->query("SELECT make, year, mileage FROM autos");
            while ( $row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr><td>";
                echo(htmlentities($row['make'])); echo "</td><td>";
                echo(htmlentities($row['year'])); echo "</td><td>";
                echo(htmlentities($row['mileage'])); echo "</td><td>";

                echo("</td></tr>\n");
            }        
        ?>
        </table>

    </div>
</body>
</html>