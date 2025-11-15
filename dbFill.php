<?php
include 'connection.php'; 

try {
    
    $brands = ['Toyota', 'Honda', 'Ford', 'Nissan', 'Mazda'];
    $stmt = $pdo->prepare("INSERT INTO brands (brand_name) VALUES (?)");
    foreach($brands as $brand){
        $stmt->execute([$brand]);
    }

    
    $cars = [
        ['brand_id'=>1, 'model'=>'Corolla', 'year'=>2021, 'price'=>20000.00],
        ['brand_id'=>2, 'model'=>'Civic', 'year'=>2020, 'price'=>22000.00],
        ['brand_id'=>3, 'model'=>'Mustang', 'year'=>2019, 'price'=>35000.00],
        ['brand_id'=>4, 'model'=>'Altima', 'year'=>2021, 'price'=>25000.00],
        ['brand_id'=>5, 'model'=>'CX-5', 'year'=>2022, 'price'=>30000.00],
    ];

    $stmt = $pdo->prepare("INSERT INTO cars (brand_id, model, year, price) VALUES (?, ?, ?, ?)");
    foreach($cars as $car){
        $stmt->execute([$car['brand_id'], $car['model'], $car['year'], $car['price']]);
    }

   
    $customers = [
        ['John', 'Doe', '09171234567', 'john@example.com'],
        ['Jane', 'Smith', '09181234567', 'jane@example.com'],
        ['Mike', 'Johnson', '09191234567', 'mike@example.com'],
        ['Alice', 'Brown', '09201234567', 'alice@example.com'],
        ['Bob', 'Davis', '09211234567', 'bob@example.com'],
    ];

    $stmt = $pdo->prepare("INSERT INTO customers (firstname, lastname, phone, email) VALUES (?, ?, ?, ?)");
    foreach($customers as $c){
        $stmt->execute([$c[0], $c[1], $c[2], $c[3]]);
    }

    
    $sales = [
        ['customer_id'=>1, 'car_id'=>1, 'sale_price'=>19500.00],
        ['customer_id'=>2, 'car_id'=>2, 'sale_price'=>21500.00],
        ['customer_id'=>3, 'car_id'=>3, 'sale_price'=>34000.00],
        ['customer_id'=>4, 'car_id'=>4, 'sale_price'=>24500.00],
        ['customer_id'=>5, 'car_id'=>5, 'sale_price'=>29500.00],
    ];

    $stmt = $pdo->prepare("INSERT INTO sales (customer_id, car_id, sale_price) VALUES (?, ?, ?)");
    foreach($sales as $s){
        $stmt->execute([$s['customer_id'], $s['car_id'], $s['sale_price']]);
    }

    echo "Sample data inserted successfully!";

} catch(PDOException $e){
    die("Error inserting data: " . $e->getMessage());
}
?>
