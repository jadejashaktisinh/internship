
let mixin = {
    sayHi(){
        console.log("hi",this.name);
        
    },
    sayBy(){
        console.log("bye",this.name);
        
    },

}

class SomeClass{
    
       name = "some name"
       static pro = 0;
       static stMethod(){
            this.pro++;
            console.log("sttaic",this.pro);
            
       }
        saySome(){
            console.log("said something",this.name)
        }
}
class Child extends SomeClass{

}
Object.assign(SomeClass.prototype,mixin);
let obj = new SomeClass();
obj.sayHi();
obj.sayBy();
SomeClass.stMethod();
SomeClass.stMethod();
SomeClass.stMethod();
Child.stMethod();
    
console.log(obj instanceof SomeClass);


// class SomeArray extends Array{
//             isEmpty =  this.length === 0
        
// }
// let arr = new SomeArray()
// console.log(arr.isEmpty);

// console.log(arr);

// let len  = arr.length + 10
// for (let i = 0; i <= len; i++) {
//     console.log( arr.length);
    
//         arr[i] = i;  
// }
// console.log(arr);
