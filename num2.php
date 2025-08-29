<?php

class Quadratic {
    private $a;
    private $b;
    private $c;

    public function __construct($a, $b, $c) {
        $this->a = $a;
        $this->b = $b;
        $this->c = $c;
    }

    private function discriminant() {
        return ($this->b * $this->b) - (4 * $this->a * $this->c);
    }

    public function getRoots() {
        $d = $this->discriminant();

        if ($d < 0) {
            return "No real roots.";
        }

        $x1 = (-$this->b + sqrt($d)) / (2 * $this->a);
        $x2 = (-$this->b - sqrt($d)) / (2 * $this->a);

        return "Roots: $x1 and $x2";
    }

    public function showEquation() {
        return "{$this->a}x² + {$this->b}x + {$this->c} = 0";
    }
}


$eq = new Quadratic(2, -15, 24);
echo $eq->showEquation() . "<br>";
echo $eq->getRoots();

?>