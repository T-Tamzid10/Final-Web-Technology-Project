// ================================
// CUSTOMER FRONTEND JAVASCRIPT
// ================================


// Get current cart count
let cartCount = localStorage.getItem("cartCount") || 0;

document.getElementById("cart-count").textContent = cartCount;


// ================================
// ADD TO CART
// ================================

const addCartButtons = document.querySelectorAll(".add-cart");

addCartButtons.forEach(function(button) {

    button.addEventListener("click", function() {

        const foodName = button.dataset.name;
        const foodPrice = button.dataset.price;

        // Increase cart count
        cartCount++;

        // Save cart count
        localStorage.setItem("cartCount", cartCount);

        // Update cart badge
        document.getElementById("cart-count").textContent = cartCount;

        // Change button temporarily
        const originalText = button.textContent;

        button.textContent = "Added ✓";
        button.disabled = true;

        setTimeout(function() {

            button.textContent = originalText;
            button.disabled = false;

        }, 1000);

        console.log(
            foodName + " added to cart. Price: ৳" + foodPrice
        );

    });

});


// ================================
// DISPLAY CURRENT YEAR
// ================================

const currentYear = new Date().getFullYear();

const yearElement = document.querySelector(".footer-bottom p");

if (yearElement) {

    yearElement.innerHTML =
        "&copy; " +
        currentYear +
        " DineEase. All Rights Reserved.";

}