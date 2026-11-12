function validateForm() {
    // CHANGED: Added .trim() to ignore accidental leading/trailing spaces
    let name = document.getElementById("name").value.trim();
    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value;
    let age = document.getElementById("age").value;
    let date = document.getElementById("date").value;
    let role = document.getElementById("roles").value;
    let gender = document.querySelector('input[name="gender"]:checked');
    let checkedSkills = document.querySelectorAll('input[name="skills"]:checked');

    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    let passwordPattern = /^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/;

    // CHANGED: Added suggestion === "" to ensure all required fields are filled
    if (name === "" || email === "" || password === "" || age === "" || date === "" || role === "") {
        alert("All fields must be filled out");
        return false;
    }

    // CHANGED: Wrapped age in Number() so numeric comparison works reliably instead of string comparison
    if (Number(age) < 10 || Number(age) > 125) {
        alert("Age must be between 10 and 125");
        return false;
    }

    if (gender === null) {
        alert("Please select your gender");
        return false;
    }

    if (!emailPattern.test(email)) {
        alert("Please enter a valid email address");
        return false;
    }

    if (!passwordPattern.test(password)) {
        alert("Password must be at least 8 characters long and contain both letters and numbers");
        return false;
    }

    if (checkedSkills.length === 0) {
        alert("Please select at least one skill");
        return false;
    }

    alert("Form submitted successfully!");
    return true;
}

// CHANGED: Removed the duplicate nested function displayFormData() wrapper that prevented this code from executing
function displayFormData() {
    let name = document.getElementById("name").value.trim();
    let email = document.getElementById("email").value.trim();
    let age = document.getElementById("age").value;
    let birthday = document.getElementById("date").value;
    // CHANGED: Fixed case-sensitive ID from "Roles" to lowercase "roles" to match index.html
    let role = document.getElementById("roles").value;
    let gender = document.querySelector('input[name="gender"]:checked').value;

    let checkedSkills = document.querySelectorAll('input[name="skills"]:checked');
    let skillsList = [];
    for (let i = 0; i < checkedSkills.length; i++) {
        skillsList.push(checkedSkills[i].value);
    }
    let skills = skillsList.join(", ");

    // CHANGED: Removed undefined pictureName so rowData has 7 items matching the 7 table columns
    let rowData = [name, email, age, birthday, role, gender, skills];
    let newRow = document.createElement("tr");

    for (let i = 0; i < rowData.length; i++) {
        let cell = document.createElement("td");
        cell.innerText = rowData[i];
        newRow.appendChild(cell);
    }

    document.getElementById("tableBody").appendChild(newRow);
    document.getElementById("tableSection").style.display = "block";
    document.getElementById("userForm").reset();
}

document.getElementById("userForm").addEventListener("submit", function (event) {
    event.preventDefault();

    if (validateForm()) {
        displayFormData();
    }
});
