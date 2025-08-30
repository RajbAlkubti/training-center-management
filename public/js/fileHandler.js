document.getElementById('materialFile').addEventListener('change', function(event) {
    const fileInfoDiv = document.getElementById('fileInfo');
    const fileNameP = document.getElementById('fileName');
    const fileSizeP = document.getElementById('fileSize');
    const file = event.target.files[0];

    if (file) {
        fileNameP.textContent = "File Name: " + file.name;
        fileSizeP.textContent = "File Size: " + (file.size / (1024 * 1024)).toFixed(2) + " MB";
        fileInfoDiv.classList.remove('hidden');
    } else {
        fileInfoDiv.classList.add('hidden');
        fileNameP.textContent = '';
        fileSizeP.textContent = '';
    }
});