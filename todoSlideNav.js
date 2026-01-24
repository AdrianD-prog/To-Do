// animated navigation <todo.php>
document.getElementById('hamburger').addEventListener('click', () => 
        {
            document.getElementById('menu').classList.toggle('active');
            document.getElementById('hamburger').classList.toggle('active');
            nav.classList.toggle("higherNav");
            document.querySelector("#hamburger > h3").classList.toggle("show");
            document.querySelectorAll("a > p").forEach(element => {
                    element.classList.toggle("show");
            });
        });