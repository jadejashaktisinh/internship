import { Admin } from "./classes/Admin.mjs"

function foo() {
   

        var table = $('#myTable').DataTable({

            processing: true,
            serverSide: true,
            ajax: {
                url: "../includes/getEmploye.php/?type=all",
                type: "POST",
                data: function (d) {
                    d.department_id = $('#deparment-select').val();
                    d.designation_id = $('#designation-select').val();
                }
            },
            columns: [{
                data: "id"
            },
            {
                data: "name"
            },
            {
                data: "email"
            },
            {
                data: "department_name"
            },
            {
                data: "title"
            },
            {
                data: "salary"
            },
            {
                data: null,
                render: function (data, type, row) {



                    return `
                    <button class='btn btn-update btn-secondary'  data-id='${row.id}'>Update</button>
                    <button class='btn btn-delete btn-danger' id="delete" data-id='${row.id}'>Delete</button>
                    `

                }
            },
            ],
            "createdRow": function (row, data, dataIndex) {

                $(row).attr('data-row-id', data.id);

                $(row).on("click", function (e) {


                    if (e.target.tagName != "BUTTON") {

                        window.location.href = "http://localhost:8000/dashboard/employee/?id=" + data.id
                    }
                })
            },
            initComplete: () => {
                $.get("../includes/getRole.php", function (res) {
                    if (res != "Admin") {
                        table.columns(6).visible(false)
                    }
                })
            }

        });


        $("#add-employe").on("click", function () {
            Swal.fire({
                title: 'Add Employee',
                html: `
                                     <form id='add-employee'>
                                         <input id="name" name="name" class="swal2-input" placeholder="Name">
                                         <input id="email" name="email" class="swal2-input" placeholder="Email" type="email">
                                         <input id="password" name="password" class="swal2-input" placeholder="Password" type="password">

                                         <select id="gender" name="gender" class="swal2-input my-3">
                                             <option value="" disabled selected>Select Gender</option>
                                             <option value="Male">Male</option>
                                             <option value="Female">Female</option>

                                         </select><br>

                                         <select id="department" name="department" class="swal2-input mb-3">
                                             <option value="" disabled selected>Select Department</option>
                                            
                                         </select><br>

                                         <select id="designation" name="designation" class="swal2-input">
                                             <option value="" disabled selected>Select Designation</option>
                                             
                                         </select>
                                         <input id="date" name="date" class="swal2-input" placeholder="Joinin date">
                                         <input id="salary" name="salary" class="swal2-input" placeholder="Salary" type="number" min="0">
                                     </form>
                                    `,
                confirmButtonText: 'Add',
                focusConfirm: false,
                showCancelButton: true,
                didOpen: () => {

                    $("#date").datepicker()
                    $.get("../includes/getDeprtAndDesi.php", function (res) {

                        let data = JSON.parse(res);

                        data.department.forEach(element => {

                            $("#department").append(`<option value=${element.id}>${element.name}</option>`)

                        });
                        data.designation.forEach(element => {
                            console.log(element);
                            $("#designation").append(`<option value=${element.id}>${element.title}</option>`)

                        });

                    })
                    $("#add-employee").validate({
                        rules: {
                            name: {
                                required: true
                            },
                            email: {
                                required: true,
                                email: true
                            },
                            password: {
                                required: true,
                                minlength: 6
                            },
                            gender: {
                                required: true
                            },
                            department: {
                                required: true
                            },
                            designation: {
                                required: true
                            },
                            salary: {
                                required: true,
                                number: true,
                                min: 0
                            }
                        },
                        errorPlacement: function (error, element) {

                            Swal.showValidationMessage(error.text());
                        }
                    });
                },
                preConfirm: () => {
                    if (!$('#add-employee').valid()) {
                        return false;
                    }
                    return {
                        name: $('#name').val(),
                        email: $('#email').val(),
                        password: $('#password').val(),
                        gender: $('#gender').val(),
                        department: $('#department').val(),
                        designation: $('#designation').val(),
                        salary: $('#salary').val(),
                        date: $('#date').val()
                    };
                }
            }).then((result) => {
                if (result.isConfirmed && result.value) {
                    console.log("Employee Data:", result.value);


                    let admin = new Admin();
                    admin.addEmployee(result.value, table)

                }
            });
        })

        $('#myTable tbody').on('click', '.btn-update', function (e) {
            e.stopPropagation();
            const id = $(this).data('id');
            console.log("Update ID:", id);
            let admin = new Admin();
            admin.updateEmployee(id, table);


        });

        $('#myTable tbody').on('click', '.btn-delete', function (e) {
            e.stopPropagation();
            const id = $(this).data('id');
            console.log("Delete ID:", id);

            Swal.fire({
                title:"confrimt deleet",
                text:"do you want to delete this user",
                icon:"question",
                showCloseButton: true,
                showCancelButton: true,
                }).then((res)=>{

                    if(res.isConfirmed){
                        let admin = new Admin();
                        admin.deleteEmployee(id, table);
                        console.log("deleted");
                    }
                
                })

            

        });

        $(".dt-search").prepend($("#selection")).css({
            display: "flex",
            alignItems: "center"
        });
        $("#deparment-select").on("change", function () {
            let val = $(this).val()
            table.column(3).search(val === '' ? '' : '^' + val + '$', true, false).draw();
        })
        $("#designation-select").on("change", function () {
            console.log(table.column(4).data().toArray())
            let val = $(this).val()

            table.column(4).search(val === '' ? '' : '^' + val + '$', true, false).draw();
        })
    
}
foo()
export default foo;