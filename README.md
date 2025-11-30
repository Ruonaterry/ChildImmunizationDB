# Child Immunization Management System

## Project Overview
A database management system for tracking childhood immunizations. This system helps healthcare facilities manage children's vaccination records, schedule appointments, and generate immunization certificates.

## System Requirements
- XAMPP (Apache + MySQL + PHP)
- Web Browser (Chrome, Firefox, Safari, etc.)
- MySQL Database

## Installation Instructions

### Step 1: Setup Database
1. Start XAMPP and ensure Apache and MySQL are running
2. Open phpMyAdmin (http://localhost/phpmyadmin)
3. Import the database:
   - Click on "Import" tab
   - Choose file: `complete_database_setup.sql`
   - Click "Go" to execute

   **OR** Run the SQL file manually:
   - Create a new database named `child_immunization_db`
   - Copy and paste the contents of `complete_database_setup.sql`
   - Execute the SQL

### Step 2: Configure Database Connection
1. Open `config.php`
2. Verify the following settings:
   - Host: `localhost`
   - Username: `root`
   - Password: `` (empty by default)
   - Database: `child_immunization_db`

### Step 3: Access the System
1. Open your web browser
2. Navigate to: `http://localhost/ChildImmunizationDB/`
3. The main menu will appear

## Database Structure

### Tables
1. **PARENT_GUARDIAN** - Stores parent/guardian information
2. **CHILD** - Stores child information
3. **VACCINE** - Stores vaccine information
4. **IMMUNIZATION_RECORD** - Records of administered vaccines
5. **APPOINTMENT** - Scheduled vaccine appointments

### Relationships
- One parent can have many children (1:M)
- One child can have many immunization records (1:M)
- One vaccine can appear in many immunization records (1:M)
- One child can have many appointments (1:M)

## Features

### Data Entry Forms
- **Register Parent/Guardian** - Add new parent/guardian records
- **Register Child** - Add new child records linked to parents
- **Add Vaccine** - Add new vaccine types to the system
- **Record Immunization** - Record when a child receives a vaccine
- **Schedule Appointment** - Schedule future immunization appointments

### View Records
- **View Parents/Guardians** - Display all registered parents
- **View Children** - Display all registered children with parent info
- **View Vaccines** - Display all available vaccines
- **View Immunization Records** - Display all immunization history
- **View Appointments** - Display all scheduled appointments

### Reports
1. **Immunization Certificate**
   - Select a child to view their complete immunization history
   - Print-friendly format
   - Shows all vaccines received with dates and healthcare workers

2. **Upcoming Appointments Report**
   - Lists all future scheduled appointments
   - Highlights urgent appointments (within 7 days)
   - Shows child information and parent contact details
   - Print-friendly format

## SQL Queries Used

### Query 1: Children with Parent Information
```sql
SELECT C.*, P.first_name AS parent_first_name, P.last_name AS parent_last_name, P.phone_number 
FROM CHILD C 
INNER JOIN PARENT_GUARDIAN P ON C.parent_id = P.parent_id 
ORDER BY C.first_name;
```
**Purpose:** Retrieve all children with their parent/guardian details using INNER JOIN.

### Query 2: Complete Immunization History
```sql
SELECT C.first_name, C.last_name, V.vaccine_name, IR.date_administered, IR.healthcare_worker 
FROM IMMUNIZATION_RECORD IR
INNER JOIN CHILD C ON IR.child_id = C.child_id
INNER JOIN VACCINE V ON IR.vaccine_id = V.vaccine_id
ORDER BY C.first_name, IR.date_administered;
```
**Purpose:** Display complete immunization history by joining three tables.

### Query 3: Upcoming Appointments
```sql
SELECT A.scheduled_date, C.first_name, C.last_name, V.vaccine_name, P.phone_number
FROM APPOINTMENT A
INNER JOIN CHILD C ON A.child_id = C.child_id
INNER JOIN VACCINE V ON A.vaccine_id = V.vaccine_id
INNER JOIN PARENT_GUARDIAN P ON C.parent_id = P.parent_id
WHERE A.status = 'Scheduled' AND A.scheduled_date >= CURDATE()
ORDER BY A.scheduled_date;
```
**Purpose:** Find all scheduled appointments with filtering by status and date.

## Normalization

All tables are normalized to Third Normal Form (3NF):
- **1NF:** All attributes contain atomic values, no repeating groups
- **2NF:** No partial dependencies (all tables have single-attribute primary keys)
- **3NF:** No transitive dependencies

## Constraints

### Primary Keys
- Added using ALTER TABLE statements as per requirements
- All primary keys are AUTO_INCREMENT integers

### Foreign Keys
- CHILD.parent_id → PARENT_GUARDIAN.parent_id
- IMMUNIZATION_RECORD.child_id → CHILD.child_id
- IMMUNIZATION_RECORD.vaccine_id → VACCINE.vaccine_id
- APPOINTMENT.child_id → CHILD.child_id
- APPOINTMENT.vaccine_id → VACCINE.vaccine_id

## Sample Data
The database comes pre-loaded with sample data:
- 8 Parents/Guardians
- 10 Children
- 12 Vaccines (BCG, Hepatitis B, OPV, DPT, Measles, etc.)
- 16 Immunization Records
- 12 Appointments

## Technology Stack
- **Backend:** PHP
- **Database:** MySQL
- **Frontend:** HTML5, CSS3
- **Server:** Apache (via XAMPP)

## Project Files
- `complete_database_setup.sql` - Complete database creation script
- `config.php` - Database connection configuration
- `index.php` - Main menu/homepage
- `add_*.php` - Data entry forms
- `view_*.php` - Display records
- `report_*.php` - Reports
- Documentation files (Business Requirements, Conceptual Model, Logical Model)

## Notes for Beginners
- Code is written in simple, easy-to-understand PHP
- Each file is self-contained with inline CSS
- Comments are added to explain key sections
- No complex frameworks or libraries required
- Perfect for learning database concepts

## Troubleshooting

### Database Connection Error
- Ensure XAMPP MySQL is running
- Check credentials in `config.php`
- Verify database name is `child_immunization_db`

### Blank Pages
- Check PHP error logs in XAMPP
- Ensure all PHP files have `<?php` opening tag
- Verify file permissions

### Foreign Key Errors
- Ensure parent records exist before adding child records
- Check that IDs match between related tables

## Future Enhancements
- User authentication/login system
- SMS/Email reminders for appointments
- Data export to PDF/Excel
- Search functionality
- Edit/Delete operations
- Dashboard with statistics

