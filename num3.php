<?php

    class Student {
        private string $name;
        private array $courses;

        public function __construct(string $name, array $courses = []){
            {
                $this -> name = $name;
                $this -> courses = $courses;
            }
        }
        public function addCourse(string $coursesName){
            $this -> courses[] =  $coursesName;
            echo $this -> name . " is enrolled to " . $coursesName . "<br>";
        }
        public function deleteCourse (string $coursesName){
            foreach ($this -> courses as $key => $course) {
                if ($course === $coursesName) {
                    unset($this -> courses[$key]);

                    $this -> courses = array_values($this->courses);
                    break;
                }
            }
        }
        public function getTotalFee(){
            return count($this->courses) * 1450;
        }
        public function getCourses(){
            return $this -> courses;
        }
    }

    $student = new Student("Juan Dela Cruz");
    $student->addCourse("Math");
    $student->addCourse("Science");
    $student->addCourse("English");

    // Delete Science
    $student->deleteCourse("English");

    // Output
    echo "Enrolled courses: " . implode(", ", $student->getCourses()) . "<br>";
    echo "Total Fee: PHP " . $student->getTotalFee();
?>