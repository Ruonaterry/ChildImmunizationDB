<?php
include 'config.php';

$query = "SELECT A.appointment_id, A.scheduled_date, A.status, A.notes,
          C.first_name AS child_first_name, C.last_name AS child_last_name, C.date_of_birth,
          V.vaccine_name, V.recommended_age_months,
          P.first_name AS parent_first_name, P.last_name AS parent_last_name, P.phone_number, P.email
          FROM APPOINTMENT A
          INNER JOIN CHILD C ON A.child_id = C.child_id
          INNER JOIN VACCINE V ON A.vaccine_id = V.vaccine_id
          INNER JOIN PARENT_GUARDIAN P ON C.parent_id = P.parent_id
          WHERE A.status = 'Scheduled' AND A.scheduled_date >= CURDATE()
          ORDER BY A.scheduled_date";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upcoming Appointments Report</title>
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
            text-align: center;
        }
        .report-header {
            background-color: #3498db;
            color: white;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .report-header h3 {
            margin: 0;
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
        .urgent {
            background-color: #ffebee !important;
        }
        .summary {
            background-color: #e8f5e9;
            padding: 15px;
            border-radius: 4px;
            margin: 20px 0;
        }
        .summary h4 {
            margin: 0 0 10px 0;
            color: #2c3e50;
        }
        .print-btn {
            text-align: center;
            margin: 20px 0;
        }
        button {
            background-color: #3498db;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #2980b9;
        }
        .back-link {
            display: inline-block;
            margin-top: 10px;
            color: #3498db;
            text-decoration: none;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="report-header">
            <h2>Upcoming Appointments Report</h2>
            <p style="margin: 5px 0 0 0; text-align: center;">Generated on: <?php echo date('F d, Y'); ?></p>
        </div>
        
        <?php
        $total_appointments = mysqli_num_rows($result);
        $urgent_count = 0;
        $today = date('Y-m-d');
        $one_week = date('Y-m-d', strtotime('+7 days'));
        
        mysqli_data_seek($result, 0);
        while($row = mysqli_fetch_assoc($result)) {
            if ($row['scheduled_date'] <= $one_week) {
                $urgent_count++;
            }
        }
        mysqli_data_seek($result, 0);
        ?>
        
        <div class="summary">
            <h4>Summary</h4>
            <p><strong>Total Scheduled Appointments:</strong> <?php echo $total_appointments; ?></p>
            <p><strong>Appointments in Next 7 Days:</strong> <?php echo $urgent_count; ?></p>
        </div>
        
        <?php if ($total_appointments > 0): ?>
        <table>
            <tr>
                <th>Date</th>
                <th>Child Name</th>
                <th>Age</th>
                <th>Vaccine</th>
                <th>Parent/Guardian</th>
                <th>Contact</th>
                <th>Notes</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($result)): 
                $dob = new DateTime($row['date_of_birth']);
                $now = new DateTime();
                $age_months = $dob->diff($now)->m + ($dob->diff($now)->y * 12);
                
                $is_urgent = $row['scheduled_date'] <= $one_week;
            ?>
            <tr <?php if($is_urgent) echo 'class="urgent"'; ?>>
                <td><?php echo date('M d, Y', strtotime($row['scheduled_date'])); ?></td>
                <td><?php echo $row['child_first_name'] . ' ' . $row['child_last_name']; ?></td>
                <td><?php echo $age_months; ?> months</td>
                <td><?php echo $row['vaccine_name']; ?></td>
                <td><?php echo $row['parent_first_name'] . ' ' . $row['parent_last_name']; ?></td>
                <td>
                    <?php echo $row['phone_number']; ?><br>
                    <?php if($row['email']): ?>
                        <small><?php echo $row['email']; ?></small>
                    <?php endif; ?>
                </td>
                <td><?php echo $row['notes'] ? $row['notes'] : '-'; ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
        
        <p style="margin-top: 15px; font-size: 12px;">
            <strong>Note:</strong> <span style="background-color: #ffebee; padding: 2px 5px;">Highlighted rows</span> indicate appointments scheduled within the next 7 days.
        </p>
        <?php else: ?>
        <p style="text-align: center; padding: 40px; color: #7f8c8d;">
            No upcoming appointments scheduled.
        </p>
        <?php endif; ?>
        
        <div class="print-btn no-print">
            <button onclick="window.print()">Print Report</button>
        </div>
        
        <a href="index.php" class="back-link no-print">← Back to Home</a>
    </div>
</body>
</html>
