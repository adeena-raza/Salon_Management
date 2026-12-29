/* ============================================================
   Elegance Salon Management System - Frontend Prototype
   File : js/validation.js
   Role : Simple FRONTEND form validation + success alerts.
   WARNING: Frontend validation is for usability only. Real
            validation and security will be handled by Laravel
            validation rules in the backend.
   ============================================================ */

const Validator = {

  /* Small helpers */
  patterns: {
    email: /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/,
    /* Pakistani mobile: 0345-1234567 or +92 345 1234567 or 03451234567 */
    phone: /^(\+92|0)?3\d{2}[- ]?\d{7}$/
  },

  /* Validate one form and show error messages.
     Rules (found automatically):
       - input[required]                       -> must not be empty
       - input[type="email"]                   -> email format
       - input[data-type="phone"]              -> phone format
       - input[type="number"]                  -> must be a valid number
     Error message goes into a sibling .invalid-feedback element.
     Returns true when the form is valid. */
  validate(form) {
    let valid = true;
    form.querySelectorAll("input, select, textarea").forEach(field => {
      field.classList.remove("is-invalid");
      const err = field.parentElement.querySelector(".invalid-feedback");
      if (err) err.textContent = "";

      let msg = "";

      /* required check */
      if (field.hasAttribute("required") && !field.value.trim()) {
        msg = "This field is required.";
      }
      /* email check */
      else if (field.type === "email" && field.value.trim() &&
               !this.patterns.email.test(field.value.trim())) {
        msg = "Please enter a valid email address.";
      }
      /* phone check */
      else if (field.dataset.type === "phone" && field.value.trim() &&
               !this.patterns.phone.test(field.value.trim())) {
        msg = "Please enter a valid phone number (e.g. 0345-1234567).";
      }
      /* number check */
      else if (field.type === "number" && field.value && isNaN(Number(field.value))) {
        msg = "Please enter a valid number.";
      }
      else if (field.type === "number" && field.hasAttribute("min") &&
               Number(field.value) < Number(field.min)) {
        msg = "Value must be at least " + field.min + ".";
      }

      if (msg) {
        valid = false;
        field.classList.add("is-invalid");
        if (err) err.textContent = msg;
      }
    });
    return valid;
  },

  /* Attach validation + success alert to every <form data-validate>.
     After success we show a Bootstrap alert inside a container with
     id="formSuccess" (the page must include one). */
  init() {
    document.querySelectorAll("form[data-validate]").forEach(form => {
      form.addEventListener("submit", (e) => {
        e.preventDefault();
        if (!this.validate(form)) {
          const firstInvalid = form.querySelector(".is-invalid");
          if (firstInvalid) firstInvalid.focus();
          return;
        }

        const zone = document.getElementById("formSuccess");
        const message = form.dataset.successMessage ||
          "Success! Your request has been processed. (Demo only - nothing was stored.)";
        if (zone) {
          zone.innerHTML =
            `<div class="alert alert-success d-flex align-items-center" role="alert">
               <i class="bi bi-check-circle-fill me-2"></i>
               <div>${message}</div>
             </div>`;
          zone.scrollIntoView({ behavior: "smooth", block: "center" });
        }
        form.reset();
        /* clear star rating if any */
        form.querySelectorAll("input[type='radio']").forEach(r => r.checked = false);
        /* remove validation styles for next attempt */
        form.querySelectorAll(".is-invalid").forEach(el => el.classList.remove("is-invalid"));
      });

      /* live: clear the error as soon as the user types */
      form.addEventListener("input", (e) => {
        e.target.classList.remove("is-invalid");
      });
    });
  }
};

document.addEventListener("DOMContentLoaded", () => Validator.init());
