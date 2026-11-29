
<?php include('dbcon.php'); ?>


<?php 

if(isset($_POST['add_employee'])){
	$fname = $_POST['f_name'];
	$lname = $_POST['l_name'];
	$age = $_POST['age'];
}


if($fname === "" || empty($fname)){
	header('location:index.php?msg=You need to fill in first name!');
}

$query = "insert into `employees` (`first_name`, `last_name`, `age`, `created_at`) values ('$fname', '$lname', '$age', CURRENT_TIMESTAMP)";

$result = mysqli_query($connection, $query);

if(!$result){
	die("connection faild". mysqli_connect_error($connection));
}
else{
	header('location:index.php?insert_msg=You have been inserted the data!');
}


?>