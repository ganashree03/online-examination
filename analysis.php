<?php
include("dbConnection.php"); // change to your DB connection file name

// Query to get total attempted by each student
$query = "SELECT email, SUM(sahi + wrong) AS total_attempted 
          FROM history 
          GROUP BY email 
          ORDER BY total_attempted DESC";

$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Exam Analysis</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 60%; margin: auto; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
        th { background-color: #f2f2f2; }
        h2 { text-align: center; }
    </style>
</head>
<body>

<h2>Exam Participation Analysis</h2>

<table>
    <tr>
        <th>Email</th>
        <th>Total Questions Attempted</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo $row['total_attempted']; ?></td>
    </tr>
    <?php } ?>
</table>

<?php
// Find max attempted
$maxQuery = "SELECT email, SUM(sahi + wrong) AS total_attempted 
             FROM history 
             GROUP BY email 
             ORDER BY total_attempted DESC 
             LIMIT 1";
$maxRes = mysqli_query($con, $maxQuery);
$maxRow = mysqli_fetch_assoc($maxRes);

// Find min attempted
$minQuery = "SELECT email, SUM(sahi + wrong) AS total_attempted 
             FROM history 
             GROUP BY email 
             ORDER BY total_attempted ASC 
             LIMIT 1";
$minRes = mysqli_query($con, $minQuery);
$minRow = mysqli_fetch_assoc($minRes);
?>

<h3 style="text-align:center; margin-top:20px;">
    ✅ Most Attempted: <?php echo $maxRow['email']; ?> (<?php echo $maxRow['total_attempted']; ?> questions)<br>
    ❌ Least Attempted: <?php echo $minRow['email']; ?> (<?php echo $minRow['total_attempted']; ?> questions)
</h3>

</body>
</html>
