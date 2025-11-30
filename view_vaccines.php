<?php
include 'config.php';

$query = "SELECT * FROM VACCINE ORDER BY vaccine_name";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Vaccines</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: white;
            color: #333;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header h2 {
            font-size: 2em;
            font-weight: 600;
        }
        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            border-radius: 8px;
            overflow: hidden;
        }
        th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 500;
        }
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #f0f0f0;
        }
        tr:hover {
            background-color: #f8f9fa;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Vaccines List</h2>
    </div>
    
    <div class="container">
        <table>
            <tr>
                <th>ID</th>
                <th>Vaccine Name</th>
                <th>Description</th>
                <th>Manufacturer</th>
                <th>Dosage</th>
                <th>Recommended Age</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $row['vaccine_id']; ?></td>
                <td><?php echo $row['vaccine_name']; ?></td>
                <td><?php echo $row['description']; ?></td>
                <td><?php echo $row['manufacturer']; ?></td>
                <td><?php echo $row['dosage']; ?></td>
                <td><?php echo $row['recommended_age_months']; ?> months</td>
            </tr>
            <?php endwhile; ?>
        </table>
        
        <a href="index.php" class="back-link">← Back to Home</a>
    </div>
</body>
</html>
