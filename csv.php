<?php
include "db.php";
header("Content-type:text/csv");
header("Content-disposition:attachment;filename=person.csv");
$output = fopen("php://output","w");
fputcsv($output,array("id","dish_name" , "category" , "food_type" , "price" , "available" , "desciption"));
$result = $conn->query("select * from menu");
while ($row=$result->fetch_assoc()) {

fputcsv($output,$row);
}

?>