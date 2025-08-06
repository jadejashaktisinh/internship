<?php


        require_once "./classes/creditCard.php";

        $amount = $_POST["amount"];
        $card_id = $_POST["card-number"];
        $card_name = $_POST["name"];
        $card_cvv = $_POST["cvv"];
        $card_expiry_date = $_POST["expiry-date"];
       
        echo "some";
        $credit_card = new CreditCard();

        $credit_card->setCardNumber($card_id,$amount)->process();

?>