<!DOCTYPE html>
<html lang="sq">
<head>
<meta charset="UTF-8" />
<title>TE CAMA - Kamarier</title>

<style>
:root{
  --green:#2e7d32;
  --green-light:#e8f5e9;
  --orange:#d65a1f;
  --gray-bg:#f2f3f5;
  --dark:#1f2937;
}

*{
  box-sizing:border-box;
  font-family:Arial, sans-serif;
}
body{
  margin:0;
  background:var(--gray-bg);
}

.app{
  display:flex;
  height:100vh;
}

.order{
  width:32%;
  background:#1f2937;
  color:#fff;
  padding:15px;
  display:flex;
  flex-direction:column;
}

.order h2{
  text-align:center;
  margin:0;
  font-size:20px;
}

.divider{
  border-bottom:1px solid rgba(255,255,255,.2);
  margin:10px 0;
}

.order-list{
  flex:1;
  overflow-y:auto;
}

.order-item{
  display:grid;
  grid-template-columns:1fr auto auto;
  gap:10px;
  align-items:center;
  font-size:15px;
  margin-bottom:8px;
  background:#2b3645;
  padding:8px;
  border-radius:6px;
}

.order-item.locked{
  opacity:.6;
}

.order-item.locked .qty button {
  opacity: 0.5;
  pointer-events: none;
  background: #666;
}

.qty{
  display:flex;
  align-items:center;
  gap:6px;
}

.qty button{
  width:28px;
  height:28px;
  border:none;
  cursor:pointer;
  background:#444;
  color:#fff;
  border-radius:4px;
  font-weight:bold;
  font-size:16px;
}

.qty button:hover:not(:disabled) {
  background:#666;
}

.total{
  font-size:24px;
  font-weight:bold;
  text-align:right;
  background:#111827;
  padding:15px;
  border-radius:6px;
  margin-top:10px;
}

.actions{
  display:flex;
  flex-direction:column;
  gap:12px;
  margin-top:15px;
}

.actions button{
  padding:15px;
  font-size:16px;
  border:none;
  cursor:pointer;
  border-radius:8px;
  font-weight:bold;
  transition: all 0.2s;
}

.actions button:first-child{
  background:#374151;
  color:#fff;
}

.actions button:first-child:hover:not(:disabled) {
  background:#4b5563;
}

.actions button:last-child{
  background:var(--green);
  color:#fff;
  font-size:18px;
  padding:18px;
}

.actions button:last-child:hover:not(:disabled) {
  background:#1e5f20;
}

.actions button:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.menu{
  width:68%;
  padding:15px;
  background:#fff;
  overflow-y:auto;
}

.brand{
  text-align:center;
  font-size:26px;
  margin:0;
  font-weight:bold;
  color:#111;
}

.categories{
  display:flex;
  gap:10px;
  margin:15px 0;
  flex-wrap:wrap;
}

.categories button{
  padding:12px 24px;
  border:none;
  background:#e5e7eb;
  border-radius:25px;
  cursor:pointer;
  font-weight:bold;
  font-size:15px;
  transition: all 0.2s;
}

.categories button.active{
  background:var(--orange);
  color:#fff;
}

.categories button:hover:not(.active) {
  background:#d1d5db;
}

.items{
  display:grid;
  grid-template-columns:repeat(auto-fill,minmax(220px,1fr));
  gap:15px;
}

.item{
  background:#f9fafb;
  padding:20px;
  border-radius:12px;
  text-align:left;
  cursor:pointer;
  box-shadow:0 2px 5px rgba(0,0,0,.08);
  transition:.2s;
  border: 2px solid transparent;
}

.item:hover:not(.out-of-stock) {
  transform:scale(1.03);
  border-color: var(--orange);
}

.item-name{
  font-weight:bold;
  margin-bottom:8px;
  font-size:16px;
}

.item-price{
  color:var(--orange);
  font-weight:bold;
  font-size:18px;
}

.item-stock{
  font-size:13px;
  color:#6b7280;
  margin-top:8px;
  padding-top:8px;
  border-top:1px dashed #e5e7eb;
}

