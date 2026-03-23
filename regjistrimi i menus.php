<!DOCTYPE html>
<html lang="sq">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Regjistrimi i Menus</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>

body{
margin:0;
font-family:system-ui,-apple-system,BlinkMacSystemFont,sans-serif;
background:#eef1f5;
}

.app{
display:flex;
min-height:100vh;
}

/* SIDEBAR */

.sidebar{
width:240px;
background:#020617;
color:#e5e7eb;
padding:24px;
}

.sidebar h5{
margin:0;
font-weight:600;
}

.sidebar small{
color:#94a3b8;
}

.menu{
margin-top:30px;
}

.menu a{
display:flex;
align-items:center;
gap:10px;
padding:10px 12px;
margin-bottom:8px;
border-radius:10px;
color:#cbd5f5;
text-decoration:none;
font-size:14px;
}

.menu a.active,
.menu a:hover{
background:#f97316;
color:#fff;
}

.logout-btn{
position:absolute;
bottom:25px;
left:25px;
padding:10px 16px;
background:#020617;
color:#e5e7eb;
border-radius:10px;
display:flex;
align-items:center;
gap:8px;
font-size:14px;
box-shadow:0 10px 25px rgba(0,0,0,0.35);
}

/* MAIN */

.main{
flex:1;
padding:40px;
}

h2{
margin-bottom:15px;
font-weight:600;
}

/* FORM */

.form-box{
background:#f3f4f6;
padding:15px;
border-radius:6px;
display:flex;
gap:15px;
align-items:center;
flex-wrap:wrap;
}

.form-box input,
.form-box select{
padding:8px;
border:1px solid #d1d5db;
border-radius:4px;
width:180px;
font-size:14px;
}

.form-box button{
background:#d97706;
color:white;
border:none;
padding:9px 18px;
border-radius:4px;
cursor:pointer;
font-weight:500;
}

.form-box button:hover{
background:#b45309;
}

.category-section{
margin:20px 0;
padding:15px;
background:#f3f4f6;
border-radius:6px;
}

.category-list{
display:flex;
gap:10px;
flex-wrap:wrap;
margin-top:10px;
}

.category-item{
background:white;
padding:8px 15px;
border-radius:20px;
display:flex;
align-items:center;
gap:10px;
border:1px solid #d1d5db;
}

.category-item button{
background:none;
border:none;
color:#ef4444;
cursor:pointer;
font-size:18px;
}

.add-category{
display:flex;
gap:10px;
margin-bottom:15px;
}

.add-category input{
padding:8px;
border:1px solid #d1d5db;
border-radius:4px;
flex:1;
}

/* TABLE */

table{
width:100%;
border-collapse:collapse;
margin-top:20px;
background:white;
border-radius:6px;
overflow:hidden;
}

thead{
background:#e5e7eb;
}

th{
padding:12px;
text-align:left;
font-size:12px;
text-transform:uppercase;
letter-spacing:1px;
color:#6b7280;
}

td{
padding:12px;
border-top:1px solid #f1f1f1;
font-size:14px;
}

.badge{
padding:4px 10px;
border-radius:4px;
font-size:12px;
font-weight:500;
background:#dbeafe;
color:#1e40af;
}

.actions button{
background:none;
border:none;
cursor:pointer;
font-size:14px;
margin-right:10px;
}

.edit{
color:#f59e0b;
}

