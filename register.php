<?php

    session_start();

    if(isset($_POST['register'])){


        $flag = true; // flaga odpowiadająca za walidacje danych: true - OK, false - odsyła do rejestracji, informuje o błędzie
        
        // Poprawność nicku
        $nick = $_POST['nick'];
        if(strlen($nick) < 3 || strlen($nick) > 20){
            $flag = false;
            $_SESSION['e_nick'] = "Nick musi posiadać od 3 do 20 liter.";
        }
        if(ctype_alnum($nick) == false){
            $flag = false;
            $_SESSION['e_nick'] = "Nick może składać się z liter i cyfr (bez polskich znaków).";
        }

        //Poprawność emailu
        $email = $_POST['email'];
        $emailS = filter_var($email, FILTER_SANITIZE_EMAIL);

        if(filter_var($emailS, FILTER_VALIDATE_EMAIL) == false || ($email != $emailS)){
            $flag = false;
            $_SESSION['e_email'] = "Podaj poprawny adres email.";
        }
        //Poprawność hasła
        $password = $_POST['password'];
        $repassword = $_POST['repassword'];

        if((strlen($password) < 8) || (strlen($password) > 20)){
            $flag = false;
            $_SESSION['e_password'] = "Hasło musi zawierać od 8 do 20 znaków.";
        }

        if($password != $repassword){
            $flag = false;
            $_SESSION['e_repassword'] = "Hasła nie są takie same.";
        }

        if($flag){
            
            // Połączenie z bazą
            require_once("connect.php");
            $pdo = new PDO('mysql:host='.$db_host.';dbname='.$db_name,$db_user,$db_pass);

            // sprawdzamy, czy uzytkownik z taką nazwą istnieje
            $stmt = $pdo->prepare("SELECT nick FROM users WHERE nick LIKE ? ;");
            $stmt->execute([$nick]);

            if($row = $stmt->fetch(PDO::FETCH_ASSOC))
            {
                $_SESSION['e_nick'] = "Podana nazwa użytkownika jest zajęta! ";
                header("Location: index.php");
                exit();
            }
            else
            {
                // Szyfrujemy hasło
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                // dodajemy uzytkownika
                $stmt = $pdo->prepare("INSERT INTO users(nick, email, password) VALUES (?,?,?)");
                $stmt->execute([$nick, $emailS, $hashedPassword]);

                // komunikat o utworzeniu konta
                $_SESSION['register'] = 
                "<script>
                    alert('Pomyślnie zarejestrowano!');
                </script>";
                header("Location:index.php");
                exit();
            }
            




            
        }else{
            header("Location: index.php");
            exit();
        }


        
    }else{
        header("Location: index.php");
        exit();
    }
?>