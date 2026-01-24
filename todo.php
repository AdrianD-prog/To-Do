<?php
    session_start();
    if(!isset($_SESSION['logged']))
    {
        header("Location: index.php");
        exit();
    }
    include_once("connect.php");
    $pdo = new PDO('mysql:host='.$db_host.';dbname='.$db_name,$db_user,$db_pass);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="test.css">
    <title>To Do</title>
</head>
<body>
    <nav>
            <ul class="menu" id="menu">
                <li id="hamburger">
                    <h3>TO DO</h3>
                    <div class="hamburger">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </li>
                <li><a href="#">
                        M
                       <p> Strona główna </p>
                </a></li>
                <li><a href="#">
                    M
                    <p>O nas</p>
                </a></li>
                <li><a href="#">
                    M
                    <p>Kontakt</p>
                </a></li>
                <li><a href="#">
                    M
                    <p>Zmień motyw</p>
                </a></li>
                <li><a href="#">
                    M
                    <p>Wyloguj</p>
                </a></li>
            </ul>
    </nav>
    <main>
        <header>
            <h2>Dashboard</h2>
            <div id="account">
                <div class="imgInAccount"></div>
                <p>
                <?php echo $_SESSION['nick'];?>
                </p>
                <button id="more">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </header>


        <div id="accountPanel">
            <div>
                <span id="close">X</span>
                <p>Zmiany</p>
                <span></span>
            </div>
           

        </div>


        <section>
            <fieldset id="tasks" class="elementInSection">
                <legend>
                    <h1>
                        Tasks
                    </h1>        
                </legend>

                <?php
                    $stmt = $pdo->prepare("SELECT ");


                ?>
            </fieldset>

            <fieldset id="chart" class="elementInSection">
                <legend>
                    <h1>
                        Chart
                    </h1>
                </legend>
            </fieldset>

            <div id="activity" class="elementInSection">

            </div>

            <div id="points" class="elementInSection">

            </div>
        </section>
        
    </main>
    <script src="todoSlideNav.js"></script>
    <script>
        

        document.getElementById("more").addEventListener("click",()=>{
            document.getElementById("accountPanel").classList.toggle("showPanel");


        });
    </script>
</body>
</html>