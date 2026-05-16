document.addEventListener('DOMContentLoaded', () => {
    const cartCountElement = document.querySelector('.cartnumber'); // Navbar cart number span
    const addToCartButtons = document.querySelectorAll('.add-to-cart'); // All Add to Cart buttons

    let cartCount = 0; // Initialize cart count

    // Loop through each button and add a click event listener
    addToCartButtons.forEach(button => {
        button.addEventListener('click', () => {
            cartCount++; // Increment cart count
            cartCountElement.textContent = cartCount; // Update cart number in navbar
            cartCountElement.style.display = 'flex'; // Ensure the cart number is visible
        });
    });
});
