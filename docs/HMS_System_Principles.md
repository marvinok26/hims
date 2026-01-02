# Hospital Management System (HMS)
## System Principles

This document defines the core system principles guiding the design, development, and operation of the Hospital Management System. These principles apply across all modules, roles, and deployments.

## 1. Mobile-First & PWA
- Design for mobile devices first; desktop is secondary
- System must be installable as a Progressive Web App (PWA)
- Support offline operation for critical workflows
- Enable push notifications for alerts and reminders

## 2. Centralized Design System
- All colors, typography, and UI components must be centralized
- Approved colors only: #ef6e6e, #ffaa2a, #22c6ab, black, white
- No inline styles or undocumented components
- Use icons from an installed icon library (e.g., Heroicons, FontAwesome)
- All icons including social media icons must come from the chosen library

## 3. Role-Based Access Control (RBAC)
- Every user action must be permission-based
- Roles define access; no shared accounts
- All sensitive actions must be logged

## 4. Clean Architecture
- Strict separation of UI, services, and data models
- UI must not contain business logic
- No hardcoded medical or configuration data

## 5. Patient Safety & Data Integrity
- Medical records are immutable and versioned
- Previous medication and prescription history must be preserved
- Soft deletes only; no destructive deletes

## 6. Security & Compliance
- Encrypt sensitive data at rest and in transit
- Session tracking and timeout enforcement
- Append-only audit logs retained for compliance

## 7. Clinical Workflow Accuracy
- System must follow real hospital workflows
- Clinical actions require confirmation
- Clear status indicators for every patient stage

## 8. Inpatient & Medication Safety
- Medication administration must follow schedules
- Ward, bed, and nurse assignments must be explicit
- Discharge requires clinical and billing clearance

## 9. Knowledge Base & SOPs
- Role-based manuals and SOPs
- Version-controlled documents only
- Approval required before clinical use

## 10. Performance & Reliability
- Graceful handling of slow or lost network connections
- Background jobs for non-critical operations
- System must remain usable during peak hours

## 11. Form Validation & Data Quality
- Every form must have comprehensive validation (client-side and server-side)
- All phone number fields must include country prefix selector
- Display clear, actionable error messages
- Prevent invalid data entry before submission
- Required fields must be clearly marked

## 12. Internationalization & Localization
- All user-facing text must be translatable
- Support multiple languages (English, Swahili, etc.)
- Date, time, and currency formatting based on locale
- Right-to-left (RTL) layout support where needed

## 13. Accessibility (WCAG 2.1 Level AA)
- Keyboard navigation for all interactive elements
- Screen reader compatibility
- Sufficient color contrast ratios
- Focus indicators on all interactive elements
- Alt text for all images and icons

## 14. Error Handling & User Feedback
- Graceful error handling with user-friendly messages
- Never expose technical error details to users
- Toast notifications for success/error/warning states
- Loading states for all async operations
- Confirmation dialogs for destructive actions

## 15. Testing Requirements
- Unit tests for all business logic
- Integration tests for critical workflows
- End-to-end tests for patient journey
- Minimum 80% code coverage for core modules

## 16. API Design Standards
- RESTful API design principles
- Consistent JSON response format
- Proper HTTP status codes
- API versioning from day one
- Rate limiting and throttling

## 17. Search & Filtering
- Fast patient search by name, ID, phone number
- Advanced filtering on all list views
- Search history and recent items
- Debounced search inputs

## 18. Date & Time Handling
- Store all timestamps in UTC
- Display dates in user's local timezone
- Consistent date format across the system
- Relative time display where appropriate (e.g., "2 hours ago")

## 19. Export & Print Functionality
- Print-friendly layouts for medical documents
- PDF generation for prescriptions, lab reports, discharge summaries
- Excel/CSV export for reports and analytics
- Preserve formatting in exports

## 20. Backup & Disaster Recovery
- Automated daily database backups
- Point-in-time recovery capability
- Backup retention policy (minimum 30 days)
- Regular backup restoration testing

## 21. Pagination Standards
- All list views must support pagination
- Per-page selector on the left (10, 25, 50, 100 entries)
- Page numbers on the right side
- Previous/Next navigation buttons
- Active page highlighted with system primary color (#22c6ab)
- Hover states on page links using system colors
- Maintain per-page selection across navigation
- Show total count of items when applicable

## 22. Routing Organization
- Each portal has its own dedicated route file in `/routes/portals/`
- Portal-specific routes should be defined in their respective portal files (e.g., reception.php, triage.php)
- Shared module routes that are accessible across multiple portals should be in `/routes/portals/shared.php`
- DO NOT add feature/module routes directly to `/routes/web.php`
- `/routes/web.php` should only contain basic and guest routes
- Authentication routes are in `/routes/auth.php` (loaded via `require`)
- All authenticated feature routes must be in portal-specific files
- Route files must use proper middleware for authentication and authorization
