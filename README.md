# Smart Attendance System (Web Admin Panel + Mobile API)

Smart Attendance is a **PHP + MySQL** attendance management system. It includes:

- **Web Admin Panel**: manage colleges, majors, instructors, students, subjects, classes, lectures, excuses, and attendance reports.
- **Mobile API**: endpoints consumed by student/instructor mobile apps to fetch schedules, class reports, attendance status, and related data.

---

## Default Admin Login

- **Email**: `admin@admin.com`
- **Password**: `admin`

---

## Main Features (Admin Panel)

- **Dashboard**: quick stats (counts of colleges, majors, subjects, instructors, students, classes).
- **Colleges / Majors / Subjects**: CRUD management.
- **Instructors / Students**: CRUD management, active/inactive flags.
- **Classes**:
  - Assign instructor + subject
  - Schedule (days + time) and date range
  - Lecture count tracking
- **Lectures**:
  - View lecture list and attendance counts (present / excused / absent)
  - View students per lecture
- **Excuses**:
  - Excuse submission data and approval workflow (New / Approved / Rejected)
- **Attendance Analytics**:
  - Attendance counts and **attendance percentages** (present/absent/excused) in reports

---

## Mobile API

The project exposes simple HTTP endpoints for mobile clients (JSON responses), including:

- `studentApi.php`: student-related endpoints (registered classes, class report, attendance flags, etc.)
- `instructorApi.php`: instructor-related endpoints
- `api.php`: additional API endpoints (project-specific)

---

## Tech Stack

- **Backend**: PHP (procedural), MySQL/MariaDB
- **Frontend**: HTML, CSS, Bootstrap 4, jQuery
- **UI Components**: DataTables, Select2 (searchable dropdowns)

---

## Setup (Local)

1. **Copy project** into your web root (example: `C:\xampp\htdocs\smartAttendance`)
2. **Create database** and import schema:
   - Import: `db/smart_attendance_db.sql`
3. **Configure DB connection**:
   - Update credentials in `include/connection.php`
4. Open:
   - Admin Panel: `http://localhost/smartAttendance/`

---

## Screenshots

> **Note**: Screenshots need to be added to `docs/screenshots/` folder.  
> See `docs/screenshots/README.txt` for the list of required screenshot files.

### Dashboard

![Dashboard](docs/screenshots/01-dashboard.png)

### Login

![Login](docs/screenshots/02-login.png)

### Instructors Management

![Instructors Management](docs/screenshots/03-instructors.png)

### Students Management

![Students Management](docs/screenshots/04-students.png)

### Excuses Management

![Excuses Management](docs/screenshots/05-excuses.png)

### Lecture Attendance Report

![Lecture Attendance Report](docs/screenshots/06-lecture-attendance-report.png)

### Classes Management

![Classes Management](docs/screenshots/07-classes.png)


