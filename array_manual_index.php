<?php
$num[1]=2;
$num[2]=6;
$num[4]=8;
echo $num[4];
echo "<br/>";
echo $num[1];
# manual non numeric(string) index (key)
echo "<br/>";
$student['name']='Hari';
$student['address']='Biratnagar';
echo $student['name'];
# to know array's key and its array_count_value
echo "<pre/>";
print_r($student);

?>
