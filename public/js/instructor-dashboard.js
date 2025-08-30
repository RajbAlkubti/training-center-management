function showInstructorTab(tabName) {
    // Hide all tabs
    document.querySelectorAll('.instructor-tab-content').forEach(tab => {
        tab.classList.add('hidden');
    });
    
    // Show selected tab
    document.getElementById(tabName + 'Tab').classList.remove('hidden');
    
    // Update tab buttons
    document.querySelectorAll('.instructor-tab-button').forEach(button => {
        button.classList.remove('border-blue-500', 'text-blue-600');
        button.classList.add('border-transparent', 'text-gray-500', 'hover:text-gray-700');
    });
    
    event.target.classList.remove('border-transparent', 'text-gray-500', 'hover:text-gray-700');
    event.target.classList.add('border-blue-500', 'text-blue-600');
}