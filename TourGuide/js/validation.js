function nameCheck(){

    let nametext = document.getElementById("full-name").value;
    let namePattern = /^[A-Za-z ]+$/;

    if(nametext == "" || nametext.length < 5){
        document.getElementById("nameerror").innerHTML = "Name must contain at least 5 characters";
        return false;
    }
    else if(!namePattern.test(nametext)){
        document.getElementById("nameerror").innerHTML = "Name should contain only letters";
        return false;
    }
    else{
        document.getElementById("nameerror").innerHTML = "";
        return true;
    }
}

function emailCheck(){

    let emailtext = document.getElementById("email").value;
    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if(emailtext == "" || !emailPattern.test(emailtext)){
        document.getElementById("emailerror").innerHTML = "Enter a valid email address";
        return false;
    }
    else{
        document.getElementById("emailerror").innerHTML = "";
        return true;
    }
}

function phoneCheck(){

    let phonetext = document.getElementById("phone").value;
    let phonePattern = /^01[3-9][0-9]{8}$/;

    if(phonetext == "" || !phonePattern.test(phonetext)){
        document.getElementById("phoneerror").innerHTML = "Enter a valid 11-digit phone number";
        return false;
    }
    else{
        document.getElementById("phoneerror").innerHTML = "";
        return true;
    }
}

function passwordCheck(){

    let passwordtext = document.getElementById("password").value;
    let numberPattern = /[0-9]/;

    if(passwordtext.length < 6 || !numberPattern.test(passwordtext)){
        document.getElementById("passworderror").innerHTML = "Password must contain at least 6 characters and 1 number";
        return false;
    }
    else{
        document.getElementById("passworderror").innerHTML = "";
        return true;
    }
}

function confirmPasswordCheck(){

    let passwordtext = document.getElementById("password").value;
    let confirmtext = document.getElementById("confirm-password").value;

    if(confirmtext == "" || passwordtext != confirmtext){
        document.getElementById("confirmerror").innerHTML = "Passwords do not match";
        return false;
    }
    else{
        document.getElementById("confirmerror").innerHTML = "";
        return true;
    }
}

function myVal(){

    if(nameCheck() == true &&
       emailCheck() == true &&
       phoneCheck() == true &&
       passwordCheck() == true &&
       confirmPasswordCheck() == true){

        document.getElementById("successmessage").innerHTML = "Registration Successful!";
        return false;
    }
    else{
        document.getElementById("successmessage").innerHTML = "";
        return false;
    }
}
