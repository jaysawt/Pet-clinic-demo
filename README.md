# 🐾 Pet Clinic Management System (Demo)

> ⚠️ **Note for Reviewers & Recruiters:** > This repository contains a **backend-only demo** of the API built for the Pet Clinic Management System(check screenshots folder for example). The complete, production-ready source code (including the full Laravel backend and React MUI frontend) is maintained in private repositories. I am more than happy to showcase the complete codebase, discuss the architecture, and provide a live walkthrough upon request during interviews.

## 🚀 Overview  
This is a full-stack pet clinic management system built to help pet parents find suitable clinics for their pets based on available doctors and facilities. The application aims to reduce delays in treatment by enabling quick discovery of the right clinic, especially in urgent situations.

This demo version showcases the backend API capabilities including authentication, relational data handling, and clinic-doctor management.

---

## 🎯 Purpose  
The application is designed to:
- Help pet parents find the right clinic for their pets  
- Ensure timely access to doctors and required facilities  
- Improve efficiency for both clinics and pet owners  

---

## 🛠️ Tech Stack (Full Project)
- **Backend:** Laravel (REST API)  
- **Frontend:** React & Material-UI (Private Repo) 
- **Database:** MySQL  
- **Authentication:** Laravel Sanctum  
- **Containerization:** Docker  
- **API Testing:** Postman  

---

## ✨ Demo Features  

- 🔐 User Authentication (Register & Login using Sanctum)  
- 🏥 Clinic Management (Create, Read, Update, Delete)  
- 👨‍⚕️ Doctor Management (CRUD operations)  
- 🔗 Clinic–Doctor Relationship (One-to-Many)  
- 🛡️ Protected API Routes (Auth-based access control)  
- ✅ Request Validation and structured API responses  

---

## 📡 API Endpoints  

### 🔐 Authentication  
- `POST /register` – Register a new user  
- `POST /login` – Login and receive authentication token  

---

### 🏥 Clinics & Doctors  
- `GET /clinics` – Fetch all clinics  
- `POST /clinics` – Create a new clinic  
- `GET /doctors` – Fetch all doctors  
- `POST /doctors` – Create a new doctor  

---

### 🔗 Clinic-Doctor Mapping  
- `GET /clinic-admin/{clinic}/doctors/{doctor}` – Fetch doctor linked to a clinic  
- `POST /clinic-admin/{clinic}/doctors/{doctor}` – Assign doctor to a clinic  

---

## ⚙️ Setup Instructions (Backend Demo)  

To run this backend API demo locally for review:

```bash
git clone <your-repo-url>
cd pet-clinic-backend-demo
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
