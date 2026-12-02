<?php
function formatPrice($price, $currency = "d")
{
    return number_format($price, 0, ",", ".") . " $currency";
}
function getTotalQuantity($products) {
    $total = 0;

    foreach ($products as $product) {
        $total += $product['quantity'];
    }

    return $total;
}
function getTotalPrice($products)
{
    $total = 0;
    foreach ($products as $product){
        $total += $product['quantity'] * $product['price'];
     
    }
    return $total;
} 
function showProductTable($products, $title) {
    echo "
    <div class='card shadow-sm border-0 rounded-4 mb-5'>
        <div class='card-header bg-primary text-white py-3'>
            <h4 class='mb-0 fw-bold'>
                <i class='bi bi-laptop'></i> $title
            </h4>
        </div>

        <div class='card-body p-0'>
            <div class='table-responsive'>
                <table class='table table-hover table-striped align-middle mb-0'>
                    <thead class='table-dark text-center'>
                        <tr>
                            <th>STT</th>
                            <th>Mã SP</th>
                            <th>Tên sản phẩm</th>
                            <th>Số lượng</th>
                            <th>Giá</th>
                            <th>Hình ảnh</th>
                        </tr>
                    </thead>
                    <tbody>
    ";

    $i = 1;

    foreach ($products as $product) {
        echo "
            <tr>
                <td class='text-center'>$i</td>
                <td class='text-center'>
                    <span class='badge bg-secondary'>{$product['id']}</span>
                </td>
                <td class='fw-semibold'>{$product['proname']}</td>
                <td class='text-center'>
                    <span class='badge bg-success'>{$product['quantity']}</span>
                </td>
                <td class='text-danger fw-bold text-end'>
                    " . number_format($product['price'], 0, ',', '.') . " đ
                </td>
                <td class='text-center'>
                    <img src='images/{$product['image']}' 
                         width='65' height='65' 
                         class='img-thumbnail rounded-3'
                         style='object-fit: contain;'>
                </td>
            </tr>
        ";
        $i++;
    }

    echo "
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    ";
}

?>
<?php
  $products_C1 = [
    ["id" => "LT001", "proname" => "Dell Inspiron 15", "quantity" => 10, "price" => 16500000, "image" => "../assets/images/t1.jpg"],
    ["id" => "LT002", "proname" => "HP Pavilion 14", "quantity" => 8, "price" => 17200000, "image" => "../assets/images/t1.jpg"],
    
    ];
       $products_C2 = [
    ["id" => "PK001", "proname" => "Chuột Logitech M331", "quantity" => 30, "price" => 320000, "image" => "../assets/images/t1.jpg"],
    ["id" => "PK002", "proname" => "Bàn phím DareU EK87", "quantity" => 20, "price" => 690000, "image" => "../assets/images/t1.jpg"],
    // ...
];
   ?>
<img src="" alt="">