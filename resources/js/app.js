import "./bootstrap";
import Alpine from "alpinejs";

window.Alpine = Alpine;
Alpine.start();

const themeButton = document.getElementById("theme-toggle");
themeButton?.addEventListener("click", () => {
    const root = document.documentElement;
    root.dataset.theme = root.dataset.theme === "dark" ? "light" : "dark";
    try {
        localStorage.setItem("pilihanku-theme", root.dataset.theme);
    } catch {
        // The theme still works for this page when storage is unavailable.
    }
});
