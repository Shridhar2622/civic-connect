# Software Requirements Specification
## Civic-Connect: Smart City Complaint Management System

**Course Code:** [Insert Course Code]  
**Course Name:** [Insert Course Name]  

**Student Names:** [Insert Student Name(s)]  
**Student Registration Numbers:** [Insert Reg Numbers]  

**Prepared for:** Continuous Assessment 3, Spring 2025  

---

### Table of Contents
1. Introduction
2. General Description
3. Specific Requirements
4. Analysis Models
5. Github Link
6. Deployed Link
7. Client Approval Proof
8. Client Location Proof
9. Transaction ID Proof
10. Email Acknowledgement
11. GST No

---

## 1. Introduction
### 1.1 Purpose
The purpose of this Software Requirements Specification (SRS) is to document the complete requirements for the "Civic-Connect" system. This document will serve as the primary guide for software engineers, designers, and testers to implement and verify the software product.

### 1.2 Scope
**Product Name:** Civic-Connect: Smart City Complaint Management System  
**Description:** Civic-Connect is a web-based platform designed to bridge the gap between citizens and municipal authorities. 
* **What it will do:** Allow citizens to register, report infrastructure issues (like potholes, broken streetlights) with image proof and geolocation, track complaint status, and receive notifications. It will allow administrators to verify and assign complaints to municipal workers. It will allow workers to update the status of assigned tasks.
* **Benefits/Goals:** To provide an effective, transparent, parameter-driven reporting capability with real-time updates, ensuring faster civic response times and clear department monitoring.

### 1.3 Definitions, Acronyms, and Abbreviations
* **SRS:** Software Requirements Specification
* **RBAC:** Role-Based Access Control
* **UI/UX:** User Interface / User Experience

### 1.4 References
* Laravel Framework Documentation
* MongoDB Documentation
* Leaflet.js Mapping Library Documentation

### 1.5 Overview
The rest of this document outlines the general description of the system, including user characteristics and constraints, followed by specific functional and non-functional requirements. It concludes with analysis models and project deployment proofs.

---

## 2. General Description
### 2.1 Product Perspective
Civic-Connect is an independent, newly developed web application. It relies on a Laravel (PHP) backend, MongoDB for flexible document storage (NoSQL), and integrates Leaflet.js for mapping and geolocation capabilities. 

### 2.2 Product Functions
* **User Authentication & RBAC:** Secure login and registration for Citizens, Workers, and Admins.
* **Complaint Reporting:** Form submission with title, category, description, geolocation (map pin), and image upload.
* **Complaint Tracking:** A visual timeline/progress bar showing statuses (Pending, Verified, In Progress, Resolved, Closed).
* **Admin Dashboard:** Centralized view to verify complaints and assign them to specific workers.
* **Worker Dashboard:** View assigned tasks and update statuses with comments.

### 2.3 User Characteristics
* **Citizens:** General public with basic internet browsing skills. Require an intuitive, mobile-friendly interface.
* **Workers:** Field staff who need clear, concise task lists and easy status update forms.
* **Admins:** Municipal supervisors who need analytical views, verification capabilities, and assignment controls.

### 2.4 General Constraints
* Must run on modern web browsers (Chrome, Firefox, Safari, Edge).
* Requires active internet connection for map rendering and image uploads.

### 2.5 Assumptions and Dependencies
* Assumption: Users have access to a device with a camera or file system to upload proof of issues.
* Dependency: MongoDB server must be running and accessible for data persistence.

---

## 3. Specific Requirements
### 3.1 External Interface Requirements
#### 3.1.1 User Interfaces
* Modern, responsive UI adopting a split-screen government portal aesthetic.
* Minimalist color palette utilizing trustworthy navy blues and crisp whites.
* Dashboard layouts tailored to the user's specific role.
#### 3.1.2 Hardware Interfaces
* None specified beyond standard client devices (PC, smartphone).
#### 3.1.3 Software Interfaces
* **Database:** MongoDB (via `mongodb/laravel-mongodb` package).
* **Maps:** Leaflet.js via CDN.
#### 3.1.4 Communications Interfaces
* HTTP/HTTPS protocols for web traffic.
* SMTP configuration for email notifications.

### 3.2 Functional Requirements

#### 3.2.1 User Authentication and Authorization
* **3.2.1.1 Introduction:** Secure access to the system.
* **3.2.1.2 Inputs:** Email, Password, Role (during registration), Name.
* **3.2.1.3 Processing:** Hash passwords, validate against DB, establish session.
* **3.2.1.4 Outputs:** Redirect to appropriate dashboard (Citizen, Admin, Worker).
* **3.2.1.5 Error Handling:** Invalid credentials trigger validation messages on the UI.

#### 3.2.2 Complaint Management (Citizen)
* **3.2.2.1 Introduction:** Citizens reporting a new issue.
* **3.2.2.2 Inputs:** Title, Category, Description, Image File, Latitude, Longitude.
* **3.2.2.3 Processing:** Save document to MongoDB, initialize status as 'Pending', store image in public/storage.
* **3.2.2.4 Outputs:** Success message, new entry on Citizen dashboard.
* **3.2.2.5 Error Handling:** Form validation errors if required fields are missing.

#### 3.2.3 Complaint Assignment (Admin)
* **3.2.3.1 Introduction:** Admins assigning verified tasks.
* **3.2.3.2 Inputs:** Worker Selection ID.
* **3.2.3.3 Processing:** Update complaint document with `worker_id`, change status to 'Assigned'. Trigger `ComplaintStatusUpdated` notification.
* **3.2.3.4 Outputs:** Updated UI reflecting assigned worker.

### 3.5 Non-Functional Requirements
#### 3.5.1 Performance
* Pages should load in < 2 seconds on standard broadband connections.
#### 3.5.2 Reliability
* The system shall properly lock finalized complaints (Resolved/Closed) from further edits to maintain data integrity.
#### 3.5.3 Availability
* Target 99% uptime during standard operation.
#### 3.5.4 Security
* Role middleware must prevent cross-role access (e.g., Citizens cannot access Admin routes). Passwords must be hashed using Bcrypt.
#### 3.5.5 Maintainability
* Codebase adheres to Laravel MVC standards and eloquent models for easy future maintenance.
#### 3.5.6 Portability
* Highly portable web application containerizable via Docker.

### 3.7 Design Constraints
* Custom CSS overriding default framework styles to match the required high-end "Dribbble-quality" government portal aesthetic.

### 3.9 Other Requirements
* None at this time.

---

## 4. Analysis Models
### 4.1 Data Flow Diagrams (DFD)
*(Insert DFD Image Here illustrating User -> Web UI -> Controller -> MongoDB flow)*

---

## 5. Github link
[Insert GitHub Repository Link Here]

## 6. DEPLOYED LINK
[Insert Vercel/Heroku/AWS Deployed Link Here]

## 7. CLIENT APPROVAL PROOF
*(Insert Screenshot or Approval Document Here)*

## 8. CLIENT LOCATION PROOF
*(Insert Location Details/Map Screenshot Here)*

## 9. TRANSACTION ID PROOF
*(Insert Payment/Transaction ID details Here)*

## 10. EMAIL ACKNOWLEDGEMENT
*(Insert Screenshot of Email Acknowledgement Here)*

## 11. GST No
[Insert GST Number Here, if applicable]
