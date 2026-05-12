<?php
#two dimension array
$student=array(
  array('name'=>'Hari','age'=>23),
  array('name'=>'suresh','age'=>22),
  array('name'=>'Gita','age'=>21),
);
# to get structure of array
//echo "<pre />";
//print_r($students);
# to read all the elements from  array
foreach($student as $item){
  echo $item['name'];
  echo '<br/>';
}
?>
