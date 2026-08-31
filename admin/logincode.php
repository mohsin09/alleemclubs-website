<?php
session_start();
include('configdb/dbconfig.php');

if(isset($_POST['login_btn']))
{ 
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    $query = "SELECT * FROM users WHERE email= '$email' AND password= '$password' LIMIT 1";
    $query_run= mysqli_query($con, $query);

    if(mysqli_num_rows($query_run) > 0)
    {
        $row = mysqli_fetch_assoc($query_run);

        $user_id = $row['id'];
        $name = $row['name'];
        $email = $row['email'];
        $phone = $row['phone'];
        $role_as = $row['role_as'];

        $_SESSION['auth'] = "$role_as";
        $_SESSION['auth_user']=[
            'user_id' =>$user_id,
            'name' =>$name,
            'email' =>$email,
            'phone' =>$phone
        ];

        $_SESSION['status'] = "Login Successful";
        header("Location: index.php");
        exit();
    }
    else{
        $_SESSION['status'] = "Email or Password Incorrect";
        header("Location: login.php");
        exit();
    }
}
else
{
    $_SESSION['status'] = "Access Denied";
    header("Location: login.php");
    exit();
}
?>