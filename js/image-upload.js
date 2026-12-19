// Preview the selected file before the normal PHP form is submitted.
function previewImage(input, preview, hint) {
    var file = input.files[0];
    preview.hidden = true;
    if (!file) {
        hint.textContent = "No new photo selected.";
        return;
    }
    if (file.size > 8388608) {
        hint.textContent = "Photo exceeds 8 MB. Please choose a smaller file.";
        return;
    }
    if (!/\.(jpe?g|png|gif|webp)$/i.test(file.name)) {
        hint.textContent = "Choose a JPG, PNG, GIF or WEBP photo.";
        return;
    }
    var reader = new FileReader();
    reader.onload = function() {
        if (input.files[0] != file) return;
        preview.src = reader.result;
        preview.hidden = false;
        hint.textContent = "Selected: " + file.name + " — save the form to upload.";
    };
    reader.onerror = function() {
        hint.textContent = "The selected file could not be read. Choose another photo.";
    };
    reader.readAsDataURL(file);
}
function setupPhotoInputs() {
    var inputs = document.querySelectorAll('input[type="file"][accept]:not([disabled])');
    for (var i = 0; i < inputs.length; i++) {
        var input = inputs[i];
        var preview = document.createElement("img");
        preview.className = "upload-preview";
        preview.alt = "Selected photo preview";
        preview.hidden = true;
        var hint = document.createElement("small");
        hint.className = "upload-hint";
        hint.setAttribute("aria-live", "polite");
        hint.textContent = "JPG, PNG, GIF or WEBP. Up to 8 MB (PHP limit may be lower).";
        input.insertAdjacentElement("afterend", preview);
        preview.insertAdjacentElement("afterend", hint);
        input.onchange = function() {
            var preview = this.nextElementSibling;
            if (preview.className == "js-error") preview = preview.nextElementSibling;
            previewImage(this, preview, preview.nextElementSibling);
            if (typeof validateField == "function") validateField(this);
        };
    }
}
setupPhotoInputs();

function checkRecordPhotos() {
    var photos = document.querySelectorAll(".record-image, .current-photo");
    for (var i = 0; i < photos.length; i++) {
        photos[i].onerror = function() {
            this.onerror = null;
            this.src = this.getAttribute("src").split(/(?:images|uploads)\//)[0] + "images/no-photo.png";
            this.alt = "No photo available";
        };
        if (photos[i].complete && photos[i].naturalWidth == 0) photos[i].onerror();
    }
}
checkRecordPhotos();
