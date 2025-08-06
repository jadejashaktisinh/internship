$(document).ready(function () {
      
      $("#show").on("click",function(){
            $("h1").show()
      })
       $("#hide").on("click",function(){
            $("h1").hide()
      })
       $("#toggle").on("click",function(){
            $("h1").toggle()
      })

      $(".text").hide()
      $(".btn").on("click",function () {
      
              
               $(this).next().delay(500).slideToggle()
            
      })
      
      $(".btn:odd").trigger("click")
    
      // $("a").eq(0)[0].click()
      
    //   $("a").eq(0).trigger("click")
}); 