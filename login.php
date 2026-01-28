<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input_user = $_POST['username']; 
    $input_pass = $_POST['password'];

    if ($input_user === 'admin' && $input_pass === 'admin') {
        $_SESSION['user'] = 'admin';
        header("Location: admin.php");
        exit();
    }

    $sql = "SELECT * FROM reg WHERE username='$input_user'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        
        if ($input_pass === $row['password']) {
            $_SESSION['user'] = $row['username'];
            header("Location: feedback.php");
            exit();
        } else {
            echo "<script>alert('Incorrect Password'); window.location.href='login.html';</script>";
        }
    } else {
        echo "<script>alert('User not found'); window.location.href='login.html';</script>";
    }
}
$conn->close();
?>