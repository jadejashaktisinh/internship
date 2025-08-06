function someFoo(a,b,c){
        console.log("some foo",this.namr,a,b,c);
        
}
let obj = {
    namr:"nae",
    
}
someFoo.apply(obj,[10,20,30])
// let foo = someFoo.bind(obj);
// foo(10,20,30)