
# OmniShop — Setup and Installation Guide

[![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?logo=php&logoColor=white)](https://www.php.net/)
![SQLite](https://img.shields.io/badge/Database-SQLite-003B57?logo=sqlite)
![GitHub Codespaces](https://img.shields.io/badge/Environment-GitHub%20Codespaces-24292E?logo=github)

**Secure Programming Group Project | Case 6**  
Universiti Kebangsaan Malaysia (UKM)  
Team WannaCry

[Back to README](./README.md)

---

## Table of Contents

- [1. Introduction](#1-introduction)
- [2. System Requirements](#2-system-requirements)
- [3. Repository Access](#3-repository-access)
- [4. GitHub Codespaces Setup](#4-github-codespaces-setup)
- [5. Database Initialization](#5-database-initialization)
- [6. Running the Application](#6-running-the-application)
- [7. Application Verification](#7-application-verification)
- [8. Troubleshooting](#8-troubleshooting)
- [9. Stopping the Application](#9-stopping-the-application)
- [10. Security and Usage Guidelines](#10-security-and-usage-guidelines)

---

## 1. Introduction

This guide provides instructions for preparing the OmniShop development environment, initializing the database and running the secured application using GitHub Codespaces.

GitHub Codespaces is the recommended environment because the repository includes a predefined development container configuration.

---

## 2. System Requirements

| Requirement | Description |
|-------------|-------------|
| GitHub Account | Required to access the repository and Codespaces |
| Repository Access | Authorized access to the OmniShop repository |
| Web Browser | Chrome, Edge, Firefox or another supported browser |
| Internet Connection | Required for GitHub Codespaces |
| PHP | PHP 8.4 development container |
| Database | SQLite |
| Development Environment | GitHub Codespaces |

No manual installation of PHP or SQLite on the user's local computer is required when using the configured Codespaces environment.

---

## 3. Repository Access

The project repository is available at:

[OmniShop GitHub Repository](https://github.com/nvtwo/omnishop-php)

### Available Project Versions

| Branch | Description |
|--------|-------------|
| `master` | Original intentionally vulnerable baseline |
| `secure` | Integrated implementation containing security improvements |

The following setup instructions are intended for the `secure` branch.

Access to the vulnerable baseline is restricted to authorized academic security assessments.

---

## 4. GitHub Codespaces Setup

### Step 1: Open the Repository

Navigate to the OmniShop GitHub repository and ensure that you have the required access permissions.

### Step 2: Select the Secure Branch

Use the branch selector to select the `secure` branch.

### Step 3: Create a Codespace

1. Click the green **Code** button.
2. Select the **Codespaces** tab.
3. Click **Create codespace on secure**.
4. Wait for the development environment to finish loading.

### Step 4: Verify the Development Environment

Open the integrated terminal and execute:

```bash
php -v
```

Verify that PHP is available.

Check the current Git branch:

```bash
git branch --show-current
```

Expected branch:

```text
secure
```

The development container configuration is located at:

```text
.devcontainer/devcontainer.json
```

---

## 5. Database Initialization

OmniShop uses SQLite to store application data.

From the project root directory, execute:

```bash
php database/init_db.php
```

The initialization script prepares the database schema and inserts the predefined demonstration data.

> [!IMPORTANT]
> Running the initialization script again may reset existing application data. Do not reinitialize the database unless a fresh demonstration dataset is required.

---

## 6. Running the Application

### Step 1: Start the Development Server

Execute the following command in the integrated terminal:

```bash
php -S localhost:8081 -t public
```

The PHP development server will start using the `public` directory as the document root.

### Step 2: Access the Application

1. Open the **Ports** tab in Codespaces.
2. Locate port `8081`.
3. Ensure that the port visibility is set to **Private**.
4. Click **Open in Browser**.

### Port Configuration

| Port | Purpose |
|------|---------|
| 8081 | OmniShop web application |

The forwarded application URL is generated automatically by GitHub Codespaces.

Keep the terminal running while using the application.

---

## 7. Application Verification

After starting the application, verify that the main application functionalities are accessible.

| Component | Expected Behaviour |
|-----------|-------------------|
| Homepage | Application loads successfully |
| Product Catalog | Products are displayed correctly |
| Customer Authentication | Authorized customers can log in |
| Merchant Authentication | Authorized merchants can log in |
| Database | Demonstration data can be retrieved |
| Avatar Upload | Valid image uploads are processed according to security requirements |

Use the authorized demonstration accounts provided in the project materials.

For detailed security verification and testing results, refer to the project report.

---

## 8. Troubleshooting

| Issue | Possible Cause | Recommended Solution |
|-------|----------------|----------------------|
| PHP command not found | Development environment is not ready | Verify the Codespaces container configuration |
| Database error | Database has not been initialized | Run the database initialization script |
| Port 8081 unavailable | Another server is already running | Stop the existing server before restarting |
| Website cannot be accessed | Server is not running or port is not forwarded | Check the terminal and Ports tab |
| Incorrect application version | Wrong Git branch selected | Verify the current branch |
| Repository access denied | Missing repository permissions | Contact the repository owner |

---

## 9. Stopping the Application

To stop the PHP development server, return to the terminal where the server is running and press:

```text
Ctrl + C
```

When the development session is complete:

1. Save any required file changes.
2. Stop the running development server.
3. Stop the Codespace when it is no longer required.

Stopping a Codespace does not automatically delete saved project files.

---

## 10. Security and Usage Guidelines

- Use the application exclusively for authorized academic purposes.
- Keep all forwarded Codespaces ports private.
- Do not expose the intentionally vulnerable implementation to public networks.
- Use fictional demonstration data only.
- Do not store real credentials or sensitive personal information.
- Do not deploy the application in a production environment.
- Conduct security assessments only within the approved project scope.

The secured implementation addresses the identified vulnerabilities within the academic project scope and is not intended to represent a fully production-ready e-commerce system.

---

<div align="center">

**Team WannaCry**

Secure Programming | Case 6  
Universiti Kebangsaan Malaysia (UKM)

*Identify · Analyse · Mitigate · Verify*

[Back to README](./README.md)

</div>
