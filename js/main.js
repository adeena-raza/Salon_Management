/* ============================================================
   Elegance Salon Management System - Frontend Prototype
   File : js/main.js
   Role : Shared behaviour for the public site + dashboards
   NOTE : Only a frontend simulation. Real authentication,
          routing and data will be handled by Laravel later.
   ============================================================ */

/* ------------------------------------------------------------------
   ROLE-BASED SIDEBAR
   The sidebar menu is rendered by JavaScript according to the role.
   The current role comes from:
     1. localStorage.demoRole  (set on the Login page - demo mode)
     2. OR the data-role attribute on <body> (fallback per page)
   NOTE (Laravel): this will be replaced by Blade @include of
   partials/sidebar.blade.php rendered with the authenticated
   user's role (auth()->user()->role).
------------------------------------------------------------------- */
const ROLE_MENUS = {
  admin: [
    { section: "Overview", items: [
      { icon: "bi-speedometer2",  label: "Dashboard",       page: "dashboard",       href: "dashboard.php" }
    ]},
    { section: "Management", items: [
      { icon: "bi-calendar-check",label: "Appointments",    page: "appointments",    href: "appointments.php" },
      { icon: "bi-people",        label: "Clients",         page: "clients",         href: "clients.php" },
      { icon: "bi-scissors",      label: "Services",        page: "services",        href: "services.php" },
      { icon: "bi-person-badge",  label: "Staff",           page: "staff",           href: "staff.php" },
      { icon: "bi-clock-history", label: "Staff Shifts",    page: "shifts",          href: "shifts.php" },
      { icon: "bi-list-check",    label: "Staff Tasks",     page: "tasks",           href: "tasks.php" },
      { icon: "bi-box-seam",      label: "Inventory",       page: "inventory",       href: "inventory.php" },
      { icon: "bi-truck",         label: "Suppliers",       page: "suppliers",       href: "suppliers.php" },
      { icon: "bi-receipt",       label: "Purchase Orders", page: "purchase-orders", href: "purchase-orders.php" },
      { icon: "bi-cash-coin",     label: "Payments",        page: "payments",        href: "payments.php" },
      { icon: "bi-file-earmark-text", label: "Invoices",    page: "invoices",        href: "invoices.php" },
      { icon: "bi-calendar-event",label: "Calendar",        page: "calendar",        href: "calendar.php" }
    ]},
    { section: "Administration", items: [
      { icon: "bi-graph-up",      label: "Reports",         page: "reports",         href: "reports.php" },
      { icon: "bi-bell",          label: "Notifications",   page: "notifications",   href: "notifications.php" },
      { icon: "bi-person-lock",   label: "User Accounts",   page: "users",           href: "users.php" },
      { icon: "bi-chat-square-heart", label: "Feedback",    page: "feedback",        href: "feedback.php" },
      { icon: "bi-layout-text-window",label: "Content",     page: "content",         href: "content.php" }
    ]}
  ],

  receptionist: [
    { section: "Overview", items: [
      { icon: "bi-speedometer2",  label: "Dashboard",       page: "dashboard",       href: "dashboard.php" }
    ]},
    { section: "Front Desk", items: [
      { icon: "bi-calendar-check",label: "Appointments",    page: "appointments",    href: "appointments.php" },
      { icon: "bi-people",        label: "Clients",         page: "clients",         href: "clients.php" },
      { icon: "bi-scissors",      label: "Services",        page: "services",        href: "services.php" },
      { icon: "bi-clock-history", label: "Staff Schedule",  page: "shifts",          href: "shifts.php" },
      { icon: "bi-cash-coin",     label: "Payments",        page: "payments",        href: "payments.php" },
      { icon: "bi-file-earmark-text", label: "Invoices",    page: "invoices",        href: "invoices.php" },
      { icon: "bi-calendar-event",label: "Calendar",        page: "calendar",        href: "calendar.php" }
    ]},
    { section: "Other", items: [
      { icon: "bi-bell",          label: "Notifications",   page: "notifications",   href: "notifications.php" }
    ]}
  ],

  stylist: [
    { section: "Overview", items: [
      { icon: "bi-speedometer2",  label: "Dashboard",       page: "dashboard",       href: "dashboard.php" }
    ]},
    { section: "My Work", items: [
      { icon: "bi-calendar-check",label: "My Appointments", page: "appointments",    href: "appointments.php" },
      { icon: "bi-clock-history", label: "My Schedule",     page: "shifts",          href: "shifts.php" },
      { icon: "bi-list-check",    label: "My Tasks",        page: "tasks",           href: "tasks.php" },
      { icon: "bi-scissors",      label: "Services",        page: "services",        href: "services.php" },
      { icon: "bi-wallet2",       label: "My Commission",   page: "commission",      href: "commission.php" },
      { icon: "bi-calendar-event",label: "Calendar",        page: "calendar",        href: "calendar.php" }
    ]},
    { section: "Other", items: [
      { icon: "bi-bell",          label: "Notifications",   page: "notifications",   href: "notifications.php" }
    ]}
  ]
};

