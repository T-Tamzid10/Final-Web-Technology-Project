// DineEase customer UI helpers.
// Important: forms are submitted to PHP controllers. This file must not
// cancel real form submissions or pretend that database operations succeeded.

(function () {
    "use strict";

    // Food details quantity controls
    const quantityInput = document.getElementById("food-quantity");
    const quantityPlus = document.getElementById("quantity-plus");
    const quantityMinus = document.getElementById("quantity-minus");

    if (quantityPlus && quantityInput) {
        quantityPlus.addEventListener("click", function () {
            const quantity = parseInt(quantityInput.value, 10) || 1;
            quantityInput.value = Math.min(quantity + 1, 20);
        });
    }

    if (quantityMinus && quantityInput) {
        quantityMinus.addEventListener("click", function () {
            const quantity = parseInt(quantityInput.value, 10) || 1;
            quantityInput.value = Math.max(quantity - 1, 1);
        });
    }

    // Client-side menu filtering. Server-side search/category filtering
    // remains handled by FoodController.
    const searchInput = document.getElementById("food-search");
    const searchButton = document.getElementById("search-btn");
    const foodCards = document.querySelectorAll(".menu-food-card");

    function filterCards() {
        if (!searchInput || !foodCards.length) {
            return;
        }

        const searchText = searchInput.value.toLowerCase().trim();

        foodCards.forEach(function (card) {
            card.style.display =
                card.textContent.toLowerCase().includes(searchText) ? "" : "none";
        });
    }

    if (searchButton) {
        searchButton.addEventListener("click", function (event) {
            // If the search button belongs to a GET form, allow the form to
            // submit to FoodController. For a non-form button, filter locally.
            if (!searchButton.form) {
                event.preventDefault();
                filterCards();
            }
        });
    }

    if (searchInput) {
        searchInput.addEventListener("input", function () {
            if (!searchInput.form) {
                filterCards();
            }
        });
    }

    // Enable profile fields when the edit button is used.
    const editProfileButton = document.querySelector(".edit-profile-btn");
    const profileInputs = document.querySelectorAll(
        "#profile-form input, #profile-form textarea, #profile-form select"
    );
    const saveProfileButton = document.querySelector(".save-profile-btn");

    if (editProfileButton && profileInputs.length) {
        editProfileButton.addEventListener("click", function () {
            profileInputs.forEach(function (input) {
                if (!input.hasAttribute("data-readonly")) {
                    input.disabled = false;
                    input.readOnly = false;
                }
            });

            if (saveProfileButton) {
                saveProfileButton.style.display = "inline-block";
            }

            editProfileButton.style.display = "none";
        });
    }

    // Keep the cart badge synchronized with the number rendered by the
    // server when a page provides a cart count. No fake local cart state.
    const cartCounter = document.getElementById("cart-count");
    if (cartCounter && cartCounter.dataset.count) {
        cartCounter.textContent = cartCounter.dataset.count;
    }
})();
