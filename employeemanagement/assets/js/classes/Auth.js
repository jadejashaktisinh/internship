export  class Auth {

    login(data) {
        let xml = new XMLHttpRequest();
        xml.onload = () => {

            let res = JSON.parse(xml.responseText);
            console.log(res);

            if (!res.status) {
                document.getElementById(res.type).innerHTML = res.msg;
            } else {
                let role = res.type ?? "dashboard"
                window.location = "http://localhost:8000/" + role;
            }

        }
        xml.open("post", "../../includes/auth.php");
        xml.send(data);
    }
    logout(){
        let xml = new XMLHttpRequest();
       
        xml.open("get", "../../includes/logout.php");
        xml.onload = ()=>{
                  window.location.href = "http://localhost:8000/auth/login.php"

        }
        xml.send();
    }

    validation() {
        const formInputs = document.getElementsByClassName("form-control");
        const erorrDisplay = document.getElementsByClassName("error");
        const erorrMsg = [
            "enter valid email",
            "passord should be atleast six character long<br> password must contain  <br> one lowecase <br> one uppercase <br> one special character <br> one digit",
        ]
        let isError = false;
        let formData = new FormData();

        const regex = [
            //  /^[a-z]{3,}[1-9]*@[a-z]{3,}\.[a-z]*/,
            /.*/,
            /.*/,
            //  /(?=.*[a-z]+)(?=.*[\d])(?=.*[@!_-])[A-Za-z\d@!_-]{6,1000}/
        ]


        for (let i = 0; i < formInputs.length; i++) {

            if (formInputs[i].value == '') {
                erorrDisplay[i].innerHTML = formInputs[i].name + ' is required';
                isError = true;
            } else {


                if (regex[i].test(formInputs[i].value)) {

                    formData.append(formInputs[i].name, formInputs[i].value)
                    erorrDisplay[i].innerHTML = '';
                } else {
                    erorrDisplay[i].innerHTML = erorrMsg[i];
                    isError = true;
                }
            }
        };

        if (!isError) {
            formData.append("remember", document.getElementById("check-input").checked);
            console.log(document.getElementById("heading").innerText);

            formData.append("type", document.getElementById("heading").innerText)
            // this.login(formData);
            return formData;
        } else {
            return false;
        }

    }
}