.delete-btn{
color:#ef4444;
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
<a href="shto tavolinat.php"><i class="fa-solid fa-table"></i> Tavolinat</a>
<a class="active" href="#"><i class="fa-solid fa-mug-hot"></i> Produktet</a>
</div>

<div class="logout-btn">
<i class="fa-solid fa-right-from-bracket"></i> Dil
</div>

</aside>

<main class="main">

<h2>Menaxhimi i Produkteve (Admin)</h2>

<div class="category-section">

<h3>Kategoritë</h3>

<div class="add-category">
<input type="text" id="kategoriaRe" placeholder="Emri i kategorisë së re">
<button onclick="addCategory()" style="background:#2e7d32;color:white;border:none;padding:8px 15px;border-radius:4px;">+ Shto Kategori</button>
</div>

<div class="category-list" id="categoryList"></div>

</div>

<div class="form-box">
<input type="text" id="emri" placeholder="Emri Produktit">
<input type="number" id="cmimi" placeholder="Çmimi (€)" step="0.01">
<input type="number" id="sasia" placeholder="Sasia (Stoku)">
<select id="kategoria"></select>
<button type="button" id="shtoBtn">+ Shto Produkt</button>
</div>

<table>

<thead>
<tr>
<th>Emri</th>
<th>Kategoria</th>
<th>Çmimi</th>
<th>Stoku</th>
<th>Veprime</th>
</tr>
</thead>

<tbody id="productTable"></tbody>

</table>

</main>

</div>

<script>

let categories = JSON.parse(localStorage.getItem('categories')) || ['Pije','Ushqim'];

let products = JSON.parse(localStorage.getItem('products')) || [
{name:'Espresso',category:'Pije',price:1.00,stock:100}
];

function saveData(){
localStorage.setItem('categories',JSON.stringify(categories));
localStorage.setItem('products',JSON.stringify(products));
}

function renderCategories(){

const categoryList=document.getElementById('categoryList');
const categorySelect=document.getElementById('kategoria');

categoryList.innerHTML='';
categorySelect.innerHTML='';

categories.forEach(cat=>{

const div=document.createElement('div');

div.className='category-item';

div.innerHTML=`${cat} <button onclick="deleteCategory('${cat}')">&times;</button>`;

categoryList.appendChild(div);

const option=document.createElement('option');
option.value=cat;
option.textContent=cat;

categorySelect.appendChild(option);

});

}

function renderProducts(){

const table=document.getElementById('productTable');

table.innerHTML='';

products.forEach((product,index)=>{

const row=document.createElement('tr');

row.innerHTML=`
<td>${product.name}</td>
<td><span class="badge">${product.category}</span></td>
<td>${product.price.toFixed(2)} €</td>
<td>${product.stock}</td>
<td class="actions">
<button class="edit" onclick="editProduct(${index})">Edit</button>
<button class="delete-btn" onclick="deleteProduct(${index})">Fshi</button>
</td>
`;

table.appendChild(row);

});

}

function addCategory(){

const newCat=document.getElementById('kategoriaRe').value.trim();

if(newCat && !categories.includes(newCat)){

categories.push(newCat);

saveData();

renderCategories();

document.getElementById('kategoriaRe').value='';

}

}

function deleteCategory(category){

if(confirm("A jeni i sigurt?")){

categories=categories.filter(c=>c!==category);

products=products.filter(p=>p.category!==category);

saveData();

renderCategories();

renderProducts();

}

}

document.getElementById('shtoBtn').addEventListener('click',function(){

let emri=document.getElementById('emri').value.trim();
let cmimi=parseFloat(document.getElementById('cmimi').value);
let sasia=parseInt(document.getElementById('sasia').value);
let kategoria=document.getElementById('kategoria').value;

if(!emri || isNaN(cmimi) || isNaN(sasia) || !kategoria){
alert("Plotësoni të gjitha fushat!");
return;
}

products.push({
name:emri,
category:kategoria,
price:cmimi,
stock:sasia
});

saveData();
renderProducts();

document.getElementById('emri').value='';
document.getElementById('cmimi').value='';
document.getElementById('sasia').value='';

});

function editProduct(index){

const product=products[index];

document.getElementById('emri').value=product.name;
document.getElementById('cmimi').value=product.price;
document.getElementById('sasia').value=product.stock;
document.getElementById('kategoria').value=product.category;

products.splice(index,1);

saveData();

renderProducts();

}

function deleteProduct(index){

if(confirm("A jeni i sigurt?")){

products.splice(index,1);

saveData();

renderProducts();

}

}

renderCategories();
renderProducts();

</script>

</body>
</html>