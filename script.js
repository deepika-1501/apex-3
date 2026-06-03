const STORAGE_KEY = "apexsecure-users";
const PROFILE_KEY = "apexsecure-profile";

const seedUsers = [
  {
    id: createId(),
    name: "Admin Root",
    email: "admin@apex.local",
    role: "Admin",
    status: "Active",
    passwordHash: "$2y$10$demoHashForAdminRoot",
    passwordDemo: "Admin@123",
    avatar: ""
  },
  {
    id: createId(),
    name: "Neha Verma",
    email: "neha@apex.local",
    role: "User",
    status: "Active",
    passwordHash: "$2y$10$demoHashForNehaVerma",
    passwordDemo: "User@1234",
    avatar: ""
  },
  {
    id: createId(),
    name: "Rahul Mehta",
    email: "rahul@apex.local",
    role: "User",
    status: "Pending",
    passwordHash: "$2y$10$demoHashForRahulMehta",
    passwordDemo: "Rahul@789",
    avatar: ""
  }
];

let users = loadUsers();
let activeUser = users[0];
let deleteTargetId = null;
let profile = loadProfile();

const tabs = document.querySelectorAll(".nav-tab");
const views = document.querySelectorAll(".tab-view");
const tabJumpers = document.querySelectorAll("[data-tab-jump]");
const userForm = document.querySelector("#userForm");
const userTable = document.querySelector("#userTable");
const searchInput = document.querySelector("#searchInput");
const resetBtn = document.querySelector("#resetBtn");
const passwordInput = document.querySelector("#passwordInput");
const strengthBar = document.querySelector("#strengthBar");
const formTitle = document.querySelector("#formTitle");
const toast = document.querySelector("#toast");
const confirmModal = document.querySelector("#confirmModal");
const confirmDelete = document.querySelector("#confirmDelete");
const cancelDelete = document.querySelector("#cancelDelete");
const loginForm = document.querySelector("#loginForm");
const loginResult = document.querySelector("#loginResult");
const logoutBtn = document.querySelector("#logoutBtn");
const exportBtn = document.querySelector("#exportBtn");
const profileForm = document.querySelector("#profileForm");
const photoInput = document.querySelector("#photoInput");

function loadUsers() {
  const stored = localStorage.getItem(STORAGE_KEY);
  if (!stored) {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(seedUsers));
    return [...seedUsers];
  }
  try {
    return JSON.parse(stored);
  } catch {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(seedUsers));
    return [...seedUsers];
  }
}

function saveUsers() {
  localStorage.setItem(STORAGE_KEY, JSON.stringify(users));
}

function loadProfile() {
  const stored = localStorage.getItem(PROFILE_KEY);
  if (!stored) {
    return { bio: "", avatar: "" };
  }
  try {
    return JSON.parse(stored);
  } catch {
    return { bio: "", avatar: "" };
  }
}

function saveProfile() {
  localStorage.setItem(PROFILE_KEY, JSON.stringify(profile));
}

function switchTab(tabId) {
  tabs.forEach((tab) => tab.classList.toggle("active", tab.dataset.tab === tabId));
  views.forEach((view) => view.classList.toggle("active", view.id === tabId));
}

function escapeText(value) {
  return String(value)
    .replaceAll("&", "&amp;")
    .replaceAll("<", "&lt;")
    .replaceAll(">", "&gt;")
    .replaceAll('"', "&quot;")
    .replaceAll("'", "&#039;");
}

function renderUsers() {
  const query = searchInput.value.trim().toLowerCase();
  const filtered = users.filter((user) => {
    return `${user.name} ${user.email} ${user.role} ${user.status}`.toLowerCase().includes(query);
  });

  userTable.innerHTML = filtered
    .map((user) => `
      <tr>
        <td><strong>${escapeText(user.name)}</strong></td>
        <td>${escapeText(user.email)}</td>
        <td><span class="role-chip">${escapeText(user.role)}</span></td>
        <td><span class="status-chip ${escapeText(user.status)}">${escapeText(user.status)}</span></td>
        <td>
          <div class="row-actions">
            <button class="icon-btn" type="button" title="Edit user" data-edit="${user.id}">ED</button>
            <button class="icon-btn" type="button" title="Delete user" data-delete="${user.id}">DEL</button>
          </div>
        </td>
      </tr>
    `)
    .join("");

  if (!filtered.length) {
    userTable.innerHTML = `<tr><td colspan="5">No matching users found.</td></tr>`;
  }

  document.querySelector("#userCount").textContent = users.length;
  document.querySelector("#uploadCount").textContent = users.filter((user) => user.avatar).length + (profile.avatar ? 1 : 0);
  document.querySelector("#securityScore").textContent = calculateSecurityScore();
}

