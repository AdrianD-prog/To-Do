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
            <div class="hamburger" id="hamburger">
                <h3>TO DO</h3>
                <span></span>
                <span></span>
                <span></span>
            </div>
            <div style="clear: both;"></div>
            <ul class="menu" id="menu">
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
                <div id="img"></div>
                <p>Adamek</p>
                <div id="more">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </header>

        <section>
            <fieldset id="tasks">
                <legend>
                    <h1>Tasks</h1>        
                </legend>
            </fieldset>

            <div id="chart">

            </div>

            <div id="activity">

            </div>

            <div id="points">

            </div>
        </section>

    </main>

    <script>
        const hamburger = document.getElementById('hamburger');
        const menu = document.getElementById('menu');
        const nav = document.querySelector("nav");
        const hid = document.querySelectorAll("a > p");
        const main = document.querySelector("main");
        const navh3 = document.querySelector("#hamburger > h3");

        setInterval(()=>{
            main.style.height = document.documentElement.clientHeight+"px";
            nav.style.height = document.documentElement.clientHeight+"px";
        },100);
        
        
        hamburger.addEventListener('click', () => {
            menu.classList.toggle('active');
            hamburger.classList.toggle('active');
            
            if(hamburger.classList.contains('active')){
                nav.classList.add("higherNav");
                navh3.classList.add("show");
                hid.forEach(element => {
                    element.classList.add("show");
                });
            }
            else{
                nav.classList.remove("higherNav");
                navh3.classList.remove("show");
                hid.forEach(element => {
                    element.classList.remove("show");
                });

            }
           
        });

    </script>
</body>
</html>