
// //recursiion 

// function rec(n){
//     if(n == 1){
//             return 1;
//     }
//     return n + rec(n-1)
    
// }

// console.log(rec(10));
// console.log(eval("1+2+3+4+5+6+7+8+9+10"));

// //clouser 

// let fullouter = "full outer"
// function outer(some){
//         let outer = "outer"
//        return  function inner(){
//                 console.log("somme",some);
                
//         }
// }

// outer(100)();

// //function apply call bind diffrance between ()=>{} and function(){}
// let foo = ()=>{
//     console.log("this is foo",this.name);
    
// }
// let simpleFoo = function(){
//     console.log("thi is simle foo",this.name);
    
// }
// let obj = {
//     name:"masa",
//     someFoo:null,
//     someFoo2:null
// }

// obj.someFoo = foo;
// obj.someFoo2 = simpleFoo;

// obj.someFoo();
// obj.someFoo2();

// foo.call(obj);
// simpleFoo.call(obj);
// foo.apply(obj);
// simpleFoo.apply(obj);
// let newFoo = foo.bind(obj);
// let newFoo2 = simpleFoo.bind(obj);
// newFoo();
// newFoo2();

// //rest perams and spread operator

// function restFoo(...args){
//         console.log(args);
//         console.log(arguments); //access argument of function this not work with ()=>{} arow function
        
// }
// let arr = ["this","is","aray","passed","as","argmuemnt","with","spread"];

// restFoo(...arr);

// //iife imidiate funciton call
// (async ()=>{
//     console.log("called imidetialy");
    
// })()//can be done with ()=>{} arrow function and aysnc() functions

// //  hoisting

// hositedVar2 = "hoisted Var assigned before intialized"
// hoistedFoo();

// function hoistedFoo(){
//     console.log("hoisted function",
//         //hositedLet, //thorw error
//        // hositedConst, //throw error
//         hositedVar, // wont throw error but can be undefined
//         hositedVar2, // wont throw error but can be undefined
//     );
    
// }
// let hositedLet = "hoisted let"
// const hositedConst = "hoisted const"
// var hositedVar = "hoisted Var"
// var hositedVar2;

// //function expression

// let expression = ()=>{ //can be function(){} or async function
//     return "this is fuction exprestion"
// }
// console.log(expression);

// //getter and setter in object

// let getset={
//     pro:null,
//     get pro(){
//         return this._pro;
//     },
//     set pro(val){
//         let values = val + " user entered values"
//         this._pro = values 
//      //       with more custome logic
//     }
// }
// getset.pro = "setted"
// console.log(getset.pro);
// //property Descriptors 

// let descObj = {
//     name:"some nm",
//     age:18
// }
// console.log(Object.getOwnPropertyDescriptors(descObj));
// console.log(Object.getOwnPropertyDescriptor(descObj,"name"));
// Object.defineProperty(descObj,"added",{
//     value:"added",
//     enumerable:true,
//     writable:false,
//     configurable:true
// })
// console.log(descObj);

// //property and inheritance  

// let parentObj = {
//     showMsg(){
//         console.log("this is parent object");
        
//     }
// }
// let childObj = {
//     __proto__:parentObj, // be done this way to
//     show(){
//             console.log("this is child object");

//         }
// }
// // childObj.__proto__ = parentObj; //another way
// Object.assign(childObj,parentObj); //or this way
// childObj.show()
// childObj.showMsg()

// //class and inheritance

// let mixin = {
//         sayHi(){
//                 console.log(this.name,"said hii");
                
//         },
//          sayBye(){
//                 console.log(this.name,"said Byee");
                
//         }
// };
// class Parent{

//          name ="parent"
//          _age = 40;
//          #salary = 10000000
//          static getName(){
//             return this.name
//          }
//          get salary(){
//             return this.#salary
//          }
//          set salary(sal){
//             this.#salary = sal
//          }

//          showData(){
//                 console.log(this.name,this._age,this.#salary);                
//          }

// }
// class Child extends Parent{
//     name = "child"
//     _age = 16
//     checkData(){
//         super.showData();
//     }
// }
// Object.assign(Parent.prototype,mixin)
// console.log(Child.getName());

// let classObj = new Child();
// classObj.sayHi();
// classObj.showData();
// classObj.checkData();
// classObj.sayBye();

// //callback

// function reduser(arr = [],callback){

//         let redeused = 0;
//         for (let i = 0; i < arr.length; i++) {

//                  redeused  = callback(redeused,arr[i])
              
                
            
//         }
//         return redeused
// }

// let redueArr = [1,2,3,4,5,6];

// let redeusedEle = reduser(redueArr,(ele1,ele2)=>{
//         return ele1 +ele2;
// })

// console.log(redeusedEle);

// //working with promise and chaining

// let promise = new Promise((res,rej)=>{
//     fetch("http://localhost:3000/",{
//         method:"GET"
//     }).then(async respone => {
//        let data = await respone.json();
    
//        if(data.status){
//             res(new Promise((res,rej)=>{
//                 res(data.msg)
//             }))
//        }else{
//              rej(new Promise((res,rej)=>{
//                     rej(data.msg)
//             }))
//        }
        
//     })
// })

// promise.then((data)=>{
//         console.log(data + "1");
//         return data
// }).then((data)=>{
//         console.log(data + "2");
        
// }).catch(e=>{console.log(e + " error");
// })
// //async/await
// ( async ()=>{
//     try{

//         let res = await fetch("http://localhost:3000/",{
//         method:"GET" });

//         let data = await res.json();

//         if(!data.status){
//             throw new Error("error occured");
//         }else{
//             console.log("sucess",data.msg);
            
//         }
//     }catch(e){
//         console.log(e.message + " error ");
        
//     }
// })()

//destructring

// let [e1,e2] = ["hello","cooking"];
// let {o1} = {o1:"some",o2:19};

// console.log(e1,e2);
// console.log(o1);

//option chaining and null coalescing

let optional = {
    name:"some",
    age:199,
}
console.log(optional?.someother);
console.log(optional.someother ?? "noooo");
