<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--<meta http-equiv="refresh" content="5">-->
    <title>To Do - Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>
            Lista Rzeczy Do zrobienia
        </h1>
    </header>
    <main>
        <form action="register.php" method="post">
            <fieldset>
                <legend>Rejestracja</legend>

                <label for="nick">
                    <input type="text" name="nick" id="nick" placeholder="Nick"><br>
                    <?php
                        if(isset($_SESSION['e_nick'])){
                            echo '<p class="error">'.$_SESSION['e_nick'].'</p><br>';
                            unset($_SESSION['e_nick']);
                        }
                    ?>
                </label>

                <label for="email">
                    <input type="email" name="email" id="email" placeholder="E-mail"><br>
                    <?php
                        if(isset($_SESSION['e_email'])){
                            echo '<p class="error">'.$_SESSION['e_email'].'</p><br>';
                            unset($_SESSION['e_email']);
                        }
                    ?>
                </label>
                
                <label for="password">
                    <input type="password" name="password" id="password" placeholder="Hasło"><br>
                    <?php
                        if(isset($_SESSION['e_password'])){
                            echo '<p class="error">'.$_SESSION['e_password'].'</p><br>';
                            unset($_SESSION['e_password']);
                        }
                    ?>
                </label>

                <label for="repasword">
                    <input type="password" name="repassword" id="repassword" placeholder="Powtórz hasło"><br>
                    <?php
                        if(isset($_SESSION['e_repassword'])){
                            echo '<p class="error">'.$_SESSION['e_repassword'].'</p><br>';
                            unset($_SESSION['e_repassword']);
                        }
                    ?>
                </label>

                <label for="accept">
                    <input type="checkbox" name="accept" id="accept"> Akceptuję regulamin
                </label><br>
                <input type="submit" value="Zarejestruj" id="register" name="register" disabled>
            </fieldset>
        </form>

        <form method="post" action="login.php">
            <fieldset>
                <legend>Logowanie</legend>
                <label for="nick">
                    <input type="text" name="nick" id="" placeholder="Nick">
                </label>
                <br>
                <label for="email">
                    <input type="email" name="email" id="" placeholder="E-mail">
                </label>
                <br>
                <label for="password">
                    <input type="password" name="password" id=""
                    placeholder="Hasło">
                </label>
                <br>
                <input type="submit" value="Zaloguj">
                <br>
                <?php
                    if(isset($_SESSION['e_login'])){
                        echo "<p class='error'>".$_SESSION['e_login']."</p>";
                        unset($_SESSION['e_login']);
                    }
                ?>
            </fieldset>
        </form>
    </main>
<script src="indexAcceptRules.js">
  
</script>
<?php
    if(isset($_SESSION['register'])){
        echo $_SESSION['register'];
        unset($_SESSION['register']);
    }
?>
</body>
</html>