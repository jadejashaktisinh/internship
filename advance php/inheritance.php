 <?php

//  class First{

//     private $firstA = 10;
//     function __construct(?int $a)
//     {   
            
//             $this->firstA  = $a;
//     }

//     function getA(){
//         return $this->firstA;
//     }
//  }

//  class Second extends First{
    
//     private $firstB = 10;

//     function __construct($a)
//     {   
//             parent::__construct($a);
//             $this->firstB  = $a;
//     }

//     function getB(){
//         return $this->firstB;
//     }
//  }
//  class Third extends Second{
    
//     private $firstC = 10;

//     function __construct($a)
//     {   
//             parent::__construct($a);
//             $this->firstC  = $a;
//     }

//     function getC(){
//         return $this->firstC;
//     }
//  }

// $obj1  = new First(10);
//  $obj2 = new Second(20);
//  $obj3 = new Third(30);


//  echo "class FIrst".$obj1->getA();

//  echo "class Second". $obj2->getA() . $obj2->getB();

//  echo "class THird";
//  echo $obj3->getA();
//  echo $obj3->getB();
//  echo $obj3->getC();



 class ParentClass{

    // function __call($name, $arguments)
    // {
    //     $total = 0;
    //     foreach($arguments as $arg){
    //             $total += $arg;
    //     }
    //     return $total;
    // }

     public $a = 10;
    
     function foo2(){
                echo "$this->a is foo 2 in abtrstt";
     }

}
class ChildClass extends ParentClass{

    public $a = 20;
    function foo(){
        
        
        echo "$this->a child foo";
    }

};

// $obj = new ParentClass();

// echo $obj->fun(13,23,33) . "<br>";
// echo $obj->notfun(130,230,330);

$obj = new ChildClass();
$obj->a = 200 ;
$obj->foo2();
$obj2 = $obj;
$obj2->a = 100;
$obj2->foo2();
$obj->foo2();














                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    


                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    
?>                                                                                                              