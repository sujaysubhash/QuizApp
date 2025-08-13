<?php
session_start();
include 'db.php';

if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit;
}

$message = "";
$score = 0;

if ($_POST['answers']) {
    $userid = $_SESSION['userid'];
    $total = count($_POST['answers']);

    $isattendedquery = "SELECT is_attended FROM teststatus WHERE userid = ?";
    $stmt = $conn->prepare($isattendedquery);
    $stmt->bind_param("i", $userid);
    $stmt->execute();
    $stmt->bind_result($is_attended);
    $stmt->fetch();
    $stmt->close();
    
    if($is_attended == 0) {
        //$is_attended = 1;
        $mark = 0;

        foreach ($_POST['answers'] as $qid => $user_answer) {

            $stmt = $conn->prepare("SELECT answer FROM questions WHERE qid = ?");
            $stmt->bind_param("i", $qid);
            $stmt->execute();
            $stmt->bind_result($correct_answer);
            $stmt->fetch();
            $stmt->close();
        
            if ($user_answer == $correct_answer) {
                $score++;
                $mark = $mark + 1;
            } 

            $insert = $conn->prepare("INSERT INTO answers (qid, userid, user_answer, score) VALUES (?, ?, ?, ?)");
            $insert->bind_param("iisi", $qid, $userid, $user_answer, $score);
            $insert->execute();
            $insert->close();

            //test status update
            $statusquery = "INSERT INTO teststatus(userid, mark, is_attended) VALUES(?, ?, ?)";
            $stmt = $conn->prepare($statusquery);
            $stmt->bind_param("iii", $userid, $mark, $is_attended);
            $stmt->execute();
            $stmt->close();
        }
    } else {
        echo $message = "Sorry you are already attended the test...<br>";
    }

    echo $message = "You scored $score out of $total.";

} else {
   echo $message = "No answers submitted.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submit</title>
</head>
<body>
    <div>
        <form action="logout.php">
            <br>
            <button type="submit">Logout</button>
        </form>
    </div>
</body>
</html>
