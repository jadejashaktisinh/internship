
function getData() {
    return new Promise(function (res, rej) {
        let xml = new XMLHttpRequest();
        xml.onload = function () {
            if (JSON.parse(this.responseText).status) {
                console.log("true");

                res(this.responseText)
            } else {
                rej((JSON.parse(this.responseText).msg))
            }
        }
        xml.open("GET", "ajax.php/?id=10");
        xml.send();
    })
}
async function foo() {
    await getData().then(res => {
        console.log(res);
        document.getElementById("some").innerHTML = JSON.parse(res).msg;
    }).catch(err => {
        console.log(err);
        document.getElementById("some").innerHTML = err;
    })

    try {
        await getData()
    } catch (e) {
        console.log(e);
    }


}

export {getData,foo}
