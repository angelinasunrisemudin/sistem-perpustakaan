/* ==========================================================================
   NiceDash Analytics Dashboard — Main JavaScript
   ========================================================================== */

document.addEventListener("DOMContentLoaded", () => {
  const DESKTOP_BREAKPOINT = 992;

  const appShell = document.getElementById("appShell");
  const sidebarToggleBtn = document.getElementById("sidebarToggleBtn");
  const sidebarBackdrop = document.getElementById("sidebarBackdrop");
  const sidebarSwitch = document.getElementById("sidebarSwitch");

  const mobileSearchToggle = document.getElementById("mobileSearchToggle");
  const mobileSearchBar = document.getElementById("mobileSearchBar");

  const visitsYearSelect = document.getElementById("visitsYearSelect");
  const visitsMetricValue = document.getElementById("visitsMetricValue");
  const visitsMetricTrend = document.getElementById("visitsMetricTrend");

  const keyInsightValue = document.getElementById("keyInsightValue");
  const keyInsightTrend = document.getElementById("keyInsightTrend");

  const markAllReadBtn = document.getElementById("markAllReadBtn");
  const notifCountBadge = document.getElementById("notifCountBadge");
  const viewReportBtn = document.getElementById("viewReportBtn");

  const toastEl = document.getElementById("liveToast");
  const toastMessage = document.getElementById("toastMessage");
  const bsToast = toastEl ? new bootstrap.Toast(toastEl, { delay: 2500 }) : null;

  let websiteVisitsChart = null;
  let currentVisitsChart = null;

  function showToast(message) {
    if (!bsToast || !toastMessage) return;
    toastMessage.textContent = message;
    bsToast.show();
  }

  /* ------------------------------------------------------------------------
     1. Bootstrap Tooltips
     ------------------------------------------------------------------------ */
  const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
  tooltipTriggerList.forEach((el) => new bootstrap.Tooltip(el));

  /* ------------------------------------------------------------------------
     2. Sidebar Toggle (Desktop Collapse + Mobile Drawer)
     ------------------------------------------------------------------------ */
  function isDesktop() {
    return window.innerWidth >= DESKTOP_BREAKPOINT;
  }

  function syncSidebarUI() {
    if (isDesktop()) {
      const isOpen = !appShell.classList.contains("sidebar-collapsed");
      sidebarToggleBtn.setAttribute("aria-expanded", String(isOpen));
      if (sidebarSwitch) sidebarSwitch.checked = isOpen;
    } else {
      const isOpen = appShell.classList.contains("sidebar-open");
      sidebarToggleBtn.setAttribute("aria-expanded", String(isOpen));
      if (sidebarSwitch) sidebarSwitch.checked = isOpen;
    }
  }

  function toggleSidebar() {
    if (isDesktop()) {
      appShell.classList.toggle("sidebar-collapsed");
      const isCollapsed = appShell.classList.contains("sidebar-collapsed");
      localStorage.setItem("nicedash-sidebar-collapsed", String(isCollapsed));
    } else {
      appShell.classList.toggle("sidebar-open");
    }

    syncSidebarUI();

    // Ensure Chart.js resizes smoothly after CSS sidebar transition completes
    setTimeout(() => {
      if (websiteVisitsChart) websiteVisitsChart.resize();
      if (currentVisitsChart) currentVisitsChart.resize();
    }, 300);
  }

  // Restore saved desktop sidebar state
  if (localStorage.getItem("nicedash-sidebar-collapsed") === "true" && isDesktop()) {
    appShell.classList.add("sidebar-collapsed");
  }
  syncSidebarUI();

  sidebarToggleBtn.addEventListener("click", toggleSidebar);

  if (sidebarBackdrop) {
    sidebarBackdrop.addEventListener("click", () => {
      appShell.classList.remove("sidebar-open");
      syncSidebarUI();
    });
  }

  if (sidebarSwitch) {
    sidebarSwitch.addEventListener("change", () => {
      if (isDesktop()) {
        appShell.classList.toggle("sidebar-collapsed", !sidebarSwitch.checked);
        localStorage.setItem("nicedash-sidebar-collapsed", String(!sidebarSwitch.checked));
      } else {
        appShell.classList.toggle("sidebar-open", sidebarSwitch.checked);
      }
      syncSidebarUI();
      setTimeout(() => {
        if (websiteVisitsChart) websiteVisitsChart.resize();
      }, 300);
    });
  }

  window.addEventListener("resize", () => {
    if (isDesktop()) {
      appShell.classList.remove("sidebar-open");
    }
    syncSidebarUI();
  });

  /* ------------------------------------------------------------------------
     3. Sidebar Active Navigation State
     ------------------------------------------------------------------------ */
  const allNavItems = document.querySelectorAll(".nav-link-item[data-nav], .submenu-link[data-nav]");
  allNavItems.forEach((link) => {
    link.addEventListener("click", (e) => {
      const href = link.getAttribute("href");
      if (href && href !== "#") {
        return;
      }

      e.preventDefault();
      allNavItems.forEach((item) => item.classList.remove("active"));
      link.classList.add("active");

      const sectionName = link.getAttribute("data-nav");
      showToast(`Navigated to ${sectionName}`);

      // Close drawer automatically on mobile
      if (!isDesktop()) {
        appShell.classList.remove("sidebar-open");
        syncSidebarUI();
      }
    });
  });

  /* ------------------------------------------------------------------------
     4. Mobile Search & Live Card Filter
     ------------------------------------------------------------------------ */
  if (mobileSearchToggle && mobileSearchBar) {
    mobileSearchToggle.addEventListener("click", () => {
      mobileSearchBar.classList.toggle("show");
      if (mobileSearchBar.classList.contains("show")) {
        document.getElementById("mobileSearchInput")?.focus();
      }
    });
  }

  function handleSearch(query) {
    const q = query.trim().toLowerCase();
    const cards = document.querySelectorAll(".dash-card, .hero-card");
    cards.forEach((card) => {
      card.classList.remove("card-search-match");
      if (q.length >= 2 && card.textContent.toLowerCase().includes(q)) {
        card.classList.add("card-search-match");
      }
    });
  }

  const globalSearchInput = document.getElementById("globalSearchInput");
  const mobileSearchInput = document.getElementById("mobileSearchInput");

  globalSearchInput?.addEventListener("input", (e) => handleSearch(e.target.value));
  mobileSearchInput?.addEventListener("input", (e) => handleSearch(e.target.value));

  /* ------------------------------------------------------------------------
     6. Key Insights Dropdown & Notifications & Report Button
     ------------------------------------------------------------------------ */
  const insightData = {
    all: { value: "$395.7k", trend: "+2.7%", label: "All-time Revenue" },
    quarter: { value: "$128.4k", trend: "+5.4%", label: "Quarterly Revenue" },
    month: { value: "$42.9k", trend: "+3.1%", label: "Monthly Revenue" }
  };

  document.querySelectorAll("[data-insight-period]").forEach((item) => {
    item.addEventListener("click", (e) => {
      e.preventDefault();
      const key = item.getAttribute("data-insight-period");
      const info = insightData[key];
      if (!info) return;
      keyInsightValue.textContent = info.value;
      keyInsightTrend.textContent = info.trend;
      const subtitle = item.closest(".dash-card")?.querySelector(".text-muted-soft");
      if (subtitle) subtitle.textContent = info.label;
    });
  });

  markAllReadBtn?.addEventListener("click", () => {
    if (notifCountBadge) {
      notifCountBadge.textContent = "0";
      notifCountBadge.style.display = "none";
    }
    showToast("All notifications marked as read.");
  });

  viewReportBtn?.addEventListener("click", () => {
    showToast("Opening full analytics report for Cameron...");
  });

  /* ------------------------------------------------------------------------
     7. Chart.js — Website Visits (Stacked Rounded Bar Chart)
     ------------------------------------------------------------------------ */
  const yearlyVisitsData = {
    "2026": {
      metric: "$395.7k",
      trend: "+18%",
      siteA: [2.5, 4.0, 3.5, 3.0, 2.5, 4.3, 2.5, 3.5, 3.0, 4.0, 3.2, 2.7],
      siteB: [2.5, 2.9, 3.0, 4.0, 3.0, 2.7, 3.0, 4.5, 2.8, 3.0, 2.2, 4.2]
    },
    "2025": {
      metric: "$335.2k",
      trend: "+12%",
      siteA: [2.1, 3.4, 3.0, 2.8, 2.4, 3.6, 2.3, 3.1, 2.7, 3.3, 2.8, 2.5],
      siteB: [2.2, 2.6, 2.4, 3.1, 2.5, 2.6, 2.4, 3.7, 2.4, 2.8, 2.0, 3.4]
    },
    "2024": {
      metric: "$298.6k",
      trend: "+9%",
      siteA: [1.8, 2.9, 2.6, 2.5, 2.1, 3.0, 2.0, 2.8, 2.4, 2.9, 2.3, 2.1],
      siteB: [1.9, 2.1, 2.3, 2.6, 2.2, 2.4, 2.1, 3.0, 2.0, 2.3, 1.9, 2.8]
    }
  };

  const chartColors = {
    grid: "#f0f2f5",
    ticks: "#9aa3b2",
    tooltipBg: "#1e293b"
  };

  function initWebsiteVisitsChart() {
    const ctx = document.getElementById("websiteVisitsChart");
    if (!ctx || typeof Chart === "undefined") return;

    const colors = chartColors;
    const data2026 = yearlyVisitsData["2026"];

    websiteVisitsChart = new Chart(ctx, {
      type: "bar",
      data: {
        labels: ["Jan", "Feb", "Mar", "APR", "MAY", "JUN", "JUL", "AUG", "SEP", "OCT", "NOV", "DEC"],
        datasets: [
          {
            label: "Site A",
            data: data2026.siteA,
            backgroundColor: "#165d4b",
            hoverBackgroundColor: "#114c3d",
            borderRadius: { bottomLeft: 5, bottomRight: 5, topLeft: 0, topRight: 0 },
            borderSkipped: false,
            barThickness: 14,
            maxBarThickness: 18
          },
          {
            label: "Site B",
            data: data2026.siteB,
            backgroundColor: "#bbf768",
            hoverBackgroundColor: "#a7ec4c",
            borderRadius: { topLeft: 5, topRight: 5, bottomLeft: 0, bottomRight: 0 },
            borderSkipped: false,
            barThickness: 14,
            maxBarThickness: 18
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: {
          mode: "index",
          intersect: false
        },
        plugins: {
          legend: {
            display: false
          },
          tooltip: {
            backgroundColor: colors.tooltipBg,
            padding: 12,
            cornerRadius: 10,
            titleFont: { family: "Plus Jakarta Sans", size: 12, weight: "700" },
            bodyFont: { family: "Plus Jakarta Sans", size: 12 },
            callbacks: {
              label: (context) => ` ${context.dataset.label}: ${context.parsed.y.toFixed(1)}k visits`
            }
          }
        },
        scales: {
          x: {
            stacked: true,
            grid: {
              display: false
            },
            border: {
              display: false
            },
            ticks: {
              color: colors.ticks,
              font: {
                family: "Plus Jakarta Sans",
                size: 11,
                weight: "500"
              },
              padding: 8
            }
          },
          y: {
            stacked: true,
            min: 0,
            max: 10,
            border: {
              display: false
            },
            grid: {
              color: colors.grid,
              drawTicks: false
            },
            ticks: {
              stepSize: 2,
              color: colors.ticks,
              font: {
                family: "Plus Jakarta Sans",
                size: 11
              },
              padding: 10,
              callback: (value) => `${value}k`
            }
          }
        }
      }
    });
  }

  visitsYearSelect?.addEventListener("change", (e) => {
    const selected = yearlyVisitsData[e.target.value];
    if (!selected || !websiteVisitsChart) return;

    visitsMetricValue.textContent = selected.metric;
    visitsMetricTrend.textContent = selected.trend;
    websiteVisitsChart.data.datasets[0].data = selected.siteA;
    websiteVisitsChart.data.datasets[1].data = selected.siteB;
    websiteVisitsChart.update();
  });

  /* ------------------------------------------------------------------------
     8. Chart.js — Current Visits (Donut Chart)
     ------------------------------------------------------------------------ */
  function initCurrentVisitsChart() {
    const ctx = document.getElementById("currentVisitsChart");
    if (!ctx || typeof Chart === "undefined") return;

    currentVisitsChart = new Chart(ctx, {
      type: "doughnut",
      data: {
        labels: ["America", "Asia", "Europe"],
        datasets: [
          {
            data: [1650, 350, 498],
            backgroundColor: ["#165d4b", "#f5b638", "#bbf768"],
            hoverOffset: 5,
            borderWidth: 0
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: true,
        cutout: "76%",
        rotation: 0,
        plugins: {
          legend: {
            display: false
          },
          tooltip: {
            backgroundColor: "#1e293b",
            padding: 10,
            cornerRadius: 8,
            titleFont: { family: "Plus Jakarta Sans", size: 12, weight: "700" },
            bodyFont: { family: "Plus Jakarta Sans", size: 12 },
            callbacks: {
              label: (context) => {
                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                const pct = ((context.parsed / total) * 100).toFixed(1);
                return ` ${context.label}: ${context.parsed} (${pct}%)`;
              }
            }
          }
        }
      }
    });
  }

  /* ------------------------------------------------------------------------
     9. DataTables — Reusable Auto-Init (.datatable)
     ------------------------------------------------------------------------ */
  function initDataTables() {
    if (typeof DataTable === "undefined") return;

    document.querySelectorAll("table.datatable").forEach((tableEl) => {
      if (DataTable.isDataTable(tableEl)) return;

      const pageLength = Number(tableEl.dataset.pageLength) || 10;
      const searchPlaceholder = tableEl.dataset.searchPlaceholder || "Cari data...";

      new DataTable(tableEl, {
        pageLength,
        lengthMenu: [5, 10, 25, 50, 100],
        order: [],
        columnDefs: [
          { targets: "no-sort", orderable: false, searchable: false }
        ],
        language: {
          search: "Cari:",
          searchPlaceholder,
          lengthMenu: "Tampilkan _MENU_ data",
          info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
          infoEmpty: "Menampilkan 0 data",
          infoFiltered: "(disaring dari _MAX_ total data)",
          zeroRecords: "Data tidak ditemukan",
          paginate: {
            first: '<i class="fa-solid fa-angles-left"></i>',
            previous: '<i class="fa-solid fa-angle-left"></i>',
            next: '<i class="fa-solid fa-angle-right"></i>',
            last: '<i class="fa-solid fa-angles-right"></i>'
          }
        }
      });
    });
  }

  // Initialize charts & tables
  initWebsiteVisitsChart();
  initCurrentVisitsChart();
  initDataTables();
});