.item.out-of-stock {
  opacity: 0.5;
  cursor: not-allowed;
  background: #f3f4f6;
}

.back-btn{
  margin-bottom:15px;
  padding:12px;
  border:none;
  background:#374151;
  color:#fff;
  border-radius:8px;
  cursor:pointer;
  font-weight:bold;
  width:100%;
  font-size:16px;
}

.back-btn:hover {
  background:#4b5563;
}

.modal{
  position:fixed;
  inset:0;
  background:rgba(0,0,0,.5);
  display:none;
  align-items:center;
  justify-content:center;
  z-index:1000;
}

.receipt{
  width:380px;
  max-width:95%;
  background:#fff;
  padding:25px;
  border-radius:12px;
  box-shadow:0 10px 25px rgba(0,0,0,.3);
}

.receipt-header{
  text-align:center;
  margin-bottom:20px;
  border-bottom:2px dashed var(--orange);
  padding-bottom:12px;
}

.receipt-header h3{
  margin:0;
  color:var(--orange);
  font-size:28px;
}

.receipt-header small{
  color:#555;
  font-style:italic;
  font-size:14px;
}

.receipt-items{
  margin:15px 0;
  max-height:350px;
  overflow-y:auto;
}

.receipt-item{
  display:flex;
  justify-content:space-between;
  font-size:15px;
  margin-bottom:8px;
  padding:5px 0;
  border-bottom:1px dotted #eee;
}

.receipt-total{
  font-size:22px;
  font-weight:bold;
  text-align:right;
  border-top:2px solid #ccc;
  padding-top:12px;
  margin-top:12px;
}

.receipt-footer{
  margin-top:20px;
  text-align:center;
  font-size:14px;
  color:#777;
  border-top:1px dashed #aaa;
  padding-top:15px;
}

.print-btn{
  width:100%;
  margin-top:20px;
  padding:14px;
  background:var(--orange);
  color:#fff;
  border:none;
  border-radius:8px;
  font-weight:bold;
  cursor:pointer;
  font-size:16px;
  transition: background 0.2s;
}

.print-btn:hover {
  background:#b34f1a;
}

.table-badge {
  background: var(--orange);
  color: white;
  padding: 5px 10px;
  border-radius: 20px;
  font-size: 14px;
  display: inline-block;
  margin-left: 10px;
}

.locked-badge {
  background: #374151;
  color: white;
  padding: 3px 8px;
  border-radius: 12px;
  font-size: 11px;
  margin-left: 8px;
}
</style>
</head>

<body>

<div class="app">
  <div class="order">
    <a href="tavolinat.php" id="tavolina"><button class="back-btn">← Tavolinat</button></a>
    <h2>Fatura</h2>
    <div class="divider"></div>
    <div class="order-list" id="orderList"></div>
    <div class="divider"></div>
    <div class="total">Totali: €<span id="total">0.00</span></div>
    <div class="actions">
      <button onclick="sendToBar()" id="sendToBarBtn">POROSIT NË SHANK</button>
      <button onclick="showReceipt()" id="finishOrderBtn">PERFUNDO / MBYLL POROSINË</button>
    </div>
  </div>

  <div class="menu">
    <h2 class="brand">TE CAMA</h2>
    <div class="divider"></div>
    <div class="categories" id="categories"></div>
    <div class="items" id="items"></div>
  </div>
</div>

<div class="modal" id="modal" onclick="if(event.target.id==='modal')this.style.display='none'">
  <div class="receipt" id="receiptContent"></div>
</div>

<script>
let products = JSON.parse(localStorage.getItem('products')) || [];


let categories = [...new Set(products.map(p => p.category))];

let currentTable = localStorage.getItem("currentTable");
if (!currentTable) {
  window.location.href = "tavolinat.php";
}

document.querySelector(".back-btn").innerHTML =
  `← Tavolina: <span class="table-badge">${currentTable}</span>`;
function getAllOrders() {
  return JSON.parse(localStorage.getItem("orders")) || {};
}

