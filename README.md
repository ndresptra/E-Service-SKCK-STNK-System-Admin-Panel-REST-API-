# E-Service SKCK & STNK System (Admin Panel + REST API)

This project is a web-based administrative system built using CodeIgniter 4, integrated with a RESTful API to support mobile applications for managing SKCK and STNK service requests.

## System Overview
This system is designed to simulate a real-world public service workflow where users submit requests via a mobile application, and administrators manage and verify the data through a web-based admin panel.

## Features

### Admin Panel
- Manage SKCK & STNK service requests
- Verify submitted data and documents
- Approve or reject applications
- Monitor request status (pending, approved, rejected)
- Dashboard overview

### REST API
- RESTful API endpoints for mobile integration
- JSON-based data communication
- Input validation and data processing
- Secure data handling

## Workflow
1. User submits request via mobile application
2. Data is sent to backend through REST API
3. Admin reviews and verifies request
4. Admin approves or rejects request
5. Status is updated and returned to mobile app

## Tech Stack
- Backend: CodeIgniter 4 (PHP)
- API: RESTful API
- Database: MySQL
- Frontend: Bootstrap / HTML / CSS

## Installation
1. Clone this repository
2. Run `composer install`
3. Copy `.env.example` to `.env`
4. Configure database settings
5. Run `php spark serve`

## Screenshots
<img width="1366" height="768" alt="image" src="https://github.com/user-attachments/assets/215410b9-3609-47c6-b21b-7ccc3ea02fb5" />
