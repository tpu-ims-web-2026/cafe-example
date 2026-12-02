// booking.js: checks the form in the browser before it is sent.
// The server checks it again in booking.php.

const form = document.querySelector("#booking-form");
const nameInput = document.querySelector("#guest-name");
const guestsInput = document.querySelector("#guests");
const message = document.querySelector("#booking-message");

function showError(text) {
  message.textContent = text;
  message.classList.add("error");
}

function checkBooking(event) {
  const name = nameInput.value.trim();
  const guests = Number(guestsInput.value);

  if (name === "") {
    event.preventDefault();
    showError("Please write your name.");
  } else if (guests < 1 || guests > 8) {
    event.preventDefault();
    showError("Guests must be between 1 and 8.");
  }
  // No error: the form is sent to booking.php.
}

form.addEventListener("submit", checkBooking);
