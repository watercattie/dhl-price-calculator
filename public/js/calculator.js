// DHL Rate Calculator

const form = document.getElementById("rate-form");
const resultsContainer = document.getElementById("results-container");
const results = document.getElementById("results");
const errorContainer = document.getElementById("error-container");
const noResults = document.getElementById("no-results");
const submitBtn = document.getElementById("submit-btn");

form.addEventListener("submit", async (e) => {
    e.preventDefault();

    hideAllMessages();
    setLoading(true);

    const formData = getFormData();

    try {
        const response = await fetch("/api/rates", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                Accept: "application/json",
            },
            body: JSON.stringify(formData),
        });

        const data = await response.json();

        if (!response.ok) {
            showError(data);
            return;
        }

        if (data.services.length === 0) {
            noResults.classList.remove("hidden");
            return;
        }

        renderResults(data.services);
    } catch (error) {
        errorContainer.textContent =
            "Ein Fehler ist aufgetreten. Bitte versuche es erneut.";
        errorContainer.classList.remove("hidden");
    } finally {
        setLoading(false);
    }
});

function getFormData() {
    return {
        weight: parseFloat(document.getElementById("weight").value),
        length: parseFloat(document.getElementById("length").value),
        width: parseFloat(document.getElementById("width").value),
        height: parseFloat(document.getElementById("height").value),
    };
}

function hideAllMessages() {
    resultsContainer.classList.add("hidden");
    errorContainer.classList.add("hidden");
    noResults.classList.add("hidden");
}

function setLoading(loading) {
    submitBtn.disabled = loading;
    submitBtn.textContent = loading ? "Berechne..." : "Preise berechnen";
}

function showError(data) {
    const errors = data.errors
        ? Object.values(data.errors).flat().join("<br>")
        : data.message;
    errorContainer.innerHTML = errors;
    errorContainer.classList.remove("hidden");
}

function renderResults(services) {
    results.innerHTML = services.map(renderServiceCard).join("");
    resultsContainer.classList.remove("hidden");
}

function renderServiceCard(service, index) {
    const isCheapest = index === 0;
    const price = formatPrice(service.price);
    const dims = service.max_dimensions;
    const insurance = service.insured_value
        ? `bis ${service.insured_value} €`
        : "keine";
    const tracking = service.tracking ? "✓" : "✗";

    return `
        <div class="bg-white rounded-lg shadow-md p-4 ${isCheapest ? "ring-2 ring-yellow-500" : ""}">
            ${isCheapest ? '<span class="inline-block bg-yellow-500 text-black text-xs font-semibold px-2 py-1 rounded mb-2">Günstigste Option</span>' : ""}
            <h3 class="text-lg font-semibold text-gray-800">${service.name}</h3>
            <p class="text-2xl font-bold text-yellow-600 my-2">${price} €</p>
            <ul class="text-sm text-gray-600 space-y-1">
                <li>Max. Gewicht: ${service.max_weight} kg</li>
                <li>Max. Maße: ${dims.length}×${dims.width}×${dims.height} cm</li>
                <li>Haftung: ${insurance}</li>
                <li>Sendungsverfolgung: ${tracking}</li>
            </ul>
        </div>
    `;
}

function formatPrice(price) {
    return price.toFixed(2).replace(".", ",");
}
