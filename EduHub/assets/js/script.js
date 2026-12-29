
function validateLogin() {
    let email = document.getElementById("email").value;
    let password = document.getElementById("password").value;

    if (email == "" || password == "") {
        alert("Please fill in all fields.");
        return false;
    }

    return true;
}

function validateRegister() {
    let name = document.getElementById("name").value;
    let email = document.getElementById("email").value;
    let password = document.getElementById("password").value;

    if (name == "" || email == "" || password == "") {
        alert("Please fill in all fields.");
        return false;
    }

    if (password.length < 6) {
        alert("Password must be at least 6 characters.");
        return false;
    }

    return true;
}

// Course search
let search = document.getElementById("searchCourse");

if (search) {
    search.addEventListener("keyup", function() {
        let text = search.value.toLowerCase();
        let courses = document.querySelectorAll(".course-card");

        courses.forEach(function(course) {
            let title = course.querySelector("h3").innerText.toLowerCase();

            if (title.includes(text)) {
                course.style.display = "block";
            } else {
                course.style.display = "none";
            }
        });
    });
}
