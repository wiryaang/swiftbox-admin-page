# SwiftBox Logistics Management System

A web-based logistics management system developed to improve shipment tracking, dispatch operations, driver management, and notification handling for SwiftBox Logistics.

## Project Overview

SwiftBox Logistics is a regional logistics company that requires a more organized way to manage its daily operations. This project provides a centralized system to manage shipments, monitor delivery progress, assign drivers, and manage dispatch activities.

## Features

- **Dashboard:** Overview of logistics operations and system statistics.
- **Shipment Management:** Create, view, edit, and delete shipment records.
- **Shipment Tracking:** Record shipment updates and monitor delivery status.
- **Dispatch Management:** Assign drivers to shipments and manage dispatch activities.
- **Driver Management:** Manage driver information and availability.
- **Notifications:** Generate and manage shipment-related notifications.
- **User Management:** Manage system accounts and administrator/staff roles.
- **Authentication:** Secure login and logout functionality with role-based access.

## Technologies Used

- PHP
- MySQL
- HTML
- CSS
- JavaScript
- MAMP
- Git and GitHub

## System Architecture

The application follows a PHP-based web application structure with separate folders for configuration, controllers, models, views, and assets.

```text
swiftbox/
├── assets/
├── config/
├── controllers/
├── models/
├── views/
└── index.php
```

## Installation and Setup

1. Install and start MAMP.
2. Clone this repository into your web server's document directory.
3. Create a MySQL database named `swiftbox_db`.
4. Import the project's database SQL file, if provided.
5. Configure the database connection using your local database settings.
6. Start Apache and MySQL through MAMP.
7. Open the application through your local browser.

## Security

The system includes password hashing, prepared SQL statements, role-based access control, session protection, CSRF validation, and basic login attempt limiting.

## Project Status

The application has been developed and tested in a local environment. AWS cloud deployment is still pending.

## Author

Developed as part of a Cloud Technology and IT Infrastructure project.