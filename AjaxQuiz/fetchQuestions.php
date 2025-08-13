<?php
session_start();
include 'db.php';

if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit;
}

$userid = $_SESSION['userid'];

if(!isset($_SESSION['current_qid'])) {
    $_SESSION['current_qid'] = 1;
}

if(!isset($_SESSION['user_mark'])) {
    $_SESSION['user_mark'] = 0;
}

$message = "";
$score = 0;
$total = 0;

if (isset($_POST['answer'])) {

            $qid = $_POST['qid'];
            $useranswer = $_POST['answer'];
        
            $stmt = $conn->prepare("SELECT answer FROM questions WHERE qid = ?");
            $stmt->bind_param("i", $qid);
            $stmt->execute();
            $stmt->bind_result($correct_answer);
            $stmt->fetch();
            $stmt->close();
    
            $totalSql = "SELECT COUNT(*) AS total FROM questions";
            $totalRes = $conn->query($totalSql);
            $total = $totalRes->fetch_assoc()['total'];
        
            if ($useranswer == $correct_answer) {
                $score++;
            }
            $_SESSION['user_mark'] = $_SESSION['user_mark'] + $score;
            $mark = $_SESSION['user_mark'];
        
            $insertquery = "INSERT INTO answers (qid, userid, user_answer, score) VALUES(?, ?, ?, ?) ";
            $stmt = $conn->prepare($insertquery);
            $stmt->bind_param("iisi", $qid, $userid, $useranswer, $score);
            $stmt->execute();
            $stmt->close();  
                    

            $next_sql = "SELECT qid, question, options FROM questions WHERE qid > ? ORDER BY qid ASC LIMIT 1";
            $stmt = $conn->prepare($next_sql);
            $stmt->bind_param('i', $qid);
            $stmt->execute();
            $result = $stmt->get_result();
            $q = $result->fetch_assoc();

            if($q) {
                $_SESSION['current_qid'] = $q['qid'];
    
                $q['options'] = json_decode($q['options'], true);   
                echo "<h3>Aptitude Test</h3>";
                echo "<form method='post' id='submitForm' onsubmit='submitForm(event)' >";
                     echo "<p><strong>Q:</strong>".htmlspecialchars($q['question'])."</p>";
                     echo "<input type='hidden' name='qid' value='" .htmlspecialchars($q['qid']) . "'>";
         
                     foreach($q['options'] as $key => $value) {
                         echo "<label>";
                         echo "<input type='radio' name='answer' value=" .htmlspecialchars($key). " required>";
                         echo htmlspecialchars($key.'.'.$value);
                         echo "</label><br>";
                     }
                     echo "<br><input type='submit' value='Submit'>";
                 echo "</form>";
               
            } else {
                $_SESSION['isAttended'] = 1;
                echo "<h4>Test Finished...Thankyou for attending</h4>";
                echo "<form method='post' action='logout.php'>";
                    echo "<br>Do you needed to logout? <input type='submit' value='Logout'>";
                echo "</form>";
                echo "<br><p>You scored ".$mark." out of ".$total."</p>";
                echo "<form method='post' action='download.php'>";
                    echo "<br>Do you wanted to download marksheet? <input type='submit' value='Download'>";
                echo "</form>";

                $_SESSION['isAttended'] = 1;
                $isattended = 1;
                $statusInsertQuery = "INSERT INTO teststatus(userid, mark, is_attended) VALUES (?, ?, ?)";
                $stm = $conn->prepare($statusInsertQuery);
                $stm->bind_param('iii', $userid, $mark, $isattended);
                $stm->execute();
                $stm->close();

                unset($_SESSION['current_qid']);
                //unset($_SESSION['isAttended']);
                
            }

        
}

?>