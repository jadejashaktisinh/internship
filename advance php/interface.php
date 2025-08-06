<?php

        interface Inter{
            
            public $a {set;}
            function foo();
        }
        class InterClass implements Inter{

                public $a = 10 ;
                function foo(){
                        
                    return $this->a;

                }
        }

        class SecondInter extends InterClass{

                public $a = 20 ;
                function foo(){
                        
                    return $this->a;

                }

        }

        $onj = new InterClass();
        $onj2 = new SecondInter();

       
        echo $onj->foo();
        echo $onj2->foo();



?>