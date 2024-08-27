// Function to update the count of selected items
function updateSelectedCount() {
    const selectedCount = document.querySelectorAll(
        'input[type="checkbox"]:checked'
    ).length;
    document.getElementById("selectedCount").textContent = selectedCount;
}

// Update count when checkboxes change
document.querySelectorAll('input[type="checkbox"]').forEach((checkbox) => {
    checkbox.addEventListener("change", updateSelectedCount);
});

// Initialize count on page load
document.addEventListener("DOMContentLoaded", function () {
    updateSelectedCount();
});

// Select All and Deselect All Buttons
document.getElementById("selectAll").addEventListener("click", function () {
    document.querySelectorAll('input[type="checkbox"]').forEach((checkbox) => {
        checkbox.checked = true;
    });
    updateSelectedCount();
});

document.getElementById("deselectAll").addEventListener("click", function () {
    document.querySelectorAll('input[type="checkbox"]').forEach((checkbox) => {
        checkbox.checked = false;
    });
    updateSelectedCount();
});
