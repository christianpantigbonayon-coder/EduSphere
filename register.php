<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!DOCTYPE html>
<html lang="en">
<?php
// register.php
require 'functions.php';
session_start();


 $error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];
   
    if (empty($user) || empty($pass)) {
        $error = "Please fill all fields.";
    } else {
        if (registerUser($user, $pass)) {
            header("Location: login.php?msg=registered");
            exit();
        } else {
            $error = "Username already taken.";
        }
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>[LOGO]</h1>
        <h2>Join EduConnect</h2>
       
        <?php if($error): ?>
            <div class="message error"><?php echo $error; ?></div>
        <?php endif; ?>


        <form method="post">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">CREATE ACCOUNT</button>
        </form>
       
        <p style="font-size:12px;">Already have an account? <a href="login.php">Login here</a>.</p>
    </div>
</body>
</html>

</body>
</html>