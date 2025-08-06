<?php

    require_once "./classes/Transaction.php";
    interface PaymentInterface{
        function setCardNumber($card_num,$am);
        function process();
    }

    class CreditCard implements PaymentInterface{
        private $card_id;
        private $card_cvv;
        private $card_code;
        public $amount;

        function setCardNumber($card_num,$am){
                $this->card_id = $card_num;
                $this->amount = $am;
                return $this;
        }
        function process(){
            $transcation = new Transaction($this->card_id,$this->amount);
            $transcation->start();

        }

    }

?>