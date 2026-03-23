<!DOCTYPE html>
<html lang="sq">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Raporte & Analitike</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{
    margin:0;
    font-family:Arial, Helvetica, sans-serif;
    background:#f3f4f6;
}


.sidebar{
    width:240px;
    height:100vh;
    background:#0f172a;
    position:fixed;
    left:0;
    top:0;
    color:white;
    display:flex;
    flex-direction:column;
    justify-content:space-between;
    transition:0.3s;
}

.sidebar.active{
    left:0;
}

.logo{
    padding:25px;
    font-size:22px;
    font-weight:bold;
}

.menu{
    padding:10px;
}

.menu a{
    display:block;
    padding:14px;
    margin:8px 0;
    border-radius:10px;
    text-decoration:none;
    color:#cbd5e1;
    transition:0.3s;
}

.menu a:hover{
    background:#ff7a00;
    color:white;
    transform:translateX(5px);
}

.logout{
    padding:20px;
}

.logout a{
    display:block;
    text-align:center;
    padding:12px;
    border-radius:10px;
    background:#111827;
    color:white;
    text-decoration:none;
}

.logout a:hover{
    background:red;
}

/* MAIN */
.main{
    margin-left:240px;
    padding:30px;
    transition:0.3s;
}

.top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:15px;
}

.filters{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}

.filters select,
.filters input[type="date"]{
    padding:10px 16px;
    border-radius:20px;
    border:2px solid #ccc;
    background:#111;
    color:white;
    font-weight:bold;
    cursor:pointer;
}

.print{
    background:#0f172a;
    color:white;
    padding:10px 16px;
    border-radius:10px;
    text-decoration:none;
    font-weight:bold;
}

/* CHARTS */
.charts{
    display:flex;
    gap:20px;
    margin-top:30px;
}

.chart-box{
    background:white;
    padding:20px;
    border-radius:15px;
    flex:1;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}


.cards{
    display:flex;
    gap:20px;
    margin-top:20px;
}

.card{
    flex:1;
    padding:25px;
    background:white;
    border-radius:15px;
    font-size:18px;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.green{border-left:6px solid #22c55e;}
.orange{border-left:6px solid #f97316;}
.blue{border-left:6px solid #3b82f6;}


.hamburger{
    display:none;
    font-size:26px;
    cursor:pointer;
}




@media(max-width:1024px){
    .charts{
        flex-direction:column;
    }

    .cards{
        flex-direction:column;
    }
}


@media(max-width:768px){

    .sidebar{
        left:-100%;
        position:fixed;
        z-index:1000;
    }

    .sidebar.active{
        left:0;
    }

    .main{
        margin-left:0;
        padding:20px;
    }

    .hamburger{
        display:block;
    }

    .top{
        flex-direction:column;
        align-items:flex-start;
    }

    .filters{
        flex-direction:column;
        width:100%;
    }

    .filters select,
    .filters input,
    .print{
        width:100%;
        text-align:center;
    }
}
</style>
</head>

<body>

<div class="sidebar" id="sidebar">
<div>
    <div class="logo">Te Cama<br><small>Panel Admin</small></div>
    <div class="menu">
        <a href="admin.html">📊 Raporte</a>
        <a href="perdoruesit.html">👤 Përdoruesit</a>
    
        <a href="shto tavolinat.html">🍽 Shto Tavolinat</a>
        
      
        <a href="regjistrimi i menus.html">🍔 Regjistrimi Menu</a>
    </div>
</div>

<div class="logout">
    <a href="login.html">🚪 Dil</a>
</div>
</div>

<div class="main">

<div class="top">
    <div class="hamburger" onclick="toggleMenu()">☰</div>
    <h2>Raporte & Analitike</h2>

    <div class="filters">
        <select onchange="window.location.href=this.value;">
            <option value="forma e raportit per te gjith kamarjeret.html">Te gjithë kamarierët</option>
            <option value="forma e raportit ditor.html">Kamarieri 1</option>
            <option value="forma e raportit ditor kamarjeri 2.html">Kamarieri 2</option>
        </select>

        <select onchange="window.location.href=this.value;">
            <option value="">Zgjidh periudhën</option>
            <option value="forma e raportit ditor.html">Ditor</option>
            <option value="forma e raportit mujor.html">Mujor</option>
        </select>

        <input type="date">
        <a href="printo.html" class="print">Printo</a>
    </div>
</div>

<div class="charts">
    <div class="chart-box">
        <h3>Shitjet sipas Datës</h3>
        <canvas id="chart1"></canvas>
    </div>

    <div class="chart-box">
        <h3>Shitjet sipas Kamarierit</h3>
        <canvas id="chart2"></canvas>
    </div>
</div>

<div class="cards">
    <div class="card green">
        Totali i Porosive<br><b>5</b>
    </div>

    <div class="card orange">
        Totali i Ardhurave<br><b>50.40 €</b>
    </div>

    <div class="card blue">
        Mesatarja për Porosi<br><b>10.08 €</b>
    </div>
</div>

</div>

<script>
function toggleMenu(){
    document.getElementById("sidebar").classList.toggle("active");
}

new Chart(document.getElementById("chart1"),{
type:"bar",
data:{
labels:["29/01/2026"],
datasets:[{
label:"Totali (€)",
data:[50],
backgroundColor:"#f97316"
}]
}
});

new Chart(document.getElementById("chart2"),{
type:"bar",
data:{
labels:["Kamarier 2","Kamarier 1"],
datasets:[{
label:"Totali (€)",
data:[22,28],
backgroundColor:"#4f46e5"
}]
}
});
</script>

</body>
</html>