/* Dummy profile shown in the top bar for each demo role.
   NOTE (Laravel): will be replaced by the logged-in user (auth()->user()). */
const ROLE_USERS = {
  admin:        { name: "Nadia Khan",  role: "Administrator",  short: "Admin" },
  receptionist: { name: "Mariam Saeed", role: "Receptionist",  short: "Receptionist" },
  stylist:      { name: "Ayesha Khan", role: "Stylist",        short: "Stylist" }
};

/* Get the demo role: stored choice wins, otherwise the page's own attribute. */
function getRole() {
  return localStorage.getItem("demoRole") || document.body.dataset.role || "admin";
}

/* Used by the Login page (demo mode only). */
function setDemoRole(role) {
  localStorage.setItem("demoRole", role);
  const page = { admin: "admin/dashboard.php", receptionist: "receptionist/dashboard.php", stylist: "stylist/dashboard.php" };
  window.location.href = page[role];
}

/* Clear the demo role (Logout button). */
function clearDemoRole() {
  localStorage.removeItem("demoRole");
  window.location.href = "../login.php";
}

/* Render the role-based sidebar into #sidebarNav */
function buildSidebar() {
  const nav = document.getElementById("sidebarNav");
  if (!nav) return; /* page has no sidebar (e.g. login) - skip */
  const role = getRole();
  const currentPage = document.body.dataset.page;
  const menus = ROLE_MENUS[role] || ROLE_MENUS.admin;

  let html = "";
  /* Pages inside admin/ use plain relative links; pages in the
     receptionist/ and stylist/ folders need "../admin/" first. */
  const prefix = document.body.dataset.hrefPrefix || "";
  menus.forEach(group => {
    html += `<div class="nav-section">${group.section}</div>`;
    group.items.forEach(item => {
      const active = item.page === currentPage ? " active" : "";
      html += `<a class="nav-link${active}" href="${prefix + item.href}">
                 <i class="bi ${item.icon}"></i>${item.label}</a>`;
    });
  });
  nav.innerHTML = html;

  /* Apply the demo user's name + role badge in the top bar */
  const user = ROLE_USERS[role] || ROLE_USERS.admin;
  const uName = document.querySelectorAll("[data-js-user-name]");
  uName.forEach(el => el.textContent = user.name);
  const uRole = document.querySelectorAll("[data-js-user-role]");
  uRole.forEach(el => el.textContent = user.role);
}

/* Sidebar toggle (mobile) */
function initSidebarToggle() {
  const sidebar = document.getElementById("sidebar");
  const btn = document.getElementById("sidebarToggle");
  if (!sidebar || !btn) return;
  btn.addEventListener("click", () => sidebar.classList.toggle("show-sidebar"));
  document.addEventListener("click", (e) => {
    if (!sidebar.contains(e.target) && !btn.contains(e.target)) {
      sidebar.classList.remove("show-sidebar");
    }
  });
}

