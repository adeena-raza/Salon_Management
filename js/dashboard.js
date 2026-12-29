/* ============================================================
   Elegance Salon Management System - Frontend Prototype
   File : js/dashboard.js
   Role : Dynamic pieces for the dashboard pages (tables, chart,
          notification list, calendar). Everything uses demo data.
   ============================================================ */

document.addEventListener("DOMContentLoaded", () => {

  /* ----- Today's appointments table ----- */
  const apptTable = document.getElementById("dashApptTable");
  if (apptTable) {
    apptTable.querySelector("tbody").innerHTML = DEMO.todayAppointments.map(a => `
      <tr>
        <td class="fw-semibold">${a.time}</td>
        <td>${a.client}</td>
        <td>${a.service}</td>
        <td>${a.stylist}</td>
        <td><span class="badge badge-status st-${a.status}">${a.status.charAt(0).toUpperCase() + a.status.slice(1)}</span></td>
      </tr>`).join("");
  }

  /* ----- Chart.js: monthly sales (CDN only) ----- */
  const salesCanvas = document.getElementById("salesChart");
  if (salesCanvas && typeof Chart !== "undefined") {
    new Chart(salesCanvas, {
      type: "bar",
      data: {
        labels: ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],
        datasets: [{
          label: "Sales (Rs. thousands)",
          data: [95, 112, 108, 138, 150, 142, 165, 172, 148, 158, 176, 185],
          backgroundColor: "rgba(232,121,159,.75)",
          borderRadius: 8
        }]
      },
      options: {
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, grid: { color: "#f8e1ea" } }, x: { grid: { display: false } } },
        maintainAspectRatio: false
      }
    });
  }

  /* ----- Dashboard notification preview (first 4) ----- */
  const notifList = document.getElementById("dashNotifList");
  if (notifList) {
    notifList.innerHTML = DEMO.notifications.slice(0, 4).map(n => {
      const colors = { Appointment: "ico-blue", Inventory: "ico-red", Payment: "ico-gold", Staff: "ico-green", Feedback: "ico-blush", General: "ico-green" };
      const icons  = { Appointment: "bi-calendar-check", Inventory: "bi-box-seam", Payment: "bi-cash-coin", Staff: "bi-person-badge", Feedback: "bi-star", General: "bi-bell" };
      return `<div class="d-flex gap-3 px-4 py-3 border-bottom">
        <div class="n-ico ${colors[n.category]}"><i class="bi ${icons[n.category]}"></i></div>
        <div class="flex-grow-1">
          <div class="small">${n.title}</div>
          <small class="text-muted">${n.time}</small>
        </div>
        ${n.read ? "" : '<span class="n-dot"></span>'}
      </div>`;
    }).join("");
  }

  /* ----- Calendar page: build month grid ----- */
  buildCalendar();
});

/* Render a simple monthly calendar with dummy events.
   NOTE (Laravel): events will come from appointments + staff_shifts.
   Google Calendar / iCal sync is NOT implemented - see calendar.html. */
function buildCalendar() {
  const grid = document.getElementById("calGrid");
  if (!grid) return;

  const year  = new Date().getFullYear();
  const month = new Date().getMonth();          /* current month */
  const today = new Date().getDate();
  const firstDay = new Date(year, month, 1).getDay();  /* 0 = Sunday */
  const daysInMonth = new Date(year, month + 1, 0).getDate();
  const prevDays = new Date(year, month, 0).getDate();

  const typeFilter = (document.getElementById("calType") || {}).value || "All";
  const stylistFilter = (document.getElementById("calStylist") || {}).value || "All";

  const events = DEMO.calendarEvents.filter(e =>
    (typeFilter === "All" || e.type === typeFilter.toLowerCase()) &&
    (stylistFilter === "All" || e.stylist === stylistFilter)
  );

  let html = "";
  /* leading cells from previous month */
  for (let i = firstDay - 1; i >= 0; i--) {
    html += `<div class="cal-cell other-month"><span class="day-num">${prevDays - i}</span></div>`;
  }
  /* current month cells */
  for (let d = 1; d <= daysInMonth; d++) {
    const dayEvents = events.filter(e => e.day === d);
    html += `<div class="cal-cell ${d === today ? "today" : ""}">
      <span class="day-num">${d}</span>`;
    dayEvents.forEach(e => {
      html += `<span class="cal-ev ${e.type}">${e.label}</span>`;
    });
    html += `</div>`;
  }
  /* trailing cells */
  const totalSlots = firstDay + daysInMonth;
  const trailing = totalSlots % 7 === 0 ? 0 : 7 - (totalSlots % 7);
  for (let i = 1; i <= trailing; i++) {
    html += `<div class="cal-cell other-month"><span class="day-num">${i}</span></div>`;
  }
  grid.innerHTML = html;
}
