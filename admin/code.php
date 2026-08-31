<?php
include('authentication.php');
include('configdb/dbconfig.php');

if(isset($_POST['category_save']))
{
    $name = $_POST['name'];
    $description =$_POST['description'];
    $trending = $_POST['trending'] == true ? '1' : '0';
    $status = $_POST['status'] == true ? '1' : '0';


    $query = "INSERT INTO categories (name, description, trending, status) values('$name','$description', '$trending', '$status')";
    $query_run = mysqli_query($con, $query);

    if($query_run)
                        {
                            $_SESSION['status'] = "Added Successfully";
                            header("Location: category.php");
                            exit;
                        }
                        else
                            {
                            $_SESSION['status'] = "Insertion Failed";
                            header("Location: category.php");
                            exit;
                            }


 }





if(isset($_POST['logout_btn']))
    {
        session_destroy();
        unset( $_SESSION['auth']);
         unset( $_SESSION['auth_user']);
         $_SESSION['status'] = "Loged Out Successfully";
         header('location: login.php');
         exit();



    }

if(isset($_POST['checkEmailbtn']))
    { 
                    $email = $_POST['email'];
                    $checkemail = "SELECT email FROM users WHERE email = '$email'";
                    $checkemail_run = mysqli_query($con, $checkemail);
                    if(mysqli_num_rows($checkemail_run) > 0)
                        {
                            echo "Email Id already Taken";
                            

                        }
                        else
                            {
                                echo "It is available";
                            }
                            exit;

    }
if(isset($_POST['addUser']))
{
    $name = $_POST['name'];
    $email =$_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $confirmpassword = $_POST['confirmpassword'];

    if($password == $confirmpassword)
        {
          
                    $checkemail = "SELECT email FROM users WHERE email = '$email'";
                    $checkemail_run = mysqli_query($con, $checkemail);
                    if(mysqli_num_rows($checkemail_run) > 0)
                        {
                            $_SESSION['status'] = "Email already used";
                            header("Location: registered.php");
                            exit;

                        }
                        else
                            {
                        $user_query = "INSERT INTO users(name, email, phone, password) values('$name','$email', '$phone', '$password')";
                        $user_query_run = mysqli_query($con, $user_query);
                            }
                        if($user_query_run)
                        {
                            $_SESSION['status'] = "User Added Successfully";
                            header("Location: registered.php");
                            exit;
                        }
                        else
                            {
                            $_SESSION['status'] = "User Registration Failed";
                            header("Location: registered.php");
                            exit;
                            }
                        
                        
                            
        }
 }
   else
        {
           $_SESSION['status'] = "Password Not Match";
          header("Location: registered.php");
    }

    if(isset($_POST['updateUser']))
    {
    $user_id = $_POST['user_id'];
    $name = $_POST['name'];
    $email =$_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $role_as = $_POST['role_as'];
    

    $query = "UPDATE users SET name='$name', email= '$email', phone='$phone', password= '$password', role_as='$role_as' WHERE id='$user_id' ";
    $user_query_run = mysqli_query($con, $query);
     if($user_query_run)
    {
          $_SESSION['status'] = "User Updated Successfully";
          header("Location: registered.php");
          exit;
    }
    else
        {
           $_SESSION['status'] = "User Registration Failed";
          header("Location: registered.php");
          exit;
    }
    

    }
  


   
    if(isset($_POST['DeleteUser']))
        {
            $user_id = $_POST['delete_id'];
            $query = "DELETE FROM users WHERE id='$user_id'";
            $query_run = mysqli_query($con, $query);

        }
         if($query_run)
    {
          $_SESSION['status'] = "User Deleted Successfully";
          header("Location: registered.php");
          exit;
    }
    else
        {
           $_SESSION['status'] = "User Deleting Failed";
          header("Location: registered.php");
          exit;
    }

?>