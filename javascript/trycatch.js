import { getData,foo } from "./async.js";

// foo();
//callback

// const { call } = require("three/examples/jsm/nodes/Nodes.js");


//     function mapping(arr=[],callback){
//             let i = 0;
//             while(i < arr.length){
//                 callback(arr[i]);
//                 i++;
//             }
//     }

//     let arr = [1,2,3,4,5,6];
//     mapping(arr,(e)=>{
//             console.log(e); 
//     })

let promise = new Promise(function(res,rej){
        rej("cooked")
})

async function run() {
    try {
        await promise; 
    } catch (e) {
        console.log("Caught error:", e);
    } finally {
        console.log("finally");
    }
}

run();

// let promise = new Promise(async function(res,rej){
//                 let response = await fetch("http://localhost:3000/");
//                 let data = await  response.json();
//                 console.log(data);
                
//                 if(!data.status){
//                         res("resolved")
//                 }else{
//                         rej(new Error("rejcted"))
//                 }

// })


//                 promise.then((res)=>{
//                         console.log(res);
                        
//                 }).catch(e  =>{ console.log(e.message);
//                 })



(async ()=>{
 try{
                        
                let response = await fetch("http://localhost:3000/");
                let data = await  response.json();
                console.log(data);
                
                if(!data.status){
                        console.log("resolveds");
                        
                }else{
                        throw new Error("rejcted")
                }
                
        }catch(e){
                console.log(e.message);
                
        }
})()