function calculateSecurityScore() {
  if (!users.length) return 70;
  const strongPasswords = users.filter((user) => getPasswordStrength(user.passwordDemo || "") >= 75).length;
  const preparedStatementWeight = 42;
  const roleWeight = users.every((user) => ["Admin", "User"].includes(user.role)) ? 20 : 8;
  const passwordWeight = Math.round((strongPasswords / users.length) * 28);
  const validationWeight = 8;
  return Math.min(100, preparedStatementWeight + roleWeight + passwordWeight + validationWeight);
}

function getPasswordStrength(password) {
  let score = 0;
  if (password.length >= 8) score += 25;
  if (/[A-Z]/.test(password)) score += 20;
  if (/[0-9]/.test(password)) score += 20;
  if (/[^A-Za-z0-9]/.test(password)) score += 25;
  if (password.length >= 12) score += 10;
  return Math.min(score, 100);
}

function updateStrengthMeter() {
  const score = getPasswordStrength(passwordInput.value);
  strengthBar.style.width = `${score}%`;
  strengthBar.style.background = score < 50 ? "var(--coral)" : score < 80 ? "var(--amber)" : "var(--teal)";
}

function createId() {
  return `usr-${Date.now().toString(36)}-${Math.random().toString(36).slice(2, 9)}`;
}

function pseudoHash(password) {
  let hash = 2166136261;
  const salted = `${password}:apex-secure-salt`;
  for (let index = 0; index < salted.length; index += 1) {
    hash ^= salted.charCodeAt(index);
    hash = Math.imul(hash, 16777619);
  }
  return `$2y$10$demo${(hash >>> 0).toString(16).padStart(8, "0")}`;
}

function resetForm() {
  userForm.reset();
  document.querySelector("#userId").value = "";
  formTitle.textContent = "Create User";
  updateStrengthMeter();
}

function handleUserSubmit(event) {
  event.preventDefault();
  const id = document.querySelector("#userId").value;
  const name = document.querySelector("#nameInput").value.trim();
  const email = document.querySelector("#emailInput").value.trim().toLowerCase();
  const role = document.querySelector("#roleInput").value;
  const status = document.querySelector("#statusInput").value;
  const passwordDemo = passwordInput.value;

  if (name.length < 3) return showToast("Name must contain at least 3 characters.");
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) return showToast("Enter a valid email address.");
  if (getPasswordStrength(passwordDemo) < 75) return showToast("Use a stronger password with uppercase, number, and symbol.");
  if (users.some((user) => user.email === email && user.id !== id)) return showToast("Email already exists. UNIQUE constraint protected.");

  const payload = {
    id: id || createId(),
    name,
    email,
    role,
    status,
    passwordHash: pseudoHash(passwordDemo),
    passwordDemo,
    avatar: users.find((user) => user.id === id)?.avatar || ""
  };

  if (id) {
    users = users.map((user) => (user.id === id ? payload : user));
    showToast("Record updated with validated input.");
  } else {
    users.unshift(payload);
    showToast("Record inserted into the users table.");
  }

  saveUsers();
  renderUsers();
  resetForm();
}

function editUser(id) {
  const user = users.find((item) => item.id === id);
  if (!user) return;
  switchTab("crud");
  document.querySelector("#userId").value = user.id;
  document.querySelector("#nameInput").value = user.name;
  document.querySelector("#emailInput").value = user.email;
  document.querySelector("#roleInput").value = user.role;
  document.querySelector("#statusInput").value = user.status;
  passwordInput.value = user.passwordDemo || "";
  formTitle.textContent = "Update User";
  updateStrengthMeter();
}

function askDelete(id) {
  deleteTargetId = id;
  confirmModal.classList.add("show");
  confirmModal.setAttribute("aria-hidden", "false");
}

function deleteUser() {
  if (!deleteTargetId) return;
  users = users.filter((user) => user.id !== deleteTargetId);
  if (activeUser?.id === deleteTargetId) {
    activeUser = users[0] || null;
  }
  saveUsers();
  renderUsers();
  syncSession();
  closeDeleteModal();
  showToast("Record deleted after confirmation.");
}

function closeDeleteModal() {
  deleteTargetId = null;
  confirmModal.classList.remove("show");
  confirmModal.setAttribute("aria-hidden", "true");
}

function syncSession() {
  document.querySelector("#sessionUser").textContent = activeUser?.name || "No active user";
  document.querySelector("#sessionRole").textContent = activeUser ? `Role: ${activeUser.role}` : "Logged out";
  document.querySelector("#profileName").textContent = activeUser?.name || "Guest";
  document.querySelector("#profileEmail").textContent = activeUser?.email || "No session";
  document.querySelector("#profileRole").textContent = activeUser?.role || "Guest";
  document.querySelector("#profileNameInput").value = activeUser?.name || "";
  document.querySelector("#profileBioInput").value = profile.bio || "";
  paintAvatar();
}

