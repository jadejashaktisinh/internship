const http = require("http");

const app = http.createServer((req,res)=>{
 
    res.writeHead(200)
    res.end(JSON.stringify({msg:'letsgo',status:1}))
})

app.listen(3000,()=>{
    console.log("listning");
    
})

