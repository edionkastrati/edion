
<!DOCTYPE html>
<html lang="sq">
<head>
<meta charset="UTF-8">
<title>Menaxhimi i Tavolinave</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body {
  margin: 0;
  font-family: system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
  background: #f1f5f9;
}

.app {
  display: flex;
  min-height: 100vh;
}

.sidebar {
  width: 240px;
  background: #020617;
  color: #e5e7eb;
  padding: 24px;
  position: relative;
}

.sidebar h5 {
  margin: 0;
  font-weight: 600;
}

.sidebar small {
  color: #94a3b8;
}

.menu {
  margin-top: 30px;
}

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

.main {
  flex: 1;
  padding: 40px;
}

h4 {
  font-weight: 600;
  color: #020617;
}

.card {
  border: none;
  border-radius: 16px;
  box-shadow: 0 15px 35px rgba(0,0,0,0.08);
}

.btn-main {
  background: linear-gradient(135deg, #5570dd, #3cb5fb);
  color: #fff;
  border: none;
}

.btn-main:hover {
  opacity: 0.95;
  color: #fff;
}

.table-card {
  border-radius: 16px;
  box-shadow: 0 15px 35px rgba(0,0,0,0.08);
}

.action {
  margin-left: 12px;
  cursor: pointer;
  font-weight: 500;
}

.edit {
  color: #f6a429;
}

.delete {
  color: #dc2626;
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
}
</style>
</head>

<body>

<div class="app">

  <aside class="sidebar">
    <h5>Te Cama</h5>
    <small>Panel Admin</small>

    <div class="menu">
      <a href="raportet.php"><i class="fa-solid fa-chart-line"></i> Raporte</a>
      <a href="perdoruesit.php"><i class="fa-solid fa-users"></i> Përdoruesit</a>
      <a class="active" href="shto tavolinaa.php"><i class="fa-solid fa-table"></i> Tavolinat</a>
      <a href="regjistrimi i menus.php"><i class="fa-solid fa-mug-hot"></i> Produktet</a>
    </div>

    <div class="logout-btn">
      <i class="fa-solid fa-right-from-bracket"></i> Dil
    </div>
  </aside>

  <main class="main">
    <h4 class="mb-4">Menaxhimi i Tavolinave</h4>

  
    <div class="card table-card">
        <div class="card-body">
      
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Lista e Tavolinave</h5>
            <button class="btn btn-main" onclick="shtoAutomatik()">
              + Shto Tavolinë
            </button>
          </div>
      
          <table class="table align-middle">
            <thead class="table-light">
              <tr>
                <th>Emri i Tavolinës</th>
                <th class="text-end">Veprime</th>
              </tr>
            </thead>
            <tbody id="lista"></tbody>
          </table>
      
        </div>
      </div>
      

  </main>
</div>

<script>

    function getTavolinat() {
        return JSON.parse(localStorage.getItem("tavolinat")) || [];
    }
    
    function saveTavolinat(arr) {
        localStorage.setItem("tavolinat", JSON.stringify(arr));
    }
    
    if(!localStorage.getItem("tavolinat")){
        saveTavolinat(["T1","T2","T3","T4","T5","T6","T7"]);
    }
    
    function render() {
        const lista = document.getElementById("lista");
        lista.innerHTML = "";
    
        getTavolinat().forEach(emri => {
            const row = `
            <tr>
              <td>${emri}</td>
              <td class="text-end">
                <span style="color:#dc2626; cursor:pointer;" onclick="fshi('${emri}')">
                  Fshi
                </span>
              </td>
            </tr>
            `;
            lista.insertAdjacentHTML("beforeend", row);
        });
    }
    
    function shtoAutomatik(){
        let tavolinat = getTavolinat();
    
        const nr = tavolinat.length + 1;
        const emriRi = "T" + nr;
    
        tavolinat.push(emriRi);
        saveTavolinat(tavolinat);
        render();
    }
    
    function fshi(emri){
    let tavolinat = getTavolinat().filter(t => t !== emri);
    tavolinat = tavolinat.map((t, index) => "T" + (index + 1));
    saveTavolinat(tavolinat);
    render();
}
    
    render();
    
    </script>

</body>

</html>
