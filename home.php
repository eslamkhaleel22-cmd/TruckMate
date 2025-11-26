<?php
// home.php
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>حاسبة المصروفات</title>
<style>
:root{
  --bg:#0f172a;
  --card:#1e293b;
  --accent:#38bdf8;
  --text:#f1f5f9;
  --muted:#94a3b8;
  --danger:#f43f5e;
  --warning:#fbbf24;
}
*{box-sizing:border-box;font-family:"Cairo",sans-serif;transition:.3s ease}
body{margin:0;background:var(--bg);color:var(--text);padding:30px;display:flex;justify-content:center}
.container{width:100%;max-width:1200px; display:flex; gap:20px;}
header{text-align:center;margin-bottom:24px;width:100%}
header h1{font-size:32px;margin:0;background:linear-gradient(90deg,#38bdf8,#0ea5e9);-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
header p{color:var(--muted);font-size:15px}

.card{background:var(--card);border-radius:20px;padding:24px;box-shadow:0 0 20px rgba(0,0,0,0.3); flex:1;}
.grid{display:grid;grid-template-columns:1fr 1fr;gap:24px}
@media(max-width:720px){.grid{grid-template-columns:1fr}}

label{font-size:14px;color:var(--muted)}
input[type=number],input[type=text],input[type=date]{width:100%;padding:10px 14px;border-radius:10px;border:1px solid #334155;background:#0f172a;color:var(--text)}
input:focus{outline:none;border-color:var(--accent);box-shadow:0 0 8px var(--accent)}
button{background:var(--accent);border:none;padding:10px 20px;border-radius:10px;font-weight:600;color:#0f172a;cursor:pointer}
button:hover{background:#0ea5e9}
.danger{background:var(--danger)!important;color:white!important}
.warning{background:var(--warning)!important;color:black!important}

.totals{display:flex;flex-wrap:wrap;gap:12px;margin-top:20px}
.pill{flex:1;background:#0f172a;padding:14px;border-radius:14px;text-align:center;border:1px solid #334155}
.pill h3{margin:0;font-size:14px;color:var(--muted)}
.pill strong{display:block;font-size:22px;margin-top:4px;color:var(--accent)}

table{width:100%;border-collapse:collapse;margin-top:16px}
th,td{padding:10px;text-align:right;border-bottom:1px solid #334155}
th{color:var(--accent)}
td button{padding:4px 8px;font-size:13px;border-radius:6px;margin-left:4px}

.paid{color:#4ade80;font-weight:bold}
.not-paid{color:#f87171;font-weight:bold}

footer{text-align:center;color:var(--muted);margin-top:20px;font-size:13px}

.sidebar {
  background: var(--card);
  padding: 20px;
  border-radius: 20px;
  width: 250px;
  color: var(--text);
  flex-shrink: 0;
}
.sidebar h3 { margin-top:0; color:var(--accent); }
.sidebar div { margin-bottom:10px; font-size:14px; }
.sidebar a { color:var(--text); text-decoration:none; }
.sidebar a:hover { color:var(--accent); }
</style>
</head>
<body>
<div class="container">

<!-- القسم الرئيسي -->
<section class="card">
  <header>
    <h1>حاسبة المصروفات الذكية 💸</h1>
    <p>تابع دخلك ومصاريفك بسهولة بتصميم عصري وأنيق</p>
  </header>

  <div class="grid">
    <div>
      <label>أضف دخلاً</label>
      <div style="display:flex;gap:8px;margin-top:6px">
        <input id="incomeAmount" type="number" placeholder="المبلغ" />
        <input id="incomeDate" type="date"/>
        <button id="addIncomeBtn">إضافة</button>
      </div>
    </div>
    <div>
      <label>أضف مصروف</label>
      <div style="display:flex;gap:8px;margin-top:6px">
        <input id="expenseAmount" type="number" placeholder="المبلغ" />
        <input id="expenseType" type="text" placeholder="النوع (طعام، نقل...)" />
        <input id="expenseDate" type="date"/>
        <button id="addExpenseBtn">إضافة</button>
      </div>
    </div>
  </div>

  <h3 style="margin-top:30px;color:var(--warning)">مصاريف مهمة (مع حالة الدفع)</h3>
  <div style="display:flex;gap:8px;margin-top:6px">
    <input id="fixedExpenseType" type="text" placeholder="نوع المصروف" />
    <input id="fixedExpenseAmount" type="number" placeholder="المبلغ" />
    <input id="fixedExpenseDate" type="date"/>
    <button id="addFixedBtn" class="warning">إضافة</button>
  </div>

  <table id="fixedTable">
    <thead><tr><th>النوع</th><th>المبلغ</th><th>مدفوع؟</th><th>تاريخ</th><th></th></tr></thead>
    <tbody></tbody>
  </table>

  <div class="totals">
    <div class="pill"><h3>الدخل</h3><strong id="totalIncome">0.00</strong></div>
    <div class="pill"><h3>المصروفات</h3><strong id="totalExpense">0.00</strong></div>
    <div class="pill"><h3>الباقي</h3><strong id="balance">0.00</strong></div>
  </div>

  <div class="grid" style="margin-top:20px">
    <div>
      <h3>سجل الدخل</h3>
      <table id="incomeTable"><thead><tr><th>المبلغ</th><th>التاريخ</th><th></th></tr></thead><tbody></tbody></table>
    </div>
    <div>
      <h3>سجل المصروفات</h3>
      <table id="expenseTable"><thead><tr><th>النوع</th><th>المبلغ</th><th>التاريخ</th><th></th></tr></thead><tbody></tbody></table>
    </div>
  </div>

  <div style="margin-top:20px;display:flex;justify-content:space-between">
    <button id="exportCSV">💾 تصدير CSV</button>
    <button id="clearAll" class="danger">🗑️ إعادة ضبط</button>
  </div>

  <footer>تم الحفظ تلقائيًا في المتصفح</footer>
</section>

<!-- Sidebar -->
<aside class="sidebar">
  <h3>ملخص المصروفات</h3>
  <div><a href="expenses.php?filter=current_month">الشهر الحالي: <span id="summaryCurrentMonth">0.00</span> $</a></div>
  <div><a href="expenses.php?filter=last_month">الشهر الماضي: <span id="summaryLastMonth">0.00</span> $</a></div>
  <div><a href="expenses.php?filter=current_year">السنة الحالية: <span id="summaryCurrentYear">0.00</span> $</a></div>
  <hr>
  <div>إجمالي الدخل: <span id="summaryIncome">0.00</span> $</div>
  <div>إجمالي المصروفات: <span id="summaryExpense">0.00</span> $</div>
  <div>الباقي: <span id="summaryBalance">0.00</span> $</div>
</aside>

</div>

<script>
const API_URL = 'http://localhost/MyExpenses/api.php';

let state = {incomes:[], expenses:[], fixed:[]};

const incomeAmount=document.getElementById('incomeAmount');
const incomeDate=document.getElementById('incomeDate');
const addIncomeBtn=document.getElementById('addIncomeBtn');

const expenseAmount=document.getElementById('expenseAmount');
const expenseType=document.getElementById('expenseType');
const expenseDate=document.getElementById('expenseDate');
const addExpenseBtn=document.getElementById('addExpenseBtn');

const fixedType=document.getElementById('fixedExpenseType');
const fixedAmount=document.getElementById('fixedExpenseAmount');
const fixedDate=document.getElementById('fixedExpenseDate');
const addFixedBtn=document.getElementById('addFixedBtn');

const totalIncomeEl=document.getElementById('totalIncome');
const totalExpenseEl=document.getElementById('totalExpense');
const balanceEl=document.getElementById('balance');

const incomeTableBody=document.querySelector('#incomeTable tbody');
const expenseTableBody=document.querySelector('#expenseTable tbody');
const fixedTableBody=document.querySelector('#fixedTable tbody');

const clearAllBtn=document.getElementById('clearAll');
const exportCSVBtn=document.getElementById('exportCSV');

// توليد ID عشوائي
const uid=()=>Math.random().toString(36).slice(2,9);

// إضافة دخل
addIncomeBtn.onclick = async () => {
  const amount = parseFloat(incomeAmount.value);
  const date = incomeDate.value;
  if(isNaN(amount)||amount<=0) return alert('أدخل مبلغ صالح');
  if(!date) return alert('اختر تاريخ');

  try{
    const res = await fetch(`${API_URL}?action=add_income`,{
      method:'POST',
      headers:{'Content-Type':'application/json'},
      body: JSON.stringify({amount,date})
    });
    const data = await res.json();
    if(!data.success) throw new Error(data.error||'خطأ');
    incomeAmount.value=''; incomeDate.value='';
    load();
  }catch(err){ alert(err.message); }
};

// إضافة مصروف
addExpenseBtn.onclick = async () => {
  const amount = parseFloat(expenseAmount.value);
  const type = expenseType.value.trim() || 'عام';
  const date = expenseDate.value;
  if(isNaN(amount)||amount<=0) return alert('أدخل مبلغ صالح');
  if(!date) return alert('اختر تاريخ');

  try{
    const res = await fetch(`${API_URL}?action=add_expense`,{
      method:'POST',
      headers:{'Content-Type':'application/json'},
      body: JSON.stringify({amount,type,date})
    });
    const data = await res.json();
    if(!data.success) throw new Error(data.error||'خطأ');
    expenseAmount.value=''; expenseType.value=''; expenseDate.value='';
    load();
  }catch(err){ alert(err.message); }
};

// إضافة مصروف ثابت
addFixedBtn.onclick = async () => {
  const amount = parseFloat(fixedAmount.value);
  const type = fixedType.value.trim();
  const date = fixedDate.value;
  if(!type) return alert('أدخل نوع المصروف');
  if(isNaN(amount)||amount<=0) return alert('مبلغ غير صالح');
  if(!date) return alert('اختر تاريخ');

  try{
    const res = await fetch(`${API_URL}?action=add_fixed`,{
      method:'POST',
      headers:{'Content-Type':'application/json'},
      body: JSON.stringify({amount,type,date})
    });
    const data = await res.json();
    if(!data.success) throw new Error(data.error||'خطأ');
    fixedAmount.value=''; fixedType.value=''; fixedDate.value='';
    load();
  }catch(err){ alert(err.message); }
};

// حذف أو تبديل الدفع
async function removeItem(type,id){
  if(!confirm('هل تريد الحذف؟')) return;
  try{
    const res = await fetch(`${API_URL}?action=delete`,{
      method:'POST',
      headers:{'Content-Type':'application/json'},
      body: JSON.stringify({type,id})
    });
    const data = await res.json();
    if(!data.success) throw new Error(data.error||'خطأ');
    load();
  }catch(err){ alert(err.message); }
}

async function togglePaid(id){
  try{
    const res = await fetch(`${API_URL}?action=toggle_paid`,{
      method:'POST',
      headers:{'Content-Type':'application/json'},
      body:'id='+encodeURIComponent(id)
    });
    const data = await res.json();
    if(!data.success) throw new Error(data.error||'خطأ');
    load();
  }catch(err){ alert(err.message); }
}

// تحديث الملخص
function updateSummary(){
  const now=new Date();
  const currentMonth=now.getMonth();
  const currentYear=now.getFullYear();

  let sumCurrentMonth=0,sumLastMonth=0,sumCurrentYear=0,totalIncome=0,totalExpense=0;

  state.incomes.forEach(i=>totalIncome+=parseFloat(i.amount));
  state.expenses.forEach(e=>{
    const d=new Date(e.date),month=d.getMonth(),year=d.getFullYear(),amount=parseFloat(e.amount);
    totalExpense+=amount;
    if(month===currentMonth && year===currentYear) sumCurrentMonth+=amount;
    if(month===currentMonth-1 && year===currentYear) sumLastMonth+=amount;
    if(year===currentYear) sumCurrentYear+=amount;
  });
  state.fixed.forEach(f=>{
    const d=new Date(f.date),month=d.getMonth(),year=d.getFullYear(),amount=parseFloat(f.amount);
    if(f.paid){
      totalExpense+=amount;
      if(month===currentMonth && year===currentYear) sumCurrentMonth+=amount;
      if(month===currentMonth-1 && year===currentYear) sumLastMonth+=amount;
      if(year===currentYear) sumCurrentYear+=amount;
    }
  });

  document.getElementById('summaryCurrentMonth').textContent=sumCurrentMonth.toFixed(2);
  document.getElementById('summaryLastMonth').textContent=sumLastMonth.toFixed(2);
  document.getElementById('summaryCurrentYear').textContent=sumCurrentYear.toFixed(2);
  document.getElementById('summaryIncome').textContent=totalIncome.toFixed(2);
  document.getElementById('summaryExpense').textContent=totalExpense.toFixed(2);
  document.getElementById('summaryBalance').textContent=(totalIncome-totalExpense).toFixed(2);
}

// عرض البيانات
function render(){
  const incomeSum = state.incomes.reduce((s,i)=>s + parseFloat(i.amount), 0);
  const expenseSum = state.expenses.reduce((s,e)=>s + parseFloat(e.amount), 0) + state.fixed.reduce((s,f)=>s + (f.paid ? parseFloat(f.amount) : 0), 0);
  const bal = incomeSum - expenseSum;

  totalIncomeEl.textContent = incomeSum.toFixed(2);
  totalExpenseEl.textContent = expenseSum.toFixed(2);
  balanceEl.textContent = bal.toFixed(2);
  incomeTableBody.innerHTML=state.incomes.map(i=>`<tr><td>${i.amount}</td><td>${i.date}</td><td><button onclick="removeItem('income','${i.id}')">🗑️</button></td></tr>`).join('');
  expenseTableBody.innerHTML=state.expenses.map(e=>`<tr><td>${e.type}</td><td>${e.amount}</td><td>${e.date}</td><td><button onclick="removeItem('expense','${e.id}')">🗑️</button></td></tr>`).join('');
  fixedTableBody.innerHTML=state.fixed.map(f=>`<tr>
<td>${f.type}</td>
<td>${f.amount}</td>
<td><span class="${f.paid?'paid':'not-paid'}">${f.paid?'✔️':'❌'}</span></td>
<td>${f.date}</td>
<td><button onclick="togglePaid('${f.id}')">تغيير</button><button onclick="removeItem('fixed','${f.id}')">🗑️</button></td>
</tr>`).join('');

  updateSummary();
}

// إعادة ضبط
clearAllBtn.onclick=()=>{if(confirm('هل تريد حذف جميع البيانات؟')){state={incomes:[],expenses:[],fixed:[]};load();}};

// تحميل البيانات من API
async function load(){
  try{
    const res=await fetch(`${API_URL}?action=list_all`);
    const data=await res.json();
    if(!data.success) throw new Error(data.error||'خطأ');
    state.incomes=data.incomes; state.expenses=data.expenses; state.fixed=data.fixed;
    render();
  }catch(err){ alert(err.message); }
}

load();

// تصدير CSV
exportCSVBtn.onclick=()=>{
  const rows=[["type","amount","category","date","paid"]];
  state.incomes.forEach(i=>rows.push(['income',i.amount,'',i.date,'']));
  state.expenses.forEach(e=>rows.push(['expense',e.amount,e.type,e.date,'']));
  state.fixed.forEach(f=>rows.push(['fixed',f.amount,f.type,f.date,f.paid?'yes':'no']));
  const csv=rows.map(r=>r.join(',')).join('\n');
  const blob=new Blob([csv],{type:'text/csv'});
  const a=document.createElement('a');
  a.href=URL.createObjectURL(blob);
  a.download='budget.csv';
  a.click();
};
</script>
</body>
</html>
