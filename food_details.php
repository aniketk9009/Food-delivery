<?php
$food_id = $_GET['id'];
$food_data = [
  1 => ['name' => 'Desi Polo & Bresa', 'price' => 25.00, 'desc' => 'Delicious traditional food.', 'img' => 'images/desi-polo.jpg'],
  2 => ['name' => 'Chicken Kashmiri', 'price' => 30.00, 'desc' => 'Spicy and juicy chicken delight.', 'img' => 'images/chicken-kashmiri.jpg'],
];

$food = $food_data[$food_id];
?>

<!DOCTYPE html>
<html>
<head>
  <title><?php echo $food['name']; ?> - Details</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="item-detail">
    <img src="<?php echo $food['img']; ?>" alt="<?php echo $food['name']; ?>">
    <h2><?php echo $food['name']; ?></h2>
    <p><?php echo $food['desc']; ?></p>
    <h3>$<?php echo number_format($food['price'], 2); ?></h3>
    <a href="order.php?food=<?php echo $food_id; ?>" class="btn">Order Now</a>
  </div>
</body>
</html>
