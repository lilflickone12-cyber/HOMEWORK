<!doctype html>
<html>
<head>
  <meta charset="utf-8" />
  <title>Dashboard — HomeworkHub</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <style>
    *{box-sizing:border-box;margin:0;padding:0;font-family:Inter,Arial,sans-serif}
    body{background:#0f1020;color:#fff;min-height:100vh}
    header{
      display:flex;align-items:center;justify-content:space-between;
      padding:18px 28px;background:linear-gradient(90deg,#24123a,#1a0f2a);
      box-shadow:0 6px 18px rgba(0,0,0,.4)
    }
    .brand{font-weight:700;font-size:18px}
    .top-right{display:flex;gap:12px;align-items:center}
    .user-name{color:#eee;font-weight:600}
    .logout{background:#0f1220;border:1px solid rgba(255,255,255,0.06);color:#fff;padding:8px 12px;border-radius:8px;cursor:pointer}
    .container{max-width:1100px;margin:28px auto;padding:0 18px}
    .layout{display:grid;grid-template-columns:1fr 360px;gap:18px}
    .card{background:#0b0b13;padding:18px;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,.5)}
    .greet{font-size:20px;margin-bottom:8px}
    .role-badge{display:inline-block;padding:6px 10px;border-radius:999px;background:#6b5bff;color:#fff;font-size:13px;margin-left:10px}
    .assign-card{background:#111026;padding:14px;border-radius:10px;margin-bottom:12px}
    .assign-title{font-weight:700}
    .muted{color:#bdb7cf}
    .form input,.form textarea,.form select{width:100%;padding:10px;border-radius:8px;border:1px solid #232134;background:#0f1220;color:#fff;margin-bottom:10px}
    .form textarea{min-height:96px;resize:vertical}
    .btn{background:linear-gradient(90deg,#7c6bff,#6b5bff);border:0;color:#fff;padding:10px 12px;border-radius:8px;cursor:pointer}
    .empty{color:#9ea3ff;padding:20px;border-radius:8px;background:rgba(255,255,255,0.02);text-align:center}
    .delete-btn{background:transparent;border:1px solid rgba(255,255,255,0.04);padding:6px 8px;border-radius:8px;color:#ffb3b3;cursor:pointer}
    .meta{color:#bdb7cf;font-size:13px;margin-top:8px}
    @media(max-width:980px){.layout{grid-template-columns:1fr}}
  </style>
</head>
<body>

<header>
  <div class="brand">HomeworkHub</div>
  <div class="top-right">
    <div class="user-name" id="headerUser">User</div>
    <button id="logoutBtn" class="logout">Logout</button>
  </div>
</header>

<div class="container">
  <div class="card">
    <div class="greet" id="greeting">Hello, Student</div>
    <div id="sub" class="muted">This is your dashboard.</div>

    <div class="layout" style="margin-top:18px;">
      <!-- Left: Assignments list -->
      <div>
        <h3 style="margin-bottom:12px">Assignments</h3>
        <div id="assignmentsList">
          <!-- assignment cards go here -->
        </div>
      </div>

      <!-- Right Side Panels -->
      <aside>
        <div class="card" style="padding:14px;margin-bottom:12px">
          <strong id="sidebarTitle">Quick Info</strong>
          <p id="roleInfo" class="muted" style="margin-top:8px"></p>
        </div>

        <!-- Teacher area -->
        <div id="teacherPanel" class="card" style="display:none">
          <strong>Post Homework</strong>
          <div class="form" style="margin-top:10px">
            <input id="hwTitle" placeholder="Title (e.g. Math Worksheet)" />
            <input id="hwClass" placeholder="Class/Subject" />
            <textarea id="hwDesc" placeholder="Description"></textarea>
            <input id="hwDue" type="date" />
            <button id="postBtn" class="btn">Post Homework</button>
          </div>
        </div>

        <!-- Student area -->
        <div id="studentPanel" class="card" style="display:none">
          <strong>Student Tips</strong>
          <p class="muted" style="margin-top:8px">Always check due dates and complete assignments on time.</p>
        </div>
      </aside>

    </div>
  </div>
</div>

<script>
  // Helpers
  function getCurrentUser() {
    return JSON.parse(localStorage.getItem('hh_currentUser') || 'null');
  }
  function getAssignments() {
    return JSON.parse(localStorage.getItem('hh_assignments') || '[]');
  }
  function saveAssignments(x) {
    localStorage.setItem('hh_assignments', JSON.stringify(x));
  }

  // Auth check
  const user = getCurrentUser();
  if (!user) {
    window.location.href = "auth.html";
    throw "";
  }

  // Header + role
  document.getElementById("headerUser").textContent = user.full_name;
  document.getElementById("greeting").innerHTML =
    `Hello, <strong>${user.full_name}</strong> <span class="role-badge">${user.role}</span>`;

  document.getElementById("roleInfo").textContent =
    user.role === "teacher"
      ? "You can post homework from this panel."
      : "Assignments will appear here once posted by teachers.";

  if (user.role === "teacher") {
    document.getElementById("teacherPanel").style.display = "block";
    document.getElementById("studentPanel").style.display = "none";
    document.getElementById("sidebarTitle").textContent = "Teacher Tools";
  } else {
    document.getElementById("teacherPanel").style.display = "none";
    document.getElementById("studentPanel").style.display = "block";
    document.getElementById("sidebarTitle").textContent = "Student Info";
  }

  // Render assignments
  function escapeHtml(t){return t.replace(/[&<>"]/g,m=>({ "&":"&amp;","<":"&lt;",">":"&gt;","\"":"&quot;"}[m]))}
  function renderAssignments(){
    const list = getAssignments().slice().reverse();
    const container = document.getElementById("assignmentsList");
    container.innerHTML = "";

    if (!list.length){
      container.innerHTML = `<div class="empty">No assignments posted yet.</div>`;
      return;
    }

    list.forEach(a=>{
      const due = a.due || "No date";
      const card = document.createElement("div");
      card.className = "assign-card";
      card.innerHTML = `
        <div class="assign-title">${escapeHtml(a.title)}</div>
        <div class="muted" style="margin-top:8px">${escapeHtml(a.description)}</div>
        <div class="meta">Class: ${escapeHtml(a.classname)} — Due: ${escapeHtml(due)}</div>
        ${user.role === 'teacher' ? `<button class="delete-btn" data-id="${a.id}">Delete</button>` : ""}
      `;
      container.appendChild(card);
    });

    if (user.role === "teacher"){
      document.querySelectorAll(".delete-btn").forEach(btn=>{
        btn.onclick = ()=>{
          const id = btn.dataset.id;
          const list = getAssignments().filter(x=>x.id != id);
          saveAssignments(list);
          renderAssignments();
        };
      });
    }
  }

  renderAssignments();

  // Post homework (teacher only)
  if (user.role === "teacher"){
    document.getElementById("postBtn").onclick = ()=>{
      const title = document.getElementById("hwTitle").value.trim();
      const classname = document.getElementById("hwClass").value.trim();
      const description = document.getElementById("hwDesc").value.trim();
      const due = document.getElementById("hwDue").value;

      if (!title || !classname){
        alert("Title and Class are required!");
        return;
      }

      const newItem = {
        id: Date.now(),
        title,
        classname,
        description,
        due
      };

      const list = getAssignments();
      list.push(newItem);
      saveAssignments(list);
      renderAssignments();

      // clear
      document.getElementById("hwTitle").value = "";
      document.getElementById("hwClass").value = "";
      document.getElementById("hwDesc").value = "";
      document.getElementById("hwDue").value = "";
    };
  }

  // Logout
  document.getElementById("logoutBtn").onclick = ()=>{
    localStorage.removeItem("hh_currentUser");
    window.location.href = "auth.html";
  };
</script>

</body>
</html>
