<?php

class Rectangle{
    public $width;
    public $height;

    public function __construct($width =1, $height = 1){
        $this ->width = $width;
        $this -> height = $height;
    }

    public function getArea(){
        return $this -> width * $this -> height;
    }

    public function getPerimeter(){
        return 2 * ($this -> width + $this -> height);
    }
}

$myRect = new Rectangle(2, 2);
echo "Rectangle area: " . $myRect->getArea() . "<br>";
echo "Rectangle perimeter: " . $myRect->getPerimeter() . "<br>";

?>