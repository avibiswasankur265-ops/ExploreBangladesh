// External JavaScript for Admin Access Request.
// Field validation runs with onkeyup. Dropdown and checkbox validation run with onchange.

function validAdminEmail(email) {
    let pattern = /^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/;
    return pattern.test(email);
}

function validAdminPhone(phone) {
    let pattern = /^01[3-9][0-9]{8}$/;
    return pattern.test(phone);
}

function validApplicantName(name) {
    let pattern = /^[A-Za-z ]+$/;
    return pattern.test(name.trim());
}

// ADMIN VALIDATION
function checkApplicantName() {
    let name = document.getElementById("applicant-name").value.trim();
    if (name == "") {
        document.getElementById("applicant-name-error").innerHTML = "Name is required.";
        return false;
    } else if (name.length < 3 || validApplicantName(name) == false) {
        document.getElementById("applicant-name-error").innerHTML = "Enter a valid name using letters and spaces only.";
        return false;
    } else {
        document.getElementById("applicant-name-error").innerHTML = "";
        return true;
    }
}

function checkOfficialEmail() {
    let email = document.getElementById("official-email").value.trim();
    if (email == "") {
        document.getElementById("official-email-error").innerHTML = "Official email is required.";
        return false;
    } else if (validAdminEmail(email) == false) {
        document.getElementById("official-email-error").innerHTML = "Enter a valid email address.";
        return false;
    } else {
        document.getElementById("official-email-error").innerHTML = "";
        return true;
    }
}

function checkAdminPhone() {
    let phone = document.getElementById("phone").value.trim();
    if (phone == "") {
        document.getElementById("phone-error").innerHTML = "Phone number is required.";
        return false;
    } else if (validAdminPhone(phone) == false) {
        document.getElementById("phone-error").innerHTML = "Enter an 11-digit mobile number starting with 013 to 019.";
        return false;
    } else {
        document.getElementById("phone-error").innerHTML = "";
        return true;
    }
}

function checkOrganization() {
    let organization = document.getElementById("organization").value.trim();
    if (organization == "") {
        document.getElementById("organization-error").innerHTML = "Organization name is required.";
        return false;
    } else if (organization.length < 2) {
        document.getElementById("organization-error").innerHTML = "Organization name is too short.";
        return false;
    } else {
        document.getElementById("organization-error").innerHTML = "";
        return true;
    }
}

function checkDesignation() {
    let designation = document.getElementById("designation").value.trim();
    if (designation == "") {
        document.getElementById("designation-error").innerHTML = "Current designation is required.";
        return false;
    } else {
        document.getElementById("designation-error").innerHTML = "";
        return true;
    }
}

function checkEmployeeId() {
    let employeeId = document.getElementById("employee-id").value.trim();
    if (employeeId == "") {
        document.getElementById("employee-id-error").innerHTML = "Employee ID is required.";
        return false;
    } else {
        document.getElementById("employee-id-error").innerHTML = "";
        return true;
    }
}

function checkRequestedRole() {
    let role = document.getElementById("requested-role").value;
    if (role == "") {
        document.getElementById("requested-role-error").innerHTML = "Please select a requested role.";
        return false;
    } else {
        document.getElementById("requested-role-error").innerHTML = "";
        return true;
    }
}

function checkReason() {
    let reason = document.getElementById("reason").value.trim();
    if (reason == "") {
        document.getElementById("reason-error").innerHTML = "Reason for request is required.";
        return false;
    } else if (reason.length < 20) {
        document.getElementById("reason-error").innerHTML = "Please write at least 20 characters.";
        return false;
    } else {
        document.getElementById("reason-error").innerHTML = "";
        return true;
    }
}

function checkSupportingDocument() {
    let documentFile = document.getElementById("supporting-document").value;
    if (documentFile == "") {
        document.getElementById("supporting-document-error").innerHTML = "Please attach a supporting document.";
        return false;
    } else {
        document.getElementById("supporting-document-error").innerHTML = "";
        return true;
    }
}

function checkConfirmation() {
    let confirmation = document.getElementById("confirm-accuracy").checked;
    if (confirmation == false) {
        document.getElementById("confirm-accuracy-error").innerHTML = "Please confirm that the information is accurate.";
        return false;
    } else {
        document.getElementById("confirm-accuracy-error").innerHTML = "";
        return true;
    }
}

function adminValidation() {
    let a = checkApplicantName();
    let b = checkOfficialEmail();
    let c = checkAdminPhone();
    let d = checkOrganization();
    let e = checkDesignation();
    let f = checkEmployeeId();
    let g = checkRequestedRole();
    let h = checkReason();
    let i = checkSupportingDocument();
    let j = checkConfirmation();

    if (a == true && b == true && c == true && d == true && e == true && f == true && g == true && h == true && i == true && j == true) {
        document.getElementById("admin-message").innerHTML = "";
        return true; // Allow submission to PHP server-side validation
    } else {
        document.getElementById("admin-message").innerHTML = "Please correct the errors shown above.";
        return false;
    }
}

// Submit and reset events
document.getElementById("admin-form").onsubmit = adminValidation;

document.getElementById("admin-form").onreset = function() {
    let errors = document.getElementsByClassName("validation-message");
    for (let i = 0; i < errors.length; i++) {
        errors[i].innerHTML = "";
    }
};
