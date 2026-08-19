// ================================
// CUSTOMER FRONTEND JAVASCRIPT
// ================================


// // Get current cart count
// let cartCount = localStorage.getItem("cartCount") || 0;

// document.getElementById("cart-count").textContent = cartCount;


// // ================================
// // ADD TO CART
// // ================================

// const addCartButtons = document.querySelectorAll(".add-cart");

// addCartButtons.forEach(function(button) {

//     button.addEventListener("click", function() {

//         const foodName = button.dataset.name;
//         const foodPrice = button.dataset.price;

//         // Increase cart count
//         cartCount++;

//         // Save cart count
//         localStorage.setItem("cartCount", cartCount);

//         // Update cart badge
//         document.getElementById("cart-count").textContent = cartCount;

//         // Change button temporarily
//         const originalText = button.textContent;

//         button.textContent = "Added ✓";
//         button.disabled = true;

//         setTimeout(function() {

//             button.textContent = originalText;
//             button.disabled = false;

//         }, 1000);

//         console.log(
//             foodName + " added to cart. Price: ৳" + foodPrice
//         );

//     });

// });


// // ================================
// // DISPLAY CURRENT YEAR
// // ================================

// const currentYear = new Date().getFullYear();

// const yearElement = document.querySelector(".footer-bottom p");

// if (yearElement) {

//     yearElement.innerHTML =
//         "&copy; " +
//         currentYear +
//         " DineEase. All Rights Reserved.";

// }



// ========================================
// DINEEASE CUSTOMER JAVASCRIPT
// ========================================


// ========================================
// CART COUNT
// ========================================

let cartCount = localStorage.getItem("cartCount") || 0;

const cartCounter = document.getElementById("cart-count");

if (cartCounter) {
    cartCounter.textContent = cartCount;
}


// ========================================
// ADD TO CART - HOME/MENU
// ========================================

const addCartButtons =
    document.querySelectorAll(".add-cart");

addCartButtons.forEach(function(button) {

    button.addEventListener("click", function() {

        const foodName = button.dataset.name;
        const foodPrice = button.dataset.price;

        cartCount++;

        localStorage.setItem(
            "cartCount",
            cartCount
        );

        if (cartCounter) {
            cartCounter.textContent = cartCount;
        }

        const originalText =
            button.textContent;

        button.textContent = "Added ✓";

        button.disabled = true;

        setTimeout(function() {

            button.textContent =
                originalText;

            button.disabled = false;

        }, 1000);

        console.log(
            foodName +
            " added to cart. Price: ৳" +
            foodPrice
        );

    });

});


// ========================================
// FOOD DETAILS QUANTITY
// ========================================

const quantityInput =
    document.getElementById("food-quantity");

const quantityPlus =
    document.getElementById("quantity-plus");

const quantityMinus =
    document.getElementById("quantity-minus");


if (quantityPlus && quantityInput) {

    quantityPlus.addEventListener(
        "click",
        function() {

            let quantity =
                parseInt(quantityInput.value);

            if (quantity < 20) {

                quantity++;

                quantityInput.value =
                    quantity;

            }

        }
    );

}


if (quantityMinus && quantityInput) {

    quantityMinus.addEventListener(
        "click",
        function() {

            let quantity =
                parseInt(quantityInput.value);

            if (quantity > 1) {

                quantity--;

                quantityInput.value =
                    quantity;

            }

        }
    );

}


// ========================================
// FOOD DETAILS - ADD TO CART
// ========================================

const detailsAddCart =
    document.getElementById(
        "details-add-cart"
    );


if (detailsAddCart) {

    detailsAddCart.addEventListener(
        "click",
        function() {

            let quantity = 1;

            if (quantityInput) {

                quantity =
                    parseInt(
                        quantityInput.value
                    );

            }

            cartCount =
                parseInt(cartCount) +
                quantity;

            localStorage.setItem(
                "cartCount",
                cartCount
            );

            if (cartCounter) {

                cartCounter.textContent =
                    cartCount;

            }

            detailsAddCart.textContent =
                "Added to Cart ✓";

        }
    );

}


// ========================================
// MENU SEARCH
// ========================================

