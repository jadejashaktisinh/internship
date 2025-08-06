// //String

let str = "string"
let str2 = 'string'


console.log(str.slice(2));

// let backticks = `string with variables ${str ,str2}`

// console.log("length :",str.length);
// console.log("chars :",str[0]);
// //last char
// console.log("chars :",str[str.length-1]);

// //iterate through String
// for(let char of str){
//     console.log(char);
// }

// //// Numberrs


// let num = 109290;

// console.log(Math.floor(3.5));
// console.log(Math.ceil(3.5));
// console.log(Math.round(3.5));
// console.log(isNaN(NaN));

//array

// let arr = ["array","of","anything",1,2];
// let arr2 = ["second","array"];

// console.log(arr.slice(1,3));
// console.log(arr.splice(1,2));
// console.log(arr.concat(arr2));

// arr.forEach((ele)=>{
//         console.log(ele);
        
// })

// console.log(arr.indexOf("anything"));

//Date

// let date = new Date();

// console.log(date.getFullYear(),date.getMonth(),date.getDay());
        
//Object
// let nm = "date"

// let obj = {
//     "some foo":"this is foo",
//     name:"shakti",
//     age:18,
//     [nm]:date,
//     showAge: function(){
//         console.log("name is "+this.name+" age is "+this.age+" date is "+this[nm]);
//      }
// }
// obj.showAge();
// const keys = Object.keys(obj);
// console.log(keys);

// const values = Object.values(obj);
// console.log(values);

// const entries = Object.entries(obj);
// console.log(entries);

// let  outside = {
//     inside:{
//         namehh:"inside",
//         msg:"this is inside"
//     },
//     nassme:"outisde",
//     msg:"this is outisde"
// }

// console.log(outside)

//destucturing

// let [e1,e2,e3] = [1,2,3];
// console.log(e1,e2,e3);


let descObj = {
    _some:"some prop",
    get some(){
        return this._some
    },
    set some(val){
        this._some = val
    }
}
Object.defineProperty(descObj,"added",{
        value:"some added",
        enumerable:true
        
})
console.log(descObj.some);
descObj.some = "change"
console.log(descObj.some);
