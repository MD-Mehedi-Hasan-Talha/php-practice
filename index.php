<?php 

// $language_list = array("JavaScript, Python, PHP, Purl");

// echo "Using foreach: ";

// foreach($language_list as $language) {
//     echo $language . " ";
// }

// echo "<br />";

// echo "Using for: ";

// // =================================================================

// for($i=0;$i<count($language_list);$i++) {
//     echo $language_list[$i] . " ";
// }

// echo "<br />";


$orders = [
    [
        "order_id" => 101,
        "customer" => "Rahim",
        "items" => [
            ["name" => "Laptop", "price" => 800, "qty" => 1],
            ["name" => "Mouse", "price" => 20, "qty" => 2]
        ],
        "status" => "completed"
    ],
    [
        "order_id" => 102,
        "customer" => "Karim",
        "items" => [
            ["name" => "Keyboard", "price" => 50, "qty" => 1],
            ["name" => "Monitor", "price" => 300, "qty" => 2]
        ],
        "status" => "pending"
    ],
    [
        "order_id" => 103,
        "customer" => "Raihan",
        "items" => [
            ["name" => "Laptop", "price" => 800, "qty" => 1],
            ["name" => "Headphone", "price" => 100, "qty" => 1]
        ],
        "status" => "completed"
    ],
    [
        "order_id" => 104,
        "customer" => "Raihan",
        "items" => [
            ["name" => "Laptop", "price" => 770, "qty" => 1],
            ["name" => "Headphone", "price" => 900, "qty" => 1]
        ],
        "status" => "completed"
    ]
];

// 1. Total Revenue (only completed orders)
// 2. Customer-wise total spending
// 3. Most sold product (by quantity)
// 4. Unique product list
// 5. Highest value order

// 1. solution:
$total_revenue = 0;
foreach($orders as $order) {
    if($order["status"] === "completed") {
        foreach($order["items"] as $items) {
            $total_revenue += $items["price"] * $items["qty"];
        }
    }
}

echo "Total Revenue is: " . $total_revenue;
echo "<br />";

// 2. solution:
$filtered_data_by_customer = [];
foreach($orders as $order) {
    if($order["status"] === "completed") {
        $total_amount = 0;
        foreach($order["items"] as $items) {
            $total_amount += $items["price"] * $items["qty"];
        }
        
        $name = $order["customer"];

        if(!isset($filtered_data_by_customer[$name])) {
            $filtered_data_by_customer[$name] = 0;
        }

        $filtered_data_by_customer[$name] += $total_amount;
    }
}

echo "Customer-wise total spending: "; 
echo "<ul>";
foreach($filtered_data_by_customer as $key => $value) {
    echo "<li>" . $key . ": " . $value . "</li>";
}
echo "</ul>";
echo "<br />";


?>