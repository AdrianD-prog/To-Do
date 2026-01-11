<?php
    session_start();
    if(!(isset($_SESSION['logged']))){
        header("Location: index.php");
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
    <header>
        <h1>Lista Rzeczy Do Zrobienia</h1>
    </header>
    <main>
        <div id="add">
            <form action="">
                <input type="textarea" name="addtask" placeholder="Dodaj polecenie">
                <br>
                <input type="submit" value="Dodaj zadanie">
            </form>
        </div>
    </main>
    <footer>
    </footer>
</body>
</html>