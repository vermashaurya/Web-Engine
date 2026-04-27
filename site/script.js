const outputButtons = document.querySelectorAll("[data-output-target]");
const outputPanels = document.querySelectorAll("[data-output-panel]");

for (const button of outputButtons) {
    button.addEventListener("click", () => {
        const target = button.getAttribute("data-output-target");

        for (const panel of outputPanels) {
            panel.classList.toggle(
                "is-active",
                panel.getAttribute("data-output-panel") === target
            );
        }
    });
}
