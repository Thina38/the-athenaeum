document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("registration-form");

  if (!form) {
    return;
  }

  const firstName = document.getElementById("first_name");
  const lastName = document.getElementById("last_name");
  const password = document.getElementById("password");
  const confirmPassword = document.getElementById("confirm_password");

  const role = document.getElementById("role");
  const registrationCode = document.getElementById("registration_code");

  const encoder = new TextEncoder();

  const namePattern = /^[\p{L}\p{M}][\p{L}\p{M} .'’-]{0,99}$/u;

  /**
   * Validates name fields.
   */
  function validateNames() {
    [firstName, lastName].forEach((field) => {
      const valid = namePattern.test(field.value.trim());

      field.setCustomValidity(
        field.value && !valid ? "Please enter a valid name." : "",
      );
    });
  }

  /**
   * Validates password length and confirmation.
   */
  function validatePasswords() {
    const length = Array.from(password.value).length;
    const byteLength = encoder.encode(password.value).length;

    if (
      password.value &&
      (length < 12 || byteLength > 72 || /[\u0000\r\n]/.test(password.value))
    ) {
      password.setCustomValidity(
        "Use at least 12 characters and no more than 72 UTF-8 bytes.",
      );
    } else {
      password.setCustomValidity("");
    }

    if (confirmPassword.value && password.value !== confirmPassword.value) {
      confirmPassword.setCustomValidity("Passwords do not match.");
    } else {
      confirmPassword.setCustomValidity("");
    }
  }

  /**
   * Validates the selected account type.
   */
  function validateRole() {
    const validRoles = ["member", "librarian"];

    role.setCustomValidity(
      validRoles.includes(role.value) ? "" : "Please select an account type.",
    );
  }

  /**
   * Checks that a registration code has been entered.
   */
  function validateCode() {
    registrationCode.setCustomValidity(
      registrationCode.value.trim()
        ? ""
        : "Please enter your registration code.",
    );
  }

  firstName.addEventListener("input", validateNames);
  lastName.addEventListener("input", validateNames);

  password.addEventListener("input", validatePasswords);
  confirmPassword.addEventListener("input", validatePasswords);

  role.addEventListener("change", validateRole);

  registrationCode.addEventListener("input", validateCode);

  form.addEventListener("submit", (event) => {
    validateNames();
    validatePasswords();
    validateRole();
    validateCode();

    if (!form.checkValidity()) {
      event.preventDefault();
      form.reportValidity();
    }
  });

  const errorSummary = document.querySelector(".registration-errors");

  if (errorSummary) {
    errorSummary.focus();
  }
});
