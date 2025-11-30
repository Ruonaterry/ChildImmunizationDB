# Child Immunization Management System
## Business Information Requirements

### 1. Business Overview
The Child Immunization Management System is designed to help healthcare facilities track and manage childhood vaccinations. The system maintains records of children, their parents/guardians, vaccines administered, and schedules for upcoming immunizations.

### 2. Business Objectives
- Track all children registered in the immunization program
- Record parent/guardian information for each child
- Maintain a list of available vaccines
- Record immunization history for each child
- Schedule and track upcoming vaccine appointments
- Generate immunization reports and certificates

### 3. Information Requirements

#### 3.1 Child Information
- Child ID (unique identifier)
- First Name
- Last Name
- Date of Birth
- Gender
- Blood Group
- Place of Birth
- Registration Date

#### 3.2 Parent/Guardian Information
- Parent ID (unique identifier)
- First Name
- Last Name
- Relationship to Child (Mother, Father, Guardian)
- Phone Number
- Email Address
- Home Address

#### 3.3 Vaccine Information
- Vaccine ID (unique identifier)
- Vaccine Name
- Description
- Manufacturer
- Dosage
- Storage Requirements
- Recommended Age (in months)

#### 3.4 Immunization Record Information
- Record ID (unique identifier)
- Child ID
- Vaccine ID
- Date Administered
- Healthcare Worker Name
- Batch Number
- Next Due Date
- Notes/Remarks

#### 3.5 Appointment Information
- Appointment ID (unique identifier)
- Child ID
- Vaccine ID
- Scheduled Date
- Appointment Status (Scheduled, Completed, Cancelled, Missed)
- Notes

### 4. Business Rules
1. Each child must have at least one parent/guardian registered
2. A parent/guardian can have multiple children
3. Each vaccine has a recommended age for administration
4. A child can receive multiple vaccines at different times
5. Each immunization record must reference a valid child and vaccine
6. Appointments must be scheduled for future dates
7. An appointment becomes an immunization record once completed

### 5. Key Business Processes
1. **Child Registration**: Register new child with parent/guardian details
2. **Vaccine Management**: Add and maintain vaccine information
3. **Immunization Recording**: Record when a child receives a vaccine
4. **Appointment Scheduling**: Schedule future vaccine appointments
5. **Report Generation**: Generate immunization certificates and due date reports
