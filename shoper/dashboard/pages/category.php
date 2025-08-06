 <?php
    $conn = mysqli_connect("localhost", "root", "", "shoper");

    if (!$conn) {
        die("connection error");
    }

$sql = "SELECT 
    c.category_id,
    c.category_name,
    COUNT(DISTINCT p.product_id) AS total,
    s.subcategory_id,
    s.subcategory_name
FROM category c
LEFT JOIN subcategory s ON c.category_id = s.category_id
LEFT JOIN products p ON c.category_id = p.category_id
GROUP BY 
    c.category_id,
    c.category_name,
    s.subcategory_id,
    s.subcategory_name
ORDER BY 
    c.category_id;
";

    $result = $conn->execute_query($sql);
    //  while ($row = $result->fetch_assoc()) {
    //     print_r($row);
    //     echo "<br>";
    //  }
    ?>


 <div id="page-content-wrapper">
     <div class="container-fluid">
         <div class="row">
             <div class="col-lg-12">
                 <div class="d-flex justify-content-between align-items-center">
                     <h1>Category</h1>
                     <div>
                        
                        <button type="button" class="btn btn-danger" style="height: fit-content;" onclick="handleDeletePopup('','','all selected category',event)">
                            Delete category
                        </button>
                     <button type="button" class="btn btn-primary" style="height: fit-content;" data-bs-toggle="modal" data-bs-target="#exampleModal">
                         Add Category
                     </button>
                     </div>
                 </div>

                 <div class="container py-5">
                     <div class="row">
                         <div class="col-lg-12">
                             <div class="card mb-4">
                                 <div class="card-body">

                                    <div class='row cart-item mb-3' >
                                         <div class='col-md-5'>
                                             <p class='text-muted'>Category Name</p>
                                            </div>
                                            <div class='col-md-3'>
                                             <p class='text-muted'>Sub Category Name</p>
                                            
                                         </div>
                                          <div class='col-md-4 text-end d-flex justify-content-between align-items-center'>
                                             <p class='text-muted w-25'> products</p>
                                             <p class='text-muted w-25'>Add</p>
                                             <p class='text-muted w-25'>Delete</p>

                                         </div>
                                     </div>
                                     <?php


                                        $subcat = array();
                                        $k = 0;
                                        while ($row = $result->fetch_assoc()) {

                                          
                                           
                                            $next = $result->fetch_assoc()['category_id'] ?? '';
                                            $k++;
                                            $result->data_seek($k);
                                            

                                            if ($row['category_id'] == $next || $k == 0) {
                                               
                                                $subcat[] = array(
                                                    $row['subcategory_id'],
                                                    $row["subcategory_name"]
                                                );
                                                
                                                continue;
                                            }else{

                                                if( $row['subcategory_id']){
                                                         $subcat[] = array(
                                                    $row['subcategory_id'],
                                                    $row["subcategory_name"]
                                                );
                                                }
                                                 
                                            }
                                            echo "<div class='row cart-item mb-3' onclick=\"updateCategory(event,'$row[category_id]','$row[category_name]','category')\">

                                         <div class ='col-md-1'>
                                               
                                                    <input class='form-check-input' style='border:2px solid black;' type='checkbox' value='$row[category_id]' onclick='hanldeMultiSelect(event)'  class='check-input'>
                                           </div>
                                         <div class='col-md-4'>
                                             <p class='text-muted'>Category: $row[category_name]</p>
                                         </div>
                                         <div class='col-md-3'>
                                            <div class='dropdown' onclick='event.stopPropagation()'>
                                                     <button class='btn btn-dark dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
                                                          subcategory
                                                     </button>
                                              <ul class='dropdown-menu' aria-labelledby='dropdownMenuButton1'>";

                                           
                                            foreach ($subcat as [$id, $name]) {

                                                echo "<li onclick=\"updateCategory(event,'$id','$name','subcategory')\"'><a class='dropdown-item' href='#' data-id='$id'>
                                                               <div class='d-flex align-items-center justify-content-between'>
                                                                             <p class='m-0 p-0'>$name</p>";
                                                echo                " <button class='btn btn-sm btn-outline-danger' onclick=\"handleDeletePopup('$id','$name','subcategory',event)\">
                                                                            <i class='bi bi-trash'></i>
                                                                </button>
                                                               </div>
                                                   </a></li>";
                                            }

                                            echo "</ul>
                                          </div>
                                         </div>
                                         <div class='col-md-4 text-end d-flex justify-content-between align-items-center'>
                                             <p class='fw-bold mb-0 w-25'>$row[total]</p>
                                             <button class='btn btn-sm btn-outline-secondary'  onclick='event.stopPropagation()'  data-category-id='$row[category_id]' data-bs-toggle='modal' data-bs-target='#exampleModal2'>
                                                 Add sub category
                                                
                                             </button>
                                             <button class='btn btn-sm btn-outline-danger' onclick=\"handleDeletePopup('$row[category_id]','$row[category_name]','category',event) \">
                                                 <i class='bi bi-trash'></i>
                                             </button>
                                         </div>
                                     </div>";
                                           $subcat = [];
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

     <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="false">
         <div class="modal-dialog modal-dialog-centered">
             <div class="modal-content">
                 <div class="modal-header">
                     <h1 class="modal-title fs-5" id="exampleModalLabel">Add Category</h1>
                     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                 </div>
                 <div class="modal-body">
                     <form onsubmit="handleAddCategory(event,'category')">
                         <div class="form-group my-2">
                             <label for="category">Category Name:</label>
                             <input type="text" class="form-control" id="category" placeholder="Category name" required>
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
     <div class="modal fade" id="exampleModal2" tabindex="-1" aria-labelledby="exampleModalLabel2" aria-hidden="false">
         <div class="modal-dialog modal-dialog-centered">
             <div class="modal-content">
                 <div class="modal-header">
                     <h1 class="modal-title fs-5" id="exampleModalLabel">Add Sub category</h1>
                     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                 </div>
                 <div class="modal-body">
                     <form onsubmit="handleAddCategory(event,'subcategory')">
                         <div class="form-group my-2">
                             <label for="subcategory">Sub category Name:</label>
                             <input type="text" class="form-control" id="subcategory" placeholder="sub category name" required>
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
    