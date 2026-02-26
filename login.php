<?php 

session_start();
include 'dbconnection.php';

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    // Simple query (NO stored procedure)
    $sql = "SELECT * FROM tblusers WHERE email='$email' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();

        // Store session
        $_SESSION['user_id'] = $row['user_id'];
        $_SESSION['role'] = $row['role'];

        // Redirect based on role
        if ($row['role'] == 'user') {
            header('Location: dashboard.php');
        } else {
            header('Location: user_home.php');
        }

    } else {
       $_SESSION['error'] = 'ERROR_MESSAGE_PASSWORD_INCORRECT';
         header('location: error.php');
    }

} else {
    $_SESSION['error'] = 'ERROR_MESSAGE_PASSWORD_INCORRECT';
      header('location: error.php');
}

?>