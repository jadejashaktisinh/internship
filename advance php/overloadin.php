<?php


        class Super{

            function showCal($a,$b){
                    echo $a * $b;
            }
        }

        class  Sub  extends Super{

            //override
            function showCal($a,$b){
                    echo $a + $b;
            }
        }

        $obj = new Sub();

        $obj->showCal(10,20);
?>