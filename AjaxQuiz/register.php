<?php
include 'db.php';

$message = "";
if($_SERVER['REQUEST_METHOD'] == 'POST') {

    $role = $_POST['role'];
    $password = $_POST['password'];
    $username = $_POST['username'];
    $email = $_POST['email'];

    $usernamequery = "SELECT email FROM users WHERE username = ?";
    $stmt = $conn->prepare($usernamequery);
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $usernameres = $stmt->get_result();

    $emailquery = "SELECT username FROM users WHERE email = ?";
    $stmt = $conn->prepare($emailquery);
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $emailres = $stmt->get_result();

    if(mysqli_num_rows($usernameres) > 0 ){
        $message = "Please choose another username";
    } elseif(mysqli_num_rows($emailres) > 0) {
       $message = "Please choose another email address";
    } else {

        $sql = "INSERT INTO users(role, password, username, email) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $role, $password, $username, $email);

        if($stmt->execute()){
            $message = "Registration Successfull";
            header('Location: login.php');
        } else {
            $message = "Failed to register";
        }
    }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aptitude</title>
</head>
<body>
    <div>
        <form action="" method="POST">
            &nbsp;
            Enter your name: <input type="text" name="username" required><br><br>&nbsp;
            Enter your email: <input type="text" name="email" required><br><br>&nbsp;
            Role :
            <select id="role" name="role">
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select><br><br>&nbsp;
            Password : <input type="password" name="password" required>
            <button type="submit">Register</button><br>   
        </form>
        &nbsp;
        <form action="login.php">
            &nbsp;
            Already registered? Login Now 
                <button type="submit">Login</button>
        </form>
    </div>
    <p><?php echo $message;?></p>
</body>
</html>