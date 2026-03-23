<!DOCTYPE html>
<html lang="sq">
<head>
<meta charset="UTF-8">
<title>Forma e Raportit Mujor - Të Gjithë Kamarierët</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{
    margin:0;
    font-family:Arial, sans-serif;
    background:linear-gradient(to right,#dfe4ea,#f1f2f6);
}

.container{
    padding:25px;
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.header h2{
    margin:0;
    color:#2f3542;
}

.filters{
    display:flex;
    gap:10px;
}

select,button{
    padding:8px 12px;
    border-radius:6px;
    border:1px solid #ccc;
    font-size:14px;
}

button{
    background:#1e272e;
    color:white;
    border:none;
    cursor:pointer;
}

.top-charts{
    display:flex;
    gap:20px;
    margin-bottom:20px;
}

.card{
    flex:1;
    background:#f8f9fb;
    padding:20px;
    border-radius:15px;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
}

.card h3{
    margin-top:0;
    margin-bottom:15px;
    color:#2f3542;
}

canvas{
    height:260px !important;
}

.stats{
    display:flex;
    gap:20px;
}

.stat{
    flex:1;
    background:#f8f9fb;
    padding:20px;
    border-radius:15px;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
    position:relative;
}

.stat h4{
    margin:0;
    font-size:14px;
    color:#57606f;
}

.stat p{
    margin:10px 0 0;
    font-size:26px;
    font-weight:bold;
    color:#2f3542;
}

.stat::before{
    content:"";
    position:absolute;
    left:0;
    top:0;
    width:6px;
    height:100%;
    border-radius:15px 0 0 15px;
}

.green::before{ background:#2ed573; }
.orange::before{ background:#ffa502; }
.blue::before{ background:#3742fa; }

</style>
</head>

<body>

<div class="container">

    <div class="header">
        <h2>Raporte & Analitikë - Të Gjithë Kamarierët (Mujor)</h2>

        <div class="filters">

            <select onchange="ndryshoFaqen(this.value)">
                <option value="forma e raportit mujor.html">Kamarier 1</option>
                <option value="forma e raportit mujor kamarjeri 2.html">Kamarier 2</option>
                <option value="forma e raportit mujor per te gjith kamarjeret.html" selected>Të gjithë Kamarierët</option>
            </select>

            <select onchange="ndryshoRaportin(this.value)">
                <option value="forma e raportit ditor.html">Ditor</option>
                <option value="forma e raportit mujor.html" selected>Mujor</option>
            </select>

            <select>
                <option selected>Janar 2026</option>
            </select>

            <button onclick="window.print()">Printo</button>

        </div>
    </div>

    <div class="top-charts">

        <div class="card">
            <h3>Shitjet sipas Ditëve</h3>
            <canvas id="dateChart"></canvas>
        </div>

        <div class="card">
            <h3>Totali Mujor sipas Kamarierëve</h3>
            <canvas id="waiterChart"></canvas>
        </div>

    </div>

    <div class="stats">
        <div class="stat green">
            <h4>Totali i Porosive</h4>
            <p>25</p>
        </div>

        <div class="stat orange">
            <h4>Totali i Ardhurave</h4>
            <p>680.00 €</p>
        </div>

        <div class="stat blue">
            <h4>Mesatarja për Porosi</h4>
            <p>27.20 €</p>
        </div>
    </div>

</div>

<script>

// Grafiku total sipas ditëve (kombinuar)
new Chart(document.getElementById("dateChart"),{
    type:"bar",
    data:{
        labels:["1 Jan","2 Jan","3 Jan","4 Jan","5 Jan","6 Jan"],
        datasets:[{
            label:"Totali (€)",
            data:[120,80,70,110,130,170],
            backgroundColor:"#a65c00"
        }]
    },
    options:{
        plugins:{ legend:{ position:"bottom" }},
        scales:{ y:{ beginAtZero:true }}
    }
});

// Grafiku sipas kamarierëve
new Chart(document.getElementById("waiterChart"),{
    type:"bar",
    data:{
        labels:["Kamarier 1","Kamarier 2"],
        datasets:[{
            label:"Totali Mujor (€)",
            data:[345,335],
            backgroundColor:["#3b3bbf","#3b3bbf"]
        }]
    },
    options:{
        plugins:{ legend:{ position:"bottom" }},
        scales:{ y:{ beginAtZero:true }}
    }
});

function ndryshoRaportin(faqja){
    window.location.href = faqja;
}
function ndryshoFaqen(faqja){
    window.location.href = faqja;
}

</script>

</body>
</html>