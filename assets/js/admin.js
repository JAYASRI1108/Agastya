const adminSidebar = document.querySelector(".admin-sidebar");
const adminTables = document.querySelectorAll(".admin-table");

if (adminSidebar) {
  const adminMenuToggle = document.createElement("button");
  adminMenuToggle.className = "admin-menu-toggle";
  adminMenuToggle.type = "button";
  adminMenuToggle.setAttribute("aria-label", "Open admin navigation");
  adminMenuToggle.setAttribute("aria-expanded", "false");
  adminMenuToggle.innerHTML = "<span></span><span></span><span></span>";

  const adminBackdrop = document.createElement("button");
  adminBackdrop.className = "admin-nav-backdrop";
  adminBackdrop.type = "button";
  adminBackdrop.setAttribute("aria-label", "Close admin navigation");

  const adminClose = document.createElement("button");
  adminClose.className = "admin-drawer-close";
  adminClose.type = "button";
  adminClose.setAttribute("aria-label", "Close admin navigation");
  adminClose.innerHTML = "&times;";

  adminSidebar.prepend(adminClose);
  document.body.append(adminMenuToggle, adminBackdrop);

  const setAdminMenuOpen = (isOpen) => {
    adminSidebar.classList.toggle("is-open", isOpen);
    adminMenuToggle.classList.toggle("is-open", isOpen);
    adminBackdrop.classList.toggle("is-open", isOpen);
    document.body.classList.toggle("admin-nav-open", isOpen);
    adminMenuToggle.setAttribute("aria-expanded", String(isOpen));
    adminMenuToggle.setAttribute("aria-label", isOpen ? "Close admin navigation" : "Open admin navigation");
  };

  adminMenuToggle.addEventListener("click", () => {
    setAdminMenuOpen(!adminSidebar.classList.contains("is-open"));
  });

  adminBackdrop.addEventListener("click", () => setAdminMenuOpen(false));
  adminClose.addEventListener("click", () => setAdminMenuOpen(false));

  adminSidebar.querySelectorAll("a").forEach((link) => {
    link.addEventListener("click", () => setAdminMenuOpen(false));
  });

  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape") {
      setAdminMenuOpen(false);
    }
  });

  window.addEventListener("resize", () => {
    if (window.innerWidth > 820) {
      setAdminMenuOpen(false);
    }
  });
}

adminTables.forEach((table) => {
  const headings = Array.from(table.querySelectorAll("thead th")).map((heading) => heading.textContent.trim());

  table.querySelectorAll("tbody tr").forEach((row) => {
    Array.from(row.children).forEach((cell, index) => {
      if (cell instanceof HTMLTableCellElement && !cell.hasAttribute("colspan")) {
        cell.dataset.label = headings[index] || "";
      }
    });
  });
});
