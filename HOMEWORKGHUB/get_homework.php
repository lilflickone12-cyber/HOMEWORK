<!doctype html>
<html>
<head>
  <meta charset="utf-8" />
  <title>Student Dashboard — HomeworkHub</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <style>
    *{box-sizing:border-box;margin:0;padding:0;font-family:Inter,Arial,sans-serif}
    body{background:#0f1020;color:#fff;min-height:100vh}
    header{display:flex;align-items:center;justify-content:space-between;padding:18px 28px;background:linear-gradient(90deg,#24123a,#1a0f2a)}
    .brand{font-weight:700}
    .container{max-width:1100px;margin:28px auto;padding:0 18px}
    .card{background:#0b0b13;padding:18px;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,.5)}
    .assign-card{background:#111026;padding:14px;border-radius:10px;margin-bottom:12px}
    .meta{color:#bdb7cf;font-size:13px;margin-top:8px}
    .empty{color:#9ea3ff;padding:18px;border-radius:8px;background:rgba(255,255,255,0.02);text-align:center}
  </style>
</head>
<body>
<header>
  <div class="brand">HomeworkHub</div>
  <div>
    <span id="headerUser">User</span>
    <button id="logoutBtn" style="margin-left:12px;padding:6px 8px;border-radius:8px;background:transparent;border:1px solid rgba(255,255,255,0.06);color:#fff;cursor:pointer">Logout</button>
  </div>
</header>

<div class="container">
  <div class="card">
    <h2>Your Assignments</h2>
    <div id="assignmentsList" style="margin-top:12px"></div>
  </div>
</div>

<script>
const BASE = '/HOMEWORKGHUB';
async function apiGet(path){ const res = await fetch(BASE + path, { credentials: 'include' }); return res.json(); }

const localUser = JSON.parse(localStorage.getItem('hh_currentUser') || 'null');
if (!localUser) { window.location.href = 'auth.html'; throw 'redirect'; }
document.getElementById('headerUser').textContent = localUser.full_name || localUser.email || 'User';

function escapeHtml(s){ if(!s) return ''; return String(s).replace(/[&<>"']/g,m=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m])); }

async function loadAssignments(){
  const data = await apiGet('/get_homework.php');
  if (!data.success) { document.getElementById('assignmentsList').innerHTML = `<div class="empty">Failed to load assignments</div>`; return; }
  const list = data.assignments;
  const container = document.getElementById('assignmentsList');
  container.innerHTML = '';
  if (!list.length){ container.innerHTML = `<div class="empty">No assignments yet.</div>`; return; }
  list.forEach(a=>{
    const el = document.createElement('div');
    el.className = 'assign-card';
    const due = a.due || 'No date';
    el.innerHTML = `<div style="font-weight:700">${escapeHtml(a.title)}</div>
                    <div style="margin-top:8px;color:#bdb7cf">${escapeHtml(a.description||'')}</div>
                    <div class="meta">Class: ${escapeHtml(a.classname||'')} — Due: ${escapeHtml(due)}</div>
                    <div class="meta" style="margin-top:6px">Posted by: ${escapeHtml(a.posted_by || a.posted_by_name || '')}</div>`;
    container.appendChild(el);
  });
}

document.getElementById('logoutBtn').addEventListener('click', ()=>{
  localStorage.removeItem('hh_currentUser');
  window.location.href = 'auth.html';
});

loadAssignments();
</script>
</body>
</html>
