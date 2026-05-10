<?php
    // In this part, I declared some variables that I would be using for this activity.
    $name = "Johanna Tomadong";
    $age = 19;
    $math = 95;
    $eng = 96;

    /* Output of the declared variables
    I searched the \n for new line because the <br> tag doesn't work on this compiler,
    as it doesn't support html with php */

    echo "Student Name: $name <br>";
    echo "Age: $age <br>";

    // I used some arithmetic operators for the computation of average
    $average = ($math + $eng) / 2;
    echo "Average Grade: $average <br>";
    
    // I used some simple conditions for the average
    if ($average >= 75) {
    echo "Congratulations! You have a passed!";
    } else {
    echo "I'm sorry, you have failed.";
    }
?>