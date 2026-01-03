<?php
$food_id = $_GET['food'];
// Save order to database here (you can expand later)
echo "<h2>Order Placed Successfully!</h2>";
echo "<p>Food ID: $food_id</p>";
echo "<a href='track-order.php' class='btn'>Track Order</a>";
?>
