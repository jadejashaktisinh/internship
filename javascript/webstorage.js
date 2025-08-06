con
//localstorage

localStorage.setItem("name","somename");
console.log(localStorage.getItem("name"));

    
//sessionstorage

sessionStorage.setItem("token","usertoken");
sessionStorage.setItem("role","admin");
console.log(sessionStorage.getItem("token"));
console.log(sessionStorage.key(1));
let date = new Date(Date.now() + 3100);
let date2 = new Date(Date.now() + 50000);


document.cookie =  "name=maskman; expires="+date.toUTCString();
document.cookie =  "come=maskman; expires="+date2.toUTCString();
console.log(document.cookie);
document.cookie =  "come=maskman; expires="+new Date(Date.now() - 100).toUTCString();
let cookies = document.cookie.match(/[\w\s]+=[\w\s]+;\s*/)
console.log(cookies);

setTimeout(()=>{
    console.log("after 3100 name",document.cookie);
    
},3110)

setTimeout(()=>{
    console.log("after 5000 come",document.cookie);

},5000)
