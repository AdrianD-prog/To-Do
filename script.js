const accept = document.getElementById('accept');
const register = document.getElementById('register');

accept.addEventListener("change",()=>{
    accept.checked ? register.disabled = false: register.disabled = true;
});