<?php

    namespace MyNamespcae;

    use const MyNamespcae\Subname\COOOKED;

    interface Book{

        public $name {get;set;}

        function getBookName();
        function setBookName($val);

    }
    

     class Name1{
            public $var1;

            function __construct($a)
            {
                $this->var1 = $a;
            }
            static function Mass(){
                echo __NAMESPACE__ ." greater the mass greater the force of attrection";
            }
    }
    class Name2{
         public $var1;

            function __construct($a)
            {
                $this->var1 = $a;
            }
    }
    class Name3{
         public $var1;

            function __construct($a)
            {
                $this->var1 = $a;
            }
    }

?>