<?php

    trait newTrait{

          function some(){
          
            return "private function";
        }

    }
     trait Trait2{

            use newTrait;

            function str(){ 
                  echo $this->some();
                  return "this is traie <br>";

             }

    }

    class SomethingClass{
        use  Trait2;

        function Echo() {
            echo $this->some();
        }


    }

    $obj = new SomethingClass();
    
    echo $obj->str();
    echo $obj->some();






?>