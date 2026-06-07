/**
 * GlowCare Client-Side Logic
 * Uses vanilla Fetch API to communicate with the PHP backend REST endpoint.
 */

document.addEventListener('DOMContentLoaded', () => {
    fetchProducts();
});

/**
 * Fetches product data asynchronously from the API endpoint
 */
async function fetchProducts() {
    const grid = document.getElementById('productGrid');

    try {
        // Send a GET request to our PHP REST API
        const response = await fetch('api/products.php');
        
        // Ensure the network request succeeded
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        // Parse the JSON response
        const products = await response.json();
        
        // Render the products into the DOM
        renderProducts(products);
        
    } catch (error) {
        console.error("Failed to fetch products:", error);
        grid.innerHTML = `<div class="error" style="text-align: center; grid-column: 1/-1;">Failed to load products. Please try again later.</div>`;
    }
}

/**
 * Iterates through the JSON data and builds the HTML for each product
 * @param {Array} products - Array of product objects
 */
function renderProducts(products) {
    const grid = document.getElementById('productGrid');
    
    // Clear the loading indicator
    grid.innerHTML = '';
    
    // Loop through each product and construct HTML
    products.forEach(product => {
        // Format price to 2 decimal places
        const formattedPrice = '$' + parseFloat(product.price).toFixed(2);
        
        // Create card element
        const card = document.createElement('div');
        card.className = 'product-card';
        
        // Construct the inner HTML using template literals for clean formatting
        card.innerHTML = `
            <img class="product-image" src="${product.image}" alt="${product.name}">
            <div class="product-category">${product.category}</div>
            <h3 class="product-name">${product.name}</h3>
            <div class="product-price">${formattedPrice}</div>
            <button class="btn">Add to Cart</button>
        `;
        
        // Append child to the grid container
        grid.appendChild(card);
    });
}
