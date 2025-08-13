<?php
    session_start();

    require 'fpdf.php';
    include 'db.php';
    if(!isset($_SESSION['userid'])){
        header("Location: login.php");
        exit();
    } else {
        $userid = $_SESSION['userid'];
        $mark = $_SESSION['user_mark'];
        $questionsql = "SELECT q.question, q.answer, a.user_answer FROM questions q JOIN answers a ON q.qid = a.qid WHERE a.userid = ?";
        $stmt = $conn->prepare($questionsql);
        $stmt->bind_param('i', $userid);
        if($stmt->execute()) {
            $questionresult = $stmt->get_result();
        } else {
            echo "Error while fetching the question with answer table";
        }

        $sql = "SELECT u.username, u.email, a.score, a.user_answer  FROM users u JOIN answers a ON u.userid = a.userid WHERE u.userid = ?";
        $stmt = $conn->prepare($sql);
        $stmt-> bind_param('i', $userid);
        if($stmt->execute()) {
            
            $result = $stmt->get_result();

            if($row = $result->fetch_assoc()) {
                $pdf = new FPDF();
                $pdf->AddPage();
                $pdf->SetFont('Courier', 'B', 12);

                $pdf->Cell(0, 10, "Test Result", 1, 1, 'C');
                $pdf->Cell(50, 10, "User Name: ".$row['username'], 0, 1);
                $pdf->Cell(100, 10, "Email Address: ".$row['email'], 0, 1);
                $qusquery = $conn->query("SELECT COUNT(question) AS count FROM questions");
                if($qusquery) {
                    //issue with the score 
                    $quscount = $qusquery->fetch_object()->count;

                        $quenum = 0;
                        while($queans = $questionresult->fetch_assoc()){
                            $quenum+= 1;
                            $pdf->Cell(150, 10, $quenum.":".$queans['question'], 0, 1);
                            $pdf->Cell(200, 10, "Correct answer:".$queans['answer'], 0, 1);
                            $pdf->Cell(250, 10, "Your answer:".$queans['user_answer'], 0, 1);
                        }

                    $pdf->Cell(150, 10, "You have scored : ".$mark." Out of ".$quscount, 0, 1);
                    
                    if($mark == $quscount || $mark == $quscount - 1 ) {
                        $pdf->Cell(200, 10, "Congratulations...", 0, 1);
                    }  else {
                        $pdf->Cell(200, 10, "Better luck next time, Good luck", 0, 1);
                    }
                }
                
                $pdf->Output('D', "AptitudeResult.pdf");
                unset($_SESSION['user_mark']);

            }
        }

    }
    
?>