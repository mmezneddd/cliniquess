document.addEventListener("DOMContentLoaded", () => {
    const costMatrix = {
        Senegal: {
        Esthétique: 4500,
        Orthopédie: 9500,
        Dentaire: 3800
    },
    CôteDIvoire: {
        Esthétique: 4800,
        Orthopédie: 9800,
        Dentaire: 4000
    },
    Cameroun: {
        Esthétique: 4200,
        Orthopédie: 9000,
        Dentaire: 3600
    },
    Gabon: {
        Esthétique: 5200,
        Orthopédie: 10500,
        Dentaire: 4300
    }
};

const tunisiaMatrix = {
    Esthétique: 2200,
    Orthopédie: 3800,
    Dentaire: 1600
};

    const countrySelect = document.getElementById("countrySelect");
    const procedureSelect = document.getElementById("procedureSelect");
    const localCostDisplay = document.getElementById("localCostDisplay");
    const tunisiaCostDisplay = document.getElementById("tunisiaCostDisplay");
    const savingsAmountDisplay = document.getElementById("savingsAmountDisplay");
    const savingsPctDisplay = document.getElementById("savingsPctDisplay");

    // Don't run if we're not on the calculator page
    if (
        !countrySelect ||
        !procedureSelect ||
        !localCostDisplay ||
        !tunisiaCostDisplay ||
        !savingsAmountDisplay ||
        !savingsPctDisplay
    ) {
        return;
    }

    function formatPrice(num) {
        return new Intl.NumberFormat("fr-FR", {
            style: "currency",
            currency: "EUR",
            maximumFractionDigits: 0
        }).format(num);
    }

    function calculateCosts() {
        const country = countrySelect.value;
        const procedure = procedureSelect.value;

        const localCost = costMatrix[country][procedure];
        const tunisiaCost = tunisiaMatrix[procedure];
        const savingsAmount = localCost - tunisiaCost;
        const savingsPct = Math.round((savingsAmount / localCost) * 100);

        localCostDisplay.textContent = formatPrice(localCost);
        tunisiaCostDisplay.textContent = formatPrice(tunisiaCost);
        savingsAmountDisplay.textContent = formatPrice(savingsAmount);
        savingsPctDisplay.textContent = `Économisez environ ${savingsPct}% en Tunisie`;
    }

    countrySelect.addEventListener("change", calculateCosts);
    procedureSelect.addEventListener("change", calculateCosts);

    // Initial calculation
    calculateCosts();
});