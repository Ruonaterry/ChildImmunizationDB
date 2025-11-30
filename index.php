<!DOCTYPE html>
<html>
<head>
    <title>Child Immunization Management System</title>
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
            padding: 40px 20px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
            font-weight: 600;
        }
        .header p {
            font-size: 1.1em;
            opacity: 0.95;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .section {
            margin-bottom: 50px;
        }
        .section-title {
            font-size: 1.5em;
            color: #667eea;
            margin-bottom: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
        }
        .section-title:before {
            content: '';
            width: 4px;
            height: 24px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin-right: 12px;
            border-radius: 2px;
        }
        .menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        .menu-item {
            background: white;
            border: 2px solid #e0e0e0;
            padding: 25px 20px;
            text-decoration: none;
            color: #333;
            border-radius: 12px;
            transition: all 0.3s ease;
            text-align: center;
            font-weight: 500;
            font-size: 1.05em;
        }
        .menu-item:hover {
            border-color: #667eea;
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.2);
            color: #667eea;
        }
        .footer {
            text-align: center;
            padding: 30px;
            color: #999;
            font-size: 0.9em;
            margin-top: 40px;
            border-top: 1px solid #e0e0e0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Child Immunization Management System</h1>
        <p>Manage vaccination records and track childhood immunizations</p>
    </div>
    
    <div class="container">
        <div class="section">
            <h2 class="section-title">Data Entry Forms</h2>
            <div class="menu">
                <a href="add_parent.php" class="menu-item">📋 Register Parent/Guardian</a>
                <a href="add_child.php" class="menu-item">👶 Register Child</a>
                <a href="add_vaccine.php" class="menu-item">💉 Add Vaccine</a>
                <a href="add_immunization.php" class="menu-item">✅ Record Immunization</a>
                <a href="add_appointment.php" class="menu-item">📅 Schedule Appointment</a>
            </div>
        </div>

        <div class="section">
            <h2 class="section-title">View Records</h2>
            <div class="menu">
                <a href="view_parents.php" class="menu-item">👥 View Parents/Guardians</a>
                <a href="view_children.php" class="menu-item">👶 View Children</a>
                <a href="view_vaccines.php" class="menu-item">💊 View Vaccines</a>
                <a href="view_immunizations.php" class="menu-item">📊 View Immunization Records</a>
                <a href="view_appointments.php" class="menu-item">📆 View Appointments</a>
            </div>
        </div>

        <div class="section">
            <h2 class="section-title">Reports</h2>
            <div class="menu">
                <a href="report_immunization_certificate.php" class="menu-item">📜 Immunization Certificate</a>
                <a href="report_upcoming_appointments.php" class="menu-item">📈 Upcoming Appointments</a>
            </div>
        </div>
    </div>
    
    <div class="footer">
        <p>&copy; 2025 Child Immunization Management System</p>
    </div>
</body>
</html>
