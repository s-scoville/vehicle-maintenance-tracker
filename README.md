# Vehicle Maintenance Tracker

A web-based application for managing vehicles and tracking maintenance and repair history.

## Overview

Vehicle Maintenance Tracker allows users to organize their vehicle information, record completed maintenance, and review service history in one place.

The application was developed as the final portfolio project for CSC322 – Web Programming at Sullivan University.

**Author:** Steven Scoville

**Status:** Application development complete; deployed to production

**Live Application:** [Vehicle Maintenance Tracker](https://maintenance.stevenscoville.dev/)

**Alternative Application URL:** [InfinityFree Hosted Application](https://scoville-maintenance.page.gd/)

## Table of Contents

- [Overview](#overview)
- [Implemented Features](#implemented-features)
- [Potential Enhancements](#potential-enhancements)
- [Technologies](#technologies)
- [Project Structure](#project-structure)
- [Installation](#installation)
- [Production Deployment](#production-deployment)
- [Testing and Verification](#testing-and-verification)
- [Usage](#usage)
- [Development Workflow](#development-workflow)
- [Contributing](#contributing)
- [License](#license)

## Implemented Features

### Application Foundation

- Reusable PHP header and footer
- Bootstrap integration with Subresource Integrity (SRI)
- Custom dark theme with responsive page layout
- Apache configuration restricting public access to internal project files
- Disabled directory listings

### Database and Data Access

- Relational MySQL database schema with foreign key constraints
- Separate database configuration and credential protection
- Reusable PDO database connection with native prepared statement support

### User Authentication and Security

- User registration with server-side input validation
- User authentication using a username or email address
- Secure password hashing and verification
- Session-based authentication and logout
- Authenticated password management
- CSRF protection for form submissions
- Reusable HTML escaping and input-validation helpers
- Centralized authentication and page access restrictions
- Responsive navigation based on authentication status
- Session ID regeneration following login and password changes

### Vehicle Management

- Complete vehicle CRUD functionality
- User-specific vehicle listings and ownership-restricted database operations
- Vehicle make, model, year, and mileage tracking
- Reusable vehicle forms and server-side validation
- Vehicle deletion confirmation with cascading maintenance record deletion
- CSRF-protected vehicle creation, editing, and deletion
- Responsive vehicle listings with formatted mileage values

### Maintenance Management

- Complete maintenance record CRUD functionality
- User-specific maintenance history with vehicle-based ownership restrictions
- Predefined maintenance and repair categories
- Maintenance tracking by vehicle, service date, mileage, cost, and optional notes
- Reusable maintenance forms and server-side validation
- Ownership-restricted vehicle selection and maintenance record reassignment
- Chronological maintenance history with formatted dates, mileage, and costs
- Maintenance record deletion with confirmation
- CSRF protection for maintenance creation, editing, and deletion
- Cascading maintenance record deletion when an associated vehicle is deleted

### Dashboard

- Personalized welcome message for authenticated users
- Summary cards displaying total vehicles and maintenance records
- Vehicle overview displaying year, make, model, and current mileage
- Convenient access to vehicle creation, editing, and deletion
- Direct navigation to vehicle management and maintenance history
- Ownership-restricted database queries that display only the authenticated user's data
- Responsive summary cards and vehicle listings
- Empty-state messaging for users without registered vehicles

### Responsive Interface

- Desktop table layouts and mobile card-based vehicle listings
- Reusable vehicle listing component shared by the dashboard and vehicle management pages
- Mobile card-based maintenance history with formatted service details
- Responsive layout transitions using Bootstrap breakpoints
- Responsive navigation and small-screen spacing adjustments
- Improved form and confirmation button layouts
- Consistent dark theme across mobile, tablet, and desktop layouts
- Responsive interface testing at multiple representative screen widths

### Production Deployment

- Production PHP and MySQL hosting through InfinityFree
- Custom domain configuration using Porkbun DNS
- Let's Encrypt SSL certificate provisioning
- Automated deployment through GitHub Actions
- Automatic deployment following changes to the main branch
- Support for manually triggered deployments
- Secure FTPS file transfers
- Incremental deployment of modified application files
- Production database configuration generated using GitHub Actions secrets
- Separate development and production database credentials
- Restricted deployment package containing only required application files
- Concurrency controls to prevent simultaneous deployments

## Potential Enhancements

- Upcoming maintenance tracking based on mileage or date
- Maintenance due indicators
- Service history filtering
- Maintenance expense summaries

## Technologies

### Frontend

- HTML5
- CSS3
- Bootstrap 5.3.9
- JavaScript

### Backend

- PHP
- PDO for database access

### Database

- MySQL
- InnoDB storage engine
- Relational tables with foreign key constraints
- UTF-8 character encoding (utf8mb4)

### Development Tools

- Visual Studio Code
- Git and GitHub
- MAMP
- phpMyAdmin

### Hosting and Deployment

- **Production Hosting:** InfinityFree
- **Domain and DNS Management:** Porkbun
- **SSL Certificate Provider:** Let's Encrypt
- **CI/CD:** GitHub Actions
- **Deployment Protocol:** FTPS

## Project Structure

```text
vehicle-maintenance-tracker/
├── .github/
│   └── workflows/
│       └── deploy.yml
├── assets/
│   └── css/
│       └── styles.css
├── config/
│   └── database.example.php
├── database/
│   └── schema.sql
├── includes/
│   ├── auth.php
│   ├── bootstrap.php
│   ├── dashboard.php
│   ├── database.php
│   ├── footer.php
│   ├── header.php
│   ├── security.php
│   ├── session.php
│   ├── maintenance-form.php
│   ├── maintenance.php
│   ├── vehicle-form.php
│   ├── vehicle-list.php
│   └── vehicles.php
├── vehicles/
│   ├── create.php
│   ├── delete.php
│   ├── edit.php
│   └── index.php
├── maintenance/
│   ├── create.php
│   ├── delete.php
│   ├── edit.php
│   └── index.php
├── .gitignore
├── .htaccess
├── change-password.php
├── index.php
├── login.php
├── logout.php
├── register.php
└── README.md
```

- `.github/workflows/` - Contains the GitHub Actions workflow responsible for automated production deployment.
- `assets/` – Client-side resources, including custom stylesheets.
- `config/` – Database configuration templates and environment-specific configuration.
- `database/` – SQL schema and database installation resources.
- `includes/` – Shared layouts, application initialization, database connectivity, session management, authentication, security helpers, dashboard queries, vehicle and maintenance validation, and reusable form and listing components.
- `vehicles/` – Vehicle listing, creation, editing, and deletion pages with authenticated user-ownership restrictions.
- `maintenance/` - Contains pages for creating, viewing, editing, and deleting maintenance records associated with user-owned vehicles.
- `.gitignore` – Excludes local configuration files and unnecessary files from version control.
- `.htaccess` – Configures Apache access restrictions and disables directory listings.
- `index.php` – Main application entry point and authentication-aware homepage.
- `register.php` – User registration and account creation.
- `login.php` – User authentication using a username or email address.
- `logout.php` – Secure session termination through a CSRF-protected POST request.
- `change-password.php` – Authenticated password management.

The `config/database.local.php` file is created during installation and is excluded from version control to protect database credentials.

## Installation

### Prerequisites

- Apache web server
- PHP
- MySQL
- Git

MAMP is recommended for local development because it provides Apache, PHP, MySQL, and phpMyAdmin in a single installation.

### Local Development Environment

The application was developed and tested using the following local environment:

| Component | Configuration |
| --- | --- |
| Web Server | Apache 2.4.33 |
| PHP | 8.4.27 |
| MySQL | 5.7.24 |
| phpMyAdmin | 5.2.2 |
| Apache Port | 80 |
| MySQL Port | 3306 |

### Local Setup

1. Clone the repository.
2. Download and install [MAMP](https://www.mamp.info/en/downloads/).
3. Open MAMP and navigate to Preferences.
4. Configure Apache to use port 80 and MySQL to use port 3306.
5. Select PHP 8.4.27 if available.
6. Set the Apache document root to the cloned project directory.
7. Start the Apache and MySQL servers.
8. Open `http://localhost/` in a web browser.

### Database Setup

1. Ensure the Apache and MySQL servers are running in MAMP.
2. Open phpMyAdmin at `http://localhost/phpMyAdmin5/`.
3. Create a database named `vehicle_maintenance_tracker`.
4. Select `utf8mb4_unicode_ci` as the database collation.
5. Select the newly created database and open the Import tab.
6. Import `database/schema.sql`.
7. Verify that the `users`, `vehicles`, and `maintenance_records` tables were created.

### Database Configuration

1. Copy `config/database.example.php` to `config/database.local.php`.
2. Update the configuration values to match your database environment.
3. Save the configuration file.

The default local MAMP configuration uses the following settings:

| Setting | Value |
| --- | --- |
| Host | localhost |
| Port | 3306 |
| Database | vehicle_maintenance_tracker |
| Username | root |
| Character Set | utf8mb4 |

Use the password configured for your local MySQL account.

The application establishes database connections through the `getDatabaseConnection()` function in `includes/database.php`.

**Security:** Never commit `config/database.local.php` or production database credentials to version control. The local configuration file is excluded through `.gitignore`.

## Production Deployment

The Vehicle Maintenance Tracker is hosted on InfinityFree using a production PHP and MySQL environment. The application uses a custom subdomain managed through Porkbun DNS.

### Production Environment

| Component | Technology |
|-----------|------------|
| Hosting Provider | InfinityFree |
| Database | MySQL |
| DNS Provider | Porkbun |
| SSL Certificate | Let's Encrypt |
| Deployment Automation | GitHub Actions |
| File Transfer Protocol | FTPS |
| Production Domain | maintenance.stevenscoville.dev |

### Initial Hosting Configuration

The production hosting environment was established through the following steps:

1. Create an InfinityFree hosting account.
2. Configure the custom domain and verify domain ownership using a CNAME record.
3. Configure DNS routing through Porkbun.
4. Request and install a Let's Encrypt SSL certificate.
5. Create the production MySQL database.
6. Import the relational database schema from `database/schema.sql`.
7. Configure GitHub Actions repository secrets.
8. Deploy the application using the automated deployment workflow.

The production database was initialized without transferring local development test data.

### Automated Deployment

The deployment workflow is defined in `.github/workflows/deploy.yml`.

Deployments are automatically triggered when changes are pushed or merged into the `main` branch. Deployments can also be triggered manually through the Actions tab in GitHub.

The workflow performs the following operations:

1. Checks out the repository.
2. Creates a temporary deployment directory.
3. Copies the required application files into the deployment directory.
4. Generates the production database configuration using GitHub Actions secrets.
5. Transfers application files to InfinityFree using encrypted FTPS.
6. Updates the deployment synchronization state to support incremental file transfers.

Repository metadata, development credentials, documentation, and database schema files are excluded from the production deployment package.

### Repository Secrets

The deployment workflow requires the following GitHub Actions repository secrets:

| Secret | Purpose |
|--------|---------|
| `DB_HOST` | Production database hostname |
| `DB_NAME` | Production database name |
| `DB_USERNAME` | Production database username |
| `DB_PASSWORD` | Production database password |
| `FTP_HOST` | Production FTP hostname |
| `FTP_USERNAME` | Production FTP username |
| `FTP_PASSWORD` | Production FTP password |

These values are configured under Settings > Secrets and variables > Actions in the GitHub repository.

Production credentials must never be committed to source control or included in project documentation.

### Environment Separation

The local development environment and production environment use separate database configurations.

The local `config/database.local.php` file is excluded from source control. During deployment, GitHub Actions generates a separate production version of this file using repository secrets.

This approach allows the same application source code to operate in both environments without modifying database connection logic or exposing production credentials in the repository.

### Manual Deployment

To manually trigger an automated deployment:

1. Open the GitHub repository.
2. Navigate to the Actions tab.
3. Select the Deploy to InfinityFree workflow.
4. Select Run workflow.
5. Select the `main` branch.
6. Run the workflow and verify its completion.

### Deployment Maintenance

Database schema changes must be applied separately to the production database when required. The deployment workflow transfers application files but does not automatically execute database migrations.

SSL certificate expiration should be monitored to ensure continued HTTPS availability.

The deployment workflow and its dependencies should also be periodically reviewed for compatibility and security updates.

## Testing and Verification

The application was tested throughout development using manual functional, integration, security, and responsive interface testing.

### Local Development Testing

Local testing was performed using MAMP and included:

- User registration, authentication, logout, and password management
- Server-side input validation
- CSRF protection
- HTML output escaping
- SQL injection resistance
- Session ID regeneration
- Vehicle CRUD functionality
- Maintenance record CRUD functionality
- User-specific data isolation
- Unauthorized resource access prevention
- Cascading maintenance record deletion
- Dashboard accuracy and data consistency
- Responsive interface behavior

Dashboard development included 27 manual tests. Responsive interface refinement included 48 manual tests covering mobile, tablet, laptop, and desktop layouts.

### Production Deployment Verification

The initial automated GitHub Actions deployment completed successfully in 27 seconds.

The deployment workflow successfully generated the production database configuration, established an encrypted FTPS connection, and transferred the required application files to InfinityFree.

### Production Testing

Production testing was performed using the InfinityFree subdomain while the custom domain SSL certificate was awaiting activation.

| Test Category | Checks Completed |
|---------------|-----------------:|
| HTTPS and access restrictions | 10 |
| Authentication and account management | 13 |
| Vehicle management | 5 |
| Maintenance management | 9 |
| Account isolation | 6 |
| Deletion and persistence | 6 |
| Responsive interface | 4 |
| **Total** | **53** |

All production functional and integration tests completed successfully.

Direct requests to protected or excluded application resources returned HTTP 404 responses or closed connections without returning file contents. No sensitive file contents were exposed during these checks.

Production testing confirmed that the application operated successfully using the InfinityFree PHP and MySQL environment without requiring application code or database schema modifications.

Testing consisted of targeted manual verification and does not represent an exhaustive security audit.

## Usage

After completing the installation and database configuration, open the application in a web browser.

### Creating an Account

1. Select **Register** from the navigation bar.
2. Enter a username, email address, and password.
3. Confirm the password and select **Create Account**.
4. Proceed to the login page.

### Logging In

1. Select **Login** from the navigation bar.
2. Enter your username or email address and password.
3. Select **Login** to access the authenticated homepage.

### Changing Your Password

1. Log in to your account.
2. Select your username from the navigation bar.
3. Select **Change Password**.
4. Enter your current password, new password, and new password confirmation.
5. Select **Change Password** to save your changes.

### Managing Vehicles

#### Adding a Vehicle

1. Log in to your account.
2. Select **Vehicles** from the navigation bar.
3. Select **Add Vehicle**.
4. Enter the vehicle's make, model, year, and current mileage.
5. Select **Add Vehicle** to save the vehicle.

#### Viewing Vehicles

1. Select **Vehicles** from the navigation bar.
2. Review the vehicles associated with your account.

Vehicle information is restricted to the authenticated account that owns it.

#### Editing a Vehicle

1. Navigate to the vehicle listing.
2. Select **Edit** beside the desired vehicle.
3. Update the vehicle information.
4. Select **Save Changes**.

#### Deleting a Vehicle

1. Navigate to the vehicle listing.
2. Select **Delete** beside the desired vehicle.
3. Review the vehicle information and deletion warning.
4. Select **Delete Vehicle** to confirm.

**Warning:** Deleting a vehicle permanently removes the vehicle and all associated maintenance records.

### Managing Maintenance Records

Users can track maintenance and repair activities for vehicles associated with their accounts.

#### Adding a Maintenance Record

1. Log in to your account.
2. Select **Maintenance** from the navigation menu.
3. Select **Add Maintenance Record**.
4. Select a vehicle and maintenance category.
5. Enter the service date, mileage, cost, and any optional notes.
6. Select **Add Maintenance Record** to save the record.

At least one vehicle must be associated with the user's account before maintenance records can be created.

#### Viewing Maintenance History

The Maintenance page displays maintenance records associated with the authenticated user's vehicles, ordered by service date from newest to oldest.

Each record includes the associated vehicle, maintenance category, service date, service mileage, cost, and optional notes.

#### Editing a Maintenance Record

1. Navigate to the Maintenance page.
2. Select **Edit** beside the desired maintenance record.
3. Update the necessary information.
4. Select **Save Changes**.

Maintenance records can be reassigned to another vehicle belonging to the same user.

#### Deleting a Maintenance Record

1. Navigate to the Maintenance page.
2. Select **Delete** beside the desired maintenance record.
3. Review the maintenance record information.
4. Confirm the deletion.

Deleting a maintenance record permanently removes that record without deleting its associated vehicle.

> **Note:** Deleting a vehicle permanently deletes all maintenance records associated with that vehicle.

Maintenance service mileage is recorded independently of the vehicle's current mileage. Adding or editing a maintenance record does not automatically update the vehicle's current mileage.

### Using the Dashboard

1. Log in to your account to access the dashboard.
2. View the total number of vehicles and maintenance records associated with your account.
3. Select **Manage Vehicles** or **View Maintenance History** to access the corresponding management page.
4. Review your registered vehicles and their current mileage in the **My Vehicles** section.
5. Select **Add Vehicle**, **Edit**, or **Delete** to manage your vehicles directly from the dashboard.

Dashboard statistics and vehicle information are retrieved from the database whenever the dashboard is loaded, ensuring that changes are reflected when returning to the page.

### Logging Out

1. Select your username from the navigation bar.
2. Select **Logout** to terminate your authenticated session.

## Development Workflow

This project follows the GitHub Flow branching strategy.

- Create separate branches from `main` for features, fixes, and other changes.
- Organize changes into small, focused commits using Conventional Commits.
- Test changes locally before merging.
- Submit completed branches through pull requests.
- Merge completed changes into `main` and delete merged branches.
- Maintain project documentation alongside application development.
- Automatically deploy changes merged into `main` through GitHub Actions and verify successful production deployment.

## Contributing

This project was developed individually as part of a college course. External contributions are not currently being accepted.

## License

No license has been selected at this time. All rights reserved unless a license is added.

---

Developed by Steven Scoville for CSC322 – Web Programming at Sullivan University.