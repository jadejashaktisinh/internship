<?php
   
    class OverLoad{

        private $var1;
        public $var2;
        private mixed  $var3 = 1 {
            get {
            
            return $this->var3;
        }
        set(mixed $value) {
            $this->var3 = $value;
           
        }
        }
     

        function __get($name)
        {
            return $this->$name;
        }
        function __set($name, $value)
        {
            $this->$name  = $value;
        }
        function __call($name, $arguments)
        {
                $total = 0;
                foreach($arguments as $arg){
                        $total += $arg;
                }
                return $total;
        }

        function getVar1(){
            // someFoo();
            echo $this->var1;
        }

    }
    
    function someFoo(){
        echo "some foo";
    }

    $obj = new OverLoad();

    // $obj->var1 = 20;
    // echo $obj->var1;
    $obj->getVar1();
    

    $obj->var3 = 10;
    echo $obj->var3;
    $obj->var3 = 20;
    echo $obj->var3;
    $obj->var3 = 30;
    echo $obj->var3;
    
    // echo $obj->foo(10,20,30);
    // echo $obj->foo(10,20,30,50);

?>