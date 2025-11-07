console.log("✅ script.js loaded");

document.addEventListener("DOMContentLoaded", () => {
  // Background Finisher
  new FinisherHeader({
    count: 100,
    size: { min: 2, max: 18, pulse: 0 },
    speed: { x: { min: 0, max: 0.4 }, y: { min: 0, max: 0.6 } },
    colors: { background: "#000000", particles: ["#ffffff"] },
    blending: "overlay",
    opacity: { center: 1, edge: 0 },
    skew: 0,
    shapes: ["c"]
  });

  // Toggle password visibility
  const togglePassword = document.querySelector("#togglePassword");
  const passwordInput = document.querySelector("#password");

  if (togglePassword && passwordInput) {
    togglePassword.addEventListener("click", function () {
      const isPassword = passwordInput.getAttribute("type") === "password";
      passwordInput.setAttribute("type", isPassword ? "text" : "password");
      this.classList.toggle("fa-eye");
      this.classList.toggle("fa-eye-slash");
    });
  }

  // Confirm password toggle
  const toggleConfirm = document.querySelector("#toggleConfirm");
  const confirmInput = document.querySelector("#confirm-password");

  if (toggleConfirm && confirmInput) {
    toggleConfirm.addEventListener("click", function () {
      const type = confirmInput.getAttribute("type") === "password" ? "text" : "password";
      confirmInput.setAttribute("type", type);
      this.classList.toggle("fa-eye-slash");
    });
  }
});
