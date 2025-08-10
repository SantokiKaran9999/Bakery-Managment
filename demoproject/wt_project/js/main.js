document.addEventListener('DOMContentLoaded', function() {
    // Select all product cards
    const productCards = document.querySelectorAll('.product_card');
    // Select modal elements
    const productModalOverlay = document.getElementById('productModalOverlay');
    const productModalImage = document.getElementById('productModalImage');
    const productModalName = document.getElementById('productModalName');
    const productModalDescription = document.getElementById('productModalDescription');
    const productModalPrice = document.getElementById('productModalPrice');
    const productModalAddToCartBtn = document.getElementById('productModalAddToCartBtn');
    const productModalCloseBtn = document.getElementById('productModalClose');

    // Function to open the modal and populate with data
    function openProductModal(productId, productName, productImage, productPrice, productDescription) {
        productModalImage.src = productImage;
        productModalImage.alt = productName;
        productModalName.textContent = productName;
        productModalDescription.textContent = productDescription;
        productModalPrice.textContent = `₹${productPrice}`;
        productModalAddToCartBtn.href = `add_cart.php?id=${productId}`; // Set the Add to Cart link for the modal
        productModalOverlay.classList.add('active'); // Show the modal
        document.body.style.overflow = 'hidden'; // Prevent scrolling of the body
    }

    // Function to close the modal
    function closeProductModal() {
        productModalOverlay.classList.remove('active'); // Hide the modal
        document.body.style.overflow = ''; // Restore scrolling of the body
    }

    // Add event listener to each product card
    productCards.forEach(card => {
        card.addEventListener('click', function(event) {
            // Prevent event from bubbling up if an inner element (like the "Add to Cart" button) was clicked
            if (event.target.classList.contains('btn') || event.target.tagName === 'A') {
                return; // Do nothing if the click originated from the button/link inside the card
            }

            // Get product data from data-attributes
            const productId = this.dataset.productId;
            const productName = this.dataset.productName;
            const productImage = this.dataset.productImage;
            const productPrice = this.dataset.productPrice;
            const productDescription = this.dataset.productDescription; // Get description

            // Open the modal with the product's data
            openProductModal(productId, productName, productImage, productPrice, productDescription);
        });
    });

    // Event listener for the modal's close button
    productModalCloseBtn.addEventListener('click', closeProductModal);

    // Event listener to close modal when clicking on the overlay background
    productModalOverlay.addEventListener('click', function(event) {
        if (event.target === productModalOverlay) { // Check if the click was directly on the overlay
            closeProductModal();
        }
    });

    // Event listener to close modal with Escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape' && productModalOverlay.classList.contains('active')) {
            closeProductModal();
        }
    });
});