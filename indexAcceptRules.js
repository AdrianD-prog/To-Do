 // accept rules in registration <index.php>
 document.getElementById('accept').addEventListener("change",()=>{
    this.checked ? document.getElementById('register').disabled = false: document.getElementById('register').disabled = true;
});

