<?php

require_once "./traits/TransactionGenrator.php";
require_once "./classes/ConfirmMessage.php";


class Transaction
{

    use TransactionGenrator;

    private $cardList = array(
        array("card" => "5500000000000004", "msg" => "payment successful", "status" => 1),
        array("card" => "4276038578596818", "msg" => "blocked by issuer", "status" => 0),
        array("card" => "4111111111111111", "msg" => "transaction approved", "status" => 1),
        array("card" => "6011000000000004", "msg" => "insufficient funds", "status" => 0),
        array("card" => "3530111333300000", "msg" => "expired card", "status" => 0),
        array("card" => "4000000000000002", "msg" => "card declined", "status" => 0),
        array("card" => "2223000048400011", "msg" => "incorrect CVV", "status" => 0),
        array("card" => "5105105105105100", "msg" => "invalid PIN", "status" => 0),
        array("card" => "4111111111111129", "msg" => "suspected fraud", "status" => 0),
        array("card" => "3782822463100053", "msg" => "network error", "status" => 0),
    );
    public $transaction_id;
    public $status = true;
    function __construct(private $card_id, public $amount)
    {
        $this->transaction_id = $this->genrateTrasactionId();
    }
    function start()
    {
        echo "transaction started for $this->amount <br>";
        echo "transaction id is $this->transaction_id <br>";
        foreach ($this->cardList as $card) {
                    if($card["card"] == $this->card_id){
                            $this->status = $card["status"];
                            echo $card["status"] ? "" :"payment failed  $card[msg] <br>";
                            
                    }
        }
    }
    function __destruct()
    {

        ConfirmMessage::displayMessage($this->status);
    }
}
