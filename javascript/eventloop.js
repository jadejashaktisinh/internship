// this whole script is one big macrotask
console.log("no in task queue");


queueMicrotask(()=>{
    console.log("firts added to microtask queue");
    
})
Promise.resolve("done").then(()=>{console.log("this will be added i micarotak");
})
setTimeout(()=>{
    console.log("thi is addd in macrotask task queue");
    
},0)

queueMicrotask(()=>{
    console.log(" added to microtask queue");
    
})

console.log("no in task queue");

// eval('console.log("eval");console.log("some log");if(10 == 11){ console.log("10 is 10")}else{console.log("10 iis not 10")}')