// Update total price function
function updateTotal() {
    let total = 0;
    const cartItems = document.querySelectorAll('.cart-item');
    cartItems.forEach(item => {
        const price = parseFloat(item.dataset.price);
        const quantity = parseInt(item.querySelector('.item-quantity').value);
        total += price * quantity;
    });
    document.getElementById('total-price').innerText = total.toFixed(2);
}

// Event listener for quantity change
const quantityInputs = document.querySelectorAll('.item-quantity');
quantityInputs.forEach(input => {
    input.addEventListener('input', () => {
        updateTotal();
    });
});

// Event listener for remove button
const removeButtons = document.querySelectorAll('.remove-btn');
removeButtons.forEach(button => {
    button.addEventListener('click', (event) => {
        const cartItem = event.target.closest('.cart-item');
        cartItem.remove();
        updateTotal();
    });
});