const searchInput =
    document.getElementById("food-search");

const searchButton =
    document.getElementById("search-btn");

const foodCards =
    document.querySelectorAll(
        ".menu-food-card"
    );


function searchFood() {

    if (!searchInput) {
        return;
    }

    const searchText =
        searchInput.value
        .toLowerCase()
        .trim();

    foodCards.forEach(function(card) {

        const foodName =
            card.innerText.toLowerCase();

        if (
            foodName.includes(searchText)
        ) {

            card.style.display = "";

        } else {

            card.style.display = "none";

        }

    });

}


if (searchButton) {

    searchButton.addEventListener(
        "click",
        searchFood
    );

}


if (searchInput) {

    searchInput.addEventListener(
        "keyup",
        searchFood
    );

}


// ========================================
// MENU CATEGORY FILTER
// ========================================

const filterButtons =
    document.querySelectorAll(
        ".filter-btn"
    );


filterButtons.forEach(function(button) {

    button.addEventListener(
        "click",
        function() {

            filterButtons.forEach(
                function(btn) {

                    btn.classList.remove(
                        "active"
                    );

                }
            );

            button.classList.add(
                "active"
            );

            const category =
                button.dataset.category;


            foodCards.forEach(
                function(card) {

                    if (
                        category === "all" ||
                        card.dataset.category ===
                        category
                    ) {

                        card.style.display =
                            "";

                    } else {

                        card.style.display =
                            "none";

                    }

                }
            );

        }
    );

});


// ========================================
// CHECKOUT FORM
// ========================================

const checkoutForm =
    document.getElementById(
        "checkout-form"
    );


if (checkoutForm) {

    checkoutForm.addEventListener(
        "submit",
        function(event) {

            event.preventDefault();

            alert(
                "Order placed successfully!"
            );

            window.location.href =
                "orders.php";

        }
    );

}


// ========================================
// RESERVATION FORM
// ========================================

const reservationForm =
    document.getElementById(
        "reservation-form"
    );


if (reservationForm) {

    reservationForm.addEventListener(
        "submit",
        function(event) {

            event.preventDefault();

            alert(
                "Reservation submitted successfully!"
            );

            reservationForm.reset();

        }
    );

}


// ========================================
// PROFILE EDIT
// ========================================

const editProfileButton =
    document.querySelector(
        ".edit-profile-btn"
    );


const profileInputs =
    document.querySelectorAll(
        "#profile-form input, #profile-form textarea"
    );


const saveProfileButton =
    document.querySelector(
        ".save-profile-btn"
    );


if (
    editProfileButton &&
    profileInputs.length > 0
) {

    editProfileButton.addEventListener(
        "click",
        function() {

            profileInputs.forEach(
                function(input) {

                    input.disabled = false;

                }
            );

            if (saveProfileButton) {

                saveProfileButton.style.display =
                    "inline-block";

            }

            editProfileButton.style.display =
                "none";

        }
    );

}


// ========================================
// PROFILE SAVE
// ========================================

if (saveProfileButton) {

    saveProfileButton.addEventListener(
        "click",
        function(event) {

            event.preventDefault();

            alert(
                "Profile updated successfully!"
            );

        }
    );

}


// ========================================
// REMOVE CART ITEM - FRONTEND DEMO
// ========================================

const removeButtons =
    document.querySelectorAll(
        ".remove-item"
    );


removeButtons.forEach(function(button) {

    button.addEventListener(
        "click",
        function() {

            const cartItem =
                button.closest(
                    ".cart-item"
                );

            if (cartItem) {

                cartItem.remove();

                if (cartCount > 0) {

                    cartCount--;

                }

                localStorage.setItem(
                    "cartCount",
                    cartCount
                );

                if (cartCounter) {

                    cartCounter.textContent =
                        cartCount;

                }

            }

        }
    );

});


// ========================================
// CURRENT YEAR
// ========================================

const footerText =
    document.querySelector(
        ".footer-bottom p"
    );


if (footerText) {

    footerText.innerHTML =
        "&copy; " +
        new Date().getFullYear() +
        " DineEase. All Rights Reserved.";

}