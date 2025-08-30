
document.addEventListener('DOMContentLoaded', function() {
    setupEventListeners();
});


function setupEventListeners() {
    document.getElementById('uploadForm').addEventListener('submit', handleMaterialUpload);
    document.getElementById('materialFile').addEventListener('change', handleFileSelect);
    document.getElementById('availability').addEventListener('change', toggleScheduleSection);
    
    // Drag and drop functionality
    const dropZone = document.querySelector('.border-dashed');
    
    dropZone.addEventListener('dragover', function(e) {
        e.preventDefault();
        dropZone.classList.add('border-blue-500', 'bg-blue-50');
    });
    
    dropZone.addEventListener('dragleave', function(e) {
        e.preventDefault();
        dropZone.classList.remove('border-blue-500', 'bg-blue-50');
    });
    
    dropZone.addEventListener('drop', function(e) {
        e.preventDefault();
        dropZone.classList.remove('border-blue-500', 'bg-blue-50');
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            document.getElementById('materialFile').files = files;
            handleFileSelect({ target: { files: files } });
        }
    });
}