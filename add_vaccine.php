<?php
include 'config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $vaccine_name = $_POST['vaccine_name'];
    $description = $_POST['description'];
    $manufacturer = $_POST['manufacturer'];
    $dosage = $_POST['dosage'];
    $storage_requirements = $_POST['storage_requirements'];
    $recommended_age_months = $_POST['recommended_age_months'];
    
    $sql = "INSERT INTO VACCINE (vaccine_name, description, manufacturer, dosage, storage_requirements, recommended_age_months) 
            VALUES ('$vaccine_name', '$description', '$manufacturer', '$dosage', '$storage_requirements', '$recommended_age_months')";
    
    if (mysqli_query($conn, $sql)) {
        $message = "Vaccine added successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Vaccine</title>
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
        input, textarea {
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
        <h2>Add Vaccine</h2>
        
        <?php if ($message): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Vaccine Name:</label>
                <input type="text" name="vaccine_name" required>
            </div>
            
            <div class="form-group">
                <label>Description:</label>
                <textarea name="description" rows="3"></textarea>
            </div>
            
            <div class="form-group">
                <label>Manufacturer:</label>
                <input type="text" name="manufacturer">
            </div>
            
            <div class="form-group">
                <label>Dosage:</label>
                <input type="text" name="dosage">
            </div>
            
            <div class="form-group">
                <label>Storage Requirements:</label>
                <input type="text" name="storage_requirements">
            </div>
            
            <div class="form-group">
                <label>Recommended Age (months):</label>
                <input type="number" name="recommended_age_months">
            </div>
            
            <button type="submit">Add Vaccine</button>
        </form>
        
        <a href="index.php" class="back-link">← Back to Home</a>
    </div>
</body>
</html>
