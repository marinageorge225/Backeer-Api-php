<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// Your products data
$products = [
  [
    "id" => 1,
    "name" => "Butter Croissant",
    "ingredients" => ["Flour", "Butter", "Milk", "Yeast", "Sugar"],
    "quantity" => 0,
    "price" => 45,
    "category" => "Pastry",
    "onsale" => true,
    "image" => "http://localhost/bakery-api/images/croissants.jpg"
  ],
  [
    "id" => 2,
    "name" => "Chocolate Cake",
    "ingredients" => ["Cocoa", "Flour", "Eggs", "Sugar", "Butter"],
    "quantity" => 0,
    "price" => 220,
    "category" => "Cake",
    "onsale" => false,
    "image" => "http://localhost/bakery-api/images/chocolatecake.jpg"
  ],
  [
    "id" => 3,
    "name" => "Cinnamon Rolls",
    "ingredients" => ["Flour", "Cinnamon", "Sugar", "Butter", "Milk"],
    "quantity" => 0,
    "price" => 80,
    "category" => "Pastry",
    "onsale" => true,
    "image" => "http://localhost/bakery-api/images/cinnabon.jpg"
  ],
  [
    "id" => 4,
    "name" => "Sourdough Bread",
    "ingredients" => ["Flour", "Water", "Salt"],
    "quantity" => 0,
    "price" => 60,
    "category" => "Bread",
    "onsale" => false,
    "image" => "http://localhost/bakery-api/images/sourdought.jpg"
  ],
  [
    "id" => 5,
    "name" => "Blueberry Muffin",
    "ingredients" => ["Flour", "Blueberries", "Milk", "Eggs"],
    "quantity" => 0,
    "price" => 50,
    "category" => "Muffin",
    "onsale" => true,
    "image" => "http://localhost/bakery-api/images/blueberry.jpg"
  ],
  [
    "id" => 6,
    "name" => "Baguette",
    "ingredients" => ["Flour", "Water", "Yeast"],
    "quantity" => 0,
    "price" => 30,
    "category" => "Bread",
    "onsale" => false,
    "image" => "http://localhost/bakery-api/images/baguette.jpg"
  ]
];

echo json_encode($products);