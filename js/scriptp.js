
   function updatePrice(input) {
      // Get the price from the hidden input field (product_price)
      var price = parseFloat(input.closest('.box').querySelector('input[name="product_price"]').value);
      
      // Get the quantity value entered by the user
      var quantity = parseInt(input.value);

      // Ensure the quantity is a valid number and greater than 0
      if (isNaN(quantity) || quantity <= 0) {
         quantity = 1;  // Default quantity is 1 if invalid
      }

      // Calculate the new total price
      var totalPrice = price * quantity;

      // Update the displayed total price for the specific product
      var totalPriceSpan = input.closest('.box').querySelector('.total-price-span');
      totalPriceSpan.innerText = totalPrice.toFixed(2); // Display the total price with 2 decimals
   }
