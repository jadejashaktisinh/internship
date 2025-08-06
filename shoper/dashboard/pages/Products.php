<?php

$conn = mysqli_connect("localhost", "root", "", "shoper");

if (!$conn) {
    die("connection error");
}

$sql = "SELECT * FROM category";

$result = $conn->execute_query($sql);
$sql = "SELECT 
            products.product_id,
            products.product_name,
            products.price,
            products.stock,
            products.thumbnail_image,
            products.history,
            category.category_name,
            subcategory.subcategory_name 
            FROM products
            LEFT JOIN category ON products.category_id = category.category_id
            LEFT JOIN subcategory ON products.subcategory_id = subcategory.subcategory_id
            ";
$prodcuts = $conn->execute_query($sql);

?>
<div id="page-content-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="d-flex justify-content-between align-items-center">
                    <h1>Product</h1>
                    <div>
                        <button type="button" class="btn btn-secondary" style="height: fit-content;" onclick="exportProduct(event)">
                            Export Prodcuts
                        </button>
                        <button type="button" class="btn btn-danger" style="height: fit-content;" onclick="handleDeletePopup('','selected products','all',event)">
                            Delete Prodcuts
                        </button>
                        <button type="button" class="btn btn-primary" style="height: fit-content;" data-bs-toggle="modal" data-bs-target="#exampleModal">
                            Add Prodcut
                        </button>
                    </div>
                </div>

                <div class="container py-5">
                    <div class="row">
                        <div class="col-lg-12">
                             <button type="button" class="btn btn-primary mb-3" style="height: fit-content;" onclick="selectAll()">
                            select all
                        </button>
                            <div class="card mb-4">
                                <div class="card-body">

                                <div class='row cart-item mb-2'>
                                    
                                            <div class='col-md-3 fw-bold card-title'>
                                                <h5>Thumbnail </h5>
                                            </div>
                                            <div class='col-md-2 fw-bold card-title'>
                                               <h5>Name</h5>
                                            </div>
                                            <div class='col-md-1'>
                                                <h5 class='card-title'>Status</h5>
                                            </div>
                                            <div class='col-md-2 fw-bold card-title'>
                                               <h5>stock</h5>
                                            </div>
                                            <div class='col-md-2 text-end  d-flex justify-content-between'>
                                                <h5 class='fw-bold card-title'>price</h5>
                                                <h5 class='fw-bold card-title'>Delete</h5>
                                                
                                            </div>
                                        </div>
                                        <hr>

                                    <?php
                                    while ($product = $prodcuts->fetch_assoc()) {
                                        $path = "/upload/";
                                        

                                        echo "<div class='row cart-item mb-2' onclick=\"getProduct('$product[product_id]')\">
                                            
                                            <div>
                                               
                                                    <input class='form-check-input' style='border:2px solid black;' type='checkbox' value='$product[product_id]' onclick='hanldeMultiSelect(event)'  class='check-input'>
                                           </div>
                                            <div class='col-md-3'>
                                                <img src='$path$product[thumbnail_image]' alt='Product 1' class=' w-100 h-75 rounded'>
                                            </div>
                                            <div class='col-md-2'>
                                                <h5 class='card-title'>$product[product_name]</h5>
                                                <p class='text-muted'>Category: $product[category_name]</p>
                                                <p class='text-muted'>Subcategory:";echo  empty($product['subcategory_name']) ? "none" :$product['subcategory_name'] ;
                                            echo "</p>
                                            </div>
                                            <div class='col-md-1'>
                                                <h5 class='card-title'>Active</h5>
                                            </div>
                                            <div class='col-md-2'>
                                               <p>stock:$product[stock]</p>
                                            </div>
                                            <div class='col-md-2 text-end  d-flex justify-content-between'>
                                                <p class='fw-bold'>$$product[price]</p>
                                                <button class='btn btn-sm btn-outline-danger' style='height:fit-content;' onclick=\"handleDeletePopup('$product[product_id]','$product[product_name])','product',event)\">
                                                    <i class='bi bi-trash'></i>
                                                </button>
                                            </div>
                                            <p >$product[history]</p>
                                        </div>
                                        <hr>";
                                    }
                                    ?>

                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" style="width: 100%;" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-top" style="margin:0px;">
            <div class="modal-content" style="width:100vw;">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Add Product</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form onsubmit="handleSubmit(event)" enctype="multipart/form-data">
                        <div class="form-group my-2">
                            <label for="name">Name:</label>
                            <input type="text" class="form-control" id="name" placeholder="Product name" required>
                        </div>
                        <div class="form-group my-2">
                            <label for="description">description:</label>
                            <input type="text" class="form-control" id="description" placeholder="description" required>
                        </div>
                        <div class="form-row row my-3">
                            <div class="form-group col-md-6">
                                <label for="price">price:</label>
                                <input type="number" class="form-control" id="price" placeholder="price" min="1" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="stock">stock:</label>
                                <input type="number" class="form-control" id="stock"  min="1" placeholder="stock" required>
                            </div>
                        </div>
                       <div class="form-row d-flex">
                         <div class="form-group my-3">
                            <select class="form-select form-control" id="category" aria-label="Default select example" required onchange="handleCategoryChange(event.target.value,'insert')">
                                <option selected value="null">select category</option>
                                <?php
                                while ($row = $result->fetch_assoc()) {
                                    echo "<option value='$row[category_id]'>$row[category_name]</option>";
                                }
                                ?>

                            </select>
                        </div>
                         <div class="form-group my-3">
                            <select class="form-select form-control" id="subcategory" aria-label="Default select example" required >
                                <option selected value="null">select subcategory</option>
                               
                            </select>
                        </div>
                       </div>
                        <div class="form-group d-flex flex-column my-3">
                            <label for="thumbnail">Thumbnail image</label>
                            <input type="file" class="form-control-file" id="thumbnail" required>
                        </div>
                        <div class="form-group d-flex flex-column mt-3">
                            <label for="other-image">other images</label>
                            <input type="file" class="form-control-file form-meta" id="other-image" multiple required>
                        </div>
                        <div class="row my-3">
                            <label for="color" class="col-sm-2 col-form-label col-form-label-sm">color</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control form-meta w-50 form-control-sm" id="color" placeholder="color">
                            </div>
                        </div>
                        <div class="row my-3">
                            <label for="weight" class="col-sm-2 col-form-label col-form-label-sm">weight</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control form-meta w-50 form-control-sm" id="weight" placeholder="weight">
                            </div>
                        </div>
                        <div class="row my-3">
                            <label for="fabric" class="col-sm-2 col-form-label col-form-label-sm">fabric</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control form-meta w-50 form-control-sm" id="fabric" placeholder="fabric">
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Add</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
    <div class="modal fade" style="width: 100%;" id="updateModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-top" style="margin:0px;">
            <div class="modal-content" style="width:100vw;">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">update Product</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form onsubmit="updateProduct(event,'update')" enctype="multipart/form-data">

                    <input type="text" id="updateproduct-id"  hidden>
                        <div class="form-group my-2">
                            <label for="name">Name:</label>
                            <input type="text" class="form-control update-control" id="updatename" placeholder="Product name" required>
                        </div>
                        <div class="form-group my-2">
                            <label for="description">description:</label>
                            <input type="text" class="form-control update-control" id="updatedescription" placeholder="description" required>
                        </div>
                        <div class="form-row row my-3">
                            <div class="form-group col-md-6">
                                <label for="price">price:</label>
                                <input type="number" class="form-control update-control" id="updateprice" min="1" placeholder="price" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="stock">stock:</label>
                                <input type="number" class="form-control update-control" id="updatestock" min="1" placeholder="stock" required>
                            </div>
                        </div>
                        <div class="from-row d-flex">
                             <div class="form-group my-3">
                            <select class="form-select form-control update-control" id="updatecategory" aria-label="Default select example" required onchange="handleCategoryChange(event.target.value,'update')">
                                <option selected value='null'>select category</option>
                                <?php
                                $result->data_seek(0);
                                while ($row = $result->fetch_assoc()) {
                                    echo "<option value='$row[category_id]'>$row[category_name]</option>";
                                }
                                ?>

                            </select>
                            
                        </div>
                         <div class="form-group my-3">
                            <select class="form-select form-control update-control" id="updatesubcategory" aria-label="Default select example" required>
                                <option selected value='null'>select subcategory</option>
            

                            </select>
                            
                        </div>
                        </div>
                        <div class="form-group d-flex flex-column my-3">
                            <label for="thumbnail">Thumbnail image</label>
                            <div class="d-flex">
                                <input type="file" class="form-control-file update-control-file" id="updatethumbnail" >
                                <img src="" id="thumb-img" class="img-fluid rounded" style="height:10%;width: 10%;" alt="">
                            </div>
                        </div>
                        <div class="form-group d-flex flex-column mt-3">
                            <label for="other-image">other images</label>
                            <input type="file" class="form-control-file form-meta update-control-file" id="updateother-image" multiple >
                            <div class="d-flex" id="img-container">
                               
                            </div>
                        </div>
                        <div class="row my-3">
                            <label for="color" class="col-sm-2 col-form-label col-form-label-sm">color</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control update-control form-meta w-50 form-control-sm" id="updatecolor" placeholder="color">
                            </div>
                        </div>
                        <div class="row my-3">
                            <label for="weight" class="col-sm-2 col-form-label col-form-label-sm">weight</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control update-control form-meta w-50 form-control-sm" id="updateweight" placeholder="weight">
                            </div>
                        </div>
                        <div class="row my-3">
                            <label for="fabric" class="col-sm-2 col-form-label col-form-label-sm">fabric</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control update-control form-meta w-50 form-control-sm" id="updatefabric" placeholder="fabric">
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">update</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    
    
    </div>

    <div class="modal fade" id="export" tabindex="-1" aria-labelledby="exampleModalLabel2" aria-hidden="false">
         <div class="modal-dialog modal-dialog-centered">
             <div class="modal-content">
                 <div class="modal-header">
                     <h1 class="modal-title fs-5" id="exampleModalLabel">products exported</h1>
                     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                 </div>
                 <div class="modal-body">
                    products exported sucessfully
                 </div>

             </div>
         </div>
     </div>