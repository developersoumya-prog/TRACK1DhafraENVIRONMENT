# TRACK1DhafraENVIRONMENT
To keep and share details regarding hackathon track1
# Dhafra Environmental Sentinel

### Tatweer Hackathon – Track 1: Environment
**Al Dhafra, Abu Dhabi, UAE**

## 1. Project Overview

Dhafra Environmental Sentinel is a web-based environmental observation reporting and management platform designed for Al Dhafra.

The project explores how technology can help communities report environmental observations and support the systematic review and management of reported concerns affecting Al Dhafra's natural environment.

Demo Video Link:https://drive.google.com/file/d/1CAc5Q68SC9yDzq-7-xW2SZ-5ki1zDNEV/view?usp=sharing

## 2. The Problem

Al Dhafra is home to diverse ecosystems, including coastlines, marine habitats, native wildlife, water resources, desert environments and oil and gas operations.

Environmental concerns can be difficult to organize and track when observations are reported through disconnected channels. A structured reporting platform can help make these observations easier to record, review and manage.

## 3. The Solution

Dhafra Environmental Sentinel provides a centralized platform where users can submit environmental observations under five structured categories:

1. **Coastline & Marine Life** – Observations concerning coastal environments, marine habitats and pollution.
2. **Wildlife** – Observations concerning native wildlife and biodiversity.
3. **Water Resources** – Environmental concerns related to water resources and water quality.
4. **Desert & Habitats** – Observations affecting desert ecosystems and natural habitats.
5. **Oil & Gas** – Environmental concerns associated with oil and gas operations, including potential spills, leaks and other environmental impacts.

Users can provide descriptions and relevant location details when submitting observations.

Administrators can access the management dashboard to review submitted reports, view details, search and filter records, and track their status.

## 4. Key Features

- Environmental observation submission form.
- Five structured environmental reporting categories.
- Location and description fields.
- Administrator authentication.
- Centralized environmental report management dashboard.
- Report search and filtering.
- Report details and status tracking.
- MySQL database integration for storing observations.

## 5. Technology Stack

- PHP
- MySQL
- HTML5
- CSS3
- JavaScript
- Apache / XAMPP for local development

## 6. How to Run the Project

1. Install XAMPP or another compatible PHP and MySQL environment.
2. Place the `dhafra-api` project folder inside the web server's document root (`htdocs`).
3. Create a MySQL database and import the SQL file provided in the `database` folder using phpMyAdmin.
4. Configure the database connection with your local database credentials.
5. Start Apache and MySQL from XAMPP.

### Application URLs

**Main Application – Environmental Reporting**

`http://localhost/dhafra-api/index.php`

**Administrator Login – Report Management**

`http://localhost/dhafra-api/admin/`

*Note: These are local development URLs. They are accessible only on a computer where the project is installed and configured. A separate publicly accessible MVP link is required for remote evaluation.*

## 7. Administrator Access

The project includes an administrator login to manage submitted environmental observations.

To access the administration dashboard:

1. Open the administrator login page.
2. Enter the administrator username and password configured during setup.
3. After successful authentication, administrators can view, search, filter and manage submitted reports.

**Demo access:** Administrator credentials will be provided separately for evaluation from our hackathon dashboard.

For security reasons, administrator passwords and private credentials are not included in the public GitHub repository.

## 8. Changes Since Milestone 3

Following Milestone 3, the project was developed into a functional web-based prototype with:

- A user-facing environmental reporting interface.
- Five environmental reporting categories, including Oil & Gas.
- Backend environmental report submission functionality.
- MySQL database integration.
- Administrator login and authentication.
- Administrative report management, filtering and status tracking.
- Improved user interface and project presentation.

## 9. AI-Assisted Development

ChatGPT was used as the AI development companion throughout this project, supporting brainstorming, learning, technical problem-solving, coding assistance and presentation preparation.

The project concept, implementation decisions, development, integration and testing were led by the individual participant.

## 10. Future Scope

- AI-assisted classification of environmental observations.
- Map-based visualization of reported locations.
- Image-assisted observation analysis.
- Environmental trend reporting and analytics.
- Potential collaboration with relevant environmental authorities and local stakeholders.

## 11. Project Status

Dhafra Environmental Sentinel is a functional prototype developed for the Tatweer Hackathon, Track 1: Environment.

The current implementation demonstrates structured environmental reporting and administrative management. Further field validation, stakeholder engagement and deployment would be required before real-world adoption.
