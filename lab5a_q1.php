<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 5a Q1</title>
</head>
<body>
    <?php 
        $name = "Alice Ang Li Shier";
        $matric = "DI240072";
        $course = "Bachelor of Computer Science (Multimedia Computing) With Honours / BIM";
        $year = "Year 3";
        $address = "38A, Jalan Puteri Jaya 18, Taman Puteri Jaya, 83000, Batu Pahat Johor.";
    ?>
    <table border="1">
        <tr>
            <td>Name</td>
            <td><?php echo "$name"; ?></td> 
        </tr>
        <tr>
            <td>Matric number</td>
            <td><?php echo "$matric"; ?></td> 
        </tr>
        <tr>
            <td>Course</td>
            <td><?php echo "$course"; ?></td> 
        </tr>
        <tr>
            <td>Year of study</td>
            <td><?php echo "$year"; ?></td> 
        </tr>
        <tr>
            <td>Address</td>
            <td><?php echo "$address"; ?></td> 
        </tr>
    </table>
    
</body>
</html>
