# Question:
amake ekta huge jotil array problem dao jeta ami php diye practice korbo. tarpor ki code korlam seta tomake dibo tumi judge korba


# Answer:
চল, একটা একটু “real-world + tricky” problem দেই—এটা করলে array, loop, condition, aggregation—সব একসাথে practice হয়ে যাবে।

---

## 🔥 Problem: E-commerce Order Analytics System

তোমাকে একটা nested associative array দেওয়া হলো:

```php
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
        "customer" => "Rahim",
        "items" => [
            ["name" => "Laptop", "price" => 800, "qty" => 1],
            ["name" => "Headphone", "price" => 100, "qty" => 1]
        ],
        "status" => "completed"
    ]
];
```

---

## 🎯 তোমার কাজগুলো:

### 1. Total Revenue (only completed orders)

👉 শুধু `"completed"` order গুলোর total amount বের করো।

---

### 2. Customer-wise total spending

👉 কে কত টাকা খরচ করেছে (completed orders only)

Expected format:

```php
[
  "Rahim" => 1700,
  "Karim" => 0
]
```

---

### 3. Most sold product (by quantity)

👉 কোন product সবচেয়ে বেশি qty তে বিক্রি হয়েছে

---

### 4. Unique product list

👉 সব unique product name বের করো (duplicate ছাড়া)

---

### 5. Highest value order

👉 কোন order-এর total value সবচেয়ে বেশি

Return:

* order_id
* total amount

---

## ⚠️ Rules:

* `foreach` ব্যবহার করো (nested loops লাগবে)
* কোনো built-in shortcut (array_sum etc.) avoid করলে ভালো practice হবে
* clean code লিখার চেষ্টা করো

---

## 🚀 Bonus (Hard Mode):

👉 status অনুযায়ী order count বের করো:

```php
[
  "completed" => 2,
  "pending" => 1
]
```

---

তুমি এখন code লিখো 👨‍💻
তারপর এখানে paste করো—আমি:

* bug ধরবো
* optimize suggest করবো
* clean code feedback দিবো 😄
