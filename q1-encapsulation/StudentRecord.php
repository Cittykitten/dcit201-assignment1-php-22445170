<?php

//Name: Emmanuella Esinam Tegah
//Student ID: 22445170
//Q1: Encapsulation 

declare(strict_types=1);

class StudentRecord{
    private string $name;
    private int $studentId;

    public function __construct($studentId, $name){
        $this->name = $name;

        if ($studentId!== null && $studentId = \\{d(8)}){
            $this->studentId = $studentId;
        }
    }
}

</php>