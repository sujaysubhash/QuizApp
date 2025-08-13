<?php
session_start();

include 'db.php';

if(!isset($_SESSION['userid'])){
    header('Location: login.php');
    exit();
} else {

    $username = $_SESSION['username'];
    $userid = $_SESSION['userid'];

    $isAttendedQuery = "SELECT is_attended FROM teststatus WHERE userid = ?";
    $stm = $conn->prepare($isAttendedQuery);
    $stm->bind_param('i', $userid);
    $stm->execute();
    $stm->bind_result($isAttended);
    if($stm->fetch()) {
        $_SESSION['isAttended'] = 1;
    } else {
        $_SESSION['isAttended'] = 0;

        if(!isset($_SESSION['current_qid'] )) {
            $_SESSION['current_qid'] = 1;
        } else {
            $currentQid =  $_SESSION['current_qid'];
        }
        $currentQid =  $_SESSION['current_qid'];
    
        $sql = "SELECT qid, question, options FROM questions WHERE qid = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $currentQid);
        $stmt->execute();
        $result = $stmt->get_result();
    
        $q = $result->fetch_assoc();
        $q['options'] = json_decode($q['options'], true);
    }
    
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div id="form-div">
        <h2 id="aptitude-head">Welcome <strong><?php echo strtoupper($username); ?> </strong></h2>

        <form method="post" id="submitForm" onsubmit="submitForm(event)">
            
        <?php
            if($_SESSION['isAttended'] == 1 ) {
                echo "<p>Sorry...you have already attended the test</p>";

                echo "<form method='post' action='download.php'>";
                        echo "<br>Do you wanted to download marksheet? <input type='submit' value='Download'>";
                echo "</form>";

                echo "<form method='post' action='logout.php'>";
                    echo "<br>Do you needed to logout? <input type='submit' value='Logout'>";
                echo "</form>";
            } else {
                
                echo "<p><strong>Question $currentQid:</strong>".htmlspecialchars($q['question'])."</p>";
                echo "<input type='hidden' name='qid' value='" .htmlspecialchars($q['qid']) . "'>";
                foreach($q['options'] as $key => $value) {
                    echo "<label>";
                    echo "<input type='radio' name='answer' value=" .htmlspecialchars($key). " required>";
                    echo htmlspecialchars($key.'.'.$value);
                    echo "</label><br>";
                }
                echo "<br><input type='submit' value='Submit'>";
            }
        ?>
        </form>
    </div>

    <script>

        function submitForm(event) {

            event.preventDefault();
            const form = document.getElementById('submitForm');
            const formData = new FormData(form);
            let xhttp = new XMLHttpRequest();

            xhttp.onreadystatechange = function() {
                if(this.readyState == 4 && this.status == 200) {
                    document.getElementById('form-div').innerHTML = this.responseText;
                    document.getElementById('aptitude-head').innerHTML = "Aptitude Test";
                }
            };
            xhttp.open('POST', 'fetchQuestions.php', true);
            xhttp.send(formData);
        }


    </script>
</body>
</html>

