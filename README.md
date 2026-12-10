
# 🛡️ OmniShop — Secure Programming Project

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?logo=php&logoColor=white)
![SQLite](https://img.shields.io/badge/Database-SQLite-003B57?logo=sqlite&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6-F7DF1E?logo=javascript&logoColor=black)
![GitHub Codespaces](https://img.shields.io/badge/Development-GitHub%20Codespaces-24292E?logo=github)
![Branch](https://img.shields.io/badge/Branch-secure-brightgreen)
![Purpose](https://img.shields.io/badge/Purpose-Educational-blue)

**OmniShop Cloud E-Commerce & Merchant Microservice API**

Secure Programming Group Project | Case 6  
Universiti Kebangsaan Malaysia (UKM)  
Team WannaCry

---

> [!NOTE]
> This branch contains the integrated security improvements developed to address the six identified vulnerabilities in OmniShop.
>
> The application is intended for authorized academic use and is not designed for production deployment.

---

## Table of Contents

- [Project Overview](#1-project-overview)
- [Project Objectives](#2-project-objectives)
- [Technology Stack](#3-technology-stack)
- [Repository Branches](#4-repository-branches)
- [Project Structure](#5-project-structure)
- [Vulnerability and Mitigation Summary](#6-vulnerability-and-mitigation-summary)
- [Getting Started](#7-getting-started)
- [Security Testing](#8-security-testing)
- [Group Members](#9-group-members)
- [Project Resources](#10-project-resources)
- [Disclaimer](#11-disclaimer)

---

## 1. Project Overview

OmniShop is a PHP-based e-commerce web application developed as part of a Secure Programming group project at Universiti Kebangsaan Malaysia (UKM).

The application provides customer and merchant functionalities, including:

- Customer registration and authentication.
- Product browsing and catalog filtering.
- Shopping cart and checkout.
- Customer order history and invoice viewing.
- Merchant authentication and dashboard.
- Merchant avatar upload.
- Merchant account settings and sales information.

This branch represents the integrated implementation following the security remediation process.

The original intentionally vulnerable implementation is preserved in the `master` branch for academic comparison.

---

## 2. Project Objectives

- Identify security vulnerabilities within a web application.
- Analyse the root causes and potential security impacts of each vulnerability.
- Conduct controlled security assessments in an authorized laboratory environment.
- Implement appropriate secure programming practices.
- Evaluate the effectiveness of the implemented security controls.
- Maintain legitimate application functionality after mitigation.
- Document the development, security assessment and remediation processes.

---

## 3. Technology Stack

| Component | Technology |
|-----------|------------|
| Backend | PHP 8.x |
| Frontend | HTML, CSS and Vanilla JavaScript |
| Database | SQLite via PHP PDO |
| Development Environment | GitHub Codespaces |
| Codespaces Runtime | PHP 8.4 |
| Web Server | PHP Built-in Development Server / Apache |
| Containerization | Docker |
| Version Control | Git and GitHub |
| Documentation | Markdown and GitHub Pages |

---

## 4. Repository Branches

The repository maintains separate branches for the vulnerable baseline, individual security development and integrated secured implementation.

| Branch | Description |
|--------|-------------|
| `master` | Original intentionally vulnerable baseline |
| `secure` | Integrated secured implementation |
| `fix-upload` | File upload security development |
| `fix-idor` | Access control security development |
| `fix-csrf` | CSRF mitigation development |
| `fix-xss-csrf` | XSS and CSRF mitigation development |
| `fix-cors-sqli` | CORS and SQL injection mitigation development |

### Main Project Versions

| Version | Branch | Purpose |
|---------|--------|---------|
| Before Mitigation | [master](https://github.com/nvtwo/omnishop-php/tree/master) | Original implementation for security assessment |
| After Mitigation | [secure](https://github.com/nvtwo/omnishop-php/tree/secure) | Implementation containing security improvements |

Individual security improvements are integrated into the `secure` branch while preserving the original baseline in `master`.

---

## 5. Project Structure

```text
omnishop-php/
├── .devcontainer/
│   └── devcontainer.json
├── api/
├── config/
├── database/
│   ├── schema.sql
│   └── init_db.php
├── docker/
├── includes/
├── public/
│   ├── css/
│   ├── js/
│   ├── demos/
│   └── Application PHP files
├── storage/
│   └── avatars/
├── .gitignore
├── Dockerfile
├── docker-compose.yml
├── README.md
└── SETUP.md
```

### Directory Description

| Directory | Description |
|-----------|-------------|
| `.devcontainer/` | GitHub Codespaces development configuration |
| `api/` | Application API endpoints |
| `config/` | Application configuration files |
| `database/` | Database schema and initialization |
| `docker/` | Container-related configuration |
| `includes/` | Shared application components and helpers |
| `public/` | Web application document root |
| `public/css/` | Application stylesheets |
| `public/js/` | Client-side JavaScript |
| `public/demos/` | Academic security demonstration materials |
| `storage/avatars/` | Avatar storage located outside the public document root |

---

## 6. Vulnerability and Mitigation Summary

The security remediation process focuses on six identified vulnerabilities.

| Flaw | Vulnerability | CWE | Mitigation Approach |
|------|---------------|-----|---------------------|
| 1 | DOM-Based Cross-Site Scripting (XSS) | CWE-79 | Safe DOM manipulation and untrusted input handling |
| 2 | Insecure Direct Object Reference (IDOR) | CWE-639 | Server-side authorization and resource ownership verification |
| 3 | Unrestricted File Upload | CWE-434 | Server-side file validation, randomized filenames, secure storage and controlled image delivery |
| 4 | Insecure CORS Configuration | CWE-942 | Restriction of cross-origin access to trusted origins |
| 5 | SQL Injection | CWE-89 | Strict input validation and allowlisted sorting expressions |
| 6 | Cross-Site Request Forgery (CSRF) | CWE-352 | Server-side CSRF protection |

### Security Improvements

The remediation process emphasizes the following secure programming principles:

- Server-side input validation.
- Secure handling of untrusted data.
- Access control and authorization.
- Secure file handling and storage.
- Restricted cross-origin communication.
- Protection against unauthorized state-changing requests.
- Defence in depth.

Detailed implementation descriptions and security testing evidence are documented in the project report.

---

## 7. Getting Started

GitHub Codespaces is the primary development environment used for this project.

The application uses PHP and SQLite and includes a predefined development container configuration.

For complete installation, database initialization, application execution and troubleshooting instructions, refer to:

**[Setup and Installation Guide](./SETUP.md)**

> Run the application only within an isolated and authorized development environment. Keep forwarded ports private.

---

## 8. Security Testing

The security evaluation compares the original vulnerable implementation with the integrated secured implementation.

The assessment covers:

- Vulnerability identification and root cause analysis.
- Controlled proof-of-concept assessment.
- Security control implementation.
- Negative testing of invalid or unauthorized inputs.
- Positive testing of legitimate application functionality.
- Before-and-after security comparison.
- Static Application Security Testing (SAST).

The purpose of post-mitigation testing is to evaluate whether the implemented security controls prevent the identified vulnerabilities while preserving legitimate application functionality.

Detailed testing procedures, findings and supporting evidence are available in the project report and demonstration materials.

---

## 9. Group Members

### Team WannaCry

| Member | Assigned Role |
|--------|---------------|
| Nurain Umairah | Security Architect |
| Auni | Web & DB Auditor |
| Aina | Systems & Ops Engineer |
| Damia | API & Crypto Specialist |

The team collaborated on vulnerability analysis, secure implementation, security testing, technical documentation and project presentation.

---

## 10. Project Resources

| Resource | Link |
|----------|------|
| Main Repository | [OmniShop GitHub Repository](https://github.com/nvtwo/omnishop-php) |
| Vulnerable Implementation | [Master Branch](https://github.com/nvtwo/omnishop-php/tree/master) |
| Secured Implementation | [Secure Branch](https://github.com/nvtwo/omnishop-php/tree/secure) |
| Setup Guide | [SETUP.md](./SETUP.md) |
| Project e-Portfolio | [WannaCry e-Portfolio](https://nvtwo.github.io/nvtwo.github.io-eportfolio/) |
| Project Report | Available through project documentation |
| Video Demonstration | Available through the e-Portfolio |

---

## 11. Disclaimer

This project was developed exclusively for educational purposes as part of a university Secure Programming assignment.

All security assessments must be conducted within an authorized and isolated laboratory environment. The application contains fictional data and is not intended for production use.

The security improvements address the identified vulnerabilities within the defined academic project scope. Additional security assessment and hardening would be required before any production deployment.

---

<div align="center">

**Team WannaCry**

Secure Programming | Case 6  
Universiti Kebangsaan Malaysia (UKM)

*Identify · Analyse · Mitigate · Verify*

</div>
