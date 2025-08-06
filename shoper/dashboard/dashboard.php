<?php
session_start();


if (!isset($_SESSION["user_id"])) {
    header("Location:http://localhost:8000/login.php");
}
if ($_SESSION["role"] != "admin" && $_SESSION["role"] != "manager") {
    header("Location:http://localhost:8000/products");
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" integrity="sha384-tViUnnbYAV00FLIhhi3v/dWt3Jxw4gZQcNoSCxCIFNJVCx7/D55/wXsrNIRANwdD" crossorigin="anonymous">

    <style>
        body {
            overflow-x: hidden;

        }

        /* Toggle Styles */

        #wrapper {
            padding-left: 0;
            -webkit-transition: all 0.5s ease;
            -moz-transition: all 0.5s ease;
            -o-transition: all 0.5s ease;
            transition: all 0.5s ease;
        }

        #wrapper.toggled {
            padding-left: 250px;
        }

        #sidebar-wrapper {
            z-index: 1000;
            position: fixed;
            left: 250px;
            width: 0;
            height: 100%;
            margin-left: -250px;
            overflow-y: auto;
            background: #000;
            -webkit-transition: all 0.5s ease;
            -moz-transition: all 0.5s ease;
            -o-transition: all 0.5s ease;
            transition: all 0.5s ease;
        }

        #wrapper.toggled #sidebar-wrapper {
            width: 250px;
        }

        #page-content-wrapper {
            width: 100%;
            position: absolute;
            padding: 15px;
        }

        #wrapper.toggled #page-content-wrapper {
            position: absolute;
            margin-right: -250px;
        }

        /* Sidebar Styles */

        .sidebar-nav {
            position: absolute;
            top: 0;
            width: 250px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .sidebar-nav li {
            text-indent: 20px;
            line-height: 40px;
        }

        .sidebar-nav li a {
            display: block;
            text-decoration: none;
            color: #999999;
        }

        .sidebar-nav li a:hover {
            text-decoration: none;
            color: #fff;
            background: rgba(255, 255, 255, 0.2);
        }

        .sidebar-nav li a:active,
        .sidebar-nav li a:focus {
            text-decoration: none;
        }

        .sidebar-nav>.sidebar-brand {
            height: 65px;
            font-size: 18px;
            line-height: 60px;
        }

        .sidebar-nav>.sidebar-brand a {
            color: #999999;
        }

        .sidebar-nav>.sidebar-brand a:hover {
            color: #fff;
            background: none;
        }

        @media(min-width:768px) {
            #wrapper {
                padding-left: 250px;
            }

            #wrapper.toggled {
                padding-left: 0;
            }

            #sidebar-wrapper {
                width: 250px;
            }

            #wrapper.toggled #sidebar-wrapper {
                width: 0;
            }

            #page-content-wrapper {
                padding: 20px;
                position: relative;
            }

            #wrapper.toggled #page-content-wrapper {
                position: relative;
                margin-right: 0;
            }
        }
    </style>

    <script>
        addEventListener("resize", (event) => {
            if (event.target.innerWidth >= 768) {

                document.getElementById("wrapper").classList.remove("toggled");
            }

        })

        function toggler() {
            document.getElementById("wrapper").classList.toggle("toggled");
        }

       
    </script>
</head>

