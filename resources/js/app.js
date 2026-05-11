import "./bootstrap";

import Alpine from "alpinejs";

window.Alpine = Alpine;

Alpine.start();

const root = document.documentElement;
const savedTheme = localStorage.getItem("theme");

if (
    savedTheme === "dark" ||
    (!savedTheme && window.matchMedia("(prefers-color-scheme: dark)").matches)
) {
    root.classList.add("dark");
}

function syncThemeIcon() {
    document.querySelectorAll("[data-theme-icon]").forEach((icon) => {
        icon.textContent = root.classList.contains("dark") ? "☀" : "☾";
    });
}

document.querySelectorAll("[data-theme-toggle]").forEach((button) => {
    if (button.dataset.themeBound) {
        return;
    }
    button.dataset.themeBound = "1";
    button.addEventListener("click", () => {
        root.classList.toggle("dark");
        localStorage.setItem(
            "theme",
            root.classList.contains("dark") ? "dark" : "light",
        );
        syncThemeIcon();
    });
});

syncThemeIcon();

if ("serviceWorker" in navigator) {
    window.addEventListener("load", () => {
        navigator.serviceWorker.getRegistrations().then((registrations) => {
            registrations.forEach((registration) => registration.unregister());
        });
    });
}
