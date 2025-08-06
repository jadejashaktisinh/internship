<?php 


    require_once "../namespace/namespace.php";
    require_once "../namespace/subnamespace.php";


    // use const  MyNamespcae\Subname\COOOKED;
    // use MyNamespcae\Subname\SubNameClass as Alis;
    //     $obj = new \MyNamespcae\Name1(10);
    //     $obj2 = new MyNamespcae\Name2(120);
    //     $obj3 = new MyNamespcae\Name3(130);
    //     $obj4 = new Alis(900);

    // echo COOOKED;
    // MyNamespcae\Name1::Mass();
    // echo $obj->var1;
    // echo $obj2->var1;
    // echo $obj3->var1;
    // echo $obj4->var1;

    class Manga implements MyNamespcae\Book{

        public $name;

        function getBookName()
        {
            return $this->name;
        }
        function setBookName($val)
        {   
            $this->name  = $val;
        }
    }

    $manga = new Manga();

    $manga->setBookName("beserk");
    echo $manga->getBookName();

?>


