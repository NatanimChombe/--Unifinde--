# --Unifinde--
git status
 UniFind – Campus Property Recovery System
 A root cause for unifind is students anounce their lost meal card and other tools on the door of the cafe.This process is not technology oriented.so this system will help for students and other communityby its bridge role,which means the system will meet user wo lost their item and the user who found that item.HTML,CSS,PHP and MySQL are technologies that developers used.
This sytem have differnt pages.the first page is home page,contains login for members,register account for new users ,lost item holds lost items any one can enter in to this page with out registration and login,found item for found items any user have to register or login  to enter in to this page,accepted item for viewing claimed items. 
the other new page is register lost item.this page is the main of the system because,this page allows to user to register their lost item,for this page registration and login is required.the other one is register found item for register found items,also this page needs registration and login.
The admin dashboard is the other page in the system,he admin can manage and monitor lost,found and accepted item reports,and this page displays total lost,found and accepted items,lost item and found item reports with search engine and accepted items.

UniFind is a responsive web-based lost-and-found management system built for Wachemo University. It helps students, staff, and campus administrators report lost items, register found belongings, track recovered property, and communicate safely—all from desktop or mobile devices.

✨ Key Features

1. Public & Protected Item Registries

Lost Items (pages/lost_item.php) – Publicly viewable board showing reported lost items, descriptions, locations, dates, photos (or default category SVGs), and the name of the user who reported each item.

Found Items (pages/found_item.php) – Login-protected registry displaying found belongings, locations, dates, and finder contact options. Unauthenticated users are redirected to login and returned automatically afterward.

Accepted / Recovered Items (pages/accepted_items.php) – Tracks items marked as Claimed or Completed. To protect user privacy, the provider's name and phone number are masked as ********* by default. Only the item owner/claimer or an admin can reveal them using an eye toggle button; other users see "This Is Hidden For You."

2. Reporting & Editing Workflows

Report Lost / Found Items (pages/register_lost.php, pages/register_found.php) – Protected forms featuring dynamic item-type dropdowns, digits-only phone validation, and optional photo uploads.

Edit Lost / Found Items (pages/edit_lost.php, pages/edit_found.php) – Owners and administrators can update item details and replace uploaded photos seamlessly on both desktop and mobile browsers.

Mobile-Friendly Forms – Category pills display cleanly on desktop screens and automatically switch to a compact dropdown menu on phones (≤ 768px).

3. Authentication & Role-Based Access

Unified Sign-In (pages/login.php) – Authenticates both regular users and administrators against the users table (email, password, role) with password hashing (password_verify).

Smart Redirects (includes/auth_guard.php) – Protects restricted pages while safely returning users and admins to the exact page they originally tried to visit after signing in.

Registration & Logout (pages/register.php, pages/logout.php) – Includes a direct Register button on the login page for new users and clean session teardown on sign-out.

4. Administration Dashboard

Admin Panel (Admin/dashboard.php) – Role-protected dashboard displaying summary statistics (total lost, found, and accepted items), live searchable tables, thumbnail previews, and item deletion controls.

Responsive Admin UI – Features a slide-out hamburger sidebar and horizontally scrollable tables for mobile screens.

🛠️ Technology Stack

Backend: PHP (with PDO prepared statements)

Database: MySQL / phpMyAdmin

Frontend: HTML5, CSS3 (responsive media queries), JavaScript

Icons & Assets: Font Awesome 6, custom category SVG placeholders

Local Development: MAMP (Windows)

Live Hosting: InfinityFree (Linux)


🗄️ Database Overview

UniFind uses four core MySQL tables:

users – Stores user and admin accounts (id, fname, mname, lname, email, password, role, created_at).

lost_items – Stores reported lost belongings linked to users.id.

found_items – Stores reported found belongings linked to users.id.

accepted_items – Stores items migrated after being marked Claimed or Completed.

🚀 Getting Started (Local Setup)

Clone the repository

git clone https://github.com/NatanimChombe/--Unifinde--

Move to your local server root Place the htdocs contents inside your MAMP/XAMPP web root directory.

Create the MySQL database Open phpMyAdmin, create your database, and import/create the users, lost_items, found_items, and accepted_items tables.

Configure database credentials Update includes/db.php with your local MySQL host, database name, username, and password.

Run the app Start Apache and MySQL in MAMP/XAMPP and visit http://localhost/.

🔒 Security & GitHub Best Practices

Do not commit live credentials: Add includes/db.php to your .gitignore (or replace it with a db.example.php template) before pushing to a public repository.

Exclude user uploads: Add uploads/ and asset/upload/ to .gitignore so personal photos are not committed to GitHub.

Case sensitivity: Always use exact folder/file casing (Admin/, actions/, pages/, includes/) because Linux hosts like InfinityFree are case-sensitive.

📄 License

Developed as a campus property recovery system project for Wachemo University.