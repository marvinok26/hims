# Hospital Management System
## Feature Separation: MVP vs Full System

This document defines a clear, scalable separation between the Minimum Viable Product (MVP) and the Full Enterprise System for a mobile-first Hospital Management System built using Laravel, MySQL, Vue.js, and Tailwind CSS.

---

## PART A: MINIMUM VIABLE PRODUCT (MVP)

The MVP is the smallest complete system capable of running a real clinic or small hospital while remaining scalable into a full enterprise platform.

### 1. Core Platform & Security (MVP)
- Email and password authentication
- Role-Based Access Control (RBAC) using defined roles
- Permission-gated screens and actions
- Session and device tracking
- Audit logs for clinical actions

### 2. Attendance & Basic HR (MVP Foundation)
- Mobile clock-in and clock-out for all staff
- Shift-based attendance (day/night)
- Attendance reports by role and department
- Staff profiles with role assignment

### 3. Patient Registration & Billing (MVP)
- Patient demographic capture
- Unique Patient ID and Visit ID generation
- Payment mode selection: Cash, M-Pesa, Insurance (basic capture)
- Basic insurance details recording

### 4. Triage / Vitals (MVP)
- Weight, blood pressure, temperature, pulse, oxygen saturation
- Time-stamped vitals per visit
- Nurse role-based data entry

### 5. Doctor Consultation (MVP Core Clinical Module)
- Access to full patient visit history
- Manual entry of previous medication history
- View and manage previous prescriptions
- Clinical notes and diagnosis entry
- Lab test orders and medication prescriptions
- Decision routing: Lab, Pharmacy, or Admission

### 6. Laboratory Management (MVP)
- Lab test ordering by doctors
- Sample status: Ordered → Collected → Ready
- Result entry by lab technicians
- Doctor access to lab results

### 7. Pharmacy Management (MVP)
- Basic drug inventory
- Prescription viewing and dispensing
- Partial and complete dispensing tracking

### 8. Basic Inpatient Management (MVP – Limited)
- Patient admission flagging
- Admission reason and dates
- Daily doctor progress notes
- Simple discharge process

### 9. Discharge Management (MVP)
- Doctor discharge summary
- Discharge prescriptions
- Manual follow-up date entry

### 10. Dashboards & Reporting (MVP)
- Admin dashboard: patients, revenue, attendance
- Doctor dashboard: patients seen, pending labs

### 11. Mobile-First & PWA (MVP)
- Installable Progressive Web App (PWA)
- Offline patient registration and vitals capture
- Internal push notifications

---

## PART B: FULL ENTERPRISE SYSTEM

The Full System expands the MVP into a multi-hospital, regulation-ready healthcare operating platform.

### 12. Advanced Clinical Intelligence
- ICD-10 diagnosis coding
- LOINC lab test standardization
- ATC drug classification
- Drug interaction and allergy alerts
- Critical lab value escalation

### 13. Advanced Laboratory System
- Barcode-based sample tracking
- Age and gender-based reference ranges
- Lab turnaround time analytics
- Doctor result sign-off workflows

### 14. Advanced Pharmacy System
- Batch-level inventory tracking
- Expiry forecasting and alerts
- Controlled drugs approval workflows
- Regulatory compliance reports

### 15. Full Inpatient Management
- Ward, room, and bed management
- Real-time bed availability dashboard
- Nurse assignments and shift handovers
- Medication administration records (MAR)
- Diet schedules and vitals trend graphs

### 16. Billing & Insurance (Enterprise)
- Itemized billing per service
- Insurance pre-authorization
- Claims submission and tracking
- Claim rejection and resubmission workflows

### 17. Administration & Analytics
- Hospital admin dashboards
- Medical director clinical outcome reports
- Finance revenue and claims analytics
- HR staff utilization and shift optimization

### 18. Knowledge Base & SOP Module
- Role-based manuals and guides
- Pre-op and post-op procedures
- Emergency protocols
- Version-controlled documents
- PDF and video support

### 19. Multi-Clinic / Multi-Hospital Architecture
- Hospital group and branch hierarchy
- Central admin with role inheritance
- Shared master data and isolated patient data
- Cross-branch reporting

### 20. Communication & Integrations
- SMS, WhatsApp, and Email notifications
- M-Pesa payments and reconciliation
- Insurance API integrations
