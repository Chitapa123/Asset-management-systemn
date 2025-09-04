<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@300&display=swap" rel="stylesheet">
   
    <title>ZIMSTAT ACCREDITATION FORM</title>
</head>

<?php
include "index.php";

// Assuming you have already established a connection to the database
// Replace 'your_table_name' with the actual name of your table
if (isset($_POST['full_name']) && isset($_POST['ID_number']) && isset($_POST['cell_number']) && isset($_POST['physical_address']) && isset($_POST['next_of_kin_name'])&& isset($_POST['next_of_kin_contact'])&& isset($_POST['Institution'])&& isset($_POST['Attendance_days']) && isset($_POST['area_of_specialisation'])) {
    $full_name = $_POST['full_name'];
    $ID_number = $_POST['ID_number'];
    $cell_number = $_POST['cell_number'];
    $physical_address = $_POST['physical_address'];
    $next_of_kin_name= $_POST['next_of_kin_name'];
    $next_of_kin_contact = $_POST['next_of_kin_contact'];
    $Institution= $_POST['Institution'];
    $Attendance_days= $_POST['Attendance_days'];
    $area_of_specialisation= $_POST['area_of_specialisation'];




    // Your INSERT query was incomplete, so I've added the necessary parts
    $sql = "INSERT INTO `personal details` (`full_name`, `ID_number`, `cell_number`, `physical_address`,`next_of_kin_name`,`next_of_kin_contact`,`Institution`,`Attendance_days`,`area_of_specialisation`)
        VALUES ('$full_name', '$ID_number', '$cell_number', '$physical_address','$next_of_kin_name','$next_of_kin_contact','$Institution','$Attendance_days','$area_of_specialisation')";

    $rs = mysqli_query($con, $sql);

    if ($rs) {
        echo "Data inserted successfully.";
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>
<body>
    <h1>ZIMSTAT ACCREDITATION FORM</h1> <br></br>

<h2>Personal Details</h2>
    <form class="Personal_Details" method = "post">
        <form>
        <label for="full_name">Full Name:</label>
        <input type="text" class="full_name" placeholder="full Name" name="full_name"> <br><br>
        

        <label for="ID_number">ID number:</label>
        <input type="text" class="ID_number" placeholder="ID number" name="ID_number"><br><br>

        <label for="cell_number">Cell number:</label>
        <input type="text" class="cell_number" placeholder=" cell number" name="cell_number"><br><br>


        <label for="physical_address">Physical address:</label>
        <input type="text" class="physical_address" placeholder="physical address" name="physical_address">
        </form>
    

<h2>Next of Kin Details</h2>
        <!--2nd form with next of kin details-->
    
<label for="kin_full_name">Full name:</label>
<input type="text" class="kin_full_name" placeholder="kin full name" name="next_of_kin_name"><br><br>

<label for="phone_number">Phone number:</label>
<input type="text" class="phone_number" placeholder="kin phone number" name="next_of_kin_contact">


<h2>Organisation Details</h2>
<!--form 3 with organisation details-->

<label for="institution">Institution:</label>
<input type="text" class="institution" placeholder="institution" name="Institution"><br><br>

<label for="attendance_days">Attendance Days:</label>
<input type="text" class="attendance_days" placeholder="attendance days" name="Attendance_days"><br><br>

<label for="area_of_specialisation">Area of specialisation:</label>
<input type="text" class="area_of_specialisation" placeholder="your area of specialisation" name="area_of_specialisation"><br><br>


<input type="submit" value="Submit">
</form>
<!--<button style="padding-left: 500px;" onclick="generateWorkshopNumber()">Generate Worshop Number</button> -->



  
</body>
</html>