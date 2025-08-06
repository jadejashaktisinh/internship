let outer  = "this is outter";


function outerFoo(){ //now outer environment have two properties outer and outerFoo

        //this is inner lexical env of outerFoo
        let inner = "this is inner";

        return function(){//now inner env have two properties innner and the function
                console.log(outer + " " +inner)
        }
}

 outerFoo()();

