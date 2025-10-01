const authModal = document.querySelector('.auth-modal');
const loginLink = document.querySelector('.login-link');
const registerlink = document.querySelector('.register-link');
const loginBtn = document.querySelector('.login-btn');
const registerBtn = document.querySelector('.register-btn');
const profileBox = document.querySelector('.profile-box');
const avatarCircle = document.querySelector('.avatar-circle');
const alertBox = document.querySelector('.alert-box');

if (loginBtn) loginBtn.addEventListener('click',() => authModal.classList.add('show'));

if (avatarCircle)avatarCircle.addEventListener('click', () =>profileBox.classList.toggle('show'));

setTimeout(() => alertBox.classList.add('show'), 50);

setTimeout(() => {
    alertBox.classList.remove('show');
    setTimeout(() => alertBox.remove(), 1000);
}, 6000);

document.getElementById("paymentForm").addEventListener("submit", function (e) {
  const cardNumber = document.querySelector('input[name="card_number"]').value;
  if (cardNumber.length !== 10 || isNaN(cardNumber)) {
    alert("Card number must be 10 digits.");
    e.preventDefault();
  }
});


document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector("form");
    const emailInput = document.getElementById("email");
    const phoneInput = document.getElementById("phone");
    const quantityInput = document.getElementById("quantity");

    // Validate email format
    emailInput.addEventListener("input", function () {
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(emailInput.value)) {
            emailInput.setCustomValidity("Please enter a valid email address.");
        } else {
            emailInput.setCustomValidity("");
        }
    });

    // Validate phone number (basic check)
    phoneInput.addEventListener("input", function () {
        const phonePattern = /^[0-9+\s()-]{7,15}$/;
        if (!phonePattern.test(phoneInput.value)) {
            phoneInput.setCustomValidity("Please enter a valid phone number.");
        } else {
            phoneInput.setCustomValidity("");
        }
    });

    // Prevent zero or negative quantity
    quantityInput.addEventListener("input", function () {
        if (quantityInput.value < 1) {
            quantityInput.setCustomValidity("Quantity must be at least 1.");
        } else {
            quantityInput.setCustomValidity("");
        }
    });

    // Confirm submission
    form.addEventListener("submit", function (e) {
        const confirmation = confirm("Are you sure you want to submit this order?");
        if (!confirmation) {
            e.preventDefault(); // Stop form submission
        }
    });
});

 document.getElementById('contactForm').addEventListener('submit', function(e) {
            const name = this.name.value.trim();
            const email = this.email.value.trim();
            const message = this.message.value.trim();
            if (!name || !email || !message) {
                e.preventDefault();
                alert("Please fill in all required fields.");
            }
        });

        document.querySelector('form').addEventListener('submit', function(e) {
  const password = document.querySelector('[name=new_password]');
  if (password && password.value.length < 6) {
    e.preventDefault();
    alert('Password must be at least 6 characters long.');
  }
});

let iconCart = document.querySelector('.icon-cart');
let closeCart = document.querySelector('.close');
let body = document.querySelector('body');
let listProductHTML = document.querySelector('.listProduct');

let listProduct = [];

iconCart.addEventListener('click',() => {
    body.classList.toggle('showCart')
})
closeCart.addEventListener('click',() => {
    body.classList.toggle('showCart')
})

const initApp = () =>{
    // get data from json
    fetch('products.json')
    then(response => response.json())
    then(data => {
        listProducts = data
        addToHTML();
    })
}
initApp();
