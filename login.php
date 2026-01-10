<?php
    session_start();
    if(isset($_SESSION['logged']))
    {
        header("Location: todo.php");
        exit();
    }

    if(!(isset($_POST['email'])))
    {
        header("Location: index.php");
        exit();
    }
    else
    {
        $email = $_POST['email'];
        $nick = $_POST['nick'];
        $password = $_POST['password'];

        require_once("connect.php");
        $pdo = new PDO('mysql:host='.$db_host.';dbname='.$db_name,$db_user,$db_pass);

        $stmt = $pdo->prepare("SELECT user_id, nick, email, password FROM users WHERE email LIKE ? AND nick LIKE ?");

        $stmt->execute([$email, $nick]);

        if($row = $stmt->fetch(PDO::FETCH_ASSOC))
        {
            if(password_verify($password, $row['password']))
            {
                $_SESSION['logged'] = true;
                $_SESSION['nick'] = $row['nick'];
                $_SESSION['email'] = $row['email'];
                $_SESSION['userID'] = $row['user_id'];
                
                header("Location: todo.php");
                exit();
            }
            else
            {
                $_SESSION['e_login'] = "Nieprawidlowe hasło! ";
                header("Location:index.php");
                exit();
            }

            
        }
        else
        {
            $_SESSION['e_login'] = "Nieprawidlowe dane logowania! ";
            header("Location:index.php");
            exit();
        }
    }
?>