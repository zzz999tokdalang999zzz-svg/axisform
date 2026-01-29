// 🧪 QUICK TEST SCRIPT FOR CART FUNCTIONS
// Copy và paste vào Console (F12) để test

console.log('🧪 Starting Cart Functions Test...\n');

// Test 1: Check if functions exist
console.log('📋 Test 1: Checking if functions exist...');
const functions = ['addToCart', 'increaseCartQuantity', 'decreaseCartQuantity', 'removeFromCart', 'reloadMiniCart', 'loadCartPanel'];
functions.forEach(fn => {
    const exists = typeof window[fn] === 'function';
    console.log(`  ${exists ? '✅' : '❌'} ${fn}: ${exists ? 'EXISTS' : 'NOT FOUND'}`);
});
console.log('');

// Test 2: Add product to cart
console.log('📋 Test 2: Adding product to cart...');
const testProductId = 12;
(async () => {
    try {
        const result = await addToCart(testProductId, 1);
        console.log(result ? '  ✅ Product added successfully' : '  ❌ Failed to add product');
    } catch (error) {
        console.log('  ❌ Error:', error.message);
    }
    console.log('');
    
    // Test 3: Increase quantity (wait 2 seconds)
    console.log('📋 Test 3: Increasing quantity (in 2s)...');
    await new Promise(resolve => setTimeout(resolve, 2000));
    
    try {
        const result = await increaseCartQuantity(testProductId, 1);
        console.log(result ? '  ✅ Quantity increased successfully' : '  ❌ Failed to increase');
    } catch (error) {
        console.log('  ❌ Error:', error.message);
    }
    console.log('');
    
    // Test 4: Decrease quantity (wait 2 seconds)
    console.log('📋 Test 4: Decreasing quantity (in 2s)...');
    await new Promise(resolve => setTimeout(resolve, 2000));
    
    try {
        const result = await decreaseCartQuantity(testProductId, 2);
        console.log(result ? '  ✅ Quantity decreased successfully' : '  ❌ Failed to decrease');
    } catch (error) {
        console.log('  ❌ Error:', error.message);
    }
    console.log('');
    
    // Test 5: Remove product (wait 2 seconds)
    console.log('📋 Test 5: Removing product (in 2s)...');
    await new Promise(resolve => setTimeout(resolve, 2000));
    
    try {
        const result = await removeFromCart(testProductId);
        console.log(result ? '  ✅ Product removed successfully' : '  ❌ Failed to remove');
    } catch (error) {
        console.log('  ❌ Error:', error.message);
    }
    console.log('');
    
    // Summary
    console.log('🎉 All tests completed!');
    console.log('👉 Check the cart modal to verify changes');
})();
