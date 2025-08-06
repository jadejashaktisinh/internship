<?php

        interface Polymorphism{

             public $var {get; set;}
             function calucateSome();
        }
        // abstract class Polymorphism{

        //     protected $var = 10;
        //     abstract function calucateSome();
        // }

        class SomeClass implements Polymorphism{

            public $var = 10;

            function __construct(protected $a , protected  $b){}

            function calucateSome()
            {
                return $this->a * $this->b * $this->var;
            }
        }
         class SomeClass2 implements Polymorphism{

            public $var = 5;
            function __construct(protected $a , protected  $b){}

            function calucateSome()
            {
                return $this->a * $this->b * $this->var;
            }
        }

        function Some(Polymorphism $p){
                echo $p->calucateSome();
        }
        $obj = new SomeClass(10,20);
        $obj2 = new SomeClass2(50,100);

        Some($obj);
        Some($obj2);
?>