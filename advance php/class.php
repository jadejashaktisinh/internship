<?php

    // class First1{

    //     static $var1;
    //     protected $var2;
    //     private $var3;
    //     public string $foo = 'default value' {
    //     get {
    //        return $this->foo;
    //     }
    //     set(string $value) {
           
    //     }
    // }
    //     const SOME = "THI IS OME";

    //     function __construct($a1,$a2,$a3)
    //     {
    //             $this::$var1 = $a1;
    //             $this->var2 = $a2;
    //             $this->var3 = $a3;
                
    //     }

            // function __destruct()
            // {
            //     echo "distroyed";
            // }

    //     public function getVar(){
    //         return array($this::$var1,$this->var2,$this->var3);
    //     }

    // }

    // $obj = new First1(10,20,"some");
    // $obj2 = new First1(30,40,"nnot some");
    // print $obj::$var1 ;
    // print $obj2::$var1 ;
    // $obj::$var1 = 50 ;
    // print $obj::$var1 ;
    // print $obj2::$var1 ;
    // print PHP_EOL;
    // echo $obj::SOME;
    // print_r($obj->getVar());
    // $obj::$var1 = 20;
    // print_r($obj2->getVar())


    class MethodChaining{

        public $a; 
        public $b; 


        function setA($a) {
            $this->a = $a;
            return $this;
        }

        function setB($a) {
            $this->b = $a;
            return $this;
        }

        function getBoth(){
            return $this->a." ".$this->b;
        }
    }

    $mc = new MethodChaining();

    echo $mc->setA("this is A")->setB("this is B")->getBoth();


?>