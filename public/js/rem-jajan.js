const tabs = document.querySelectorAll(".tab-button");
const panels = {
    record: document.querySelector("#record-panel"),
    income: document.querySelector("#income-panel"),
    report: document.querySelector("#report-panel"),
};

function activateTab(tabName, updateUrl = true) {
    const activeTab = panels[tabName] ? tabName : "record";

    Object.entries(panels).forEach(([name, panel]) => {
        panel.hidden = name !== activeTab;
    });

    tabs.forEach((tab) => {
        const active = tab.dataset.tab === activeTab;
        tab.classList.toggle("is-active", active);
        tab.setAttribute("aria-selected", String(active));
    });

    if (updateUrl) {
        const url = new URL(window.location.href);
        if (activeTab === "record") url.searchParams.delete("tab");
        else url.searchParams.set("tab", activeTab);
        window.history.replaceState({}, "", url);
    }
}

tabs.forEach((tab) => tab.addEventListener("click", () => activateTab(tab.dataset.tab)));
activateTab(new URLSearchParams(window.location.search).get("tab"), false);

document.querySelectorAll(".quick-amounts button").forEach((button) => {
    button.addEventListener("click", () => {
        const amount = document.querySelector("#amount");
        amount.value = button.dataset.amount;
        amount.focus();
    });
});

document.querySelector("#filter-date")?.addEventListener("change", (event) => {
    event.target.form.requestSubmit();
});

const warning = document.querySelector("#limit-dialog");
const expenseForm = document.querySelector("#expense-form");
const confirmedInput = document.querySelector("#confirmed");

document.querySelector("#confirm-expense")?.addEventListener("click", () => {
    confirmedInput.value = "1";
    expenseForm.requestSubmit();
});

document.querySelector("#cancel-expense")?.addEventListener("click", () => warning.close());

if (warning && document.querySelector(".dialog-message")) {
    warning.showModal();
    if (navigator.vibrate) navigator.vibrate([120, 70, 120]);
    try {
        const AudioContextClass = window.AudioContext || window.webkitAudioContext;
        if (AudioContextClass) {
            const audio = new AudioContextClass();
            const oscillator = audio.createOscillator();
            const gain = audio.createGain();
            oscillator.type = "sine";
            oscillator.frequency.value = 660;
            gain.gain.setValueAtTime(0.08, audio.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, audio.currentTime + 0.35);
            oscillator.connect(gain);
            gain.connect(audio.destination);
            oscillator.start();
            oscillator.stop(audio.currentTime + 0.35);
            oscillator.addEventListener("ended", () => audio.close(), { once: true });
        }
    } catch (error) {
        console.error("Peringatan suara tidak dapat diputar.", error);
    }
}
