<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form</title>
</head>
<body>
    <h2>FORM</h2>

    <?php
$servername = "localhost";
$username = "root";
$password = "";
$db = "student";
$conn = new mysqli($servername, $username, $password, $db);
?>
<html> 
<style>
body {
    width: auto;
    height: 95vh;
    background: linear-gradient(to right bottom, #cffafe, #22d3ee);
}
 table, th, td {
     border: 1px solid white;
     border-collapse: collapse;
     width: 600px;
     padding: 10px; 
     margin: 30px  auto;
     box-shadow: 1px 1px 10px black;
     }
 th, td {
     background-color: #0A2463;
     font-family: 'montserrat', sans-serif;
     color: white;
     }
     h2{
        font-family: 'montserrat', sans-serif;
        text-align:center;
        width: 500px;
        font-size: 50px;
        margin: 30px  auto;
     }
     form{
        margin: 30px  auto;
        background-color: #3E92CC;
        text-align: center;
        width: 350px;
        bottom: 55px;
        padding: 20px;
        font-family: 'montserrat', sans-serif;
        font-weight: bold;
        color: white;
        border-radius: 16px;
        box-shadow: 1px 1px 15px black;
     }
     button {
        background-color: #033F63;
        border: none;
        padding: 10px 20px;
        text-align: center;
        text-decoration: none;
        display: inline-block;
        font-size: 16px;
        margin: 4px 2px;
        cursor: pointer;
        border-radius: 16px;
    }

    input[type="submit"] {
        background-color: #f44336;
        border: none;
        color: white;
        padding: 10px 20px;
        border-radius: 16px;
        text-align: center;
        text-decoration: none;
        display: inline-block;
        font-family: 'montserrat', sans-serif;
        font-size: 16px;
        margin: 4px 2px;
        cursor: pointer;
    }
</style>
<form action="" method="post">
    Id : <input type="text" placeholder="Enter Id" name="id"><br><br>
    Roll : <input type="text" placeholder="Enter Roll" name="roll"><br><br>
    Name : <input type="text" placeholder="Enter Name" name="name"><br><br>
    Grade : <input type="text" placeholder="Enter Grade" name="grade"><br><br>
    Section : <input type="text" placeholder="Enter Section" name="section"><br><br>
    Faculty : <input type="text" placeholder="Enter Faculty" name="faculty"><br><br>
        <button>
            <input type="submit" value="Add" name="submit">
            <input type="submit" value="Delete" name="delete">
            <input type="submit" value="Update" name="update">
        </button>
</form>
<?php
    if (isset($_POST['submit']))
    {
        $id = $_POST['id']; 
        $roll = $_POST['roll']; 
        $name = $_POST['name']; 
        $grade = $_POST['grade']; 
        $section = $_POST['section']; 
        $faculty = $_POST['faculty']; 
    
    $sql = "INSERT INTO student_tbl (id, roll, sname, grade, section, faculty) VALUES ('$id', '$roll', '$name', '$grade', '$section', '$faculty')";
if ($conn->query($sql) === TRUE) { ?>
    <script> alert("New Record Added") </script> 
    <?php
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }

    //show the data
    $sql = ("select* from student_tbl");
    $result = $conn->query($sql);
    ?>
    <table>
        <th> S.No. </th>
        <th> ID </th> 
        <th> ROLL </th> 
        <th> Name</th>
        <th> Grade</th>
        <th> Section</th>
        <th> Faculty</th>
        <?php
        $sn = 1;
        if ($result->num_rows > 0) {
            // output data of each row
        // while($row = $result->fetch_assoc()) {
            //   echo $row['id']; 
            foreach($result as $data)
            {
            
            ?>
            
            <tr> 
            <td> <?php echo $sn ; ?> </td>
            <td> <?php echo $data['id']; ?> </td>  
            <td> <?php echo $data['roll']; ?> </td> 
            <td> <?php echo $data['sname']; ?> </td> 
            <td> <?php echo $data['grade']; ?> </td> 
            <td> <?php echo $data['section']; ?> </td> 
            <td> <?php echo $data['faculty']; ?> </td> 
            </tr>
            <?php
            $sn++;
        }
      } else {
        echo "";
      }
      ?>
    </table>
<?php
        if (isset($_POST['delete'])) {
            $id = $_POST['id'];
        
        $sql2 = "DELETE FROM student_tbl WHERE id=$id";
    if ($conn->query($sql2) === TRUE) { ?>
            <script> alert("Record Deleted Successfully") </script> 
           
        <?php  header('Location: '.$_SERVER['PHP_SELF']);
    
        } else {
            echo "Error deleting record: " . mysqli_error($conn);
        }
    }
    ?>
</html>
<?php
    if (isset($_POST['update']))
    {
        $id = $_POST['id']; 
        $roll = $_POST['roll']; 
        $name = $_POST['name']; 
        $grade = $_POST['grade']; 
        $section = $_POST['section']; 
        $faculty = $_POST['faculty']; 
       
    
    $sql = ("UPDATE student_tbl SET roll='$roll', sname='$name', grade='$grade', section='$section', faculty='$faculty' WHERE id=$id");
    if ($conn->query($sql) === TRUE) { 
    echo "Record updated Successfully!";
    header ('Location: '.$_SERVER ['PHP_SELF']);


        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
    ?>
</html>