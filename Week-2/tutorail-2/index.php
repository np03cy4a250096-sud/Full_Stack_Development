<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>
    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>
    <?php
        
        // $categories = ["Laptops", "Phones", "Accessories", "Audio"];
        // echo implode(",", $categories);
        // foreach ($categories as $value){ 
        //     echo $value . "<br>";
        // }

        // $product = [
        // "name" => "Wireless Mouse",
        // "price" => 850,
        // "stock" => 12
        // ];

        // echo $product["name"];
        // foreach ($product as $productKey=> $productValue){
        //   echo $productKey . " : " . "$productValue". "<br>";
        //   echo "{$productKey} : {$productValue} <br>";
        // }

    $products = [
        ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
        ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25]
    ]; 
     // print_r($products[0]["name"]);
    // foreach ($products as $value){
        // echo "Name : {$value["name"]} <br>";
        // echo "Category : {$value["category"]} <br>";
        // echo "Price : {$value["price"]} <br>";
        // echo "Stock : {$value["stock"]} <br>";
        
    // }

    // $filteredProduct = array_filter($products, fn($value) =>$value["price"]>500);
    // print_r($filteredProduct);
    // $filteredProduct = array_filter($products, fn($value) =>$value["stock"]>10);
    // print_r($filteredProduct);

        // function square($num){
        //     return $num*$num;

        // }

        //     square(5);

        //     $sqr = fn($num) => $num*$num;
        //     $sqr(6);

        // $mappedProoduct = array_map(fn($value)=>$value["name"] , $products);

        // print_r($mappedProoduct);

        // foreach ($mappedProoduct as $name) {
        //     echo "Name: $name <br>";
        // }

    $reduceProduct = array_reduce($products, fn($sum, $value)=> $sum+($value["price"]*$value["stock"]),0);

    echo $reduceProduct;

    $count = $reduceProduct ($products, fn )


    ?>
</body>
</html>

