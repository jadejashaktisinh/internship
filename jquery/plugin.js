$.fn.accordion = function () {

    $(this).on("click", function () {
        $(this).next().next().slideToggle();
    })

}

$.fn.type = function animate() {

        let el = this;
        
        $(el).animate({
            width: "100%"

        }, 3500, function () {

            $(el).animate({
                width: "0%"

            }, 3500,function () { el.type() })
        })
    
}

$.fn.vlidate = function(){
        
}