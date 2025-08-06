<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    form {
  width: 90vw;
  max-width: 20em;
}

button {
  margin-top: 2rem;
}

input {
  border: 1px solid;
  padding: 0.3em;
  width: 100%;
}

label {
  display: block;
  font-size: 1.2rem;
  margin-top: 1rem;
}

.date-code {
  display: flex;
  margin: 0 -1em;
}

.date-code div {
  margin: 0 1em;
}

</style>
<body>
    <main>
  <div class="wrapper">
    <form onsubmit="hamdleSubmit(event)" id="form">
         <div>
        <label for="name">Amount</label>
        <input required type="text" id="amount" name="amount" autocomplete="cc-name" min="1">
      </div>
      <div>
        <label for="name">Name on card</label>
        <input required type="text" id="name" name="name" autocomplete="cc-name" pattern="[^0-9]+">
      </div>
     <div class="card-number">
        <label>Card number</label>
       <input required type="text" id="card-number" name="card-number" inputmode="numeric" autcomplete="cc-number" minlength="16" maxlength="16">
      </div>
      <div class="date-code"><div>
        <label for="expiry-date">Expiry date</label>
       <input required type="text" id="expiry-date" name="expiry-date" class="expiry-date" autocomplete="cc-exp" placeholder="MM/YY" minlength="4" maxlength="5" pattern="[0-9/]+">
        </div>
        <div>
        <label for="security-code">CVV</label>
          <input required type="text" id="cvv" name="cvv" inputmode="numeric" minlength="3" maxlength="3" pattern="[0-9]+"></div>
      </div>
      <button type="submit">Pay</button>
    </form>
  </div>

  <div id="display" style="font-size: 1.5rem;">

  </div>
</main>
<script>
  function hamdleSubmit(e){

    e.preventDefault();
    
    if(/[^0-9]+/.test(document.getElementById("amount").value)){
      document.getElementById("display").innerHTML = "eneter valid amount";
      return;

    }
    if(/[0-9]+/.test(document.getElementById("name").value)){
      document.getElementById("display").innerHTML = "eneter valid name";
      return;

    }
    if(!/[0-9]{16,16}/.test(document.getElementById("card-number").value) || /[a-zA-Z\/s]+/.test(document.getElementById("card-number").value)){
      document.getElementById("display").innerHTML = "eneter valid card";
      return;

    }
    if(!/[0-9]{2,2}\/[0-9]{2,2}/.test(document.getElementById("expiry-date").value)){
      document.getElementById("display").innerHTML = "eneter valid date";
      return;

    }
    if(!/[0-9]{3,3}/.test(document.getElementById("cvv").value)){
      document.getElementById("display").innerHTML = "eneter valid cvv";
      return;

    }
    let formData = new FormData(document.getElementById("form"))
    
    let xml = new XMLHttpRequest();

    xml.onload = function(){
        console.log(this.responseText)
        document.getElementById("display").innerHTML = this.responseText;
    };

    xml.open("POST","handlePaymenr.php");
    xml.send(formData);
  }
  
</script>
</body>
</html>