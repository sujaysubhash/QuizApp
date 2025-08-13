<?php
    session_start();

    include 'db.php';
    if(!isset($_SESSION['userid'])) {
        header('Location: login.php');
        exit();
    }

    if(isset($_FILES['uploaded-file'])) {    
        $temp = $_FILES['uploaded-file']['tmp_name'];

        if($handlefile = fopen($temp, "r") ) {
            $row = 0;
            $executed = false;
            while(($data = fgetcsv($handlefile, 10000, ",")) !== false) {

                if(count($data) < 3 || $row == 0){
                    $row++;
                    continue;
                }

                $column1 = $conn->real_escape_string($data[0]);
                $column2 = $conn->real_escape_string(trim($data[1]));

                $pairs = explode(',', $data[2]);

                $keyvalues = [];

                
                foreach($pairs as $pair) {
                    $pair = trim($pair);
                    list($key, $value) = explode(':', trim($pair), 2);

                    $keyvalues[$key] = trim($value);
                }
                
                foreach($keyvalues as $key=>$value) {
                    echo $key."=>".$value;
                } 
                
                $column3 = json_encode($keyvalues);

                $sql = "INSERT INTO questions(question, answer, options) VALUES (?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param('sss', $column1, $column2, $column3);
                
                if($stmt->execute()){
                    $executed = true;
                } 

            }
            if($executed == true){
                echo "Bulk Insertion successfull";
            } else {
                echo "Bulk Insertion is not performed";
            }
        }
        fclose($handlefile);

    }
?>