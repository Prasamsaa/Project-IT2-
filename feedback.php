<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit();
}

$user = $_SESSION['user'];
$message = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach ($_POST['answers'] as $q_id => $ans) {
        $check = $conn->query("SELECT id FROM answers WHERE username='$user' AND question_id='$q_id'");
        
        if ($check->num_rows > 0) {
            $stmt = $conn->prepare("UPDATE answers SET answer=?, submitted_at=NOW() WHERE username=? AND question_id=?");
            $stmt->bind_param("ssi", $ans, $user, $q_id);
            $stmt->execute();
        } else {
           
            $stmt = $conn->prepare("INSERT INTO answers (username, question_id, answer) VALUES (?, ?, ?)");
            $stmt->bind_param("sis", $user, $q_id, $ans);
            $stmt->execute();
        }
    }
    $message = "Feedback Updated Successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Resort Feedback</title>
    <link href="" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard-container" style="max-width: 600px;">
    <a href="login.html" class="btn-logout">Logout</a>
    <h2>Hi, <?php echo htmlspecialchars($user); ?>!</h2>
    <p>Please let us know about your stay.</p>
    
    <?php if($message): ?>
        <p style="color: green; text-align: center; font-weight: bold;"><?php echo $message; ?></p>
    <?php endif; ?>

    <form method="POST">
        <?php
        $questions = $conn->query("SELECT * FROM questions");
        
        while ($q = $questions->fetch_assoc()) {
            $qid = $q['id'];
            
            
            $ans_query = $conn->query("SELECT answer FROM answers WHERE username='$user' AND question_id='$qid'");
            $existing_ans = ($ans_query->num_rows > 0) ? $ans_query->fetch_assoc()['answer'] : "";

            echo "<div style='margin-bottom: 25px;'>";
            echo "<label style='font-weight:bold; display:block; margin-bottom:10px;'>{$q['question_text']}</label>";

            if ($q['type'] == 'text') {
                echo "<input type='text' name='answers[$qid]' value='$existing_ans' required placeholder='Type your answer...'>";
            } elseif ($q['type'] == 'rating') {
                echo "<div class='rating-group'>";
                for ($i = 1; $i <= 5; $i++) {
                    $checked = ($existing_ans == $i) ? "checked" : "";
                    echo "<input type='radio' name='answers[$qid]' value='$i' $checked hidden id='q{$qid}_$i'>";
                    echo "<label for='q{$qid}_$i' class='rating-label'>$i ★</label>";
                }
                echo "</div>";
            }
            echo "</div>";
        }
        ?>
        <button type="submit">Submit / Update Feedback</button>
    </form>
</div>

</body>
</html>