function saveAllOrders(all) {
  localStorage.setItem("orders", JSON.stringify(all));
}

let allOrders = getAllOrders();
let order = allOrders[currentTable] || {};

const categoriesDiv = document.getElementById('categories');
categoriesDiv.innerHTML = '';

categories.forEach((cat, i) => {
  const b = document.createElement('button');
  b.textContent = cat.toUpperCase();
  if (i === 0) b.classList.add('active');
  b.onclick = () => showCategory(cat, b);
  categoriesDiv.appendChild(b);
});

if (categories.length > 0) {
  showCategory(categories[0], categoriesDiv.firstChild);
}

function showCategory(cat, btn) {
  document.querySelectorAll('.categories button')
    .forEach(b => b.classList.remove('active'));
  btn.classList.add('active');

  const itemsDiv = document.getElementById('items');
  itemsDiv.innerHTML = '';

  products
    .filter(p => p.category === cat)
    .forEach(item => {
      const d = document.createElement('div');
      d.className = `item ${item.stock <= 0 ? 'out-of-stock' : ''}`;
      d.innerHTML = `
        <div class="item-name">${item.name}</div>
        <div class="item-price">${item.price.toFixed(2)} €</div>
        <div class="item-stock">📦 Stoku: ${item.stock}</div>
      `;
      if (item.stock > 0) {
        d.onclick = () => addItem(item);
      }
      itemsDiv.appendChild(d);
    });
}

function addItem(item) {
  const productFromStore = products.find(p => p.name === item.name);

  if (!order[item.name]) {
    order[item.name] = { ...item, qty: 0, lockedQty: 0 };
  }

  if (order[item.name].qty < productFromStore.stock) {
    order[item.name].qty++;
    saveOrder();
    renderOrder();
  } else {
    alert('Nuk ka stok të mjaftueshëm!');
  }
}

function changeQty(name, delta) {
  const item = order[name];
  if (!item) return;

  const productFromStore = products.find(p => p.name === name);

  if (delta < 0 && item.qty - 1 < item.lockedQty) {
    alert('Kjo sasi është dërguar në shank dhe nuk mund të zvogëlohet!');
    return;
  }

  if (delta > 0 && item.qty + 1 > productFromStore.stock) {
    alert('Nuk ka stok të mjaftueshëm!');
    return;
  }

  item.qty += delta;

  if (item.qty <= 0) {
    delete order[name];
  }

  saveOrder();
  renderOrder();
}

function saveOrder() {
  allOrders[currentTable] = order;
  saveAllOrders(allOrders);
}

function renderOrder() {
  const list = document.getElementById('orderList');
  list.innerHTML = '';
  let total = 0;

  const hasLockedItems = Object.values(order).some(item => item.lockedQty > 0);

  Object.values(order).forEach(i => {
    total += i.price * i.qty;

    const isLocked = i.lockedQty === i.qty && i.qty > 0;
    const isPartiallyLocked = i.lockedQty > 0 && i.lockedQty < i.qty;

    const d = document.createElement('div');
    d.className = `order-item ${isLocked ? 'locked' : ''}`;

    let qtyButtons = '';
    
    if (isLocked) {
      qtyButtons = `
        <div class="qty">
          <button disabled>-</button>
          ${i.qty}
          <button disabled>+</button>
          <span class="locked-badge">SHANK</span>
        </div>
      `;
    } else if (isPartiallyLocked) {
      qtyButtons = `
        <div class="qty">
          <button onclick="changeQty('${i.name}',-1)">-</button>
          ${i.qty} 
          <span class="locked-badge" style="background:#d65a1f;">${i.lockedQty} në shank</span>
          <button onclick="changeQty('${i.name}',1)">+</button>
        </div>
      `;
    } else {
      qtyButtons = `
        <div class="qty">
          <button onclick="changeQty('${i.name}',-1)">-</button>
          ${i.qty}
          <button onclick="changeQty('${i.name}',1)">+</button>
        </div>
      `;
    }

    d.innerHTML = `
      <span>${i.name}</span>
      ${qtyButtons}
      <span>€${(i.price * i.qty).toFixed(2)}</span>
    `;

    list.appendChild(d);
  });

  document.getElementById('total').innerText = total.toFixed(2);
  
  const sendToBarBtn = document.getElementById('sendToBarBtn');
  if (sendToBarBtn) {
    const allLocked = Object.values(order).length > 0 && 
                      Object.values(order).every(item => item.lockedQty === item.qty);
    sendToBarBtn.disabled = Object.keys(order).length === 0 || allLocked;
  }
}

