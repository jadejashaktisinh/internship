<?php
        trait TransactionGenrator{

            function Helo(){
                echo "heh";
            }
            function genrateTrasactionId(){
                return rand(
                    000000000,999999999
                );
            }

        }
?>