/* ------------------------------------------------------------------
   TABLE SEARCH
   Input with  data-table-search="tableId"  filters rows by any text.
------------------------------------------------------------------- */
function initTableSearch() {
  document.querySelectorAll("[data-table-search]").forEach(input => {
    input.addEventListener("input", () => {
      const table = document.getElementById(input.dataset.tableSearch);
      if (!table) return;
      const q = input.value.toLowerCase();
      let visible = 0;
      table.querySelectorAll("tbody tr").forEach(row => {
        const match = row.textContent.toLowerCase().includes(q);
        row.style.display = match ? "" : "none";
        if (match) visible++;
      });
      toggleEmptyRow(table, visible);
    });
  });
}

/* ------------------------------------------------------------------
   TABLE FILTER (dropdown)
   Select with  data-filter-table="tableId"  data-filter-col="index"
   hides rows where the chosen column does not match the value.
------------------------------------------------------------------- */
function initTableFilters() {
  document.querySelectorAll("[data-filter-table]").forEach(select => {
    select.addEventListener("change", () => {
      const table = document.getElementById(select.dataset.filterTable);
      if (!table) return;
      const col = parseInt(select.dataset.filterCol, 10);
      const val = select.value.toLowerCase();
      let visible = 0;
      table.querySelectorAll("tbody tr").forEach(row => {
        const cell = row.children[col] ? row.children[col].textContent.trim().toLowerCase() : "";
        const match = val === "all" || cell === val;
        row.style.display = match ? "" : "none";
        if (match) visible++;
      });
      toggleEmptyRow(table, visible);
    });
  });
}

/* Shows a friendly "no results" row when a table is empty. */
function toggleEmptyRow(table, visibleCount) {
  let empty = table.querySelector("tr.row-empty");
  if (visibleCount === 0) {
    if (!empty) {
      empty = document.createElement("tr");
      empty.className = "row-empty";
      empty.innerHTML = `<td colspan="12" class="text-center text-muted py-4">
        <i class="bi bi-inbox me-1"></i> No matching records found.</td>`;
      table.querySelector("tbody").appendChild(empty);
    }
    empty.style.display = "";
  } else if (empty) {
    empty.style.display = "none";
  }
}

/* ------------------------------------------------------------------
   DELETE CONFIRMATION (demo)
   Buttons with  data-delete-name="Item name"  open a shared
   Bootstrap confirm modal, then show a toast. Nothing is really
   deleted - this is frontend only.
------------------------------------------------------------------- */
function initDeleteConfirms() {
  const modalEl = document.getElementById("confirmDeleteModal");
  if (!modalEl) return;
  const modal = new bootstrap.Modal(modalEl);
  const itemName = document.getElementById("deleteItemName");
  const confirmBtn = document.getElementById("confirmDeleteBtn");

  document.querySelectorAll("[data-delete-name]").forEach(btn => {
    btn.addEventListener("click", (e) => {
      e.preventDefault();
      itemName.textContent = btn.dataset.deleteName;
      modal.show();
    });
  });

  confirmBtn.addEventListener("click", () => {
    modal.hide();
    showToast(`"${itemName.textContent}" was deleted. (Demo only - no data was removed.)`, "success");
  });
}

/* ------------------------------------------------------------------
   TOASTS (small pop-up messages)
------------------------------------------------------------------- */
function showToast(message, type = "success") {
  let container = document.getElementById("toastZone");
  if (!container) {
    container = document.createElement("div");
    container.id = "toastZone";
    container.className = "toast-container position-fixed bottom-0 end-0 p-3";
    container.style.zIndex = "2000";
    document.body.appendChild(container);
  }
  const colors = { success: "text-bg-success", danger: "text-bg-danger", info: "text-bg-info" };
  const toast = document.createElement("div");
  toast.className = `toast align-items-center border-0 ${colors[type] || "text-bg-success"}`;
  toast.innerHTML = `<div class="d-flex">
      <div class="toast-body">${message}</div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>`;
  container.appendChild(toast);
  new bootstrap.Toast(toast, { delay: 4000 }).show();
  toast.addEventListener("hidden.bs.toast", () => toast.remove());
}

