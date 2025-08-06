// let map  = new Map();
// map.set('name',"king");
// map.set('age',18);
// map.set('obj',{nm:"obj",co:"cooked"});

// console.log(map);

// for(let m of map.keys()){
//     console.log(m,map.get(m));

// }
// // for(let m of map.values()){
// //     console.log(m);

// // }
// console.log(map.has("name"));


let set = new Set();
set.add("kam");
set.add("dhamali");
set.add("dhamali");//duplicates are removed 
set.add("meme");
set.add("dhamali");
set.add({name:"somenm",age:19})
console.log(set);




let wMap = new WeakMap();

let obj = {name:"john"};
wMap.set(obj,"thivalue");
// wMap.set("skj","thivalue"); //wont work

console.log(wMap.get(obj));

let wSet = new WeakSet();

wSet.add(obj,"set value");
wSet.add(obj,"set value");
console.log(wSet);

