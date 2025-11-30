<?php
include 'config.php';

$selected_child = null;
$immunizations = [];

$children_query = "SELECT child_id, first_name, last_name FROM CHILD ORDER BY first_name";
$children_result = mysqli_query($conn, $children_query);

if (isset($_GET['child_id']) && !empty($_GET['child_id'])) {
    $child_id = $_GET['child_id'];
    
    $child_query = "SELECT C.*, P.first_name AS parent_first_name, P.last_name AS parent_last_name, P.phone_number, P.address 
                    FROM CHILD C 
                    INNER JOIN PARENT_GUARDIAN P ON C.parent_id = P.parent_id 
                    WHERE C.child_id = $child_id";
    $child_result = mysqli_query($conn, $child_query);
    $selected_child = mysqli_fetch_assoc($child_result);
    
    $immunization_query = "SELECT V.vaccine_name, IR.date_administered, IR.healthcare_worker, IR.batch_number 
                           FROM IMMUNIZATION_RECORD IR 
                           INNER JOIN VACCINE V ON IR.vaccine_id = V.vaccine_id 
                           WHERE IR.child_id = $child_id 
                           ORDER BY IR.date_administered";
    $immunizations_result = mysqli_query($conn, $immunization_query);
    while($row = mysqli_fetch_assoc($immunizations_result)) {
        $immunizations[] = $row;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Immunization Certificate</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f0f0f0;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .certificate {
            border: 3px solid #3498db;
            padding: 30px;
            margin: 20px 0;
            background-color: #f9f9f9;
        }
        .certificate-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .certificate-header h1 {
            color: #2c3e50;
            margin: 0;
        }
        .certificate-header h3 {
            color: #7f8c8d;
            margin: 5px 0;
        }
        .child-info {
            margin: 20px 0;
            line-height: 1.8;
        }
        .child-info strong {
            color: #2c3e50;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th {
            background-color: #3498db;
            color: white;
            padding: 10px;
            text-align: left;
        }
        td {
            padding: 8px;
        }
        .form-group {
            margin: 20px 0;
        }
        select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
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
        .print-btn {
            text-align: center;
            margin: 20px 0;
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
        <h2 class="no-print">Immunization Certificate</h2>
        
        <div class="no-print">
            <form method="GET">
                <div class="form-group">
                    <label><strong>Select Child:</strong></label>
                    <select name="child_id" onchange="this.form.submit()">
                        <option value="">-- Select a child --</option>
                        <?php while($child = mysqli_fetch_assoc($children_result)): ?>
                            <option value="<?php echo $child['child_id']; ?>" 
                                <?php if(isset($_GET['child_id']) && $_GET['child_id'] == $child['child_id']) echo 'selected'; ?>>
                                <?php echo $child['first_name'] . ' ' . $child['last_name']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </form>
        </div>
        
        <?php if ($selected_child): ?>
        <div class="certificate">
            <div class="certificate-header">
                <h1>IMMUNIZATION CERTIFICATE</h1>
                <h3>Child Immunization Management System</h3>
            </div>
            
            <div class="child-info">
                <p><strong>Child Name:</strong> <?php echo $selected_child['first_name'] . ' ' . $selected_child['last_name']; ?></p>
                <p><strong>Date of Birth:</strong> <?php echo $selected_child['date_of_birth']; ?></p>
                <p><strong>Gender:</strong> <?php echo $selected_child['gender']; ?></p>
                <p><strong>Blood Group:</strong> <?php echo $selected_child['blood_group']; ?></p>
                <p><strong>Parent/Guardian:</strong> <?php echo $selected_child['parent_first_name'] . ' ' . $selected_child['parent_last_name']; ?></p>
                <p><strong>Contact:</strong> <?php echo $selected_child['phone_number']; ?></p>
            </div>
            
            <h3>Immunization History</h3>
            <?php if (count($immunizations) > 0): ?>
            <table>
                <tr>
                    <th>Vaccine Name</th>
                    <th>Date Administered</th>
                    <th>Healthcare Worker</th>
                    <th>Batch Number</th>
                </tr>
                <?php foreach($immunizations as $imm): ?>
                <tr>
                    <td><?php echo $imm['vaccine_name']; ?></td>
                    <td><?php echo $imm['date_administered']; ?></td>
                    <td><?php echo $imm['healthcare_worker']; ?></td>
                    <td><?php echo $imm['batch_number']; ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
            <?php else: ?>
            <p><em>No immunization records found for this child.</em></p>
            <?php endif; ?>
            
            <p style="margin-top: 30px; text-align: right;">
                <strong>Date Issued:</strong> <?php echo date('Y-m-d'); ?>
            </p>
        </div>
        
        <div class="print-btn no-print">
            <button onclick="window.print()">Print Certificate</button>
        </div>
        <?php endif; ?>
        
        <a href="index.php" class="back-link no-print">← Back to Home</a>
    </div>
</body>
</html>
