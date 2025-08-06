$(document).ready(function () {

        let drag = false;
        $("body").on("mousemove",function(e){

                if(drag){

                    console.log(e.pageX);
                    
                    // $(".box").css({top:e.pageY,left:e.pageX})
                    $(".box").animate({
                        top:e.pageY,
                        left:[e.pageX,"swing"],
                        
                    },3)
                }
                
        })

        $(".box").on("mousedown",function () { 

           drag = true
           console.log(drag);
           
         })
         $(".box").on("mouseup",function () { 
           drag = false
           console.log(drag);
           
         })
});