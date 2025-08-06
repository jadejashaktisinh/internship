<?php

$conn = mysqli_connect("localhost", "root", "", "shoper");

if (!$conn) {
    die("connection error");
}

$limit = 10;
$offset = 0;
if (isset($_GET["range"])) {

    $limit = $_GET["limit"];
    $offset = $_GET["offset"];
    $sql = "SELECT 
            products.product_id,
            products.product_name,
            products.product_description,
            products.price,
            products.stock,
            products.thumbnail_image,
            category.category_name
        FROM 
            products 
        LEFT JOIN 
            category ON products.category_id = category.category_id
        WHERE 
            products.price BETWEEN  $_GET[range]
            AND (
                products.product_name LIKE '%$_GET[search]%' OR
                products.product_description LIKE '%$_GET[search]%' OR
                category.category_name LIKE '%$_GET[search]%'
            )
        ORDER BY 
            products.product_name $_GET[filter] LIMIT $limit OFFSET $offset";

    $countSql = "SELECT COUNT(*) as total 
             FROM products 
             LEFT JOIN category ON products.category_id = category.category_id
             WHERE 
                products.price BETWEEN $_GET[range]
                AND (
                    products.product_name LIKE '%$_GET[search]%' OR
                    products.product_description LIKE '%$_GET[search]%' OR
                    category.category_name LIKE '%$_GET[search]%'
                )";
} else {

    $sql = "SELECT products.product_id,products.product_name,products.product_description,products.price,products.stock,products.thumbnail_image,category.category_name FROM products LEFT JOIN category ON products.category_id = category.category_id LIMIT $limit OFFSET $offset";
    $countSql = "SELECT  COUNT(*) as total FROM products LEFT JOIN category ON products.category_id = category.category_id";
}

$result = $conn->execute_query($sql);
$count = $conn->execute_query($countSql)->fetch_assoc()['total'];

if (!$result->num_rows > 0) {
    echo "no product found";
    die();
}

?>



<nav aria-label="Page navigation example " style="margin-top: 1rem;">
    <ul class="pagination justify-content-center">

        <?php
        for ($i = 0; $i < ceil($count / $limit) ; $i++) {
            echo "<li class='page-item'><a class='page-link' href='#' onclick=\"handlePagination(event)\">" . ($i + 1) . "</a></li>";
        }
        ?>

    </ul>
</nav>
<div class="d-flex gap-4 mt-5" style="flex-wrap: wrap; ">

    <?php
    while ($row = $result->fetch_assoc()) {
        $path = "/upload/" . $row['thumbnail_image'];
        echo " <div class='card' style='width: 18rem;'>
                    <a href='/products/productView.php/?id=$row[product_id]' >
                    <img src=$path class='card-img-top  h-50' style='height: auto;' alt='cooked'>
                <div class='card-body'>
                   <div class='d-flex justify-content-between'>
                     <h5 class='card-title'>$row[product_name]</h5>
                     <h5 class='card-title'>$$row[price]</h5>
                   </div>
                    <p class='card-text'>category : $row[category_name]</p>
                    <p class='card-text'>$row[product_description]</p>
                </div>
                    
                    </a>
                </div>";
        // <div class='card-body'>
        //     <a href='#' class='card-link'>Card link</a>
        //     <a href='#' class='card-link'>Another link</a>
        // </div>
    }


    ?>

    </nav>

</div>
<nav aria-label="Page navigation example " style="margin-top: 1rem;">
    <ul class="pagination justify-content-center">

        <?php
        $i = 0;
        while ($i <= ($result->num_rows / $limit)) {

            echo "<li class='page-item'><a class='page-link' href='#' onclick=\"handlePagination(event)\">" . ($i + 1) . "</a></li>";
            $i++;
        }
        ?>

    </ul>
</nav>