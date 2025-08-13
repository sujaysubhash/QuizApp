<?php
session_start();
include 'db.php';


if($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $username = $_POST['username'];
    $email = $_POST['email'];
    $pwd = $_POST['pwd'];

    $sql = "SELECT role, userid, username, email FROM users WHERE username = ? AND email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['userid'] = $user['userid'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['username'] = $user['username'];

        if ($user['role'] == 'user') {
            header("Location: newUserPage.php");
        } else {
            header("Location: admin.php");
        }
        
    } else {
        echo "Invalid username or password.";
    }
} 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aptitude Login</title>
</head>
<body>
    <div>
        <form action="" method="post">
            &nbsp;
            Enter you name: <input type="text" name="username" required><br><br>
            &nbsp;
            Enter you email: <input type="text" name="email" required><br><br>
            &nbsp;
            Password : <input type="password" name="pwd" required><br><br>
            &nbsp;
            <button type="submit">Login</button><br><br>
        </form>
        <form action="register.php">
        &nbsp;
            Not registered?  
                <button type="submit">Register</button>
        </form>
    </div>
</body>
</html>