export class Admin {

    addEmployee(value, table) {
        $.post("../includes/addEmployee.php", value, function (response) {
            let data = JSON.parse(response);
            console.log(response);

            if (!data.status) {

                Swal.fire("Eror!", data.error, "error");
            } else {

                Swal.fire("Saved!", "Employee added successfully", "success");
                table.ajax.reload(null, false);
            }
        });
    }
    updateEmployee(id, table) {
        $.get("../includes/getEmploye.php", { id: id }, function (res) {

            let EmployeeData = JSON.parse(res).data

            console.log(EmployeeData[0].name);

            Swal.fire({
                title: 'update Employee',
                html: `
                                     <form id='update-employee'>
                                         <input id="name" name="name" class="swal2-input w-75" placeholder="Name" value='${EmployeeData[0].name}'>
                                         <input id="email" name="email" class="swal2-input w-75" placeholder="Email" type="email" value='${EmployeeData[0].email}'>
                                       
                                         <select id="gender" name="gender" class="swal2-input my-3 w-75" >
                                             <option value="" disabled selected>Select Gender</option>
                                             <option value="Male">Male</option>
                                             <option value="Female">Female</option>

                                         </select><br>

                                         <select id="department" name="department" class="swal2-input mb-3 w-75" >
                                             <option value="" disabled selected>Select Department</option>
                                            
                                         </select><br>

                                         <select id="designation" name="designation" class="swal2-input w-75">
                                             <option value="" disabled selected>Select Designation</option>
                                             
                                         </select>
                                         <input id="salary" name="salary" class="swal2-input w-75" placeholder="Salary" type="number" min="0" value='${EmployeeData[0].salary}'>
                                     </form>
                                    `,
                confirmButtonText: 'update',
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

                            $("#designation").append(`<option value=${element.id}>${element.title}</option>`)

                        });
                        $("#gender").val(EmployeeData[0].gender)
                        $("#department").val(EmployeeData[0].department_id)
                        $("#designation").val(EmployeeData[0].designation_id)

                    })
                    $("#update-employee").validate({
                        rules: {
                            name: {
                                required: true
                            },
                            email: {
                                required: true,
                                email: true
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
                    if (!$('#update-employee').valid()) {
                        return false;
                    }
                    return {
                        id: EmployeeData[0].id,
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


                    $.post("../includes/updateEmployee.php", result.value, function (response) {


                        Swal.fire("Updated!", "Employee Updated successfully", "success");
                        table.ajax.reload(null, false);

                    });

                }
            });
        })
    }
    deleteEmployee(id, table) {
        $.get("../../includes/deleteEmployee.php", { id: id }, function () {
            Swal.fire("Deleted!", "Employee Deleted successfully");
            table.ajax.reload(null, false);

        })
    }

    getGenderData() {
        return new Promise((resolve, reject)=>{

            $.get("../../includes/getGenderData.php", function (res) {
                try {
                    let data = JSON.parse(res);
                    resolve(data);
                } catch (e) {
                    reject(e);
                }
        })
        })

       
    }
    getDepartmentEmploye() {
        return new Promise((resolve, reject)=>{

            $.get("../../includes/getDepartmentEmploye.php", function (res) {
                 try {
                    let data = JSON.parse(res);
                    resolve(data);
                } catch (e) {
                    reject(e);
                }
            })
        })
    }

    getDesignationEmploye() {
        return new Promise((resolve, reject) => {
            $.get("../../includes/getDesignationEmploye.php", function (res) {
                try {
                    let data = JSON.parse(res);
                    resolve(data);
                } catch (e) {
                    reject(e);
                }
            }).fail(reject);
        });

    }

    approveLeave(id){
        $.post("../../includes/handleLeave.php",{id:id,type:"Approved"},function () {
            
                
                      Swal.fire("approve", "approve", "success");
          })
    }
    declineLeave(id){
        $.post("../../includes/handleLeave.php",{id:id,type:"Declined"},function () {
                                  Swal.fire("decline!", "declined", "error");

          })
    }
}