function paintAvatar() {
  const avatarPreview = document.querySelector("#avatarPreview");
  if (profile.avatar) {
    avatarPreview.style.backgroundImage = `url(${profile.avatar})`;
    avatarPreview.textContent = "";
    return;
  }
  avatarPreview.style.backgroundImage = "";
  avatarPreview.textContent = initials(activeUser?.name || "Guest User");
}

function initials(name) {
  return name
    .split(" ")
    .filter(Boolean)
    .slice(0, 2)
    .map((part) => part[0].toUpperCase())
    .join("");
}

function handleLogin(event) {
  event.preventDefault();
  const email = document.querySelector("#loginEmail").value.trim().toLowerCase();
  const password = document.querySelector("#loginPassword").value;
  const user = users.find((item) => item.email === email && item.passwordDemo === password && item.status === "Active");

  if (!user) {
    loginResult.textContent = "Login failed: check credentials and account status.";
    loginResult.style.color = "var(--coral)";
    showToast("Authentication rejected.");
    return;
  }

  activeUser = user;
  loginResult.textContent = `Login successful. Session created for ${user.role}.`;
  loginResult.style.color = "var(--teal)";
  syncSession();
  showToast("Session started with role-based access.");
}

function handleLogout() {
  activeUser = null;
  syncSession();
  showToast("Session logged out.");
}

function handleProfileSubmit(event) {
  event.preventDefault();
  if (!activeUser) return showToast("Login before editing a profile.");
  const newName = document.querySelector("#profileNameInput").value.trim();
  if (newName.length < 3) return showToast("Display name must contain at least 3 characters.");

  users = users.map((user) => (user.id === activeUser.id ? { ...user, name: newName } : user));
  activeUser = users.find((user) => user.id === activeUser.id);
  profile.bio = document.querySelector("#profileBioInput").value.trim();
  saveUsers();
  saveProfile();
  renderUsers();
  syncSession();
  showToast("Profile information displayed dynamically.");
}

function handlePhotoUpload(event) {
  const file = event.target.files[0];
  const note = document.querySelector("#uploadNote");
  if (!file) return;

  const validTypes = ["image/png", "image/jpeg", "image/webp"];
  if (!validTypes.includes(file.type)) {
    note.textContent = "Rejected: only PNG, JPG, and WEBP files are allowed.";
    note.style.color = "var(--coral)";
    event.target.value = "";
    return;
  }

  if (file.size > 1024 * 1024) {
    note.textContent = "Rejected: image size must stay under 1 MB.";
    note.style.color = "var(--coral)";
    event.target.value = "";
    return;
  }

  const reader = new FileReader();
  reader.onload = () => {
    profile.avatar = reader.result;
    saveProfile();
    paintAvatar();
    renderUsers();
    note.textContent = "Upload accepted after size and MIME validation.";
    note.style.color = "var(--teal)";
  };
  reader.readAsDataURL(file);
}

function exportData() {
  const data = {
    exportedAt: new Date().toISOString(),
    roles: [
      { id: 1, role_name: "Admin", permissions: ["create", "read", "update", "delete"] },
      { id: 2, role_name: "User", permissions: ["read", "profile:update"] }
    ],
    users
  };
  const blob = new Blob([JSON.stringify(data, null, 2)], { type: "application/json" });
  const link = document.createElement("a");
  link.href = URL.createObjectURL(blob);
  link.download = "apexsecure-users.json";
  link.click();
  URL.revokeObjectURL(link.href);
  showToast("Normalized JSON export created.");
}

function showToast(message) {
  toast.textContent = message;
  toast.classList.add("show");
  clearTimeout(showToast.timer);
  showToast.timer = setTimeout(() => toast.classList.remove("show"), 2600);
}

tabs.forEach((tab) => tab.addEventListener("click", () => switchTab(tab.dataset.tab)));
tabJumpers.forEach((button) => button.addEventListener("click", () => switchTab(button.dataset.tabJump)));
userForm.addEventListener("submit", handleUserSubmit);
resetBtn.addEventListener("click", resetForm);
passwordInput.addEventListener("input", updateStrengthMeter);
searchInput.addEventListener("input", renderUsers);
confirmDelete.addEventListener("click", deleteUser);
cancelDelete.addEventListener("click", closeDeleteModal);
loginForm.addEventListener("submit", handleLogin);
logoutBtn.addEventListener("click", handleLogout);
profileForm.addEventListener("submit", handleProfileSubmit);
photoInput.addEventListener("change", handlePhotoUpload);
exportBtn.addEventListener("click", exportData);

userTable.addEventListener("click", (event) => {
  const editId = event.target.dataset.edit;
  const deleteId = event.target.dataset.delete;
  if (editId) editUser(editId);
  if (deleteId) askDelete(deleteId);
});

confirmModal.addEventListener("click", (event) => {
  if (event.target === confirmModal) closeDeleteModal();
});

renderUsers();
syncSession();
updateStrengthMeter();
