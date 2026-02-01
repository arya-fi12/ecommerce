<?php
include "includes/db.php";

$items = [
    ["Apple", "Fresh red apple", 120, "product1.jpg"],
    ["Banana", "Organic banana", 40, "product2.jpg"],
    ["Orange", "Juicy orange", 80, "product3.jpg"],
    ["Mango", "Sweet mango", 150, "product4.jpg"],
    ["Grapes", "Green grapes", 90, "product5.jpg"],
    ["Pineapple", "Fresh pineapple", 70, "product6.jpg"],
    ["Papaya", "Healthy papaya", 60, "product7.jpg"],
    ["Watermelon", "Big watermelon", 50, "product8.jpg"],
    ["Guava", "Fresh guava", 55, "product9.jpg"],
    ["Strawberry", "Sweet strawberry", 180, "product10.jpg"],

    ["Tomato", "Fresh tomato", 30, "product11.jpg"],
    ["Potato", "Farm potato", 25, "product12.jpg"],
    ["Onion", "Red onion", 35, "product13.jpg"],
    ["Carrot", "Orange carrot", 45, "product14.jpg"],
    ["Cabbage", "Green cabbage", 40, "product15.jpg"],
    ["Cauliflower", "Fresh cauliflower", 50, "product16.jpg"],
    ["Brinjal", "Purple brinjal", 35, "product17.jpg"],
    ["Capsicum", "Green capsicum", 60, "product18.jpg"],
    ["Spinach", "Healthy spinach", 20, "product19.jpg"],
    ["Beans", "Fresh beans", 55, "product20.jpg"],
];

// auto-generate remaining till 59
for ($i = 21; $i <= 59; $i++) {
    $items[] = ["Product $i", "Fresh product $i", rand(30,200), "product$i.jpg"];
}

$stmt = $conn->prepare(
    "INSERT INTO products (name, description, price, image) VALUES (?, ?, ?, ?)"
);

foreach ($items as $item) {
    $stmt->execute($item);
}

echo "✅ 59 products inserted successfully";
?>
