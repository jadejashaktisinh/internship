import { Admin } from "./classes/Admin.mjs";


function loadLeave(){
    
   let leaveTable = $("#leave").DataTable({
        ajax:"../includes/getLeave.php",
        columns: [{
            data: "id"
        },
        {
            data: "name"
        },
        {
            data: "department_name"
        },
        {
            data: "title"
        },
        {
            data: "reason"
        },
        {
            data:"status"
        },
        {
            data: "date"
        },
        {
            data: null,
            render: function (data, type, row) { 
                    return `
                    <button class='btn btn-success btn-approve'  data-id='${row.att_id}'>Approve</button>
                    <button class='btn btn-danger btn-decline' id="delete" data-id='${row.att_id}'>Decline</button>
                    `
            }
        },
        ],
        initComplete:function(){
            let admin = new Admin();
$("#leave").on("click", ".btn-approve", function () {
    admin.approveLeave($(this).data("id"));
    $("#leave").DataTable().ajax.reload(null, false);
});

$("#leave").on("click", ".btn-decline", function () {
    admin.declineLeave($(this).data("id"));
    $("#leave").DataTable().ajax.reload(null, false);
});
        }
    })

}
export default loadLeave;