# Laravel API Token Management System

A modular backend system built with **Laravel** to manage API tokens. This project demonstrates **Clean Architecture** principles by splitting the application into **Modules**, each with its own **Routes, Controllers, UseCases, Domains, Repositories, and Models**.

---

## Table of Contents
- [Laravel API Token Management System](#laravel-api-token-management-system)
  - [Table of Contents](#table-of-contents)
  - [Features](#features)
  - [Folder Structure for Modules](#folder-structure-for-modules)
  - [Modules](#modules)
    - [Auth](#auth)
    - [Users](#users)
    - [ApiKey](#apikey)
  - [API Endpoints](#api-endpoints)
    - [Auth](#auth-1)
    - [Users](#users-1)
    - [API Keys](#api-keys)
  - [Installation](#installation)
  - [Quick Review (Without Full Setup)](#quick-review-without-full-setup)
  - [Documentation](#documentation)
  - [Author](#author)
  - [License](#license)

---

## Features
- User authentication and authorization
- Create, rotate, and revoke API keys
- Check API key status
- Assign permissions to API keys
- View user-specific or all API keys (Admin)
- Structured using **Clean Architecture / Client Architecture Pattern**
- Demonstrates separation of concerns:  
  **Controller → UseCase → Domain → Repository → Model**

---

## Folder Structure for Modules
app/
├─ Modules/
│ ├─ Auth/
│ │ ├─ Controllers/
│ │ ├─ UseCases/
│ │ ├─ Domains/
│ │ ├─ Repositories/
│ │ ├─ Models/
│ │ └─ Routes/
│ ├─ Users/
│ │ ├─ Controllers/
│ │ ├─ UseCases/
│ │ ├─ Domains/
│ │ ├─ Repositories/
│ │ ├─ Models/
│ │ └─ Routes/
│ └─ ApiKeys/
│ ├─ Controllers/
│ ├─ UseCases/
│ ├─ Domains/
│ ├─ Repositories/
│ ├─ Models/
│ └─ Routes/



---



**Key Patterns**
- **Controller:** Handles HTTP requests and responses  
- **UseCase:** Application-level business logic  
- **Domain:** Core business rules  
- **Repository:** Database interaction layer  
- **Model:** Eloquent data representation  

---

## Modules

### Auth
- Dependency for user login, authentication, and logout
- Session creation and validation
- Used internally by the Users module and authentication middleware

### Users
- User CRUD operations
- Register, login, update email, and change password
- Create admin accounts

### ApiKey
- Create API keys
- Rotate API keys
- Revoke API keys
- Assign permissions to API keys
- View API keys (user or admin)
- Check API key status

---

## API Endpoints

### Auth

| Method | Endpoint      | Description |
|------|---------------|-------------|
| POST | /auth/logout  | Logout authenticated user |

**Internal UseCases (No Direct HTTP Endpoints):**
- `createSession` — called by the Users module login endpoint
- `verifySessionAuth` — called by authentication middleware to validate sessions

---

### Users

| Method | Endpoint | Description |
|------|---------|-------------|
| POST | /users/register | Create user account |
| POST | /users/login | Login user |
| PATCH | /users/email | Update user email |
| PATCH | /users/password | Change user password |
| POST | /users/admin | Create new admin |

---

### API Keys

| Method | Endpoint | Description |
|------|---------|-------------|
| POST | /api-keys | Create a new API key |
| PATCH | /api-keys/{key}/rotate | Rotate an existing API key |
| PATCH | /api-keys/{key}/revoke | Revoke an API key |
| PATCH | /api-keys/{key}/permissions | Assign permissions to an API key |
| GET | /api-keys/user | View logged-in user's API keys |
| GET | /api-keys | View all API keys (Admin only) |
| POST | /api-keys/check | Check API key status |

---

## Installation

1. Clone the repository:
```bash
git clone https://github.com/prechjoshcodes/laravel-api-token-system
cd laravel-api-token-system

---

## Quick Review (Without Full Setup)
This project is primarily intended to demonstrate architecture, code structure, and design patterns.
Reviewers who do not wish to run the project can:
    - Inspect the modular structure under app/Modules
    - Review Controllers, UseCases, Domains, and Repositories
    - Examine route definitions per module
    - Review dependency injection and separation of concerns
Database setup is required only for full runtime testing.
A sample database schema is available in the _db_folder directory.

---

## Documentation 
Detailed endpoint documentation and request examples are available in the _doc folder located at the project root.


## Author
Prech Josh Codes

## License
MIT

