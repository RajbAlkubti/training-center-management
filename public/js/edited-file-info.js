document.getElementById('materialFile').addEventListener('change', function(event) {
    const fileInfoDiv = document.getElementById('selectedFileInfo');
    const fileNameP = document.getElementById('selectedFileName');
    const fileSizeP = document.getElementById('selectedFileSize');
    
    const files = event.target.files;
    if (files.length > 0) {
        const file = files[0];
        fileNameP.textContent = "Selected File: " + file.name;
        fileSizeP.textContent = "File Size: " + (file.size / (1024 * 1024)).toFixed(2) + " MB";
        fileInfoDiv.classList.remove('hidden');
    } else {
        fileInfoDiv.classList.add('hidden');
        fileNameP.textContent = "";
        fileSizeP.textContent = "";
    }
});