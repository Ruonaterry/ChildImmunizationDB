# Logical and Physical Data Model
## Child Immunization Management System

### Logical Model - Relational Schema

#### Table 1: PARENT_GUARDIAN
```
PARENT_GUARDIAN(parent_id, first_name, last_name, relationship, phone_number, email, address)
```

#### Table 2: CHILD
```
CHILD(child_id, first_name, last_name, date_of_birth, gender, blood_group, place_of_birth, registration_date, parent_id)
```

#### Table 3: VACCINE
```
VACCINE(vaccine_id, vaccine_name, description, manufacturer, dosage, storage_requirements, recommended_age_months)
```

#### Table 4: IMMUNIZATION_RECORD
```
IMMUNIZATION_RECORD(record_id, child_id, vaccine_id, date_administered, healthcare_worker, batch_number, next_due_date, notes)
```

#### Table 5: APPOINTMENT
```
APPOINTMENT(appointment_id, child_id, vaccine_id, scheduled_date, status, notes)
```

---

### Functional Dependencies

#### PARENT_GUARDIAN
- parent_id → first_name, last_name, relationship, phone_number, email, address

#### CHILD
- child_id → first_name, last_name, date_of_birth, gender, blood_group, place_of_birth, registration_date, parent_id

#### VACCINE
- vaccine_id → vaccine_name, description, manufacturer, dosage, storage_requirements, recommended_age_months

#### IMMUNIZATION_RECORD
- record_id → child_id, vaccine_id, date_administered, healthcare_worker, batch_number, next_due_date, notes

#### APPOINTMENT
- appointment_id → child_id, vaccine_id, scheduled_date, status, notes

---

### Normalization Analysis

#### First Normal Form (1NF)
✓ All tables are in 1NF because:
- All attributes contain atomic values
- No repeating groups exist
- Each column has a unique name
- Each row is unique (identified by primary key)

#### Second Normal Form (2NF)
✓ All tables are in 2NF because:
- They are already in 1NF
- All non-key attributes are fully dependent on the primary key
- No partial dependencies exist (all PKs are single attributes)

#### Third Normal Form (3NF)
✓ All tables are in 3NF because:
- They are already in 2NF
- No transitive dependencies exist
- All non-key attributes depend only on the primary key

**Conclusion:** All tables are fully normalized to 3NF.

---

### Physical Model - Data Types and Constraints

#### Table 1: PARENT_GUARDIAN
| Column Name    | Data Type    | Constraints           |
|----------------|--------------|----------------------|
| parent_id      | INT          | PRIMARY KEY, AUTO_INCREMENT |
| first_name     | VARCHAR(50)  | NOT NULL             |
| last_name      | VARCHAR(50)  | NOT NULL             |
| relationship   | VARCHAR(20)  | NOT NULL             |
| phone_number   | VARCHAR(15)  | NOT NULL             |
| email          | VARCHAR(100) | NULL                 |
| address        | VARCHAR(200) | NOT NULL             |

#### Table 2: CHILD
| Column Name       | Data Type    | Constraints           |
|-------------------|--------------|----------------------|
| child_id          | INT          | PRIMARY KEY, AUTO_INCREMENT |
| first_name        | VARCHAR(50)  | NOT NULL             |
| last_name         | VARCHAR(50)  | NOT NULL             |
| date_of_birth     | DATE         | NOT NULL             |
| gender            | VARCHAR(10)  | NOT NULL             |
| blood_group       | VARCHAR(5)   | NULL                 |
| place_of_birth    | VARCHAR(100) | NULL                 |
| registration_date | DATE         | NOT NULL             |
| parent_id         | INT          | FOREIGN KEY, NOT NULL |

#### Table 3: VACCINE
| Column Name            | Data Type     | Constraints           |
|------------------------|---------------|----------------------|
| vaccine_id             | INT           | PRIMARY KEY, AUTO_INCREMENT |
| vaccine_name           | VARCHAR(100)  | NOT NULL, UNIQUE     |
| description            | TEXT          | NULL                 |
| manufacturer           | VARCHAR(100)  | NULL                 |
| dosage                 | VARCHAR(50)   | NULL                 |
| storage_requirements   | VARCHAR(200)  | NULL                 |
| recommended_age_months | INT           | NULL                 |

#### Table 4: IMMUNIZATION_RECORD
| Column Name        | Data Type    | Constraints           |
|--------------------|--------------|----------------------|
| record_id          | INT          | PRIMARY KEY, AUTO_INCREMENT |
| child_id           | INT          | FOREIGN KEY, NOT NULL |
| vaccine_id         | INT          | FOREIGN KEY, NOT NULL |
| date_administered  | DATE         | NOT NULL             |
| healthcare_worker  | VARCHAR(100) | NOT NULL             |
| batch_number       | VARCHAR(50)  | NULL                 |
| next_due_date      | DATE         | NULL                 |
| notes              | TEXT         | NULL                 |

#### Table 5: APPOINTMENT
| Column Name    | Data Type    | Constraints           |
|----------------|--------------|----------------------|
| appointment_id | INT          | PRIMARY KEY, AUTO_INCREMENT |
| child_id       | INT          | FOREIGN KEY, NOT NULL |
| vaccine_id     | INT          | FOREIGN KEY, NOT NULL |
| scheduled_date | DATE         | NOT NULL             |
| status         | VARCHAR(20)  | NOT NULL, DEFAULT 'Scheduled' |
| notes          | TEXT         | NULL                 |

---

### Referential Integrity Constraints

1. CHILD.parent_id REFERENCES PARENT_GUARDIAN.parent_id
2. IMMUNIZATION_RECORD.child_id REFERENCES CHILD.child_id
3. IMMUNIZATION_RECORD.vaccine_id REFERENCES VACCINE.vaccine_id
4. APPOINTMENT.child_id REFERENCES CHILD.child_id
5. APPOINTMENT.vaccine_id REFERENCES VACCINE.vaccine_id
