/* ==========================================================================
   NiceDash — Manajemen User (Konfirmasi Hapus)
   ========================================================================== */

document.addEventListener("DOMContentLoaded", () => {
  const tableEl = document.getElementById("usersTable");
  if (!tableEl) return;

  const deleteUserModalEl = document.getElementById("deleteUserModal");
  const deleteUserModal = deleteUserModalEl ? new bootstrap.Modal(deleteUserModalEl) : null;
  const deleteUserNameEl = document.getElementById("deleteUserName");
  const confirmDeleteUserBtn = document.getElementById("confirmDeleteUserBtn");

  const toastEl = document.getElementById("liveToast");
  const toastMessage = document.getElementById("toastMessage");
  const bsToast = toastEl ? new bootstrap.Toast(toastEl, { delay: 2500 }) : null;

  let deletingRowEl = null;

  function showToast(message) {
    if (!bsToast || !toastMessage) return;
    toastMessage.textContent = message;
    bsToast.show();
  }

  // Delegated Click: Hapus Icon Button
  tableEl.addEventListener("click", (e) => {
    const deleteBtn = e.target.closest(".btn-action-delete");
    if (!deleteBtn || !deleteUserModal) return;

    deletingRowEl = deleteBtn.closest("tr");
    const nameText = deletingRowEl?.querySelector(".user-name")?.textContent.trim() || "user ini";
    deleteUserNameEl.textContent = nameText;
    deleteUserModal.show();
  });

  // Confirm Delete User
  confirmDeleteUserBtn?.addEventListener("click", () => {
    if (!deletingRowEl) return;
    const deletedName = deleteUserNameEl.textContent;

    if (typeof jQuery !== "undefined" && typeof DataTable !== "undefined" && DataTable.isDataTable(tableEl)) {
      jQuery(tableEl).DataTable().row(deletingRowEl).remove().draw(false);
    } else {
      deletingRowEl.remove();
    }

    deletingRowEl = null;
    deleteUserModal?.hide();
    showToast(`User "${deletedName}" berhasil dihapus.`);
  });
});