function sendToBar() {
  Object.values(order).forEach(item => {
    item.lockedQty = item.qty;
  });

  saveOrder();
  renderOrder();
  const btn = document.getElementById('sendToBarBtn');
  const originalText = btn.innerText;
  btn.innerText = '✓ Dërguar!';
  setTimeout(() => {
    btn.innerText = originalText;
  }, 1000);
}

function showReceipt() {
  let total = 0;
  let itemsHtml = '';

  Object.values(order).forEach(item => {
    if (item.qty > 0) {
      const subtotal = item.price * item.qty;
      total += subtotal;
      itemsHtml += `
        <div class="receipt-item">
          <span>${item.qty} x ${item.name}</span>
          <span>€${subtotal.toFixed(2)}</span>
        </div>
      `;

      const productIndex = products.findIndex(p => p.name === item.name);
      if (productIndex !== -1) {
        products[productIndex].stock -= item.qty;
      }
    }
  });

  if (total === 0) return;

  saveSaleToReport(total);
  localStorage.setItem('products', JSON.stringify(products));

  const now = new Date();
  const dateTime = now.toLocaleDateString('sq-AL') + ' ' + now.toLocaleTimeString('sq-AL');

  document.getElementById('receiptContent').innerHTML = `
    <div class="receipt-header">
      <h3>TE CAMA</h3>
      <small>Kafe & Piceri</small>
      <div style="margin-top:8px; font-weight:bold;">Tavolina: ${currentTable}</div>
      <div style="font-size:12px; color:#666;">${dateTime}</div>
    </div>
    <div class="receipt-items">${itemsHtml}</div>
    <div class="receipt-total">Totali: €${total.toFixed(2)}</div>
    <div class="receipt-footer">
      Faleminderit për vizitën! <br>
      Ju mirëpresim përsëri!
    </div>
    <button class="print-btn" onclick="printReceiptAndFinish()">Printo Faturën</button>
    <button class="print-btn" onclick="finishWithoutPrinting()" style="background:#374151; margin-top:10px;">✓ Përfundo pa printim</button>
  `;

  document.getElementById('modal').style.display = 'flex';
}

function printReceiptAndFinish() {
  window.print();
  setTimeout(() => {
    finishOrder();
  }, 500);
}

function finishWithoutPrinting() {
  finishOrder();
}

function finishOrder() {
  delete allOrders[currentTable];
  saveAllOrders(allOrders);
  localStorage.removeItem("currentTable");
  document.getElementById('modal').style.display = 'none';
  window.location.href = "tavolinat.php";
}

 function saveSaleToReport(totalAmount) {

  let reports = JSON.parse(localStorage.getItem("salesReports")) || [];
  const now = new Date();

  reports.push({
    waiter: localStorage.getItem("waiterName"),
    table: currentTable,
    total: totalAmount,
    items: Object.values(order),
    date: now.toISOString().split("T")[0],
    time: now.toLocaleTimeString("sq-AL")
  });

  localStorage.setItem("salesReports", JSON.stringify(reports));
}

document.addEventListener('DOMContentLoaded', function() {
  if (!document.getElementById('sendToBarBtn')) {
    const actionsDiv = document.querySelector('.actions');
    if (actionsDiv) {
      const sendBtn = document.createElement('button');
      sendBtn.id = 'sendToBarBtn';
      sendBtn.onclick = sendToBar;
      sendBtn.innerText = 'POROSIT NË SHANK';
      actionsDiv.insertBefore(sendBtn, actionsDiv.firstChild);
    }
  }
});

renderOrder();
</script>

</body>
</html>
