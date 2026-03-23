<!DOCTYPE html>
<html lang="sq">
<head>
<meta charset="UTF-8">
<title>Raportet</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body {
  margin: 0;
  font-family: system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
  background: #f1f5f9;
}

.app { display: flex; min-height: 100vh; }

.sidebar {
  width: 240px;
  background: #020617;
  color: #e5e7eb;
  padding: 24px;
  position: relative;
}

.sidebar h5 { margin: 0; font-weight: 600; }
.sidebar small { color: #94a3b8; }

.menu { margin-top: 30px; }

.menu a {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 12px;
  margin-bottom: 8px;
  border-radius: 10px;
  color: #cbd5f5;
  text-decoration: none;
  font-size: 14px;
}

.menu a.active,
.menu a:hover {
  background: #f97316;
  color: #fff;
}

.logout-btn {
  position: absolute;
  bottom: 25px;
  left: 25px;
  padding: 10px 16px;
  background: #020617;
  color: #e5e7eb;
  border-radius: 10px;
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 14px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.35);
  cursor: pointer;
}

/* MAIN */
.main { flex: 1; padding: 40px; }
h4 { font-weight: 600; color: #020617; }

/* CARDS */
.card {
  border: none;
  border-radius: 16px;
  box-shadow: 0 15px 35px rgba(0,0,0,0.08);
}

.stat-card {
  padding: 20px;
  border-radius: 16px;
  color: #fff;
}

.green { background: #16a34a; }
.orange { background: #f97316; }
.blue { background: #2563eb; }

.stat-card h6 { font-size: 14px; }
.stat-card h3 { font-weight: 600; }

.table thead { background: #f8fafc; }
</style>
</head>

<body>

<div class="app">
  <aside class="sidebar">
    <h5>Te Cama</h5>
    <small>Panel Admin</small>

    <div class="menu">
      <a class="active" href="raportet.php"><i class="fa-solid fa-chart-line"></i> Raporte</a>
      <a href="perdoruesit.php"><i class="fa-solid fa-users"></i> Përdoruesit</a>
      <a href="shto tavolinat.php"><i class="fa-solid fa-table"></i> Tavolinat</a>
      <a href="regjistrimi i menus.php"><i class="fa-solid fa-mug-hot"></i> Produktet</a>
    </div>

    <div class="logout-btn" onclick="logout()">
      <i class="fa-solid fa-right-from-bracket"></i> Dil
    </div>
  </aside>
  <main class="main">

    <h4 class="mb-4">Raportet e Shitjeve</h4>

    <div class="row mb-4">
      <div class="col-md-4">
        <div class="stat-card green">
          <h6>Numri i Porosive</h6>
          <h3 id="totalOrders">0</h3>
        </div>
      </div>

      <div class="col-md-4">
        <div class="stat-card orange">
          <h6>Totali i Shitjeve (€)</h6>
          <h3 id="totalRevenue">0 €</h3>
        </div>
      </div>

      <div class="col-md-4">
        <div class="stat-card blue">
          <h6>Mesatarja për Porosi</h6>
          <h3 id="avgOrder">0 €</h3>
        </div>
      </div>
    </div>

    <div class="row mb-4">
      <div class="col-md-6">
        <div class="card p-4">
          <h6>Shitjet sipas Kamarierit</h6>
          <canvas id="waiterChart"></canvas>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card p-4">
          <h6>Produktet më të shitura</h6>
          <canvas id="productChart"></canvas>
        </div>
      </div>
    </div>
    

    <div class="card p-4 mb-4">
  <div class="card p-4 mb-4">
  <div class="row g-3 align-items-end">

    <div class="col-md-3">
      <label class="form-label">Kamarieri</label>
      <select id="waiterFilter" class="form-select">
        <option value="">Të Gjithë</option>
      </select>
    </div>

    <div class="col-md-3">
      <label class="form-label">Raport Ditor</label>
      <input type="date" id="dayFilter" class="form-control">
    </div>

    <div class="col-md-3">
      <label class="form-label">Raport Mujor</label>
      <input type="month" id="monthFilter" class="form-control">
    </div>

    <div class="col-md-3 d-flex gap-2">
      <button class="btn btn-primary w-100" onclick="filterReports()">Filtro</button>
      <button class="btn btn-success w-100" onclick="printReport()">Printo</button>
    </div>

  </div>
</div>

    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between mb-3">
          <h6 class="mb-0">Lista e Shitjeve</h6>
          <button class="btn btn-danger btn-sm" onclick="clearReports()">
            Pastro Raportin
          </button>
        </div>

        <table class="table align-middle">
          <thead>
            <tr>
              <th>Data</th>
              <th>Kamarieri</th>
              <th>Tavolina</th>
              <th>Totali (€)</th>
            </tr>
          </thead>
          <tbody id="salesTable"></tbody>
        </table>
      </div>
    </div>

  </main>

</div>

<script>

function logout(){
  localStorage.clear();
  window.location.href = "login.php";
}

let reports = JSON.parse(localStorage.getItem("salesReports")) || [];

const salesTable = document.getElementById("salesTable");
const waiterFilter = document.getElementById("waiterFilter");

init();

function init(){
  populateWaiters();
  renderReports(reports);
}

function populateWaiters(){
  let uniqueWaiters = [...new Set(reports.map(r => r.waiter))];
  uniqueWaiters.forEach(w=>{
    waiterFilter.innerHTML += `<option value="${w}">${w}</option>`;
  });
}

function renderReports(data){

  salesTable.innerHTML = "";

  let totalRevenue = 0;
  let waiterTotals = {};
  let productTotals = {};

  data.forEach(r => {

    const total = Number(r.total);

    totalRevenue += total;

    if(!waiterTotals[r.waiter]) waiterTotals[r.waiter]=0;
    waiterTotals[r.waiter]+=total;

    r.items.forEach(item=>{
     const qty = Number(item.quantity || item.qty || 1);
     if(!productTotals[item.name]) productTotals[item.name] = 0;
    productTotals[item.name] += qty;
    });
    

    salesTable.innerHTML += `
      <tr>
        <td>${r.date} ${r.time}</td>
        <td>${r.waiter}</td>
        <td>${r.table}</td>
        <td>${total.toFixed(2)}</td>
      </tr>
    `;
  });

  document.getElementById("totalOrders").innerText = data.length;
  document.getElementById("totalRevenue").innerText = totalRevenue.toFixed(2) + " €";
  document.getElementById("avgOrder").innerText =
  (data.length > 0 ? (totalRevenue/data.length).toFixed(2) : 0) + " €";

  updateCharts(waiterTotals, productTotals);
}

let waiterChart;
let productChart;

function updateCharts(waiterTotals, productTotals){

  if(waiterChart) waiterChart.destroy();
  if(productChart) productChart.destroy();

  waiterChart = new Chart(document.getElementById("waiterChart"),{
    type:"bar",
    data:{
      labels:Object.keys(waiterTotals),
      datasets:[{
        data:Object.values(waiterTotals),
        backgroundColor:"#2563eb"
      }]
    },
    options:{ plugins:{ legend:{ display:false }} }
  });

  productChart = new Chart(document.getElementById("productChart"),{
    type:"pie",
    data:{
      labels:Object.keys(productTotals),
      datasets:[{
        data:Object.values(productTotals),
        backgroundColor:["#16a34a","#f97316","#2563eb","#dc2626","#9333ea"]
      }]
    }
  });
}

function printReport(){

  let filtered = [...reports];

  if(waiterFilter.value){
    filtered = filtered.filter(r=>r.waiter === waiterFilter.value);
  }

  const selectedDay = document.getElementById("dayFilter").value;
  const selectedMonth = document.getElementById("monthFilter").value;

  if(selectedDay){

    filtered = filtered.filter(r=>{
    if(!r.date) return false;

    const reportDate = new Date(r.date).toISOString().split("T")[0];
    return reportDate === selectedDay;
    });

    let productTotals = {};
    let total = 0;

    filtered.forEach(r=>{
      total += Number(r.total);

      if(r.items){
        r.items.forEach(item=>{
          if(!productTotals[item.name]) productTotals[item.name]=0;
          const qty = Number(item.quantity || item.qty || 1);
          productTotals[item.name] += qty;
        });
      }
    });

    if(filtered.length === 0){
      alert("Nuk ka shitje për këtë datë!");
      return;
    }

    let content = `
      <h2>Raport Ditor</h2>
      <p>Data: ${selectedDay}</p>
      <p>Kamarieri: ${waiterFilter.value || "Të Gjithë"}</p>
      <hr>
    `;

    for(let product in productTotals){
      content += `<p>${product} - ${productTotals[product]} copë</p>`;
    }

    content += `
      <hr>
      <h3>Total Ditor: ${total.toFixed(2)} €</h3>
    `;

    openPrint(content);
    return;
  }

  if(selectedMonth){

    filtered = filtered.filter(r=>{
      return r.date && r.date.startsWith(selectedMonth);
    });

    let dailyTotals = {};
    let totalMonth = 0;

    filtered.forEach(r=>{
      if(!dailyTotals[r.date]) dailyTotals[r.date]=0;
      dailyTotals[r.date]+=Number(r.total);
      totalMonth += Number(r.total);
    });

    if(filtered.length === 0){
      alert("Nuk ka shitje për këtë muaj!");
      return;
    }

    let content = `
      <h2>Raport Mujor</h2>
      <p>Muaji: ${selectedMonth}</p>
      <p>Kamarieri: ${waiterFilter.value || "Të Gjithë"}</p>
      <hr>
    `;

    for(let day in dailyTotals){
      content += `<p>${day} - ${dailyTotals[day].toFixed(2)} €</p>`;
    }

    content += `
      <hr>
      <h3>Total Mujor: ${totalMonth.toFixed(2)} €</h3>
    `;

    openPrint(content);
    return;
  }

  alert("Zgjidh një datë ose muaj!");
}

function openPrint(content){
  let win = window.open("", "", "width=400,height=600");
  win.document.write(`
    <style>
      body{font-family:monospace;padding:20px}
      h2{text-align:center}
      hr{margin:10px 0}
    </style>
  `);
  win.document.write(content);
  win.document.close();
  win.print();
}

function clearReports(){
  if(confirm("A je i sigurt?")){
    localStorage.removeItem("salesReports");
    location.reload();
  }
}

</script>
</body>
</html>