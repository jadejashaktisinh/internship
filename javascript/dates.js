let date = new Date("10-2-2025");

// console.log(date.getTime());
console.log(date.getFullYear());
// console.log(date.getDay());
console.log(date.getMonth() + 1);
console.log(date.getDate());

let num = new Number(10000000);
let bigInt = BigInt(1e10);

console.log(bigInt);
console.log(1n+BigInt(2));
console.log(1n === 1);
console.log(1n == 1);

let str = new String("string");