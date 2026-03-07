<?php

$marks = 100;

if ($marks >= 80 && $marks <= 100) {
    echo "Grade: A+";
}
elseif ($marks >= 70) {
    echo "Grade: A";
}
elseif ($marks >= 60) {
    echo "Grade: A-";
}
elseif ($marks >= 50) {
    echo "Grade: B";
}
elseif ($marks >= 40) {
    echo "Grade: C";
}
elseif ($marks >= 33) {
    echo "Grade: D";
}
else {
    echo "Grade: F";
}

?>