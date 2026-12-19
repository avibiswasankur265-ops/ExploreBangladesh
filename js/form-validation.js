// JavaScript validation: run onkeyup, onchange and again on submit.
function validateField(field) {
    let value = field.value.trim();
    let name = field.name;
    let error = "";
    if (field.disabled || field.type == "hidden" || field.type == "submit" || field.type == "reset" || field.type == "button") return true;
    if (field.dataset.required && (value == "" || (field.type == "checkbox" && !field.checked))) {
        error = "This field is required.";
    }
    else if (value != "") {
        if (field.dataset.pattern && !new RegExp("^(" + field.dataset.pattern + ")$").test(value)) error = "Invalid format.";
        if ((field.dataset.email || name == "email" || name == "owner_email" || name == "business_email" || name == "official_email") && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
            error = "Enter a valid email address.";
        }
        else if (["phone","owner_phone","contact_number"].includes(name) && !/^01[3-9][0-9]{8}$/.test(value)) {
            error = "Enter an 11-digit Bangladesh mobile number.";
        }
        else if (["full_name","owner_name","applicant_name"].includes(name) && (value.length < 3 || !/^[A-Za-z ]+$/.test(value))) {
            error = "Use at least 3 letters and spaces only.";
        }
        else if (name == "password" && (field.value.length < 8 || field.value.length > 72 || !/[0-9]/.test(field.value))) {
            error = "Use 8-72 characters and at least one number.";
        }
        else if (name == "confirm_password" && field.value != field.form.elements["password"].value) {
            error = "Passwords do not match.";
        }
        else if (field.dataset.number && (!/^-?\d+(\.\d+)?$/.test(value) || !isFinite(Number(value)))) {
            error = "Enter a valid number.";
        }
        else if (name == "tourists" && !/^[1-9][0-9]*$/.test(value)) {
            error = "Enter a whole number greater than zero.";
        }
        else if (field.dataset.min !== undefined && Number(value) < Number(field.dataset.min)) {
            error = "Minimum value: " + field.dataset.min;
        }
        else if (field.dataset.max !== undefined && Number(value) > Number(field.dataset.max)) {
            error = "Maximum value: " + field.dataset.max;
        }
        else if (field.dataset.minlength && value.length < Number(field.dataset.minlength)) {
            error = "Enter at least " + field.dataset.minlength + " characters.";
        }
        else if (field.dataset.maxlength && value.length > Number(field.dataset.maxlength)) {
            error = "Maximum " + field.dataset.maxlength + " characters.";
        }
    }
    if (name == "end_date" && field.form.elements["start_date"] && value < field.form.elements["start_date"].value) error="End date must not be before start date.";
    if (field.type == "file" && field.files.length > 0) {
        let file=field.files[0];
        if (file.size > 8388608 || !/\.(jpe?g|png|gif|webp)$/i.test(file.name)) {
            error="Choose a JPG, PNG, GIF or WEBP photo under 8 MB.";
        }
    }
    // Reuse the error span next to the field, or create one for fields without a span.
    let span=field.nextElementSibling;
    if (!span || !span.matches(".validation-message, .field-error, .js-error")) {
        span=document.createElement("span");
        span.className="js-error";
        field.insertAdjacentElement("afterend",span);
    }
    span.textContent=error;
    return error == "";
}

function validateForm(form) {
    let hasError=false;
    let fields=form.querySelectorAll("input, select, textarea");
    for (let i=0;i<fields.length;i++) {
        if (!validateField(fields[i])) hasError=true;
    }
    return !hasError;
}

function resetRegistration(form) {
    let fields=form.querySelectorAll("input, select, textarea");
    for (let i=0;i<fields.length;i++) {
        let field=fields[i];
        if (field.type == "hidden" || field.type == "submit" || field.type == "reset" || field.type == "button") continue;
        if (field.type == "checkbox" || field.type == "radio") field.checked=false;
        else if (field.tagName == "SELECT") field.selectedIndex=0;
        else if (field.name == "experience") field.value="0";
        else field.value="";
    }
    let messages=form.querySelectorAll(".validation-message, .js-error, #admin-message");
    for (let i=0;i<messages.length;i++) {
        messages[i].textContent="";
        if (messages[i].tagName == "P") messages[i].style.display="none";
    }
    return false;
}
