
<?php
//conecting to the database

//database connection
$con = mysqli_connect('localhost','root','','zimstat accreditation system');



// Check connection
if ($con->connect_error) {
  die("Connection failed: " . $con->connect_error);
}
echo "";

//fetching info from the database

$sql = "SELECT * FROM personal details";
$result=mysqli_query($con,$sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>table</title>
	<link rel="stylesheet" href="information.css";>
</head>
<body>
	<table>
		<tr>
		<th class="head1">fetch data </th>
		</tr>
		<br>

		<t>
			<th  class="heading">full name</th>
			<th  class="heading">address</th>
			<th  class="heading">institution</th>
			<th  class="heading">area of specialisation</th>
		</t>
			<?php

			while($rows=mysql_fetch_assoc($result)){

			
			?>
			<tr>
				<td> <?php echo $rows['full_name'];  ?></td>
				</tr>
		
		<?php
			
		}
		?>
	</table>
	
</body>
</html>