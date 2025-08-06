import { Auth } from "./classes/Auth.js";



document.getElementById("defaultCheck1")?.addEventListener("change",(e)=>{
 console.log(e.target.checked + "jk");
    document.getElementById("password").type = e.target.checked ? 'text' : 'password';

})

document.getElementById("form")?.addEventListener("submit",(e)=>{
e.preventDefault();

    let auth = new Auth();

    let data = auth.validation();

    if (data) {
        auth.login(data)
    }
})
document.getElementById("logout-btn")?.addEventListener("click",()=>{
      let auth = new Auth();
      auth.logout();
})