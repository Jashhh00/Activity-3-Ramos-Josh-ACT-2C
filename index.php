<?php

// Activity #3: Grade Evaluator

$grade_Ramos = 85;


if ($grade_Ramos >= 74.5) {
    $remarks_Ramos = "Passed";
} else {
    $remarks_Ramos = "Failed";
}


if ($grade_Ramos >= 90) {
    $letter_Ramos = "A";
} elseif ($grade_Ramos >= 80) {
    $letter_Ramos = "B";
} elseif ($grade_Ramos >= 70) {
    $letter_Ramos = "C";
} elseif ($grade_Ramos >= 60) {
    $letter_Ramos = "D";
} else {
    $letter_Ramos = "F";
}


echo "Grade Evaluator";
echo "<br><br>";

echo "Numeric Grade: " . $grade_Ramos;
echo "<br>";
echo "Remarks: " . $remarks_Ramos;
echo "<br>";
echo "Letter Grade: " . $letter_Ramos;

?>