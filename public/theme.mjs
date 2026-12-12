const root = document.documentElement;
const button = document.getElementById("catalog-theme");
function apply(theme) {
    root.dataset.theme = theme;
    button.setAttribute("aria-pressed", String(theme === "dark"));
    button.firstElementChild.className = "icon i-" + (theme === "dark" ? "sun" : "moon");
    document.querySelector('meta[name="theme-color"]').content = theme === "dark" ? "#1B1B1B" : "#FFFFFF";
}
if (button) {
    let initial = "light";
    try { if (localStorage.getItem("technolife-links-theme") === "dark") initial = "dark"; } catch {}
    apply(initial);
    button.hidden = false;
    button.addEventListener("click", () => {
        const theme = root.dataset.theme === "dark" ? "light" : "dark";
        apply(theme);
        try { localStorage.setItem("technolife-links-theme", theme); } catch {}
    });
}
