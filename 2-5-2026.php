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

<!-- 
 Problem I found and solved:
 
 
    +=============================================================+
    +=============================================================+
    +=============================================================+
    +==========================Query==============================+
    +=============================================================+
    +=============================================================+
    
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
                $total_revenue += $items["price"];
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
                $total_amount += $items["price"];
            }
            array_push($filtered_data_by_customer, ["name" => $order["customer"], "total" => $total_amount]);
        }
    }

    echo "Customer-wise total spending: "; 
    echo "<ul>";
    foreach($filtered_data_by_customer as $data_by_customer) {
        echo "<li>" . $data_by_customer["name"] . ": " . $data_by_customer["total"] . "</li>";
    }
    echo "</ul>";
    echo "<br />";


    -----------

    ei 2tar upore age review dao. tarpor baki gulo korsi

    +=============================================================+
    +=============================================================+
    +=========================Answer==============================+
    +=============================================================+
    +=============================================================+
    +=============================================================+


    ভালো শুরু করছো 👍 কিন্তু এখানে কিছু গুরুত্বপূর্ণ ভুল আছে—বিশেষ করে calculation logic-এ। আমি clear করে দেখাই:

    ---

    # 🔍 1. Total Revenue (Bug ⚠️)

    ### তোমার কোড:

    ```php
    $total_revenue += $items["price"];
    ```

    👉 এখানে তুমি **qty ignore করছো**
    কিন্তু problem-এ clearly আছে:

    > price * qty

    ### ঠিক হবে:

    ```php
    $total_revenue += $items["price"] * $items["qty"];
    ```

    ---

    ### ❌ তোমার output কেন ভুল?

    Example:

    * Mouse = 20 × 2 = 40 (তুমি ধরছো 20)

    👉 তাই total কম আসছে

    ---

    # 🔍 2. Customer-wise spending (Multiple Issues ⚠️)

    ### ❌ Issue 1: আবারও qty miss করেছো

    ```php
    $total_amount += $items["price"];
    ```

    ✔ Fix:

    ```php
    $total_amount += $items["price"] * $items["qty"];
    ```

    ---

    ### ❌ Issue 2: Same customer merge করছো না

    তুমি করছো:

    ```php
    array_push($filtered_data_by_customer, [...]);
    ```

    👉 এতে problem হচ্ছে:

    * যদি Rahim 2টা order করে → 2টা আলাদা entry হবে
    * কিন্তু expected: **একটা customer = একটাই total**

    ---

    ### ✔ Correct approach:

    Use associative array:

    ```php
    $customer_spending = [];

    foreach($orders as $order) {
        if($order["status"] === "completed") {
            $total_amount = 0;

            foreach($order["items"] as $items) {
                $total_amount += $items["price"] * $items["qty"];
            }

            $name = $order["customer"];

            if(!isset($customer_spending[$name])) {
                $customer_spending[$name] = 0;
            }

            $customer_spending[$name] += $total_amount;
        }
    }
    ```

    ---

    ### ✔ Output structure হওয়া উচিত:

    ```php
    [
    "Rahim" => 840,
    "Raihan" => 900
    ]
    ```

    ---

    # 💡 Summary (Brutally honest 😄)

    👉 তুমি structure ভালো ধরছো
    👉 nested loop use ঠিক আছে
    ❌ কিন্তু:

    * qty ignore করেছো (big logic miss)
    * aggregation concept (group by customer) ঠিক ধরতে পারোনি

    ---

    # ⭐ Overall verdict (এই অংশের জন্য)

    **6.5 / 10**

    * Logic: 👍
    * Accuracy: ❌
    * Data structure thinking: ⚠️ improve দরকার

    ---

    চাও হলে আমি hint দিতে পারি next 3 problem (especially “most sold product” টা tricky 😏)

    এখন তুমি বাকি 3টা solve করো, তারপর full review দেবো 🔥
-->