<body>
    <div>

        <h1 onclick="toggler()" class="d-md-none d-sm-block"> <i class="bi bi-list d-md-none d-sm-block"></i></h1>
        <div id="wrapper">
            <div id="sidebar-wrapper">
                <ul class="sidebar-nav">
                    <li class="sidebar-brand">
                        <a href="/products/">
                            Shoper
                        </a>
                    </li>
                    <li>
                        <a href="#" onclick="handleChange(event)" data-name="product">Products</a>
                    </li>
                    <?php
                    if ($_SESSION["role"] == "admin") {
                        echo " <li>
                        <a href='#' onclick=\"handleChange(event)\" data-name='category'>Category</a>
                    </li>
                    <li>
                        <a href='#' onclick=\"handleChange(event)\" data-name=\"customers\">Customers</a>
                    </li>";
                    }
                    ?>

                </ul>
            </div>

            <div id="sec">
                <?php require "./pages/Products.php" ?>
            </div>

        </div>
    </div>
      <div class="modal fade" id="success" tabindex="-1" aria-labelledby="success" aria-hidden="true">
         <div class="modal-dialog modal-dialog-centered">
             <div class="modal-content">
                 <div class="modal-header">
                     <h1 class="modal-title fs-5" id="exampleModalLabel">success</h1>
                     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                 </div>
                 <div class="modal-body " id="success-msg">
                     
                 </div>

             </div>
         </div>
     </div>
    

    <p></p>
    <script>

        let categoryId;
        let selectedItems = [];
        const modal = document.getElementById('exampleModal2');
        const success = new bootstrap.Modal(document.getElementById('success'));
        let updateModal;
        let updateCategoryModal;
        let addModel;

        if (modal) {
                modal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                categoryId = button.getAttribute('data-category-id');
                console.log(categoryId);
            });
        }
         function handleChange(e) {

            e.preventDefault();
            let url = "";
            if (e.target.getAttribute('data-name') == "product") {


                url = "./pages/Products.php"
            } else if (e.target.getAttribute('data-name') == "category") {
                url = "./pages/category.php"


            } else {
                url = "./pages/customer.php"

            }
            let xml = new XMLHttpRequest();
            xml.onload = () => {
                document.getElementById("sec").innerHTML = xml.responseText;
                const modal = document.getElementById('exampleModal2');

                if (modal) {

                    modal.addEventListener('show.bs.modal', function(event) {
                        console.log(":cool");
                        const button = event.relatedTarget;
                        categoryId = button.getAttribute('data-category-id');
                        console.log(categoryId);

                    });
                }

            }
            xml.open("GET", url);
            xml.send()

        }
        function handleSubmit(e) {
            e.preventDefault();
            const formInput = document.getElementsByClassName("form-control");
            const formFileInput = document.getElementsByClassName("form-control-file");
            let productFromData = new FormData();

            for (i = 0; i < formInput.length; i++) {
                productFromData.append(formInput[i].id, formInput[i].value)
                console.log(formInput[i].id, formInput[i].value);
            }
            for (i = 0; i < formFileInput.length; i++) {
                if (formFileInput[i].classList.contains("form-meta")) {

                    for (j = 0; j < formFileInput[i].files.length; j++) {

                        productFromData.append(formFileInput[i].id + "[]", formFileInput[i].files[j])
                    }
                } else {
                    productFromData.append(formFileInput[i].id, formFileInput[i].files[0])
                }

            }
            let xml = new XMLHttpRequest();
            xml.onload = () => {
                let res = JSON.parse(xml.responseText);

                if (res.status) {
                    onClose('exampleModal')
                    document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                    let xml = new XMLHttpRequest();
                    xml.onload = () => {

                        document.getElementById("sec").innerHTML = xml.responseText;
                        document.getElementById("success-msg").innerHTML = "product added successfully"
                        success.show();

                    }
                    xml.open("GET", "./pages/Products.php");
                    xml.send()
                }
            }
            xml.open("post", "controler/addProduct.php");
            xml.send(productFromData);

        }

        function handleAddCategory(e, type) {
            e.preventDefault();
            e.stopPropagation();
            let formData = new FormData();
            formData.append("type", type);
            if (type == "category") {
                formData.append("title", document.getElementById("category").value)
            } else {
                formData.append("categoryid", categoryId)
                formData.append("title", document.getElementById("subcategory").value)
            }
            let xml = new XMLHttpRequest();
            xml.onload = () => {
               
                let res = JSON.parse(xml.responseText);

                if (res.status) {

                    onClose("exampleModal");
                    onClose("exampleModal2");
                    // document.getElementById("exampleModal").classList.remove("show");
                     document.getElementsByClassName("modal-backdrop ")[0].remove();
                    // document.getElementById("exampleModal2").classList.remove("show");
                    // document.getElementById("exampleModal2").style.display = "none";
                    // document.body.classList.remove("modal-open");
                    // document.body.style = '';

                    let xml = new XMLHttpRequest();
                    xml.onload = () => {

                        document.getElementById("sec").innerHTML = xml.responseText;
                         document.getElementById("success-msg").innerHTML = "category added successfully"
                        success.show();

                    }
                    xml.open("GET", "./pages/category.php");
                    xml.send()
                }
            }
            xml.open("POST", "controler/addCategory.php");
            xml.send(formData)

        }

        function onClose(id) {
           

            document.getElementById(id).classList.remove("show");
            document.getElementById(id).style.display = "none";

            document.body.classList.remove("modal-open");
            document.body.style = '';

        }

        function handleDeletePopup(id, name, type, e) {       
            e.stopPropagation();
            const existingModal = document.getElementById("deleteModal");
            if (existingModal) existingModal.remove();
            const div = document.createElement('div');
            div.innerHTML = `
             <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModal" aria-hidden="false">
                  <div class="modal-dialog modal-dialog-centered">
                           <div class="modal-content">
                                  <div class="modal-header">
                                        <h1 class="modal-title fs-5" >Delete ${type} ${name}</h1>
                                        <button type="button" class="btn-close" onclick="onClose('deleteModal')" data-bs-dismiss="modal" aria-label="Close"></button>
                                  </div>
                                 <div class="modal-body">
                                          Confirme you want to delete ${type}  ${name}
                                </div>
                               <div class="modal-footer">
                                       <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                       <button type="button" class="btn btn-danger" onclick="handleDelete('${id}','${type}')">Confirm</button>
                                </div>
                            </div>
                    </div>
            </div>`;
            document.body.append(div);
            document.getElementById("deleteModal").classList.add("show");
            document.getElementById("deleteModal").style.display = "block";
        }

        function handleDelete(id, type) {
           
            let formData = new FormData();
            const xml = new XMLHttpRequest();
            xml.onload = () => {

                let res = JSON.parse(xml.responseText);

                if (res.status) {
                    onClose('deleteModal');
                    let get = new XMLHttpRequest();
                    let url;

                    xml.onload = () => {
                        document.getElementById("sec").innerHTML = xml.responseText;
                        document.getElementById("success-msg").innerHTML = type == "product" || type == "all" ? "product deleted successfully" : "category deleted successfully"   
                        success.show();
                    }
                    if (type == "product" || type == "all") {
                        url = "./pages/Products.php"
                    } else {
                        url = "./pages/category.php"

                    }
                    xml.open("GET", url);
                    xml.send();
                }
            }

            if (type == "product") {
                xml.open("GET", `controler/deleteProduct.php/?id=${id}`);

            } else if (type == "all") {
                xml.open("POST", `controler/deleteProduct.php/`);
                formData.append("items", JSON.stringify(selectedItems));
            } else if (type == "all selected category") {

                xml.open("POST", `controler/deleteCategory.php/`);
                formData.append("items", JSON.stringify(selectedItems));

            } else {
                xml.open("GET", `controler/deleteCategory.php/?id=${id}&&type=${type}`);

            }
            xml.send(formData);
        }


        function hanldeMultiSelect(e) {
            e.cancelBubble = true;
            e.stopPropagation();
            if (e.target.checked) {
                selectedItems.push(e.target.value);
            } else {
                selectedItems = selectedItems.filter((item) => {
                    return item != e.target.value;
                })
            }
            console.log(selectedItems);

        }

        function assignManagerPopUp(id, name, type) {
            const existingModal = document.getElementById("deleteModal");
            if (existingModal) existingModal.remove();
            const div = document.createElement('div');
            div.innerHTML = `
                <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModal" aria-hidden="false">
                        <div class="modal-dialog modal-dialog-centered">
                             <div class="modal-content">
                                   <div class="modal-header">
                                            <h1 class="modal-title fs-5" >${type} ${name} ${type == "assign" ? "as Manager" : ""}</h1>
                                            <button type="button" class="btn-close" onclick="onClose('deleteModal')" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                            Confirme you want to ${type} ${name} ${type == "assign" ? "as Manager" : ""}
                                    </div>
                                    <div class="modal-footer">
                                          <button type="button" class="btn btn-danger" onclick="handleAssignDelete('${id}','${type}')">Confirm</button>
                                    </div>
                                </div>
                     </div>
                </div>`;
            document.body.append(div);
            document.getElementById("deleteModal").classList.add("show");
            document.getElementById("deleteModal").style.display = "block";
        }

        function handleAssignDelete(id, type) {
            let xml = new XMLHttpRequest();
            xml.onload = () => {
                let res = JSON.parse(xml.responseText);
                if (res.status) {
                    onClose("deleteModal");
                    let get = new XMLHttpRequest();


                    xml.onload = () => {
                        document.getElementById("sec").innerHTML = xml.responseText;
                        document.getElementById("success-msg").innerHTML = type == "assign" ? "manager assigned successfully" : "user deleted successfully"
                        success.show();
                        
                    }
                    xml.open("GET", "./pages/customer.php");
                    xml.send();
                }
            }
            xml.open("GET", `./controler/handleUserRole.php/?id=${id}&&type=${type}`);
            xml.send();

        }

        function getProduct(id) {
            let xml = new XMLHttpRequest();
            xml.onload = () => {           
                let res = JSON.parse(xml.responseText);
                updateModal = new bootstrap.Modal(document.getElementById("updateModal"))
                updateModal.show();

                for (const key in res) {

                    if (res[key]) {

                        if (key == "thumbnail") {
                            document.getElementById("thumb-img").src = "/upload/" + res[key];
                        } else if (key == "other-image") {
                            document.getElementById("img-container").innerHTML = "";
                            res[key].forEach(element => {
                                let img = document.createElement("img");
                                img.style.width = "10%";
                                img.style.height = "10%";
                                img.src = "/upload/" + element;

                                document.getElementById("img-container").append(img);
                            });
                        } else {
                            if (key == "category") {
                                
                                handleCategoryChange(`${res[key]}`);
                            }
                            document.getElementById("update" + key).value = res[key];
                        }
                    }
                }
            }
            xml.open("GET", `./controler/getProdut.php/?id=${id}`);
            xml.send();
        }

        function updateProduct(e) {
            e.preventDefault();
            const formInput = document.getElementsByClassName("update-control ");
            const formFileInput = document.getElementsByClassName("update-control-file");
            let productFromData = new FormData();
            productFromData.append("id", document.getElementById("updateproduct-id").value);

            for (i = 0; i < formInput.length; i++) {
                productFromData.append(formInput[i].id, formInput[i].value)
            }
            for (i = 0; i < formFileInput.length; i++) {
                if (formFileInput[i].files.length > 0) {
                    if (formFileInput[i].classList.contains("form-meta")) {

                        for (j = 0; j < formFileInput[i].files.length; j++) {

                            productFromData.append(formFileInput[i].id + "[]", formFileInput[i].files[j])
                        }
                    } else {
                        productFromData.append(formFileInput[i].id, formFileInput[i].files[0])
                    }
                }

            }


            let xml = new XMLHttpRequest();
            xml.onload = () => {
                console.log((xml.responseText));
                let res = JSON.parse(xml.responseText);

                if (res.status) {

                    updateModal.hide();
                    let xml = new XMLHttpRequest();
                    xml.onload = () => {

                        document.getElementById("sec").innerHTML = xml.responseText;
                        document.getElementById("success-msg").innerHTML = "product updated sucessfully";
                        success.show();
                        

                    }
                    xml.open("GET", "./pages/Products.php");
                    xml.send()
                }
            }
            xml.open("post", "controler/updateProduct.php");
            xml.send(productFromData);
        }


        function handleCategoryChange(e) {
            console.log(e);

            let catid = e;
            let xml = new XMLHttpRequest();
            xml.onload = () => {
                document.getElementById("subcategory").innerHTML = xml.responseText;
                document.getElementById("updatesubcategory").innerHTML = xml.responseText;
            }
            xml.open("GET", "./controler/getSubCategory.php/?id=" + catid);
            xml.send();

        }

        function exportProduct(e) {
            let xml = new XMLHttpRequest();
            xml.onload = () => {
                const modal = new bootstrap.Modal(document.getElementById("export"));
                modal.show();
            }
            xml.open("GET", "./controler/export.php");
            xml.send();
        }

        function updateCategory(e, id, name, type) {

            const existingModal = document.getElementById("updateModal");
            if (existingModal) existingModal.remove();

            const div = document.createElement('div');
            div.innerHTML = ` 
                <div class="modal fade" id="updateModal" tabindex="-1" aria-labelledby="deleteModal" aria-hidden="false">
                        <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" >update ${type} </h1>
                                        <button type="button" class="btn-close" onclick="onClose('updateModal')" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                         <form onsubmit="handleUpdateCategory(event,'category')">
                                                <div class="form-group my-2">
                                                      <label for="category">${type}  Name:</label>
                                                      <input type="text" class="form-control" id="upcategory" placeholder="Category name" value="${name}" required>
                                                </div>
                                                <div class="modal-footer">
                                                     <button type="submit" class="btn btn-primary" onclick="handleUpdateCategory(event,'${id}','${type}')">Update</button>
                                                 </div>
                                         </form>
                                    </div>       
                                </div>
                         </div>
                </div>`;

            document.body.append(div);
            document.getElementById("updateModal").classList.add("show");
            document.getElementById("updateModal").style.display = "block";


        }

        function handleUpdateCategory(e,id, type) {

            e.preventDefault();
            let catName = document.getElementById("upcategory").value

            console.log(catName);

            const xml = new XMLHttpRequest();
            xml.onload = () => {
                let res = JSON.parse(xml.responseText);

                if (res.status) {
                    onClose("updateModal");
                    let xml = new XMLHttpRequest();
                    xml.onload = () => {

                        document.getElementById("sec").innerHTML = xml.responseText;
                        document.getElementById("success-msg").innerHTML = "category updated sucessfully";
                        success.show();

                    }
                    xml.open("GET", "./pages/category.php");
                    xml.send()
                }
            }
            xml.open("GET","./controler/updateCategory.php/?id="+id+"&&type="+type+"&&value="+catName);
            xml.send();

        }

        function selectAll(){

            let inputs = document.getElementsByClassName("form-check-input");

            for (let i = 0; i < inputs.length; i++) {
                    inputs[i].checked = true;
                    selectedItems.push(inputs[i].value)
            }

        }
    </script>
</body>

</html>