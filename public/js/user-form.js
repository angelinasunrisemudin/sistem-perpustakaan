document.addEventListener("DOMContentLoaded", () => {
  // Toggle show / hide password buttons
  document.querySelectorAll("[data-toggle-password]").forEach((btn) => {
    btn.addEventListener("click", () => {
      const targetId = btn.getAttribute("data-toggle-password");
      const targetInput = document.getElementById(targetId);
      if (!targetInput) return;

      const isPassword = targetInput.type === "password";
      targetInput.type = isPassword ? "text" : "password";

      const icon = btn.querySelector("i");
      icon?.classList.toggle("fa-eye", !isPassword);
      icon?.classList.toggle("fa-eye-slash", isPassword);
      btn.title = isPassword ? "Sembunyikan kata sandi" : "Tampilkan kata sandi";
    });
  });
});
