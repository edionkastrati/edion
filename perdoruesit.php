<!DOCTYPE html>
<html lang="sq">
<head>
<meta charset="UTF-8">
<title>Menaxhimi i Kamarierëve</title>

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
  background: linear-gradient(135deg, #f6a429, #f6a429);
  color: #fff;
  border: none;
}

.btn-main:hover {
  opacity: 0.95;
  color: #fff;
}

.role {
  background: #e5e7eb;
  color: #020617;
  padding: 4px 10px;
  border-radius: 6px;
  font-size: 13px;
  font-weight: 500;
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
      <a class="active" href="perdoruesit.php"><i class="fa-solid fa-users"></i> Përdoruesit</a>
      <a href="shto tavolinat.php"><i class="fa-solid fa-table"></i> Tavolinat</a>
      <a href="regjistrimi i menus.php"><i class="fa-solid fa-mug-hot"></i> Produktet</a>
    </div>

    <div class="logout-btn">
      <i class="fa-solid fa-right-from-bracket"></i> Dil
    </div>
  </aside>

  <main class="main">
    <h4 class="mb-4">Menaxhimi i Kamarierëve</h4>

    <div class="card mb-4">
      <div class="card-body">
        <div class="row g-3 align-items-end">
          <div class="col-md-4">
            <label class="form-label">Emri</label>
            <input type="text" id="emri" class="form-control">
          </div>

          <div class="col-md-4">
            <label class="form-label">Fjalëkalimi</label>
            <input type="password" id="password" class="form-control">
          </div>

          <div class="col-md-2">
            <label class="form-label">Roli</label>
            <select id="roli" class="form-select">
              <option value="WAITER">Kamarier</option>
              <option value="ADMIN">Admin</option>
            </select>
          </div>

          <div class="col-md-2 d-grid">
            <button class="btn btn-main" onclick="shtoPerdorues()">
              + Shto / Ruaj
            </button>
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <table class="table align-middle">
          <thead class="table-light">
            <tr>
              <th>Emri</th>
              <th>Roli</th>
              <th>Fjalëkalimi</th>
              <th class="text-end">Veprime</th>
            </tr>
          </thead>
          <tbody id="lista">
            <tr>
              <td>Administrator</td>
              <td><span class="role">ADMIN</span></td>
              <td>****</td>
              <td class="text-end">
                <span class="action edit">Edit</span>
                <span class="action delete">Fshi</span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </main>

</div>

<script>

let users = JSON.parse(localStorage.getItem("users")) || [];
let editIndex = -1;

// Nëse nuk ka usera → krijo admin default
if(users.length === 0){
    users.push({
        name: "Administrator",
        password: "1234",
        role: "ADMIN"
    });
    localStorage.setItem("users", JSON.stringify(users));
}




renderUsers();

function renderUsers(){

    const lista = document.getElementById("lista");
    lista.innerHTML = "";

    users.forEach((u, index) => {

        lista.innerHTML += `
        <tr>
            <td>${u.name}</td>
            <td><span class="role">${u.role}</span></td>
            <td>${u.password}</td>
            <td class="text-end">
                <span class="action edit" onclick="editUser(${index})">Edit</span>
                <span class="action delete" onclick="deleteUser(${index})">Fshi</span>
            </td>
        </tr>
        `;
    });
}

function shtoPerdorues(){

    const emri = document.getElementById("emri").value.trim();
    const password = document.getElementById("password").value.trim();
    const roli = document.getElementById("roli").value;

    if(emri === "" || password === ""){
        alert("Plotëso të gjitha fushat!");
        return;
    }

    // Mos lejo PIN të dyfishtë
    const pinExists = users.some((u,i) => u.password === password && i !== editIndex);
    if(pinExists){
        alert("Ky PIN ekziston!");
        return;
    }

    if(editIndex === -1){
        // SHTO
        users.push({ name: emri, password: password, role: roli });
    } else {
        // EDITO
        users[editIndex] = { name: emri, password: password, role: roli };
        editIndex = -1;
    }

    localStorage.setItem("users", JSON.stringify(users));
    renderUsers();

    document.getElementById("emri").value = "";
    document.getElementById("password").value = "";
}

function editUser(index){

    const user = users[index];

    document.getElementById("emri").value = user.name;
    document.getElementById("password").value = user.password;
    document.getElementById("roli").value = user.role;

    editIndex = index;
}

function deleteUser(index){

    if(users[index].role === "ADMIN"){
        alert("Admin nuk mund të fshihet!");
        return;
    }

    if(confirm("A je i sigurt?")){
        users.splice(index,1);
        localStorage.setItem("users", JSON.stringify(users));
        renderUsers();
    }
}

</script>
</body>
</html>

