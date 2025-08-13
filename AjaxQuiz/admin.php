<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
include 'db.php';


$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question = $_POST['question'];
    $option_a = $_POST['option_a'];
    $option_b = $_POST['option_b'];
    $option_c = $_POST['option_c'];
    $option_d = $_POST['option_d'];
    $correct_option = $_POST['correct_option'];  

    if ($question && $option_a && $option_b && $option_c && $option_d && $correct_option) {
        $options_array = [
            "A" => $option_a,
            "B" => $option_b,
            "C" => $option_c,
            "D" => $option_d
        ];

        $options_json = json_encode($options_array);

        $sql = "INSERT INTO questions (question, answer, options) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $question, $correct_option, $options_json);

        if ($stmt->execute()) {
            $message = "Question added successfully!";
        } else {
            $message = "Error adding question: " . $stmt->error;
        }
    } else {
        $message = "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Question</title>
</head>
<body>
    <h2>Add New Question</h2>

    <?php if ($message): ?>
        <p><strong><?php echo $message; ?></strong></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label>Question:</label><br>
        <textarea name="question" rows="3" cols="50" required></textarea><br><br>

        <label>Option A:</label><br>
        <input type="text" name="option_a" required><br><br>

        <label>Option B:</label><br>
        <input type="text" name="option_b" required><br><br>

        <label>Option C:</label><br>
        <input type="text" name="option_c" required><br><br>

        <label>Option D:</label><br>
        <input type="text" name="option_d" required><br><br>

        <label>Correct Answer:</label><br>
        <select name="correct_option" required>
            <option value="A">A</option>
            <option value="B">B</option>
            <option value="C">C</option>
            <option value="D">D</option>
        </select><br><br>

        <button type="submit">Add Question</button><br><br><br><br>
    </form>

    <form onsubmit="uploadFile(event)" method="post" id="upload-form">
        <input type="file" id="file-upload" name="uploaded-file"><br><br>
        <input type="submit">
    </form>

    <form action="logout.php" >
        Do you wanted to logout? <button type="submit">Logout</button>
    </form>

    <p id="success-p"></p>
    
    <script>
        function uploadFile(event) {
            event.preventDefault();
            const fileInput = document.getElementById('file-upload');
            let uploadedDataFile = fileInput.files[0];
            let formData = new FormData();
            formData.append('uploaded-file', uploadedDataFile);

            let xhttp = new XMLHttpRequest();
            xhttp.onreadystatechange = function() {
                if(this.readyState == 4 && this.status == 200) {
                    document.getElementById('success-p').innerHTML = this.responseText;
                }
            };
            xhttp.open('POST', 'upload.php', true);
            xhttp.send(formData);

        }
    </script>
</body>
</html>