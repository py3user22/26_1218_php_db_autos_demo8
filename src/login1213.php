<?php 
session_start();
require_once 'ydbConnectTest1213.php';
$errors = [];
$name = '';
$email = '';
$password = '';


$demoUsers = [
    ['email' => 'demo1215@example.com', 'password' => 'demo1215'],
    ['email' => 'admin1215@example.com', 'password' => 'admino'],
];


// if already logged in, go straight to autos1213
if (isset($_SESSION['email'])) { header('Location: autos1213.php'); exit; }


// step1: Check if form is submitted

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

    // validate inputs & store error msg
    if ($email === '') { $errors['email'] = 'Email is required'; }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {$errors['email'] = "Enter valid email";}


    if ($password === '') { $errors['password'] = 'Password is required'; }
    elseif (strlen($password) < 5) {$errors['password'] = 'Password length > 5 is required';}

    // log failed login attempts demo1214
    if (!empty($errors)) { }

    
    // if no errors, redirect & send email as name GET parameter
    if (empty($errors)) {

        $authenticated = false;

        foreach ($demoUsers as $user) {

            if (strcasecmp($user['email'], $email) === 0 && $user['password'] === $password ) {
                $authenticated = true; break;
            }
        }

        if ($authenticated) {
            error_log("[" . date('Y-m-d H:i:s') . "]" . "LOGIN SUCCESS | Email: $email | IP: " . $_SERVER['REMOTE_ADDR']);
            $_SESSION['email'] = $email;
            header('Location: autos1213.php?name=' . urlencode($email));
            exit;
        } else {
            error_log("[" . date('Y-m-d H:i:s') . "]" . "LOGIN FAILED | Email: $email | IP: " . $_SERVER['REMOTE_ADDR']);
            $errors['login'] = 'Invalid email | password';
        }


        

        header('Location: autos1213.php?name=' . urlencode($email)); exit;
    }

}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        .par1 {    color: orange;    }
        h2 {    margin-left: 8px;    }
        .inp1 {    color: blue;    }
    </style>
    <title>Jesus Gomez  ----  26.1213 Login page</title>
</head>
<body>

    <h2>
        Login page
    </h2>

    <br><br>
    <form method="POST">

        <div>
            <label for="email">Email:&emsp;&emsp13;</label>
            <input type="text" id="email" name="email" required  value="<?= htmlspecialchars($email) ?>">
            <?php if (isset($errors['email'])):  ?>    
                <span style="color: orange;"> <?= $errors['email'] ?> </span>
            <?php endif; ?>
        </div>

        <div>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required  value="<?= htmlspecialchars($password) ?>">
            <?php if (isset($errors['password'])):  ?>    
                <span style="color: red;"> <?= $errors['password'] ?> </span>
            <?php endif; ?>
        </div>
        <br>    
        <div>
            <input type="submit" value="Log In" class="inp1">
        </div>

    </form>

    <br><br>
    <p class="par1">
        // Must be logged in to access the autos1213 page 
    </p>            

</body>
</html>