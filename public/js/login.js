document.addEventListener("DOMContentLoaded", () => {
  const passwordInput = document.getElementById("loginPassword");
  const togglePasswordBtn = document.getElementById("togglePasswordBtn");

  togglePasswordBtn?.addEventListener("click", () => {
    const isPassword = passwordInput.type === "password";
    passwordInput.type = isPassword ? "text" : "password";

    const icon = togglePasswordBtn.querySelector("i");
    icon?.classList.toggle("fa-eye", !isPassword);
    icon?.classList.toggle("fa-eye-slash", isPassword);
    togglePasswordBtn.title = isPassword ? "Sembunyikan kata sandi" : "Tampilkan kata sandi";
  });
});
