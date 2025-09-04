
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    
    <title>ZIMSTAT ACCREDITATION FORM</title>
</head>
<?php
include "index.php";

// assigning each name to the the table.
if (isset($_POST['full_name']) && isset($_POST['ID_number']) && isset($_POST['cell_number']) 
&& isset($_POST['physical_address'])
 && isset($_POST['next_of_kin_name'])
 && isset($_POST['next_of_kin_contact'])
 && isset($_POST['Institution'])
 && isset($_POST['Attendance_days'])
 && isset($_POST['area_of_specialisation'])

   ) {
    $full_name = $_POST['full_name'];
    $ID_number = $_POST['ID_number'];
    $cell_number = $_POST['cell_number'];
    $physical_address = $_POST['physical_address'];
   $next_of_kin_name = $_POST['next_of_kin_name'];
   $next_of_kin_contact = $_POST['next_of_kin_contact'];
   $Institution = $_POST['Institution'];
   $Attendance_days = $_POST['Attendance_days'];
   $area_of_specialisation = $_POST['area_of_specialisation'];


    // inserting data into the database.
    $sql = "INSERT INTO `personal details` (`full_name`, `ID_number`, `cell_number`, `physical_address` ,
     `next_of_kin_name`,`next_of_kin_contact`, `Institution`, `Attendance_days`, `area_of_specialisation`)
        VALUES ('$full_name', '$ID_number', '$cell_number', '$physical_address', 
        '$next_of_kin_name' , '$next_of_kin_contact' , '$Institution' , '$Attendance_days',
        '$area_of_specialisation')";

    $rs = mysqli_query($con, $sql);

    if ($rs) {
        echo "Data inserted successfully.";
    } else {
        echo "Error:data was not inserted... " . mysqli_error($con);
    }
}   //function for generating the workshop number
   function generateWorkshopNumber(){
    return rand(1,99999);
   }
   //check if butoon is clicked
   if(isset($_POST['generate_number'])){
    //generating workshop number
    $randomNumber = generateWorkshopNumber();
    
//save info into the db
   $sql = "INSERT INTO `personal details`(`workshop_number`)  VALUES ('$randomNumber')";

if($con->query($sql)===TRUE){
    echo "workshop number saved succesfully";
} else {
    echo "Error: could not save workshop number" .$sql. "<br>" .$con->error;
}

   }
   
   //retrieve information from the database
   $sql="SELECT `workshop_number` FROM `personal details` ORDER BY `workshop_number` LIMIT 1";
   $result = $con->query($sql);
  // while($row=mysqli_fetch_assoc($result)){
    //echo "Your Workshop Number is : ". $row["workshop_number"];

   //}


   if($result->num_rows > 0) {
   /* while($row = $result->fetch_assoc()){
        echo "Your workshop number is:".$row['']
    }*/
    //output the save workshop number
    $row = $result->fetch_assoc();
    $savedNumber = $row['workshop_number'];
   
   } else {
    echo "number not dispalyed ";
   }

   
   
?>
<body>
    <h1>ZIMSTAT ACCREDITATION FORM</h1>
    <h2>Personal Details</h2>

    <form class="Personal_Details" method="post">
        <label for="full_name">Full Name:</label>
        <input type="text"  class="full_name" placeholder = "Full Name" required name="full_name"><br><br>

        <label for="ID_number">ID number:</label>
        <input type="text" class="ID_number" required placeholder="ID Number" name="ID_number"><br><br>

        <label for="cell_number">Cell number:</label>
        <input type="text" class="cell_number" placeholder = "+263 71 123 4567" name="cell_number" pattern="^(\+263|0)[3-9]\d{8}$" required><br><br>

        <label for="physical_address">Physical address:</label>
        <input type="text" class="physical_address" required name="physical_address">
        
    <!--    <input type="submit" value="Submit">-->
    


    <h2>Next of Kin Details</h2>
   <!-- <form class="kin_form" method="post">-->
<label for="next_kin_full_name">Full name:</label>
<input type="text" class="next_kin_full_name" placeholder = "next kin full name" required name="next_of_kin_name"><br><br>

<label for="phone_number">Next of kin Phone number:</label>
<input type="text" class="phone_number" placeholder ="+263 71 123 4567" required name="next_of_kin_contact">

    
    <h2>Organisation Details</h2>
 <!--   <form class="organisation_details" method="post">-->
<label for="institution">Institution:</label>
<input type="text" class="institution"  required name="Institution"><br><br>

<label for="attendance_days">Attendance Days:</label>
<input type="text" class="attendance_days" required name="Attendance_days"><br><br>

<label for="area_of_specialisation">Area of specialisation:</label>
<input type="text" class="area_of_specialisation" required name="area_of_specialisation"><br><br>

<label for="workshop_number">Workshop Number:</label>
<input type="text" class="workshop_number" readonly name ="Gworkshop_number"  
 value =<?php  echo "$savedNumber"?>>
<br>






<!--<button type = "submit" name = "generateWorkshopNumber" onclick="generateWorkshopNumber()">Generate Worshop Number</button>
-->
<button type="submit" name="generate_number" onclick(generateWorkshopNumber()); >Generate Random Number</button>
<br>
<button onclick="submitForm()">Submit</button>
</form>

  
</body>
</html>