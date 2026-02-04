# PUSL2019: Information Management & Retrieval (25/AU/M)
## Project: Integrated Water Billing & Information System

### Primary Developer & Architect
**Developed by:** [Thisara dewmith]  
**Academic Year:** Year 2, Semester 1  

---

##  Technical Project Overview
This project was developed as part of the PUSL2019 module to demonstrate advanced capabilities in data management, information retrieval, and system automation. The system facilitates the storage and efficient retrieval of utility consumption data, customer records, and financial transactions.

## Core Technical Implementation
I architected the system using a modular PHP/MySQL framework to ensure high data integrity and fast retrieval speeds:

* **Information Retrieval:** Implemented complex SQL queries to fetch real-time consumption data and generate automated billing reports.
* **Data Management:** Designed a relational database schema to handle one-to-many relationships between customers and their monthly meter readings.
* **Automated Document Retrieval:** Integrated the FPDF library to allow the system to generate and retrieve PDF invoices dynamically.

##  System Features (My Contributions)
* **Administrative Dashboard:** Full CRUD (Create, Read, Update, Delete) operations for staff and tariff management.
* **Automated Billing Engine:** Logic that calculates tier-based water costs based on historical and current meter inputs.
* **Complaint & Resolution Tracking:** A retrieval system that allows staff to search and filter unresolved customer issues.
* **Security:** Implemented session management and secure database connection protocols.

## Modular Architecture
* `/Backend/Admin`: Administrative control logic and user management.
* `/Backend/BillingClerk`: Billing cycle processing and usage retrieval.
* `/Backend/Common`: Core database configuration and security constants.
* `/Frontend`: Responsive CSS architectures and UI components.
* `/sql`: Relational database schema and initial data dump.

---
*This repository serves as a professional record of the technical requirements met for the PUSL2019 Information Management & Retrieval module.*
