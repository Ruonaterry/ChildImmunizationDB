<?php
include 'config.php';

$message = '';

$children_query = "SELECT child_id, first_name, last_name FROM CHILD ORDER BY first_name";
$children_result = mysqli_query($conn, $children_query);

$vaccines_query = "SELECT vaccine_id, vaccine_name FROM VACCINE ORDER BY vaccine_name";
$vaccines_result = mysqli_query($conn, $vaccines_query);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $child_id = $_POST['child_id'];
    $vaccine_id = $_POST['vaccine_id'];
    $scheduled_date = $_POST['scheduled_date'];
    $notes = $_POST['notes'];
    
    $sql = "INSERT INTO APPOINTMENT (child_id, vaccine_id, scheduled_date, status, notes) 
            VALUES ('$child_id', '$vaccine_id', '$scheduled_date', 'Scheduled', '$notes')";
    
    if (mysqli_query($conn, $sql)) {
        $message = "Appointment scheduled successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Schedule Appointment</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f0f0f0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #2c3e50;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input, select, textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            background-color: #3498db;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #2980b9;
        }
        .message {
            padding: 10px;
            margin-bottom: 15px;
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            border-radius: 4px;
        }
        .back-link {
            display: inline-block;
            margin-top: 10px;
            color: #3498db;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Schedule Appointment</h2>
        
        <?php if ($message): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Child:</label>
                <select name="child_id" required>
                    <option value="">Select Child</option>
                    <?php while($child = mysqli_fetch_assoc($children_result)): ?>
                        <option value="<?php echo $child['child_id']; ?>">
                            <?php echo $child['first_name'] . ' ' . $child['last_name']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Vaccine:</label>
                <select name="vaccine_id" required>
                    <option value="">Select Vaccine</option>
                    <?php while($vaccine = mysqli_fetch_assoc($vaccines_result)): ?>
                        <option value="<?php echo $vaccine['vaccine_id']; ?>">
                            <?php echo $vaccine['vaccine_name']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Scheduled Date:</label>
                <input type="date" name="scheduled_date" required>
            </div>
            
            <div class="form-group">
                <label>Notes:</label>
                <textarea name="notes" rows="3"></textarea>
            </div>
            
            <button type="submit">Schedule Appointment</button>
        </form>
        
        <a href="index.php" class="back-link">← Back to Home</a>
    </div>
</body>
</html>
