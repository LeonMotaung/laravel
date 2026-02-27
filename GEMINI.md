# GEMINI.md — Municipal Complaint & Records Platform (PHP/Laravel)

## Project Overview
We are building a Municipal Complaint Management System (CMS) for a local municipality (all departments + subdivisions such as Infrastructure → Water, Electricity, Roads). The system must support citizen complaint submission, status tracking, ETA/SLA management, staff workflows, evidence upload, audit logs, and a super_admin role. The system must be future-ready to add a Records Management System (RMS) module (retention, archiving, classification).

**Primary stack**
- PHP 8.2+
- MySQL
- Blade + Tailwind
- Storage: local filesystem in dev, S3-compatible or cloud storage in prod

## Core Requirements (Must-Haves)
### Roles (RBAC)
- `super_admin` (municipality-wide control)
- `department_admin` (manage users within their department)
- `supervisor` (assign complaints, monitor SLAs, approve closures if required)
- `officer` (work on complaints, update status/ETA, upload resolution evidence)
- `clerk` (capture complaints on behalf of citizens)
- `auditor` (read-only)
- `citizen` (public)

### Super Admin abilities
- Create/edit/deactivate departments
- Create/edit/deactivate subdivisions
- Create staff accounts across all departments
- Assign roles and department/subdivision scope to users
- Reset passwords / force password change
- View all audit logs and reports

### Complaint workflow
Statuses (minimum):
- Pending
- Assigned
- In Progress
- Resolved
- Closed
- Rejected (with reason)
Optional:
- Awaiting Information
- Reopened

### Evidence
- Upload images (JPG/PNG), documents (PDF), videos (MP4)
- Evidence attached to a complaint
- Separate evidence for complaint submission and for resolution proof

### SLA/ETA
- ETA field on complaint
- SLA rules per subdivision + priority (Low/Medium/High/Critical)
- SLA flags: on-track / approaching breach / breached
- Escalations to supervisors on breach (notification + audit entry)

### Citizen tracking
- Track by reference number
- See status, ETA, history timeline
- View resolution notes and evidence when resolved/closed

### Audit logging (MFMA/AGSA readiness)
Log events:
- logins
- complaint create/update/status/eta changes
- assignment changes
- evidence uploads
- admin actions (user/department/subdivision changes)

Audit record must store:
- user_id
- action
- entity_type + entity_id
- timestamp
- IP address (recommended)
- metadata JSON (optional)

## Future: Records Management System (RMS)
Design now so it can be added later without refactoring:
- Closed complaint can be packaged into a record
- Retention rules (years) by record category
- Archive/disposal workflow + approvals
- File plan (classification) per department

## Non-Functional Requirements
- HTTPS required in production
- Strong password hashing (Laravel defaults)
- Strict authorization (Policies + Gates)
- Secure uploads (validate type/size, store outside web root where possible)
- Daily backups (DB + storage index)
- Scalable storage (1–2TB year 1, 5–8TB 5 years typical)

## Development Standards
- Use Laravel migrations + seeders
- Use Form Requests for validation
- Use Policies for authorization
- Use Services for business logic (avoid fat controllers)
- Use UUID primary keys for core entities
- Use soft deletes for departments/subdivisions/users (recommended)
- Prefer queue jobs for notifications

## Data Model (Minimum Tables)
- users
- departments
- subdivisions
- complaints
- complaint_updates (history)
- complaint_evidence
- sla_rules
- notifications_log
- audit_logs

## Suggested Milestones
1. Auth + RBAC + super_admin panel
2. Departments + subdivisions CRUD
3. Complaint submission (citizen + clerk)
4. Complaint management (assign, status, ETA)
5. Evidence uploads
6. SLA engine + escalation notifications
7. Reporting dashboard
8. RMS module (phase 2)

## How Gemini Should Respond
When asked to generate code:
- Provide Laravel-ready code (controllers, models, migrations, policies, routes)
- Include validation and authorization
- Follow secure coding practices
- Keep code modular (Services, Requests, Policies)
- Avoid insecure file upload patterns
- Use database transactions where needed
- Provide clear instructions for where to place files

## Local Development Notes
- Use `.env` for DB credentials
- Use `php artisan storage:link` for public files (if needed)
- Configure `FILESYSTEM_DISK=local` in dev and `s3` in production

## Branding / UI
- Login page should display Mafube LM coat of arms image
- Keep UI professional and government-style
- Do not use flashy animations