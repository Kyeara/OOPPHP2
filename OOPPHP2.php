<?php


class QuadraticEquation {
    private $a;
    private $b;
    private $c;

    
    public function __construct($a, $b, $c) {
        
        $this->a = $a;
        $this->b = $b;
        $this->c = $c;
    }

  
    public function getA() {
        $val = $this->a; 
        return $val;
    }

    
    public function getB() {
        $val = $this->b; 
        return $val;
    }

    
    public function getC() {
        $temp = $this->c; 
        return $temp;
    }

    
    public function getDiscriminant() {
        $bSquared = $this->b * $this->b;
        $fourAC = 4 * $this->a * $this->c;
        $d = $bSquared - $fourAC;
        return $d;
    }

    
    public function getRoot1() {
        $discriminant = $this->getDiscriminant();
        if ($discriminant < 0) {
            return null;
        } else {
            $numerator = -$this->b + sqrt($discriminant);
            $denominator = 2 * $this->a;
            $answer = $numerator / $denominator;
            return $answer;
        }
    }

    
    public function getRoot2() {
        $discriminant = $this->getDiscriminant();
        if ($discriminant < 0) {
            return null;
        } else {
            $numerator = -$this->b - sqrt($discriminant);
            $denominator = 2 * $this->a;
            $answer = $numerator / $denominator;
            return $answer;
        }
    }

    
    public function hasRealRoots() {
        $disc = $this->getDiscriminant();
        if ($disc >= 0) {
            return true;
        } else {
            return false;
        }
    }

    
    public function displayEquation() {
        $eqText = "Quadratic Equation: " . $this->a . "x² + " . $this->b . "x + " . $this->c . " = 0";
        echo $eqText . "\n";
    }

    
    public function displaySolution() {
        $this->displayEquation();
        $discValue = $this->getDiscriminant();
        echo "Discriminant: " . $discValue . "\n";

        $hasRoots = $this->hasRealRoots();
        if ($hasRoots == true) {
            $r1 = $this->getRoot1();
            $r2 = $this->getRoot2();
            echo "Root 1: " . $r1 . "\n";
            echo "Root 2: " . $r2 . "\n";
        } else {
            echo "No real roots (discriminant < 0)\n";
        }
    }
}


if (basename(__FILE__) == basename($_SERVER['SCRIPT_NAME'])) {
    
    echo "Testing QuadraticEquation Class:\n\n";

    
    $eq1 = new QuadraticEquation(1, -5, 6);
    echo "Example 1:\n";
    $eq1->displaySolution();
    echo "\n";

    
    $eq2 = new QuadraticEquation(1, 0, -4);
    echo "Example 2:\n";
    
    $tempRoot1 = $eq2->getRoot1();
    $tempRoot2 = $eq2->getRoot2();
    $eq2->displaySolution();
    echo "\n";

    
    $eq3 = new QuadraticEquation(1, 2, 5);
    echo "Example 3:\n";
    $eq3->displaySolution();
}
?>