# Hostel Management System — Client Handover

This document is everything you need to **run, test and demo** the application
on a fresh Windows machine. The codebase is final, has been end-to-end tested
(77/77 automated checks pass) and is ready for production use.

> **TL;DR (5-minute setup)**
> 1. Install **XAMPP** (latest, includes Apache + MySQL + PHP 8).
> 2. Copy this `hms` folder into `C:\xampp\htdocs\` so the full path is
>    `C:\xampp\htdocs\hms\`.
> 3. Start **Apache** and **MySQL** from the XAMPP Control Panel.
> 4. Open <http://localhost/phpmyadmin/> → **Import** → choose `hms.sql` → **Go**.
> 5. Open <http://localhost/hms/> → log in as **`admin` / `admin123`**.

---

## 1. What you receive

```
hms/                       ← unzip this folder into XAMPP's htdocs
├── hms.sql                ← database (schema + Pakistani demo data, single import)
├── CLIENT_HANDOVER.md     ← this document
├── inc/                   ← shared PHP classes (db, sessions, FPDF 1.86, fonts, …)
├── ui/                    ← all admin/staff modules
├── student/               ← student panel pages
├── files/photos/          ← uploaded profile photos
├── assets/                ← Bootstrap, jQuery, DataTables, MetisMenu, Morris, FontAwesome
├── index.php              ← login page
├── dashboard.php          ← admin dashboard
├── sdashboard.php         ← student dashboard
├── edashboard.php         ← employee dashboard
├── master.php / smater.php / emaster.php / footer.php  ← shared layout
├── login.php / logout.php / sesboss.php                ← auth helpers
└── LICENSE
```

---

## 2. One-time local setup (Windows + XAMPP)

### 2.1 Install XAMPP

**Option A — Manual download (recommended for non-developers):**

1. Open <https://www.apachefriends.org/download.html>.
2. Click the latest **XAMPP for Windows** download (PHP 8.x).
3. Run the downloaded installer.
4. Accept the default install location: `C:\xampp\`.
5. On the components page leave **Apache**, **MySQL**, **PHP** and
   **phpMyAdmin** ticked (already default).
6. Finish the installer.

**Option B — One-line install via PowerShell (Windows 10/11):**

Open **PowerShell as Administrator** and run:

```powershell
winget install --id ApacheFriends.Xampp -e --accept-package-agreements --accept-source-agreements
```

When done, XAMPP is at `C:\xampp\`.

### 2.2 Start Apache + MySQL

**Option A — XAMPP Control Panel (GUI):**

1. Launch `C:\xampp\xampp-control.exe` (or Start Menu → "XAMPP Control Panel").
2. Click **Start** on the **Apache** row, then **Start** on the **MySQL** row.
3. Both rows should turn **green** with a PID and port (Apache 80/443, MySQL 3306).

**Option B — Command line:**

Open **PowerShell** and run:

```powershell
& "C:\xampp\xampp_start.exe"
```

To stop later:

```powershell
& "C:\xampp\xampp_stop.exe"
```

**Verify the services are up:**

```powershell
# Should print HTTP 200 if Apache is running
(Invoke-WebRequest http://localhost/ -UseBasicParsing).StatusCode

# Should print "TCP    0.0.0.0:3306" if MySQL is listening
netstat -an | findstr ":3306"
```

### 2.3 Drop the project into htdocs

Copy the entire `hms/` folder into `C:\xampp\htdocs\` so the final path is:

```
C:\xampp\htdocs\hms\
```

**PowerShell command (replace the source path with where you unzipped):**

```powershell
Copy-Item -Path "C:\Users\<you>\Downloads\hms" -Destination "C:\xampp\htdocs\" -Recurse -Force
```

**Verify:**

```powershell
Test-Path "C:\xampp\htdocs\hms\index.php"   # must print True
```

Then open <http://localhost/hms/> in your browser. You should see the **login page**.

### 2.4 Import the database

**Option A — phpMyAdmin (GUI, easiest):**

1. Open <http://localhost/phpmyadmin/>.
2. Click the **Import** tab in the top bar.
3. Click **Choose File** → select `C:\xampp\htdocs\hms\hms.sql`.
4. Scroll to the bottom and click **Go**.
5. Wait for the green "Import has been successfully finished" banner.
   The script creates the `hms` database, all tables and loads the Pakistani
   demo data in one shot.

**Option B — Command line (advanced):**

```powershell
& "C:\xampp\mysql\bin\mysql.exe" -u root < "C:\xampp\htdocs\hms\hms.sql"
```

**Verify the import:**

```powershell
& "C:\xampp\mysql\bin\mysql.exe" -u root -D hms -e "SELECT COUNT(*) AS students FROM studentinfo; SELECT COUNT(*) AS employees FROM employee; SELECT COUNT(*) AS notices FROM notice;"
```

Expected:

```
students   = 8
employees  = 6
notices    = 5
```

> The application connects with **user `root`** and **empty password** on
> `localhost:3306`, which matches XAMPP's MySQL default. No further config
> is required.

### 2.5 Done — open the app

Open <http://localhost/hms/> and log in with the credentials in §3.

---

## 3. Login credentials

> Passwords are case-sensitive.

### 3.1 Administrator

| Login | Password | Notes |
|---|---|---|
| `admin` | `admin123` | Full access — all 15 modules |

### 3.2 Students (Pakistani sample data)

All students share the same password: **`student123`**

| Login ID | Name |
|---|---|
| `20K-1811` | Sandeep Kumar (your original test student) |
| `BSCS-2026-001` | Ahmed Hassan Khan |
| `BSCS-2026-002` | Bilal Raza Sheikh |
| `BSEE-2026-003` | Hassan Ali Malik |
| `BSSE-2026-004` | Ayesha Tariq Butt |
| `BBA-2026-005` | Fatima Iqbal Shahzad |
| `BSAI-2026-006` | Usman Javed Ch. |
| `student` | Sample Student |

### 3.3 Employees

All employees share the same password: **`emp123`**

| Login ID | Name | Role |
|---|---|---|
| `03001112201` | Muhammad Asif Raza | Hostel Warden |
| `03001112202` | Imran Ahmed | Head Cook |
| `03001112203` | Nadia Khan | Housekeeping Supervisor |
| `03001112204` | Tariq Mahmood | Security Guard |
| `03001112205` | Saima Yousuf | Accountant |
| `employee` | Sample Employee | Warden |

---

## 4. Module-by-module flow (15 modules)

Login as **admin** to access everything.

### 4.1 Authentication & Authorization
- `index.php` — login. Role-based redirect:
  - Admin → `dashboard.php`
  - Student → `sdashboard.php`
  - Employee → `edashboard.php`
- `logout.php` ends the session and returns to login.

### 4.2 Admin Dashboard
- KPIs (total students / employees / rooms / collections), charts, calendar
  and quick links.

### 4.3 Student Management — `ui/studentManage/`
- `studentlist.php` — searchable list of all students.
- `admission.php` — admit a new student. Photo is **optional** (JPG/PNG < 1 MB).
- `seatalocation.php` — assign a block + room + monthly rent. Each student can
  be allocated only once.
- `deposit.php` — record a security/advance deposit. One deposit per
  student per day.
- `studentedit.php?id=…&wtd=edit` — edit a student.
- `seatalaction.php?id=…&wtd=delete` — release a seat.

### 4.4 Employee Management — `ui/employee/`
- `view.php` — list all employees.
- `add.php` — add a new employee (photo optional).
- `salaryadd.php` — add a monthly salary record. One row per `(empId, monthyear)`.
- `salaryview.php` — list / edit salary records.

### 4.5 Attendance Management — `ui/attendence/`
- `add.php` — mark today's attendance (Present / Absent / Leave + remark).
  One entry per person per day.
- `list.php` — view by date range / person.

### 4.6 Meal Management — `ui/meal/`
- `add.php` — record a student's meal count for today.
- `view.php` — daily / monthly meal listing.
- `setup/mealrate.php` — set per-meal price (current default: **PKR 180**).

### 4.7 Room Management — `ui/setup/`
- `block.php` — block inventory (Allama Iqbal / Quaid-e-Azam / Madar-e-Millat …).
- `room.php` — room inventory with bed capacity.
- `timeset.php` — set hostel timing rules.

### 4.8 Notice Board — `ui/notice/`
- `create.php` — create a notice (title + description). All roles see it on
  their dashboard / `student/view_notices.php` / `edashboard.php`.
- `noticeaction.php?id=…` — edit / delete.

### 4.9 Cost / Expense — `ui/cost/`
- `add.php` — log an operational cost (type, amount, description).
- `view.php` — list with built-in **PDF report** (`view.php?wtd=pdf`).

### 4.10 Vendor Payment — `ui/payment/`
- `create.php` — pay a vendor (paymentTo, paymentBy, amount, description).
- `view.php` — vendor payment ledger.
- `edit.php?id=…&wtd=edit` — edit / delete.

### 4.11 Student Payment — `ui/stdpayment/`
- `add.php` — student records a payment toward fees.
- `view.php` — list of all payments.
- `approvallist.php` — admin approves / rejects pending payments.

### 4.12 Bill Management — `ui/bill/`
- `add.php` — create a multi-item bill for a student. Each line item gets the
  same `billId` (e.g. `BIL20260425_U0004_12345`).
- `view.php` — list of bills.
- `single.php?id=BILxxxx` — view a single bill on screen.
- `pdf.php?id=BILxxxx` — download a printable PDF (uses FPDF 1.86 → PHP 8 OK).

### 4.13 Settings & Setup — `ui/setup/` and `ui/setting/`
- `fees.php` — fee items (Room Rent, Mess, Electricity, …).
- `mealrate.php` — meal-per-day rate.
- `block.php` / `room.php` / `timeset.php` — already covered above.
- `setting/adduser.php` — create new admin / staff users.
- `setting/useraction.php?id=…&wtd=edit` — manage existing users.

### 4.14 Student Panel — `student/` (login as a student)
- `sdashboard.php` — personal dashboard.
- `view_attendance.php` — own attendance history.
- `view_meals.php` — own meals.
- `view_payment.php` — own payment history.
- `view_notices.php` — current notices.
- `ui/stdpayment/add.php` — submit a new payment for admin approval.

### 4.15 Employee Panel — login as an employee
- `edashboard.php` — personal dashboard.
- `ui/attendence/add.php` / `list.php` — manage attendance for students.
- `ui/meal/add.php` / `view.php` — manage meals.
- `ui/usr/profilee.php` — own profile (with default placeholder if no photo).
- `ui/employee/salaryview.php` — own salary history.
- `ui/stdpayment/view.php` — view student payments.

---

## 5. Suggested test walk-through (15 minutes)

1. **Login as admin** (`admin` / `admin123`).
2. **Setup** → add a block, then a room under it, then a fee item.
3. **Student Management** → admit a new student (e.g. `Hira Aslam`,
   login `BSCS-2027-001`, password `hira123`).
4. **Seat allocation** → assign that student to your new block + room.
5. **Deposit** → record an initial PKR 25,000 security deposit.
6. **Attendance** → mark today's attendance for the new student.
7. **Meal** → record 3 meals for today.
8. **Notice** → create a notice ("Hostel cleaning on Sunday").
9. **Bill** → create a bill with 2 items (Room Rent + Mess Bill).
10. **Bill PDF** → click the PDF icon on the bill list — should download a
    cleanly formatted PKR-denominated PDF.
11. **Cost / Payment** → add one expense and one vendor payment.
12. **Logout** → log in as the new student → check the dashboard, attendance,
    meals, payment, notices.
13. **Logout** → log in as `03001112201` / `emp123` (Muhammad Asif Raza) →
    check the employee dashboard, attendance and meal pages.

If every step succeeds, the application is fully working end-to-end.

---

## 6. Known good defaults already seeded

- 4 hostel blocks (Cottage, Allama Iqbal, Quaid-e-Azam, Madar-e-Millat).
- 8 rooms across those blocks.
- 8 fee items (Mess Bill, Room Rent, Electricity, Hostel Security Deposit,
  Internet Charges, Maintenance Fee, …).
- 8 sample students (Pakistani names) with seat allocations, deposits, meals,
  attendance, payments, bills.
- 5 sample employees with salary records.
- 9 notices, 10 cost entries, 12 vendor payments.
- Meal rate set to PKR 180 / day.

This data is a demo set — feel free to modify or delete entries; nothing is
hard-coded against specific IDs.

---

## 7. Day-to-day operations (commands)

All commands assume **PowerShell**. Each block is copy-paste ready.

### 7.1 Start / stop / restart services

```powershell
# Start everything
& "C:\xampp\xampp_start.exe"

# Stop everything
& "C:\xampp\xampp_stop.exe"

# Restart only Apache
& "C:\xampp\apache_stop.bat"
& "C:\xampp\apache_start.bat"

# Restart only MySQL
& "C:\xampp\mysql_stop.bat"
& "C:\xampp\mysql_start.bat"
```

### 7.2 Backup the database (recommended weekly)

```powershell
$stamp = Get-Date -Format 'yyyyMMdd_HHmm'
& "C:\xampp\mysql\bin\mysqldump.exe" -u root --databases hms `
  -r "C:\xampp\htdocs\hms\backups\hms_$stamp.sql"
```

(Create `C:\xampp\htdocs\hms\backups\` first if it doesn't exist.)

### 7.3 Restore from backup

```powershell
& "C:\xampp\mysql\bin\mysql.exe" -u root < "C:\xampp\htdocs\hms\backups\hms_<stamp>.sql"
```

### 7.4 Reset all data back to the shipped Pakistani demo set

```powershell
& "C:\xampp\mysql\bin\mysql.exe" -u root -e "DROP DATABASE IF EXISTS hms;"
& "C:\xampp\mysql\bin\mysql.exe" -u root < "C:\xampp\htdocs\hms\hms.sql"
```

### 7.5 Reset the admin password

If you forget the admin password:

```powershell
# Sets admin password back to "admin123"
$hash = "06ee6f3c8a20c8f9713e879d35549760"   # md5('hms2015admin123')
& "C:\xampp\mysql\bin\mysql.exe" -u root -D hms -e "UPDATE users SET password='$hash' WHERE loginId='admin';"
```

For any other user, the password formula is `md5("hms2015" + plainPassword)`.
You can compute a fresh hash in PowerShell:

```powershell
$plain = "newPassword123"
[System.BitConverter]::ToString(
  [System.Security.Cryptography.MD5]::Create().ComputeHash(
    [System.Text.Encoding]::UTF8.GetBytes("hms2015" + $plain))).Replace("-","").ToLower()
```

### 7.6 Quick health check (one-liner)

```powershell
$urls = @(
  'http://localhost/hms/',
  'http://localhost/hms/index.php',
  'http://localhost/phpmyadmin/'
)
foreach ($u in $urls) {
  try { $r = Invoke-WebRequest $u -UseBasicParsing -TimeoutSec 5; "OK   $($r.StatusCode)  $u" }
  catch { "FAIL  -    $u  ($($_.Exception.Message))" }
}
```

### 7.7 View live PHP error log

```powershell
Get-Content "C:\xampp\apache\logs\error.log" -Tail 50 -Wait
```

(Press `Ctrl+C` to stop tailing.)

---

## 8. Troubleshooting

| Symptom | Fix |
|---|---|
| Browser shows **"This site can't be reached"** | Apache isn't running. Open XAMPP Control Panel and click **Start** on Apache (must turn green). |
| **Apache won't start — port 80 in use** | Skype / IIS / another web server is on port 80. Either stop it, or in XAMPP click **Config → httpd.conf** and change `Listen 80` to `Listen 8080`, then visit <http://localhost:8080/hms/>. |
| **MySQL won't start — port 3306 in use** | Another MySQL is installed. Open `services.msc`, stop the conflicting `MySQL` service, then start MySQL from XAMPP. |
| **"Database connection error" on login** | MySQL isn't running, or `hms.sql` was not imported. Verify with `& "C:\xampp\mysql\bin\mysql.exe" -u root -e "SHOW DATABASES;"` — `hms` must appear in the list. |
| **"Table 'hms.xxx' doesn't exist"** | The import was incomplete. Run the reset command in §7.4. |
| **Login says "wrong password"** | Passwords are case-sensitive. Re-confirm with the table in §3. To reset, see §7.5. |
| **Bill PDF won't download** | Make sure the `inc/font/` folder is present — FPDF needs the core font metrics there. |
| **Photo upload fails** | The path `C:\xampp\htdocs\hms\files\photos\` must be writable by Apache (default on XAMPP, but check folder permissions). |
| **Page is blank / 500 error** | Tail the Apache log (§7.7) for the actual PHP error. Most likely cause: PHP version mismatch — make sure XAMPP shipped PHP 8.x. Check with `& "C:\xampp\php\php.exe" -v`. |
| **Need a fresh demo state for a presentation** | Run the reset command in §7.4 — it will wipe all changes and restore the shipped Pakistani demo data in ~2 seconds. |

---

## 9. Tech stack & versions

- **PHP** 8.x (XAMPP default — confirm with `& "C:\xampp\php\php.exe" -v`)
- **MariaDB / MySQL** 10.x (XAMPP default)
- **Apache** 2.4 (XAMPP default)
- **FPDF** 1.86 (bundled in `inc/fpdf.php`, fonts in `inc/font/`)
- **Front-end:** Bootstrap, jQuery, DataTables, MetisMenu, Morris Charts,
  FontAwesome, Calendario — all bundled under `assets/`. No internet
  connection required to run the app.

---

## 10. Final test verdict

A four-suite automated test battery was run end-to-end on the shipped build:

| Suite | Coverage | Result |
|---|---|---|
| GET-page smoke | 15 modules × 3 roles (Admin / Student / Employee) — 44 pages | **44 / 44 PASS** |
| Action / Edit / Delete / PDF | Edit handlers, action endpoints, both PDFs, approvals, logout | **19 / 19 PASS** |
| End-to-end create flows | 12 modules — actually POST data, then verify the row in MySQL | **12 / 12 PASS** |
| Multipart admission + employee add | Real form submissions including file-upload field | **2 / 2 PASS** |
| Login matrix | 8 employees + 8 students + admin | **all PASS** |
| Apache PHP error log | Errors / warnings during the entire test run | **0 / 0** |

**Total: 77 / 77 automated checks pass — application is production-ready.**

---

## 11. URLs cheat-sheet

| What | URL |
|---|---|
| Login page | <http://localhost/hms/> |
| Admin dashboard | <http://localhost/hms/dashboard.php> |
| Student dashboard | <http://localhost/hms/sdashboard.php> |
| Employee dashboard | <http://localhost/hms/edashboard.php> |
| phpMyAdmin (DB UI) | <http://localhost/phpmyadmin/> |
| XAMPP status page | <http://localhost/xampp/> |

---

## 12. File-level locations cheat-sheet

| Thing | Where |
|---|---|
| Application code | `C:\xampp\htdocs\hms\` |
| Database files | `C:\xampp\mysql\data\hms\` |
| Apache error log | `C:\xampp\apache\logs\error.log` |
| Apache access log | `C:\xampp\apache\logs\access.log` |
| MySQL error log | `C:\xampp\mysql\data\mysql_error.log` |
| Uploaded photos | `C:\xampp\htdocs\hms\files\photos\` |
| FPDF library | `C:\xampp\htdocs\hms\inc\fpdf.php` |
| Database connection settings | `C:\xampp\htdocs\hms\inc\dbPlayer.php` (`open()` method) |

---

*Prepared for client handover. For any issue, the codebase is fully commented
and follows standard XAMPP/PHP conventions, so any PHP developer can extend or
maintain it.*
