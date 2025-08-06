// //string functions

// const text = "this is string";
// console.log(text);
// const upper = text.toUpperCase();
// const lower = text.toLowerCase();
// console.log(upper,lower);

// const includesScript = text.includes("Script");
// console.log(includesScript);

// const sliced = text.slice(7, 17);
// console.log(sliced);

// const replaced = text.replace("string", "some");
// console.log(replaced);

// //numbers

// const numbers = [5, 2, 9, 1, 7];

// const sorted = numbers.sort((a, b) => a - b);
// console.log(sorted);
// const reversed = [...numbers].reverse();
// console.log(reversed);

// const filtered = numbers.filter(n => n > 3);
// console.log(filtered);

// const mapped = numbers.map(n => n * 2);
// console.log(mapped);

// const reduced = numbers.reduce((sum, n) => sum + n, 0);
// console.log(reduced);

// const now = new Date();
// const year = now.getFullYear();
// const month = now.getMonth();
// const day = now.getDate();

// console.log(now , year,month,day);

 const obj = { name: "Alice", age: 25 };
// const keys = Object.keys(obj);
// console.log(keys);

// const values = Object.values(obj);
// console.log(values);

// const entries = Object.entries(obj);
// console.log(entries);


// const rand = Math.random();
// console.log(rand);

// const rounded = Math.round(4.7);
// console.log(rounded);

// const floored = Math.floor(4.7);
// console.log(floored);

// const ceiled = Math.ceil(4.1);
// console.log(ceiled);

// const max = Math.max(1, 5, 3);
// const min = Math.min(1, 5, 3);
// console.log(max , min);


const jsonString = JSON.stringify(obj);
console.log(jsonString);

const parsedObj = JSON.parse(jsonString);
console.log(parsedObj);

const encoded = encodeURIComponent("Hello World!");
console.log(encoded);

const decoded = decodeURIComponent(encoded);
console.log(decoded);

// const str2 = "   trim me   ";
// const trimmed = str2.trim();
// console.log(trimmed);


// //iife
// (function(){
//     console.log("caled");
    
// })();
// (()=>{
//     console.log("caled");
    
// })();
// (async ()=>{
//     console.log("caled");
    
// })();

//spread operator and rest peram
function sum(...num) { //rest peram
    let t = 0;
   for(let n of num){
        t+=n;
   }
   return t;


}
let arr = [1,2,3,4,5];

console.log(sum(...arr));//spread operator
