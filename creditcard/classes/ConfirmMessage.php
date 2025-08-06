<?php

            final class ConfirmMessage{


               static function displayMessage($status){

                  if($status){

                     echo "payment success";
                  }else{
                     
                     echo "payment failed";
                  }
               }

            }
?>