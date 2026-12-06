# Accommodation Management System

A centralized accommodation management platform designed to simplify the management of PGs, hostels, lodges, and co-living spaces.

The system aims to help accommodation owners and managers manage their properties, tenants, room and bed allocations, rent, payments, expenses, and complaints through a single platform.

## 🎯 Project Objective

To build a scalable, secure, and user-friendly accommodation management solution that reduces manual administrative work and simplifies day-to-day property operations.

## ✨ Planned Features

- **Multi-Property Management** – Manage multiple accommodation properties from one account.
- **User & Role Management** – Manage users, roles, and module-level permissions.
- **Property Management** – Manage buildings, floors, rooms, and beds.
- **Tenant Management** – Maintain tenant information and admission records.
- **Room & Bed Allocation** – Manage availability, reservations, occupancy, and transfers.
- **Rent Management** – Generate rent charges and track outstanding amounts.
- **Payment Management** – Record payments, allocate payments, and maintain receipts.
- **Security Deposit Management** – Track deposits, adjustments, and refunds.
- **Expense Management** – Maintain property-related expenses and categories.
- **Complaint Management** – Manage tenant complaints and their resolution.
- **Reports** – Provide useful operational and financial insights.

## 🛠️ Technology Stack

| Layer            | Technology   |
| ---------------- | ------------ |
| Backend          | Laravel 12   |
| Backend Language | PHP          |
| Database         | MySQL        |
| Frontend         | React        |
| API Testing      | Postman      |
| Version Control  | Git & GitHub |

## 🏗️ Architecture

The project follows a modular monolithic architecture.

- Laravel handles backend logic, authentication, authorization, database operations, and APIs.
- React is for the frontend application.
- MySQL is used for persistent data storage.
- Business workflows are organized into dedicated services where required.
- Property-level access control ensures users can access only their authorized properties and data.

## 📂 Project Structure

```text
accommodation-management-system/
├── app/
│   ├── Models/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Requests/
│   └── Services/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
├── public/
├── resources/
├── routes/
├── storage/
├── tests/
├── .env.example
├── artisan
└── composer.json
```

## ⚙️ Installation & Setup

### Prerequisites

- PHP 8.2 or compatible version required by the installed Laravel dependencies
- Composer
- MySQL or a compatible local database
- Git

### 1. Clone the repository

```bash
git clone https://github.com/bajrang214/accommodation-management-system.git

cd accommodation-management-system
```

### 2. Install dependencies

```bash
composer install
```

### 3. Configure environment

```bash
cp .env.example .env
```

Update your database configuration in the `.env` file.

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=accommodation_management_system
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate application key

```bash
php artisan key:generate
```

### 5. Run database migrations

```bash
php artisan migrate
```

### 6. Start the development server

```bash
php artisan serve
```

The application will be available at:

`http://127.0.0.1:8000`

## 🚧 Development Status

The project is currently under active development.

| Phase    | Description               | Status                                            |
| -------- | ------------------------- | ------------------------------------------------- |
| Phase A  | Property & Access Control | Database migrations completed; models in progress |
| Phase B  | Property Inventory        | Planned                                           |
| Phase C  | Tenant Lifecycle          | Planned                                           |
| Phase D  | Finance Management        | Planned                                           |
| Phase E  | Expense Management        | Planned                                           |
| Phase F  | Complaint Management      | Planned                                           |
| Frontend | React Application         | Planned                                           |

## 🔐 Security

- Environment credentials are kept outside version control.
- Role-based and property-level authorization are part of the architecture.
- Sensitive tenant documents are intended to use private storage.
- Financial transactions are designed with auditability in mind.

## 📌 Project Information

**Project Name:** Accommodation Management System

**Repository:** [GitHub Repository](https://github.com/bajrang214/accommodation-management-system)

**Development:** Active

## 📄 License

License information will be added when the project's distribution and licensing approach is finalized.
