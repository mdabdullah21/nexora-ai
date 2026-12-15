# NEXORA AI

### Enterprise Operations Management Platform

**One Platform. Smarter Teams. Better Decisions.**

NEXORA AI is a centralized, web-based Enterprise Operations Management Platform designed to help organizations manage their people, teams, projects and day-to-day operations from one place. It brings essential operational workflows into a unified system, with dashboards, reports and AI-assisted insights to support better decisions.

> **Project status:** In development. This repository currently contains the project overview and documentation. The full source code will be added as development progresses.
>
> **Project type:** Web-based Enterprise Management System — Academic Final-Year Project
> **Development approach:** AI-assisted development using Cursor, with a Laravel-based architecture.

## Vision & Objectives

| Objective | Expected value |
|---|---|
| Centralize operations | Keep employee, team, project and task information in one platform |
| Improve accountability | Make ownership, deadlines, targets and progress visible |
| Support management decisions | Provide dashboards, reports and performance summaries |
| Reduce manual work | Digitize routine workflows such as attendance, leave and task updates |
| Introduce AI assistance | Generate summaries, identify patterns and suggest improvements for human review |

## User Roles

| Role | Main responsibility |
|---|---|
| Super Admin | Manage the platform, company configuration, users, roles and permissions |
| CEO / Business Owner | View organization-wide dashboards, reports and business performance |
| Operations Manager | Coordinate departments, teams, projects, targets and operational delivery |
| HR Manager | Manage employee records, attendance, leave and HR workflows |
| Team Leader | Assign and monitor team tasks, progress and performance |
| Employee | View assigned work, update tasks, submit leave requests and manage own profile |

Access to information and actions depends on each user's role and permissions.

## Main Modules

1. **Authentication & Access Control** — Secure login/logout, password reset, user profiles, role-based access and permission checks.
2. **Role-Based Dashboards** — Different dashboards for executives, operations, HR, team leaders and employees.
3. **Employee Management** — Employee profiles, departments, designations, joining dates, documents and employment status.
4. **Department & Team Management** — Departments and teams, team leaders and members, team targets.
5. **Attendance Management** — Check-in/check-out, attendance status, late records and monthly reports.
6. **Leave Management** — Leave types, requests, approval/rejection workflow, balances and history.
7. **Project Management** — Project creation, member assignment, milestones, deadlines, status and progress tracking.
8. **Task Management** — Assignment, priority, due dates, subtasks, comments, attachments and list/Kanban views.
9. **CRM** — Client and lead records, deals, follow-ups, pipeline stages and communication history.
10. **Meetings** — Schedules, participants, agendas, notes, action items and meeting history.
11. **KPI & Performance** — Individual/team targets, achievement tracking, reviews and performance summaries.
12. **Reports & Analytics** — Attendance, employee, project, task, KPI and basic finance reports with charts and export.
13. **AI Assistant & Insights** — AI-assisted summaries, report generation, performance analysis and project-risk observations.
14. **Finance (Basic)** — Simple revenue, expense and transaction tracking with monthly overview.
15. **Notifications & Settings** — In-app notifications, company settings, security settings and activity logs.

## Development Priorities

- **P0 — Core MVP:** Authentication, roles/permissions, dashboards, employees, departments, teams, attendance, leave, projects and tasks.
- **P1 — Extended MVP:** KPI/performance, basic reports, meetings, CRM and basic AI reporting/insights.
- **P2 — Advanced:** Finance enhancements, advanced AI recommendations and deeper risk analysis.

Development begins with the P0 workflows, completing and testing the core end-to-end processes before expanding into advanced modules.

## Technology Stack

| Layer | Technology |
|---|---|
| Backend | PHP with Laravel |
| Frontend | HTML5, CSS3, JavaScript, jQuery and Laravel Blade |
| UI Framework | Bootstrap 5 |
| Asynchronous requests | AJAX / jQuery |
| Database | MySQL |
| Development assistant | Cursor AI |
| Version control & collaboration | Git and GitHub |

## System Architecture

- **Presentation Layer:** Blade templates, HTML, CSS, Bootstrap and jQuery.
- **Application Layer:** Laravel routes, middleware, controllers, form requests, services, policies and Eloquent models.
- **Data Layer:** MySQL database with migrations, relationships, indexes and foreign-key constraints.
- **AI Layer:** A separate service layer that sends only permitted, necessary context to an AI provider and returns advisory insights.

Typical request flow: User Interface → Laravel Route & Middleware → Controller / Validation → Service & Model → MySQL → Response to the Interface.

## Core Data Entities

`users`, `roles`, `permissions`, `employees`, `departments`, `designations`, `teams`, `team_members`, `projects`, `project_members`, `milestones`, `tasks`, `task_comments`, `task_attachments`, `attendances`, `leave_types`, `leave_requests`, `kpis`, `performance_records`, `clients`, `leads`, `deals`, `meetings`, `notifications`, `activity_logs`

Laravel's `users` table handles authentication. Employee-specific information is stored in a separate `employees` table linked through `employees.user_id`. Relationships and foreign keys are defined through migrations.

## Key Workflows

- **Employee onboarding:** Admin creates employee profile → assigns department/designation and role → creates login access → employee signs in.
- **Leave request:** Employee submits request → HR/manager reviews → approves or rejects → employee is notified → history is updated.
- **Project & task delivery:** Manager creates project → assigns members → creates tasks → team updates progress → manager reviews delivery.
- **Performance tracking:** Manager defines KPI/target → tracks achievement → reviews results → generates performance report and optional AI insights.

## Team

| Member | Responsibility |
|---|---|
| **Abdullah** — Team Leader | Architecture, Laravel setup, database design, authentication/authorization, core integration, AI service, GitHub administration, code review and coordination |
| Nasim | Backend and database implementation: models, migrations, controllers, validation and module testing |
| Munni | Junior frontend: Bootstrap/Blade layouts, dashboard UI, employee list/forms and basic AJAX integration |
| Jannat | Junior frontend: login/profile, leave and meeting interfaces, form testing, bug reporting and documentation |

## Security & Quality

- Secure password hashing, CSRF protection and server-side input validation.
- Authentication, roles and permissions enforced on the server — hiding a UI button is not authorization.
- Laravel Eloquent / parameterized queries; escape user-generated output in Blade.
- Validate file uploads and restrict file types, size and storage access.
- Database credentials and AI API keys stay in environment variables — never commit `.env` or secrets to GitHub.
- Activity logs, backups and appropriate access restrictions for employee and company data.
- AI features use only authorized data. AI output is advisory; important actions require human review and approval.

## Roadmap

| Phase | Focus |
|---|---|
| 1 | Environment setup, repository, project context and UI foundation |
| 2 | Authentication, roles, permissions and base dashboards |
| 3 | Employee, department, designation and team management |
| 4 | Attendance and leave workflows |
| 5 | Project and task management |
| 6 | CRM, meetings, KPI and reports |
| 7 | AI integration, notifications, finance basics and refinements |
| 8 | Testing, security review, documentation, deployment and presentation |

## Documentation

- [Project Overview (PDF)](docs/NEXORA_AI_Project_Overview.pdf)

Academic deliverables may include: Software Requirements Specification (SRS), use case diagram, ER diagram, class diagram, activity diagram, sequence diagram, system architecture, database schema, UI/UX design, source code, test cases and test report, user manual, technical documentation and final presentation.

---

**NEXORA AI — One Platform. Smarter Teams. Better Decisions.**
