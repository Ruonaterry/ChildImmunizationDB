<?php
include 'config.php';

$query = "SELECT C.*, P.first_name AS parent_first_name, P.last_name AS parent_last_name, P.phone_number 
          FROM CHILD C 
          INNER JOIN PARENT_GUARDIAN P ON C.parent_id = P.parent_id 
          ORDER BY C.first_name";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Children</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f0f0f0;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #2c3e50;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th {
            background-color: #3498db;
            color: white;
            padding: 12px;
            text-align: left;
        }
        td {
            padding: 10px;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #3498db;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>All Registered Children</h2>
        
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Date of Birth</th>
                <th>Gender</th>
                <th>Blood Group</th>
                <th>Parent/Guardian</th>
                <th>Parent Phone</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $row['child_id']; ?></td>
                <td><?php echo $row['first_name'] . ' ' . $row['last_name']; ?></td>
                <td><?php echo $row['date_of_birth']; ?></td>
                <td><?php echo $row['gender']; ?></td>
                <td><?php echo $row['blood_group']; ?></td>
                <td><?php echo $row['parent_first_name'] . ' ' . $row['parent_last_name']; ?></td>
                <td><?php echo $row['phone_number']; ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
        
        <a href="index.php" class="back-link">← Back to Home</a>
    </div>
</body>
</html>
