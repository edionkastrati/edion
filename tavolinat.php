<!DOCTYPE html>
<html lang="sq">
  <head>
    <meta charset="UTF-8" />
    <title>Tavolinat</title>

    <style>
      :root {
        --green: #2ecc71;
        --red: #e74c3c;
        --card: #ffffff;
        --shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
      }

      body {
        font-family: "Segoe UI", Arial, sans-serif;
        background: linear-gradient(135deg, #eef2f7, #f9fbff);
        padding: 40px;
      }

      .top-bar {
        display: flex;
        justify-content: flex-start;
        align-items: center;
        margin-bottom: 25px;
      }

      h2 {
        font-size: 26px;
      }

      .tables {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
        gap: 25px;
      }

      .table-wrap {
        position: relative;
        display: flex;
        justify-content: center;
      }

      .table {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        background: var(--card);
        border: 3px solid var(--green);
        color: var(--green);
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        font-weight: 700;
        box-shadow: var(--shadow);
        cursor: pointer;
        transition: 0.25s;
      }

      .table:hover {
        transform: translateY(-5px);
      }

      .table.busy {
        border-color: var(--red);
        color: var(--red);
      }

      .legend {
        margin-top: 40px;
        display: flex;
        gap: 30px;
        font-weight: 600;
      }

      .legend-item {
        display: flex;
        align-items: center;
        gap: 10px;
      }

      .box {
        width: 22px;
        height: 22px;
        border-radius: 6px;
      }

      .green { background: var(--green); }
      .red { background: var(--red); }
    </style>
  </head>

  <body>
    <div class="top-bar">
      <h2>Tavolinat</h2>
    </div>

    <div class="tables" id="tables"></div>

    <div class="legend">
      <div class="legend-item">
        <div class="box green"></div>
        Tavolina e lirë
      </div>
      <div class="legend-item">
        <div class="box red"></div>
        Tavolina e zënë
      </div>
    </div>

<script>
const tablesDiv = document.getElementById("tables");

function getAllTables() {
  return JSON.parse(localStorage.getItem("tavolinat")) || [];
}

function getAllOrders() {
  return JSON.parse(localStorage.getItem("orders")) || {};
}

function render() {
  const allTables = getAllTables();
  const allOrders = getAllOrders();
  tablesDiv.innerHTML = "";

  allTables.forEach((emri) => {
    const wrap = document.createElement("div");
    wrap.className = "table-wrap";

    const t = document.createElement("div");
    t.className = "table";

    const hasProducts =
      allOrders[emri] &&
      Object.keys(allOrders[emri]).length > 0;

    if (hasProducts) {
      t.classList.add("busy");
      t.innerHTML = `${emri}<br>E ZËNË`;
    } else {
      t.innerHTML = `${emri}<br>E LIRË`;
    }

    t.onclick = () => {
      localStorage.setItem("currentTable", emri);
      window.location.href = "menu.php";
    };

    wrap.appendChild(t);
    tablesDiv.appendChild(wrap);
  });
}

render();
</script>

  </body>
</html>
