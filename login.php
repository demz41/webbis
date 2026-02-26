<?php 

session_start();
include 'dbconnection.php';

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    // Generic Query Format
    $sql = "SELECT * FROM [tablename] 
            WHERE [email_column] = '$email' 
            AND [password_column] = '$password'";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();

        $_SESSION['user_id'] = $row['[primary_key]'];
        $_SESSION['role'] = $row['[role_column]'];

        if ($row['[role_column]'] == 'user') {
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
