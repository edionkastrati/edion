<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Te Cama | Login</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
* { box-sizing:border-box; margin:0; padding:0; font-family:'Poppins', sans-serif; }
body {
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(135deg, #0f172a, #1e293b);
    color:#fff;
    padding:20px;}

.container {
    display:flex;
    max-width:1000px;
    width:100%;
    flex-wrap:wrap;}

.left-col {
    flex:1;
    display:flex;
    flex-direction:column;
    justify-content:center; 
    align-items:center;    
    padding:10px;
    gap:15px;
    text-align:center;}

.left-col .icon { font-size:120px; } 
.left-col h1 { font-size:36px; }
.left-col p { font-size:18px; opacity:1; }

.right-col {
    flex:1.3; 
    display:flex;
    flex-direction:column;
    justify-content:center; 
    align-items:center;
    padding:20px;
    gap:15px;}

h3 { font-size:20px; margin-bottom:8px; }

#pin {
    width:100%;
    max-width:350px;
    padding:10px;
    font-size:20px;
    text-align:center;
    border-radius:10px;
    border:1px solid #555;
    background: rgba(255,255,255,0.1);
    color:#fff;
    letter-spacing:6px;
    transition:0.2s ease;
    margin-top:10px;}

#pin:focus { outline:none; border-color:#f59e0b; }

.numpad {
    display:grid;
    grid-template-columns: repeat(3, 1fr);
    gap:8px;
    justify-items:center;
    width:100%;
    max-width:350px;}

.numpad button {
    width:60px;
    height:60px;
    border:none;
    border-radius:50%;
    background: rgba(255,255,255,0.15);
    color:#fff;
    font-size:16px;
    font-weight:500;
    cursor:pointer;
    transition:0.2s ease;}

.numpad button:hover {
    background:#f59e0b;
    color:#111;
    transform:scale(1.1);}

.numpad button:active { transform:scale(0.95); }

.error { color:#ff6b6b; font-size:14px; min-height:18px; }

.submit-btn {
    width:100%;
    max-width:350px;
    padding:10px;
    font-size:16px;
    font-weight:500;
    color:#111;
    background:#f59e0b;
    border:none;
    border-radius:10px;
    cursor:pointer;
    transition:0.2s ease;}

.submit-btn:hover { background:#d97706; color:#fff; }

.switch {
    font-size:14px;
    cursor:pointer;
    text-decoration:underline;
    opacity:0.85;
    margin-top:5px;}
  
@media(max-width:800px){
    .container { flex-direction:column; }
    .left-col, .right-col { padding:15px; }
    #pin, .numpad, .submit-btn { max-width:90%; }
    .numpad button { width:45px; height:45px; font-size:14px; }
    .left-col .icon { font-size:100px; }
    .left-col h1 { font-size:32px; }}

</style>
</head>
<body>

<div class="container">

    <!--coli majt -->
    <div class="left-col">
        <div class="icon">☕</div>
        <h1>Te Cama</h1>
        <p>Caffe & Pizzeria</p>
    </div>

    <!-- coli djatht-->
    <div class="right-col">
        <h3 id="roleTitle">Hyrja Administrator</h3>

        <input type="password" id="pin" maxlength="6" readonly placeholder="PIN">

        <div class="numpad">
            <button type="button">1</button>
            <button type="button">2</button>
            <button type="button">3</button>
            <button type="button">4</button>
            <button type="button">5</button>
            <button type="button">6</button>
            <button type="button">7</button>
            <button type="button">8</button>
            <button type="button">9</button>
            <button type="button">C</button>
            <button type="button">0</button>
            <button type="button">⌫</button>
        </div>

        <div class="error" id="errorMsg"></div>
        <button class="submit-btn" id="loginBtn">Hyni</button>
        <div class="switch" id="switchRole">Hyrje si Kamarier</div>
    </div>

</div>

<script>
let isAdmin = true;

const roleTitle = document.getElementById("roleTitle");
const switchRole = document.getElementById("switchRole");
const errorMsg = document.getElementById("errorMsg");
const pinInput = document.getElementById("pin");
const numButtons = document.querySelectorAll(".numpad button");
const loginBtn = document.getElementById("loginBtn");

let users = JSON.parse(localStorage.getItem("users")) || [];

if(users.length === 0){

    users.push({
        name: "Administrator",
        password: "1234",
        role: "ADMIN"
    });

    localStorage.setItem("users", JSON.stringify(users));
}

const user = users.find(u => u.password === pin);

switchRole.addEventListener("click", () => {
    isAdmin = !isAdmin;

    roleTitle.textContent = isAdmin ? "Hyrja Administrator" : "Hyrja Kamarier";
    switchRole.textContent = isAdmin ? "Hyrje si Kamarier" : "Hyrje si Administrator";

    pinInput.value = "";
    errorMsg.textContent = "";
});

numButtons.forEach(button => {
    button.addEventListener("click", () => {

        const value = button.textContent;

        if(value === "C"){
            pinInput.value = "";
        }
        else if(value === "⌫"){
            pinInput.value = pinInput.value.slice(0,-1);
        }
        else{
            if(pinInput.value.length < 6){
                pinInput.value += value;
            }
        }

    });
});

loginBtn.addEventListener("click", () => {

    const pin = pinInput.value;

    if(pin === ""){
        errorMsg.textContent = "Shkruani PIN-in!";
        return;
    }

    const users = JSON.parse(localStorage.getItem("users")) || [];

    const user = users.find(u => u.password === pin);

    if(!user){
        errorMsg.textContent = "PIN i gabuar!";
        return;
    }

    localStorage.setItem("role", user.role);
    localStorage.setItem("waiterName", user.name);

    if(user.role === "ADMIN"){
        window.location.href = "raportet.php";
    }else{
        window.location.href = "tavolinat.php";
    }

});
</script>
</body>
</html>