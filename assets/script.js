
// 🔍 Recherche instantanée
document.querySelector("#searchInput").addEventListener("input", function() {
  const searchTerm = this.value.toLowerCase();
  const rows = document.querySelectorAll("table tbody tr");

  rows.forEach(row => {
    const text = row.textContent.toLowerCase();
    row.style.display = text.includes(searchTerm) ? "" : "none";
  });
});

// 🔁 Réinitialiser le champ de recherche
document.querySelector("#resetBtn").addEventListener("click", () => {
  const input = document.querySelector("#searchInput");
  input.value = "";
  input.dispatchEvent(new Event("input"));
});

// 🗑️ Confirmation avant suppression
document.querySelectorAll(".delete-btn").forEach(btn => {
  btn.addEventListener("click", function (e) {
    if (!confirm("Voulez-vous vraiment supprimer ce médicament ?")) {
      e.preventDefault();
    }
  });
});

// 🔼🔽 Tri du tableau
document.querySelectorAll("th.sortable").forEach(header => {
  header.addEventListener("click", () => {
    const table = header.closest("table");
    const tbody = table.querySelector("tbody");
    const index = Array.from(header.parentNode.children).indexOf(header);
    const rows = Array.from(tbody.querySelectorAll("tr"));
    const asc = !header.classList.contains("asc");

    rows.sort((a, b) => {
      const valA = a.children[index].textContent.trim();
      const valB = b.children[index].textContent.trim();
      return asc ? valA.localeCompare(valB, "fr", { numeric: true }) : valB.localeCompare(valA, "fr", { numeric: true });
    });

    tbody.innerHTML = "";
    rows.forEach(row => tbody.appendChild(row));

    document.querySelectorAll("th").forEach(th => th.classList.remove("asc", "desc"));
    header.classList.add(asc ? "asc" : "desc");
  });
});

// ✨ Petites animations sur les boutons
document.querySelectorAll("button, .edit-btn, .delete-btn").forEach(btn => {
  btn.addEventListener("mouseenter", () => btn.style.transform = "scale(1.1)");
  btn.addEventListener("mouseleave", () => btn.style.transform = "scale(1)");
});
