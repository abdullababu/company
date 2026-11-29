<?php include('dbcon.php'); ?>


<?php 

if(isset($_GET['id'])){
	$id = $_GET['id'];
}

$query = "delete from `employees` where `id` = $id";
$result = mysqli_query($connection, $query);


if(!$result){
	die('connection die'.mysqli_connect_error($connection));
}
else{
	header('location:index.php?delete_msg=You have been deleted the record!');
}




 ?>