<?php
session_start();
//Checking User Logged or Not
if(empty($_SESSION['user'])){
 header('location:login.php');
}
// Function to get the cart items from the session
function getCartItems()
{
    return isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
}

// Function to update the cart items in the session
function updateCartItem($id, $quantity)
{
    $cartItems = getCartItems();
    foreach ($cartItems as &$item) {
        if ($item['id'] === $id) {
            $item['quantity'] = $quantity;
            // Remove the break statement, so it continues updating other items if needed.
            // break;
        }
    }
    $_SESSION['cart'] = $cartItems;
}

// Function to remove an item from the cart in the session
function removeCartItem($id)
{
    $cartItems = getCartItems();
    foreach ($cartItems as $key => $item) {
        if ($item['id'] === $id) {
            unset($cartItems[$key]);
            break;
        }
    }
    $_SESSION['cart'] = $cartItems;
}

// Function to clear the cart in the session
function clearCart()
{
    $_SESSION['cart'] = [];
}

// Update quantity if the form is submitted
if (isset($_POST['update_update_btn']) && isset($_POST['update_cart_item'])) {
    $update_value = $_POST['update_quantity'];
    $update_id = $_POST['update_quantity_id'];
    updateCartItem($update_id, $update_value);

    // Add these lines for debugging
    echo '<pre>';
    print_r($_SESSION['cart']);
    echo '</pre>';

    header('location:cart.php');
}

// Remove item if "remove" is set in the URL
if (isset($_GET['remove'])) {
    $remove_id = $_GET['remove'];
    removeCartItem($remove_id);

    // Add these lines for debugging
    echo '<pre>';
    print_r($_SESSION['cart']);
    echo '</pre>';

    header('location:cart.php');
}

// Delete all items from the cart if "delete_all" is set in the URL
if (isset($_GET['delete_all'])) {
    clearCart();

    // Add these lines for debugging
    echo '<pre>';
    print_r($_SESSION['cart']);
    echo '</pre>';

    header('location:cart.php');
}

$cartItems = getCartItems();
$grand_total = 0;
foreach ($cartItems as $item) {
    $sub_total = $item['price'] * $item['quantity'];
    $grand_total += $sub_total;
}

include "header.php";
?>




 <!-- Page Header Start -->
 <div class="page-header container-fluid bg-secondary pt-2 pt-lg-5 pb-2 mb-5" style="margin-top: -50px;">
    <div class="container py-5">
        <div class="row align-items-center py-4">
            <div class="col-md-6 text-center text-md-left">
                <h1 class="mb-4 mb-md-0 text-white">Shopping Cart</h1>
            </div>
            <div class="col-md-6 text-center text-md-right">
                <div class="d-inline-flex align-items-center">
                    <a class="btn text-white" href="index.php">Home</a>
                    <i class="fas fa-angle-right text-white"></i>
                    <a class="btn text-white disabled" href="">Shopping Cart</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Page Header Start -->


<div class="container-fluid">
    <section class="shopping-cart">
        <table>
            <thead >
                <th style="font-size: 1.5rem">Image</th>
                <th style="font-size: 1.5rem">Name</th>
                <th style="font-size: 1.5rem">Price</th>
                <th style="font-size: 1.5rem">Quantity</th>
                <th style="font-size: 1.5rem">Total Price</th>
                <th style="font-size: 1.5rem">Action</th>
            </thead>
            <tbody>
                <?php 
                    $cartItems = getCartItems();
                    $grand_total = 0;
                    foreach ($cartItems as $item) {
                        $sub_total = $item['price'] * $item['quantity'];
                        $grand_total += $sub_total;
                ?>
                <tr>
                    <td><img src="../Admin/pages/Users/<?php echo $item['image']; ?>" height="100" alt=""></td>
                    <td style="font-size: 1.3rem"><?php echo $item['title']; ?></td>
                    <td style="font-size: 1.3rem">$<?php echo number_format($item['price'], 2); ?>/-</td>
                    <td>
                        <form action="" method="post">
                            <input type="hidden"  name="update_quantity_id" value="<?php echo $item['id']; ?>">
                            <input type="hidden" name="update_cart_item" value="true">
                            <input type="number" class="" style="font-size: 20px; width: 120px; height: 50px;" name="update_quantity" value="<?php echo $item['quantity']; ?>">
                            <input type="submit" style="width: 120px; font-size: 20px; height: 50px;" class="btn btn-primary" value="Update" name="update_update_btn">
                        </form>   
                    </td>
                    <td style="font-size: 1.3rem">PKR <?php echo number_format($sub_total, 2); ?>/-</td>
                    <td>
                        <a href="cart.php?remove=<?php echo $item['id']; ?>" style="font-size: 1rem;" onclick="return confirm('Remove item from cart?')" class="delete-btn">
                            <i class="fas fa-trash"></i> Remove
                        </a>
                    </td>
                </tr>
                <?php } ?>
                <tr class="table-bottom">
                        <td><a href="products.php" style="font-size: 1rem" class="option-btn" style="margin-top: 0;">Continue Shopping</a></td>
                        <td style="font-size: 1.3rem" colspan="3">Grand Total</td>
                        <td style="font-size: 1.2rem">PKR <?php echo number_format($grand_total, 2); ?>/-</td>
                        <td>
                            <a href="cart.php?delete_all" style="font-size: 0.85rem" onclick="return confirm('Are you sure you want to delete all?');" class="delete-btn">
                                <i class="fas fa-trash"></i> Delete All
                            </a>
                        </td>
                    </tr>
                </tbody>
                </table>
                <div class="checkout-btn">
                    <a href="checkout.php" style="font-size: 1rem" class="btnn <?= ($grand_total > 0) ? '' : 'disabled'; ?>">Proceed to Checkout</a>
                </div>
    </section>
</div>







<?php
include "footer.php";
?>