/* ------------------------------------------------------------------
   PASSWORD SHOW / HIDE (login page)
------------------------------------------------------------------- */
function initPasswordToggles() {
  document.querySelectorAll("[data-toggle-password]").forEach(btn => {
    btn.addEventListener("click", () => {
      const targetId = btn.dataset.togglePassword;
      const input = document.getElementById(targetId);
      if (!input) return;
      const show = input.type === "password";
      input.type = show ? "text" : "password";
      btn.innerHTML = show ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
    });
  });
}

/* ------------------------------------------------------------------
   NOTIFICATIONS (read/unread, mark as read, filter tabs)
------------------------------------------------------------------- */
function initNotifications() {
  const list = document.getElementById("notifList");
  const tabs = document.querySelectorAll("[data-notif-filter]");
  const markAll = document.getElementById("markAllReadBtn");
  if (!list) return; /* page has no notification list - skip */

  function renderItems() {
    const activeCat = (document.querySelector("[data-notif-filter].active") || {}).dataset?.notifFilter || "All";
    let html = "";
    let unread = 0;
    DEMO.notifications.forEach(n => {
      if (activeCat !== "All" && n.category !== activeCat) return;
      if (!n.read) unread++;
      const catColors = {
        Appointment: "ico-blue", Inventory: "ico-red", Payment: "ico-gold",
        Staff: "ico-green", Feedback: "ico-blush", General: "ico-green"
      };
      const icons = { Appointment: "bi-calendar-check", Inventory: "bi-box-seam", Payment: "bi-cash-coin", Staff: "bi-person-badge", Feedback: "bi-star", General: "bi-bell" };
      html += `<div class="notif-item ${n.read ? "read" : "unread"}" data-notif-id="${n.id}">
        <div class="n-dot"></div>
        <div class="n-ico ${catColors[n.category] || "ico-green"}"><i class="bi ${icons[n.category]}"></i></div>
        <div class="flex-grow-1">
          <div class="n-title">${n.title}</div>
          <small class="n-time">${n.category} &middot; ${n.time}</small>
        </div>
      </div>`;
    });
    list.innerHTML = html || `<div class="text-center text-muted py-5"><i class="bi bi-bell-slash fs-3"></i><p class="mt-2 mb-0">No notifications in this category.</p></div>`;

    /* update badge counter in the top bar */
    document.querySelectorAll("[data-notif-count]").forEach(el => {
      el.textContent = unread;
      el.style.display = unread > 0 ? "" : "none";
    });
  }

  /* mark one notification as read on click */
  list.addEventListener("click", (e) => {
    const item = e.target.closest(".notif-item");
    if (!item) return;
    const n = DEMO.notifications.find(x => x.id == item.dataset.notifId);
    if (n) { n.read = true; renderItems(); }
  });

  /* category tabs */
  tabs.forEach(tab => tab.addEventListener("click", () => {
    tabs.forEach(t => t.classList.remove("active"));
    tab.classList.add("active");
    renderItems();
  }));

  if (markAll) markAll.addEventListener("click", () => {
    DEMO.notifications.forEach(n => n.read = true);
    renderItems();
    showToast("All notifications marked as read. (Demo)", "success");
  });

  renderItems();
}

/* ------------------------------------------------------------------
   HIDE / SHOW of a section (used by collapsible extras) - not required
------------------------------------------------------------------- */


/* ------------------------------------------------------------------
   INIT on page load
------------------------------------------------------------------- */
document.addEventListener("DOMContentLoaded", () => {
  buildSidebar();
  initSidebarToggle();
  initTableSearch();
  initTableFilters();
  initDeleteConfirms();
  initPasswordToggles();
  initNotifications();
});
