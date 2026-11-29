<?php include('header.php'); ?>
<?php include('dbcon.php'); ?>

<div class="box">
	<h2>All Emplyees</h2>
	<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">ADD EMPLOYEE</button>
</div>

<table class="table table-hover table-bordered table-striped">
	<thead>
		<tr>
			<th>ID</th>
			<th>First Name</th>
			<th>Last Name</th>
			<th>Age</th>
			<th>Update</th>
			<th>Delete</th>
		</tr>
	</thead>
	<tbody>
		<?php 

			$query = "select * from `employees`";
			$result = mysqli_query($connection, $query);

			if(!$result){
				die("connection faild". mysqli_connect_error($connection));
			}
			else{
				while($row = mysqli_fetch_assoc($result)){
					?>
						<tr>
							<td><?php echo $row['id']; ?></td>
							<td><?php echo $row['first_name']; ?></td>
							<td><?php echo $row['last_name']; ?></td>
							<td><?php echo $row['age']; ?></td>
							<td><a href="update_data.php?id=<?php echo $row['id']; ?>" class="btn btn-success">UPDATE</a></td>
							<td><a href="delete_data.php?id=<?php echo $row['id']; ?>" class="btn btn-danger">DELETE</a></td>
						</tr>

					<?php
				}
			}

		 ?>
	</tbody>
</table>

<?php 

if(isset($_GET['msg'])){
	echo "<h6 class='red'>".$_GET['msg']. "</h6>";
}


 ?>

 <?php 

if(isset($_GET['insert_msg'])){
	echo "<h6 class='green'>" . $_GET['insert_msg'] . "</h6>";
}

  ?>

   <?php 

if(isset($_GET['update_msg'])){
	echo "<h6 class='green'>" . $_GET['update_msg'] . "</h6>";
}

  ?>

  <?php 

if(isset($_GET['delete_msg'])){
	echo "<h6 class='red'>".$_GET['delete_msg']. "</h6>";
}


 ?>


<!-- Modal -->
<form action="insert_data.php" method="post">
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">ADD EMPLOYEES</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
        	<div class="form-group">
        		<label for="f-name">First Name</label>
        		<input type="text" id="f-name" name="f_name" class="form-control">
        	</div>
        	<div class="form-group">
        		<label for="l-name">Last Name</label>
        		<input type="text" id="l-name" name="l_name" class="form-control">
        	</div>
        	<div class="form-group">
        		<label for="age">Age</label>
        		<input type="text" id="age" name="age" class="form-control">
        	</div>
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <input type="submit" class="btn btn-success" name="add_employee" value="ADD">
      </div>
    </div>
  </div>
</div>
</form>

<?php include('footer.php'); ?>