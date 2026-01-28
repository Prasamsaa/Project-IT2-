<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user']) || $_SESSION['user'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if (isset($_POST['add_question'])) {
    $q_text = $conn->real_escape_string($_POST['question_text']);
    $q_type = $_POST['question_type'];
    $conn->query("INSERT INTO questions (question_text, type) VALUES ('$q_text', '$q_type')");
    header("Location: admin.php"); 
    exit();
}

if (isset($_GET['delete_q'])) {
    $id = intval($_GET['delete_q']);
    $conn->query("DELETE FROM questions WHERE id=$id");
    header("Location: admin.php");
    exit();
}

if (isset($_GET['delete_user'])) {
    $id = intval($_GET['delete_user']);
    $conn->query("DELETE FROM reg WHERE id=$id");
    header("Location: admin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resort Admin Panel</title>
    <link href="" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard-container">
    <a href="login.html" class="btn-logout">Logout</a>
    <h2>Admin Dashboard</h2>

    <h3 class="section-title">1. Manage Feedback Questions</h3>
    
    <form method="POST" class="admin-form">
        <input type="text" name="question_text" placeholder="Enter new question..." required>
        <select name="question_type">
            <option value="text">Review</option>
            <option value="rating">Rating (1-5)</option>
        </select>
        <button type="submit" name="add_question">Add Question</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Question</th>
                <th>Type</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
           $q_res = $conn->query("SELECT * FROM questions");

if ($q_res === false) {
    echo "<tr><td colspan='4'>Error: " . $conn->error . "</td></tr>";
} elseif ($q_res->num_rows > 0) {
    while ($row = $q_res->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['question_text']}</td>
                <td>{$row['type']}</td>
                <td><a href='admin.php?delete_q={$row['id']}' class='btn-delete'>Delete</a></td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='4'>No questions added yet.</td></tr>";
}

            ?>
        </tbody>
    </table>

    <<h3 class="section-title">2. Registered Users</h3>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $u_res = $conn->query("SELECT id, username FROM reg");

        if ($u_res === false) {
            echo "<tr><td colspan='3'>Error: {$conn->error}</td></tr>";
        } elseif ($u_res->num_rows > 0) {
            while ($row = $u_res->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['username']}</td>
                        <td>
                            <a href='admin.php?delete_user={$row['id']}'
                               class='btn-delete'
                               onclick='return confirm(\"Are you sure?\")'>
                               Delete User
                            </a>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='3' style='text-align:center;'>No users found</td></tr>";
        }
        ?>
    </tbody>
</table>



  <h3 class="section-title">3. User Feedbacks</h3>

<?php
$sql = "SELECT a.username, a.submitted_at, q.question_text, a.answer 
        FROM answers a 
        JOIN questions q ON a.question_id = q.id 
        ORDER BY a.submitted_at DESC";

$result = $conn->query($sql);

if ($result === false) {

    echo "<p style='color:red; text-align:center;'>Error: " . $conn->error . "</p>";

} elseif ($result->num_rows > 0) {

    $grouped_feedbacks = [];

    while ($row = $result->fetch_assoc()) {
        $user = $row['username'];

        if (!isset($grouped_feedbacks[$user])) {
            $grouped_feedbacks[$user] = [
                'time' => $row['submitted_at'],
                'responses' => []
            ];
        }

        $grouped_feedbacks[$user]['responses'][] = [
            'q' => $row['question_text'],
            'a' => $row['answer']
        ];
    }

    foreach ($grouped_feedbacks as $username => $data) {
        echo "<div class='feedback-card'>";

        echo "<div class='feedback-header'>
                <span class='feedback-user'>👤 $username</span>
                <span class='feedback-time'>🕒 {$data['time']}</span>
              </div>";

        foreach ($data['responses'] as $qa) {
            echo "<div class='qa-pair'>
                    <span class='qa-question'>• {$qa['q']}:</span>
                    <span class='qa-answer'>{$qa['a']}</span>
                  </div>";
        }

        echo "</div>";
    }

} else {
    echo "<p style='text-align:center; color:#888;'>No feedback submitted yet.</p>";
}
?>


</div>

</body>
</html>