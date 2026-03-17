# Fixing the "Recurring Price" Error

## Problem
**Error Message:** "You specified `payment` mode but passed a recurring price. Either switch to `subscription` mode or use only one-time prices."

This error occurs when your Stripe products have **subscription/recurring prices** instead of **one-time prices**, but the checkout is configured for one-time payments.

## Root Cause
- Your Stripe products are set up with recurring billing (monthly, yearly, etc.)
- The checkout session is in `'mode' => 'payment'` which only accepts one-time prices
- The code was not filtering out recurring prices properly

## Solution Implemented

### 1. **Filter for One-Time Prices Only** (products.php)
The code now checks the price type before using it:
```php
if ($price->active && $price->type === 'one_time') {
    $priceMap[$price->product] = $price;
}
```

### 2. **Validate Price Type** (checkout.php)
The checkout validates that only one-time prices are used:
```php
if ($price->type !== 'one_time') {
    die('Error: This product only has subscription pricing. Please create a one-time price in your Stripe dashboard.');
}
```

## How to Fix in Stripe Dashboard

### Option 1: Create One-Time Prices (Recommended)
1. Go to your Stripe Dashboard
2. Navigate to **Products**
3. Select the product causing the issue
4. Click **Add Price**
5. Set **Billing period** to **One-time** (not Monthly/Yearly)
6. Set your desired price
7. Click **Save price**

### Option 2: Convert Existing Prices
1. Go to **Products** in Stripe Dashboard
2. Select the product
3. Under the recurring price, click the three dots (•••)
4. Create a duplicate one-time price

### Option 3: Create New Products
1. Create new products with **one-time pricing** only
2. Don't set up any recurring billing options

## Testing After Fix

1. Refresh the products page: `http://localhost/RJB_stripe_php-app/products.php`
2. You should now see products with one-time prices
3. Click "Buy Now" to proceed to checkout
4. Complete the payment with test cards

## Status
✅ **Fix Applied** - Application now filters for one-time prices only and validates them before checkout

If you still see the error, please:
1. Verify your Stripe products have one-time prices
2. Make sure the prices are marked as **active** in Stripe
3. Try creating a new test product with one-time pricing