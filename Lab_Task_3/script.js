function toggleJoinButton() {
  var agreement = document.getElementById("agreement");
  var joinButton = document.getElementById("joinButton");
  joinButton.disabled = !agreement.checked;
}

function showError(fieldId, message) {
  document.getElementById(fieldId + "Error").textContent = message;
}

function clearErrors() {
  var errorIds = [
    "fullName", "age", "mobile", "email", "password",
    "confirmPassword", "plan", "startDate", "workoutTime",
    "mainTrainer", "backupTrainer", "familyAddons"
  ];

  for (var i = 0; i < errorIds.length; i++) {
    showError(errorIds[i], "");
  }
}

function validateForm() {
  clearErrors();

  var valid = true;
  var fullName = document.getElementById("fullName").value.trim();
  var age = document.getElementById("age").value;
  var mobile = document.getElementById("mobile").value;
  var email = document.getElementById("email").value;
  var password = document.getElementById("password").value;
  var confirmPassword = document.getElementById("confirmPassword").value;
  var plan = document.getElementById("plan").value;
  var startDate = document.getElementById("startDate").value;
  var mainTrainer = document.getElementById("mainTrainer").value;
  var backupTrainer = document.getElementById("backupTrainer").value;
  var familyAddons = document.getElementById("familyAddons").value;
  var workoutTime = document.querySelector('input[name="workoutTime"]:checked');
  var finalMessage = document.getElementById("finalMessage");

  finalMessage.textContent = "";
  finalMessage.classList.remove("show");


  if (fullName.length === 0) {
    showError("fullName", "Your full name is missing.");
    valid = false;
  } else if (fullName.length < 3) {
    showError("fullName", "Full name is too short (minimum 3 letters).");
    valid = false;
  } else {
    for (var n = 0; n < fullName.length; n++) {
      var character = fullName.charAt(n);
      var isLetter = (character >= "A" && character <= "Z") ||
                     (character >= "a" && character <= "z");
      if (!isLetter && character !== " ") {
        showError("fullName", "Digits and symbols are not allowed in the full name.");
        valid = false;
        break;
      }
    }
  }


  if (age === "" || isNaN(age) || Number(age) < 16 || Number(age) > 65) {
    showError("age", "Age must be a number from 16 to 65.");
    valid = false;
  }


  var mobileValid = mobile.length === 11 && mobile.indexOf(" ") === -1 &&
                    mobile.charAt(0) === "0" && mobile.charAt(1) === "1" &&
                    mobile.charAt(2) >= "3" && mobile.charAt(2) <= "9";
  if (mobileValid) {
    for (var m = 0; m < mobile.length; m++) {
      if (mobile.charAt(m) < "0" || mobile.charAt(m) > "9") {
        mobileValid = false;
        break;
      }
    }
  }
  if (!mobileValid) {
    showError("mobile", "Enter a valid mobile number (11 digits, starting with 013 to 019).");
    valid = false;
  }


  var atPosition = email.indexOf("@");
  var dotPosition = email.indexOf(".", atPosition + 1);
  if (email.length === 0) {
    showError("email", "Email cannot be left empty.");
    valid = false;
  } else if (email.indexOf(" ") !== -1 || atPosition === -1 ||
             atPosition === 0 || dotPosition === -1) {
    showError("email", "This email does not look right.");
    valid = false;
  }


  if (password.length < 8) {
    showError("password", "Use a password of 8 or more characters.");
    valid = false;
  } else {
    var hasCapital = false;
    var hasDigit = false;
    for (var p = 0; p < password.length; p++) {
      var passChar = password.charAt(p);
      if (passChar >= "A" && passChar <= "Z") {
        hasCapital = true;
      }
      if (passChar >= "0" && passChar <= "9") {
        hasDigit = true;
      }
    }
    if (!hasCapital || !hasDigit) {
      showError("password", "Password needs at least one capital letter and one digit.");
      valid = false;
    }
  }

  if (confirmPassword !== password) {
    showError("confirmPassword", "The two passwords are not the same.");
    valid = false;
  }

  if (plan === "") {
    showError("plan", "Please choose a plan.");
    valid = false;
  }

  if (mainTrainer === "") {
    showError("mainTrainer", "Please choose a main trainer.");
    valid = false;
  }

  if (backupTrainer === "") {
    showError("backupTrainer", "Please choose a backup trainer.");
    valid = false;
  } else if (mainTrainer !== "" && backupTrainer === mainTrainer) {
    showError("backupTrainer", "Backup trainer must be different from the main trainer.");
    valid = false;
  }

  if (startDate === "") {
    showError("startDate", "Please pick a start date.");
    valid = false;
  }

  if (workoutTime === null) {
    showError("workoutTime", "Please choose a workout time.");
    valid = false;
  }

  if (familyAddons === "" || isNaN(familyAddons) ||
      familyAddons.indexOf(".") !== -1 ||
      Number(familyAddons) < 0 || Number(familyAddons) > 3) {
    showError("familyAddons", "Add-ons must be a whole number from 0 to 3.");
    valid = false;
  }

  if (!valid) {
    return false;
  }

  var planFees = {
    Monthly: 1500,
    Quarterly: 4000,
    Yearly: 14000
  };
  var total = planFees[plan] + (Number(familyAddons) * 500);

  finalMessage.textContent = "Welcome, " + fullName + "! Your " + plan +
    " membership starts on " + startDate + ". Total payable: " + total + " Taka.";
  finalMessage.classList.add("show");


  document.getElementById("membershipForm").reset();
  toggleJoinButton();

  return false;
}
