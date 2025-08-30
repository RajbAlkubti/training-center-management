
document.addEventListener('DOMContentLoaded', function() {
    setupEventListeners();
});


function showTab(event, tabName) {
    // Hide all tabs
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.add('hidden');
    });
    
    // Show selected tab
    document.getElementById(tabName + 'Tab').classList.remove('hidden');
    
    // Update tab buttons
    document.querySelectorAll('.tab-button').forEach(button => {
        button.classList.remove('border-blue-500', 'text-blue-600');
        button.classList.add('border-transparent', 'text-gray-500', 'hover:text-gray-700');
    });
    
    event.target.classList.remove('border-transparent', 'text-gray-500', 'hover:text-gray-700');
    event.target.classList.add('border-blue-500', 'text-blue-600');
}