export default class Employee{


    clockIn(){

        
        
        if(localStorage.getItem("attendanceId")){
             $.post("../includes/handleClock.php",{
                            clockin:new Date().toLocaleTimeString('en-GB', { hour12: false }),
                             id:localStorage.getItem("attendanceId")
                            },function(res){
                
              
                
            })

        }else{
            $.post("../includes/handleClock.php",{clockin:new Date().toLocaleTimeString('en-GB', { hour12: false })},function(res){
                
             
                
                localStorage.setItem("attendanceId",JSON.parse(res).id)
                
            })
        }
    }
    clockOut(){
             $.post("../includes/handleClock.php",
                         {
                            clockout:new Date().toLocaleTimeString('en-GB', { hour12: false }),
                            id:localStorage.getItem("attendanceId")
                         },
                         function(res){
                                console.log(res);
                                
                        }
                      )
    }
    leave(){
          $.post("../includes/applyleave.php",{date:$("#date").val(),reason:$("#reason").val()},function(res){

                let data = JSON.parse(res);
                if(!data.status){
                    Swal.fire("Error", data.msg, "error");
                    $("#date").val("")
                    $("#reason").val("")
                }else{

                    Swal.fire("Send", "Employee Leave added successfully", "success");
                    $("#date").val("")
                    $("#reason").val("")
                }

                        
                })
    }
}