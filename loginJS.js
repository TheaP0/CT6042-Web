//Check to see if the user is logging in or signing up
const loginForm = document.getElementById("loginForm");

if (loginForm) {
    loginForm.addEventListener("submit", function(event) {
        event.preventDefault(); //Prevent accidental submission

        //Gets the data the user submitted for the login. It also adds an action to the form so the php knows the user is logging in.
        const formData = new FormData(loginForm);

        formData.append("action", "login")

        fetch("php/signUpPHP.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            console.log("Server says: ", data);

            //On login, the user is redirected to the main menu page.
            //This is absent on sign-up side, as the user will need to log in once signed up
            if (data.success === true) {
                window.location.href = "menuHTML.html";
            } else {
                console.log(data.message);
            }
        })
        .catch(error => {
            console.error("Error:", error);
        }); 
    });
}

//Check to see if the user is logging in or signing up
const signUpForm = document.getElementById("signUpForm");

if (signUpForm) {
    signUpForm.addEventListener("submit", function(event) {
        event.preventDefault(); //Prevent accidental submission

        //Same as previous - Gets the data the user submitted for the signup. It also adds an action to the form so the php knows the user is signing up.
        const formData = new FormData(signUpForm);

        formData.append("action", "signup");

        fetch("php/signUpPHP.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            console.log("Server says: ", data);
        })
        .catch(error => {
            console.error("Error:", error);
        }); 
    });
}