console.log("JS is working");
const Form = document.getElementById("LoginForm");
const Email = document.getElementById("email");
const Password = document.getElementById("password");

const EmailError = document.getElementById("EmailError");
const PasswordError = document.getElementById("PasswordError");
const Strength_Checker = document.getElementById("StrengthChecker");

// Show Password Function
function togglePassword(fieldid, checkbox){
        const input = document.getElementById(fieldid);

        if(input.type === "password"){
            input.type = "text";
        }
        else{
            input.type = "password";
        }
    }

    // Email Validation Function
function validateEmail(Email){
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return regex.test(Email);
}

// Password Strength Checker Function
function StrengthChecker(Password){
    let Strength = "weak";

    if(Password.length >= 8){
        Strength = "medium";
    }
    if (Password.length >= 8 && /[A-Z]/.test(Password) && /[0-9]/.test(Password) && /[\W]/.test(Password)){
        Strength = "strong";
    }
    return Strength;
}
// Event Listeners To Check Passwrd Strength
Password.addEventListener("input", ()=>{
    const Strength = StrengthChecker(Password.value);

    Strength_Checker.textContent = "Password Strength: " + Strength;

    if(Strength === "weak"){
        Strength_Checker.style.color = "red";
    }
    else if(Strength === "medium"){
        Strength_Checker.style.color = "orange";
    }
    else{
        Strength_Checker.style.color = "green";
    }
});

// Form Input Validation
Form.addEventListener("submit", (e)=>{
    e.preventDefault();

    let valid = true;
    // Validate Email
    if(Email.value.trim() === ""){
        EmailError.textContent = "Email is Required";
        valid = false;
    }
    else if(!validateEmail(Email.value.trim())){
        EmailError.textContent = "Invalid Email Format";
        valid = false;
    }
    else{
        EmailError.textContent = "";
    }
    // Validate Password
    if(Password.value.trim() === ""){
        PasswordError.textContent = "Password is Required";
        valid = false;
    }
    else if(Password.value.trim().length < 6){
        PasswordError.textContent = "Password must be at least 6 Characters";
        valid = false;
    }
    else{
        PasswordError.textContent = "";
    }
    // If Valid, Submit Form
    if(valid){
        Form.submit();
    }
});

//Welcome Page Navigation Menu
const menuToggle = document.getElementById("menu-toggle");
const menuList = document.getElementById("menu-list");

menuToggle.addEventListener("click", () =>{
    menuList.classList.toggle("show");
});
