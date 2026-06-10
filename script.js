const form = document.getElementById("registerForm");
const loginForm = document.getElementById("loginForm");

if(form){

form.addEventListener("submit", function(e){

let name = document.getElementById("name").value.trim();
let email = document.getElementById("email").value.trim();
let password = document.getElementById("password").value;
let confirmPassword = document.getElementById("confirmPassword").value;

if(name === "" || email === "" || password === "" || confirmPassword === ""){

alert("Please fill all fields");
e.preventDefault();
return;

}

if(password.length < 6){

alert("Password must be at least 6 characters");
e.preventDefault();
return;

}

if(password !== confirmPassword){

alert("Passwords do not match");
e.preventDefault();
return;

}

});

}

if(loginForm){

loginForm.addEventListener("submit", function(e){

let email = document.getElementById("loginEmail").value.trim();
let password = document.getElementById("loginPassword").value;

if(email === "" || password === ""){

alert("Please fill all fields");
e.preventDefault();
return;

}

});

}