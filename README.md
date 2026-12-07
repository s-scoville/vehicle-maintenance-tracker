# Vehicle Maintenance Tracker

A web-based application for managing vehicles and tracking maintenance and repair history.

## Overview

Vehicle Maintenance Tracker allows users to organize their vehicle information, record completed maintenance, and review service history in one place.

The application is being developed as the final portfolio project for CSC322 – Web Programming at Sullivan University.

**Author:** Steven Scoville

**Status:** In Development

## Table of Contents

- [Overview](#overview)
- [Implemented Features](#implemented-features)
- [Planned Features](#planned-features)
- [Technologies](#technologies)
- [Project Structure](#project-structure)
- [Installation](#installation)
- [Usage](#usage)
- [Development Workflow](#development-workflow)
- [Contributing](#contributing)
- [License](#license)

## Implemented Features

- Reusable PHP header and footer
- Bootstrap integration with Subresource Integrity (SRI)
- Custom dark theme with responsive page layout
- Apache configuration restricting public access to internal project files
- Disabled directory listings
- Relational MySQL database schema with foreign key constraints
- Separate database configuration and credential protection
- Reusable PDO database connection with native prepared statement support

## Planned Features

- User registration and authentication
- Password management
- Add, view, update, and delete vehicles
- Record and manage vehicle maintenance history
- Categorize maintenance and repair records
- Track vehicle mileage
- User-specific data access and ownership validation
- Responsive interface for desktop and mobile devices

### Potential Enhancements

- Upcoming maintenance tracking based on mileage or date
- Maintenance due indicators
- Service history filtering
- Maintenance expense summaries
- Automated deployment using GitHub Actions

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

### Planned Hosting

- InfinityFree

## Project Structure

```text
vehicle-maintenance-tracker/
├── assets/
│   └── css/
│       └── styles.css
├── config/
│   └── database.example.php
├── database/
│   └── schema.sql
├── includes/
│   ├── database.php
│   ├── header.php
│   └── footer.php
├── .gitignore
├── .htaccess
├── index.php
└── README.md
```

- `assets/` – Client-side resources, including custom stylesheets.
- `config/` – Database configuration templates and environment-specific configuration.
- `database/` – SQL schema and database installation resources.
- `includes/` – Shared PHP layouts, database connectivity, and reusable application components.
- `.gitignore` – Excludes local configuration files and unnecessary files from version control.
- `.htaccess` – Configures Apache access restrictions and disables directory listings.
- `index.php` – Main application entry point.

The `config/database.local.php` file is created during installation and is excluded from version control to protect database credentials.

## Installation

### Prerequisites

- Apache web server
- PHP
- MySQL
- Git

MAMP is recommended for local development because it provides Apache, PHP, MySQL, and phpMyAdmin in a single installation.

### Local Development Environment

The application is currently being developed using the following configuration:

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

## Usage

The application is currently in early development. The initial application page is accessible through the local development environment.

Additional usage instructions will be added as application features are implemented.

## Development Workflow

This project follows the GitHub Flow branching strategy.

- Create separate branches from `main` for features, fixes, and other changes.
- Organize changes into small, focused commits using Conventional Commits.
- Test changes locally before merging.
- Submit completed branches through pull requests.
- Merge completed changes into `main` and delete merged branches.
- Maintain project documentation alongside application development.

## Contributing

This project is being developed individually as part of a college course. External contributions are not currently being accepted.

## License

No license has been selected at this time. All rights reserved unless a license is added.

---

Developed by Steven Scoville for CSC322 – Web Programming at Sullivan University.