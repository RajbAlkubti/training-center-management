document.addEventListener('DOMContentLoaded', function() {
    setupEventListeners();
    setMinDate();
});

function setupEventListeners() {
    document.getElementById('start_date').addEventListener('change', function() {
        const startDate = this.value;
        const endDateInput = document.getElementById('end_date');
        endDateInput.min = startDate;

        if (endDateInput.value && endDateInput.value < startDate) {
            endDateInput.value = '';
        }
    });
}

function setMinDate() {
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('start_date').min = today;
}