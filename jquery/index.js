
$(document).ready(function () {





    $("#btn").click(function () {
        $(this).toggleClass("someClass");
        // $(this).before("before");
        // $(this).after("after");

        let p = document.createElement("p");
        p.innerHTML = "p added";
        // $(".sec[data-attr=active]").append(p);
        $(".sec:first").append(p);

        $("#display").css("color", "red")
    });

    console.log($(".sec").attr("data-attr"));
    console.log($(".sec").attr("data-set","set"));
    console.log($(".sec").attr("data-set"));

    $("#data").data("somedata", "what-is-this")
    $("#data").data("div", $(".sec[data-attr=active]"));

    console.log($("#data").data("div").append("<p>this is appened via data </p>"));

    console.log($("#data").data("looks", "good").data("div"));





    console.log($(".parent #id h1").html());
    console.log($("#btn").addClass("someClass"));

    $("#sel").change(function () {
        let txt = $("#display").text()
        $("#display").text(txt.slice(0, txt.length - 1) + $(this).val());
    });
    
    // $("#input").change(function () { 
    // console.log($(this).val());
    // });

    $("#input").data("e", "active");
    function some() {
        $("#display").text($(this).val() + $("#sel").val());
        $(this).data("e", "active");

    }
    $("#input").on("input", some)

    $("#stop").on("click", function () {
       
        console.log($("#input").data("e"));
        
        if ($("#input").data("e") != "active") {

            console.log("active");
            
            $("#input").on("input", some)
            $(this).text("stop display");
        } else {
            console.log("inactive");
            
            $("#input").off("input",some);
            $("#input").data("e", "inactive")
            $(this).text("start display");
        }


    });

    console.log($("." + $("#parent1").prev()[0].className));
    // console.log($("#parent1").next());
    // console.log($("#parent1 .sibling2").prev());
    // console.log($("#parent1 .sibling2").next());


    $(".parent").on("click",function(){
        alert("clicked");
    })
    $("#adder").append($("<p>added with string</p>"))

    let delted ;
    $("#delete").click(function(){
        //   delted = $(".parent").remove();
        
         delted =  $(".parent").detach();        
        
    })
    $("#adddel").click(function () {
                $("body").append(delted[0])
      })


});     