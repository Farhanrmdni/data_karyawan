// script.js (admin)
const api = {
  list: "backend/get_karyawan_admin.php",   // sudah termasuk total hadir
  create: "backend/create.php",
  update: "backend/update.php",
  delete: "backend/delete.php",
  adminLogout: "backend/logout.php"
};

document.addEventListener("DOMContentLoaded", () => {
  loadEmployees();

  document.getElementById("employeeForm").addEventListener("submit", submitForm);
  document.getElementById("resetBtn").addEventListener("click", resetForm);
  document.getElementById("searchBtn").addEventListener("click", searchEmployees);
  document.getElementById("showAllBtn").addEventListener("click", loadEmployees);
  document.getElementById("logoutBtn").addEventListener("click", logout);
});

// Load semua karyawan
function loadEmployees() {
  fetch(api.list)
    .then(res => res.json())
    .then(data => {
      const tbody = document.getElementById("employeeBody");
      tbody.innerHTML = "";
      if (!Array.isArray(data)) return;

      data.forEach(emp => {
        const tr = document.createElement("tr");
        tr.innerHTML = `
          <td>${emp.id}</td>
          <td>${emp.name || ""}</td>
          <td>${emp.birthDate || ""}</td>
          <td>${emp.position || ""}</td>
          <td>${emp.trainingHistory || ""}</td>
          <td><strong>${emp.total_hadir || 0}</strong></td>
          <td>
            <button class="btn btn-sm btn-success me-1" onclick="startEdit(${emp.id})">Edit</button>
            <button class="btn btn-sm btn-danger me-1" onclick="deleteEmployee(${emp.id})">Delete</button>
            <button class="btn btn-sm btn-warning" onclick="resetAttendance(${emp.id})">Reset Kehadiran</button>
          </td>
        `;
        tbody.appendChild(tr);
      });
    })
    .catch(err => console.error("Load error:", err));
}

// Submit form (create / update)
function submitForm(e) {
  e && e.preventDefault();
  const id = document.getElementById("employeeId").value;
  const name = document.getElementById("name").value;
  const birthDate = document.getElementById("birthDate").value;
  const position = document.getElementById("position").value;
  const trainingHistory = document.getElementById("trainingHistory").value;
  const password = document.getElementById("password").value;

  const form = new FormData();
  form.append("name", name);
  form.append("birthDate", birthDate);
  form.append("position", position);
  form.append("trainingHistory", trainingHistory);
  form.append("password", password || "");

  let url = api.create;
  if (id) {
    form.append("id", id);
    url = api.update;
  }

  fetch(url, { method: "POST", body: form })
    .then(res => res.json())
    .then(data => {
      if (data.status === "success" || data.success === true) {
        resetForm();
        loadEmployees();
        alert("Operasi berhasil.");
      } else {
        alert("Gagal: " + (data.message || JSON.stringify(data)));
      }
    })
    .catch(err => console.error(err));
}

// Mulai edit karyawan
function startEdit(id) {
  fetch("backend/get_one.php?id=" + id)
    .then(r => r.json())
    .then(emp => {
      document.getElementById("employeeId").value = emp.id;
      document.getElementById("name").value = emp.name;
      document.getElementById("birthDate").value = emp.birthDate;
      document.getElementById("position").value = emp.position;
      document.getElementById("trainingHistory").value = emp.trainingHistory;

      window.scrollTo({ top: 0, behavior: "smooth" });
    });
}

// Hapus karyawan
function deleteEmployee(id) {
  if (!confirm("Hapus karyawan ini?")) return;
  const form = new FormData();
  form.append("id", id);

  fetch(api.delete, { method: "POST", body: form })
    .then(r => r.json())
    .then(d => {
      if (d.status === "success") loadEmployees();
      else alert("Gagal hapus: " + (d.message || ""));
    });
}

// Reset form input
function resetForm() {
  document.getElementById("employeeForm").reset();
  document.getElementById("employeeId").value = "";
}

// Cari karyawan
function searchEmployees() {
  const q = document.getElementById("searchInput").value.trim().toLowerCase();
  if (!q) return loadEmployees();

  fetch(api.list)
    .then(r => r.json())
    .then(data => {
      const tbody = document.getElementById("employeeBody");
      tbody.innerHTML = "";

      data
        .filter(emp =>
          (emp.name || "").toLowerCase().includes(q) ||
          (emp.position || "").toLowerCase().includes(q)
        )
        .forEach(emp => {
          const tr = document.createElement("tr");
          tr.innerHTML = `
            <td>${emp.id}</td>
            <td>${emp.name || ""}</td>
            <td>${emp.birthDate || ""}</td>
            <td>${emp.position || ""}</td>
            <td>${emp.trainingHistory || ""}</td>
            <td><strong>${emp.total_hadir || 0}</strong></td>
            <td>
              <button class="btn btn-sm btn-success me-1" onclick="startEdit(${emp.id})">Edit</button>
              <button class="btn btn-sm btn-danger me-1" onclick="deleteEmployee(${emp.id})">Delete</button>
              <button class="btn btn-sm btn-warning" onclick="resetAttendance(${emp.id})">Reset Kehadiran</button>
            </td>
          `;
          tbody.appendChild(tr);
        });
    });
}

// Logout admin
function logout() {
  fetch(api.adminLogout)
    .then(r => r.json())
    .then(d => {
      window.location.href = "login.html";
    });
}

// Reset kehadiran per karyawan
function resetAttendance(id) {
  if (!confirm("Apakah Anda yakin ingin mereset kehadiran karyawan ini?")) return;

  const form = new FormData();
  form.append("id", id);

  fetch("backend/reset_kehadiran.php", { method: "POST", body: form })
    .then(r => r.json())
    .then(d => {
      if (d.status === "success") {
        loadEmployees();
        alert(d.message);
      } else {
        alert("Gagal reset kehadiran: " + (d.message || ""));
      }
    })
    .catch(err => console.error(err));
}

