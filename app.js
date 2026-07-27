const inputText = document.getElementById("inputText");
const resultText = document.getElementById("resultText");
const wordCount = document.getElementById("wordCount");
const charCount = document.getElementById("charCount");
const correctButton = document.getElementById("correctButton");
const clearButton = document.getElementById("clearButton");
const sampleButton = document.getElementById("sampleButton");
const copyButton = document.getElementById("copyButton");
const correctionBadge = document.getElementById("correctionBadge");
const analysisPanel = document.getElementById("analysisPanel");
const changesList = document.getElementById("changesList");
const issueCount = document.getElementById("issueCount");
const toast = document.getElementById("toast");
const themeToggle = document.getElementById("themeToggle");
const navLinks = document.querySelectorAll(".nav-link");
const editorSection = document.getElementById("editorSection");
const historySection = document.getElementById("historySection");
const historyList = document.getElementById("historyList");
const clearHistoryButton = document.getElementById("clearHistoryButton");

let correctedValue = "";

const sampleText =
    "i am a student and their is alot of things i want to learn. " +
    "my teacher said i should of completed the assignment, but i didnt recieve the message. " +
    "she have a good idea and it is more better than mine";

function escapeHtml(value) {
    const div = document.createElement("div");
    div.textContent = value;
    return div.innerHTML;
}

function updateCounters() {
    const value = inputText.value.trim();
    wordCount.textContent = value ? value.split(/\s+/).length : "0";
    charCount.textContent = inputText.value.length.toString();
}

function showToast(message) {
    toast.textContent = message;
    toast.classList.add("show");
    window.setTimeout(() => toast.classList.remove("show"), 2200);
}

function setEmptyResult() {
    correctedValue = "";
    resultText.className = "result-text empty-state";
    resultText.innerHTML = `
        <div class="empty-icon">✓</div>
        <h3>Your corrected text will appear here</h3>
        <p>Enter text and select “Correct grammar”.</p>
    `;
    correctionBadge.textContent = "Ready";
    analysisPanel.classList.add("hidden");
    changesList.innerHTML = "";
}

function displayChanges(changes) {
    changesList.innerHTML = "";

    changes.forEach((change) => {
        const item = document.createElement("div");
        item.className = "change-item";
        item.innerHTML = `
            <div class="change-item-top">
                <span class="change-from">${escapeHtml(change.from)}</span>
                <span>→</span>
                <span class="change-to">${escapeHtml(change.to)}</span>
                <span class="change-category">${escapeHtml(change.category)}</span>
            </div>
            <p>${escapeHtml(change.explanation)}</p>
        `;
        changesList.appendChild(item);
    });
}

async function correctGrammar() {
    const text = inputText.value.trim();

    if (!text) {
        showToast("Please enter some text first.");
        inputText.focus();
        return;
    }

    correctButton.disabled = true;
    correctButton.innerHTML = '<span class="loading">Checking your writing…</span>';

    try {
        const response = await fetch("api/correct.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ text })
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || "Unable to correct the text.");
        }

        correctedValue = data.corrected_text;
        resultText.className = "result-text";
        resultText.textContent = correctedValue;

        const count = Number(data.count);
        correctionBadge.textContent = count === 0 ? "Looks good" : `${count} fixed`;
        issueCount.textContent = `${count} ${count === 1 ? "suggestion" : "suggestions"}`;

        if (count > 0) {
            displayChanges(data.changes);
            analysisPanel.classList.remove("hidden");
        } else {
            analysisPanel.classList.add("hidden");
        }

        showToast("Grammar check completed.");
    } catch (error) {
        showToast(error.message);
    } finally {
        correctButton.disabled = false;
        correctButton.innerHTML =
            '<span class="button-icon">✦</span> Correct grammar';
    }
}

async function loadHistory() {
    historyList.innerHTML = '<div class="history-empty">Loading history…</div>';

    try {
        const response = await fetch("api/history.php");
        const data = await response.json();

        if (!data.success || !data.history.length) {
            historyList.innerHTML =
                '<div class="history-empty">No correction history yet.</div>';
            return;
        }

        historyList.innerHTML = data.history.map((item) => `
            <article class="history-item">
                <div class="history-meta">
                    <span>${escapeHtml(item.created_at)}</span>
                    <span>${escapeHtml(item.corrections_count)} corrections</span>
                </div>
                <p class="history-original">${escapeHtml(item.original_text)}</p>
                <p class="history-corrected">${escapeHtml(item.corrected_text)}</p>
            </article>
        `).join("");
    } catch {
        historyList.innerHTML =
            '<div class="history-empty">Unable to load history.</div>';
    }
}

inputText.addEventListener("input", updateCounters);

sampleButton.addEventListener("click", () => {
    inputText.value = sampleText;
    updateCounters();
    inputText.focus();
});

clearButton.addEventListener("click", () => {
    inputText.value = "";
    updateCounters();
    setEmptyResult();
    inputText.focus();
});

correctButton.addEventListener("click", correctGrammar);

copyButton.addEventListener("click", async () => {
    if (!correctedValue) {
        showToast("There is no corrected text to copy.");
        return;
    }

    try {
        await navigator.clipboard.writeText(correctedValue);
        showToast("Corrected text copied.");
    } catch {
        showToast("Copy failed. Please select the text manually.");
    }
});

navLinks.forEach((link) => {
    link.addEventListener("click", () => {
        navLinks.forEach((item) => item.classList.remove("active"));
        link.classList.add("active");

        const showHistory = link.dataset.section === "history";
        editorSection.classList.toggle("active", !showHistory);
        historySection.classList.toggle("active", showHistory);

        if (showHistory) {
            loadHistory();
        }
    });
});

clearHistoryButton.addEventListener("click", async () => {
    const confirmed = window.confirm("Delete all saved correction history?");
    if (!confirmed) return;

    try {
        const response = await fetch("api/history.php", { method: "DELETE" });
        const data = await response.json();

        if (data.success) {
            loadHistory();
            showToast("History cleared.");
        }
    } catch {
        showToast("Unable to clear history.");
    }
});

themeToggle.addEventListener("click", () => {
    document.body.classList.toggle("dark");
    const dark = document.body.classList.contains("dark");
    localStorage.setItem("gramma-theme", dark ? "dark" : "light");
    themeToggle.textContent = dark ? "☀" : "☾";
});

if (localStorage.getItem("gramma-theme") === "dark") {
    document.body.classList.add("dark");
    themeToggle.textContent = "☀";
}

updateCounters();