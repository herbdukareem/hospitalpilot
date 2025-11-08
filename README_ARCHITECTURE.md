# HospitalPilot - Modular Architecture Documentation

## 📚 Documentation Overview

This repository contains comprehensive documentation for the HospitalPilot modular architecture. The documentation is organized into several key documents:

### Core Documents

1. **[Implementation Plan](./1.%20implementation_plan.md)**
   - Project overview and goals
   - Technology stack decisions
   - Development phases and timeline

2. **[System Blueprint](./2.%20hospital_pilot_laravel_vue_system_blueprint.md)**
   - High-level system design
   - Core modules overview
   - API design patterns
   - Database schema overview
   - Permissions matrix

3. **[Modular Architecture Design](./3.%20modular_architecture_design.md)** ⭐ **PRIMARY DOCUMENT**
   - Comprehensive modular architecture specification
   - Backend module structure (Laravel)
   - Frontend module structure (Vue.js)
   - Module communication patterns
   - RBAC implementation
   - Module switching mechanism
   - Database schema approach
   - Complete directory structure
   - Design patterns and best practices
   - Implementation roadmap

4. **[Quick Reference Guide](./4.%20modular_architecture_quick_reference.md)**
   - Module creation checklists
   - Common patterns reference
   - Permission naming conventions
   - Testing guidelines
   - Common commands
   - Troubleshooting tips

---

## 🎯 Architecture Highlights

### Modular Monolith Approach

HospitalPilot uses a **modular monolith architecture** that provides:

✅ **Clear Module Boundaries** - Each module is self-contained with well-defined interfaces  
✅ **Loose Coupling** - Modules communicate through events and service interfaces  
✅ **High Cohesion** - Related functionality is grouped within modules  
✅ **Scalability** - Easy to add new modules without affecting existing ones  
✅ **Maintainability** - Consistent structure across all modules  
✅ **Team Collaboration** - Multiple developers can work on different modules simultaneously  

### 15 Core Modules

1. **Patient Module** - Patient registration, demographics, medical records
2. **Appointment Module** - Booking, scheduling, queue management
3. **Nursing Module** - Vitals recording, triage, nursing care
4. **Doctor Module** - Consultations, diagnoses, prescriptions, orders
5. **Pharmacy Module** - Prescription management, dispensing, inventory
6. **Laboratory Module** - Test requests, specimen tracking, results
7. **Radiology Module** - Imaging requests, scan management, results
8. **Billing Module** - Invoicing, payments, billing records
9. **Claims Module** - HMO/Insurance claims processing
10. **HR Module** - Staff management, departments, roles
11. **Template Module** - Report templates, document templates
12. **Accounting Module** - Financial reports, revenue tracking
13. **Inventory Module** - Stock management, supplies, procurement
14. **Admin Module** - System settings, master data, configurations
15. **Dashboard Module** - Analytics, reports, KPIs

---

## 🏗️ Architecture Layers

```
┌─────────────────────────────────────────────────────────────┐
│                    PRESENTATION LAYER                        │
│  (Vue.js SPA - Module-based UI with dynamic sidebars)       │
└─────────────────────────────────────────────────────────────┘
                            ↕ HTTP/JSON
┌─────────────────────────────────────────────────────────────┐
│                      API GATEWAY LAYER                       │
│     (Laravel Routes + Middleware + Auth + RBAC)             │
└─────────────────────────────────────────────────────────────┘
                            ↕
┌─────────────────────────────────────────────────────────────┐
│                    APPLICATION LAYER                         │
│              (Domain Modules - Business Logic)               │
│  ┌──────────┐ ┌──────────┐ ┌──────────┐ ┌──────────┐      │
│  │ Patient  │ │  Doctor  │ │ Pharmacy │ │ Billing  │ ...  │
│  │  Module  │ │  Module  │ │  Module  │ │  Module  │      │
│  └──────────┘ └──────────┘ └──────────┘ └──────────┘      │
└─────────────────────────────────────────────────────────────┘
                            ↕
┌─────────────────────────────────────────────────────────────┐
│                    INFRASTRUCTURE LAYER                      │
│  (Database, Cache, Queue, Storage, External Services)       │
└─────────────────────────────────────────────────────────────┘
```

---

## 🔑 Key Features

### 1. Role-Based Access Control (RBAC)

- **Multi-level permissions**: `{module}.{resource}.{action}`
- **Module-based access**: Users assigned specific modules
- **Role inheritance**: Roles can have multiple permissions
- **Dynamic UI**: Navigation adapts based on user permissions

### 2. Module Switching

- **Seamless switching**: Users can switch between assigned modules
- **Context preservation**: Patient/encounter context maintained across modules
- **Dynamic sidebars**: Each module has its own navigation menu
- **Visual distinction**: Modules have unique colors and icons

### 3. Inter-Module Communication

**Backend:**
- **Event-Driven**: Modules communicate through domain events
- **Service Interfaces**: Synchronous communication via contracts
- **DTOs**: Data transfer between modules using DTOs

**Frontend:**
- **Shared State**: Pinia stores for global state
- **Event Bus**: Loosely coupled component communication
- **Composables**: Reusable logic across modules

### 4. Patient Journey Support

The architecture supports the complete patient journey:

1. **Registration** → Patient Module
2. **Appointment Booking** → Appointment Module
3. **Vitals Recording** → Nursing Module
4. **Consultation** → Doctor Module
5. **Billing** → Billing Module
6. **Pharmacy** → Pharmacy Module
7. **Laboratory** → Laboratory Module
8. **Follow-up** → Back to Doctor Module

### 5. Flexible Billing

- **Multiple patient types**: Private, NHIA, HMO, Corporate, State Insurance
- **Strategy pattern**: Different billing rules per patient type
- **Payment verification**: Services require payment confirmation
- **Exemptions**: Configurable fee exemptions

---

## 🛠️ Technology Stack

### Backend
- **Framework**: Laravel 11
- **Authentication**: Laravel Sanctum (SPA tokens)
- **RBAC**: Spatie Laravel Permission
- **Database**: MySQL/PostgreSQL
- **Cache/Queue**: Redis
- **File Storage**: S3/MinIO (Flysystem)
- **Testing**: Pest/PHPUnit

### Frontend
- **Framework**: Vue 3 (Composition API)
- **State Management**: Pinia
- **UI Framework**: Vuetify 3
- **Styling**: Tailwind CSS
- **HTTP Client**: Axios
- **Build Tool**: Vite
- **Testing**: Vitest + Vue Test Utils

---

## 📁 Project Structure

### Backend
```
app/Modules/{ModuleName}/
├── Domain/              # Business logic layer
├── Application/         # Use cases and DTOs
├── Infrastructure/      # Controllers, DB, providers
├── Presentation/        # Routes
└── Tests/              # Module tests
```

### Frontend
```
src/modules/{ModuleName}/
├── views/              # Page components
├── components/         # Module components
├── composables/        # Composition API logic
├── stores/             # Pinia stores
├── api/                # API client
├── routes/             # Module routes
├── config/             # Navigation config
└── __tests__/         # Module tests
```

---

## 🚀 Getting Started

### Prerequisites
- PHP 8.2+
- Composer
- Node.js 18+
- MySQL/PostgreSQL
- Redis

### Backend Setup
```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

### Frontend Setup
```bash
cd frontend
npm install
cp .env.example .env
npm run dev
```

---

## 📖 Documentation Guide

### For Architects/Tech Leads
Start with: **[Modular Architecture Design](./3.%20modular_architecture_design.md)**
- Understand the overall architecture
- Review design patterns
- Study module communication
- Plan implementation strategy

### For Developers
Start with: **[Quick Reference Guide](./4.%20modular_architecture_quick_reference.md)**
- Learn how to create new modules
- Follow common patterns
- Use code templates
- Reference naming conventions

### For Project Managers
Start with: **[Implementation Plan](./1.%20implementation_plan.md)** and **[System Blueprint](./2.%20hospital_pilot_laravel_vue_system_blueprint.md)**
- Understand project scope
- Review timeline and phases
- Track module dependencies
- Monitor progress

---

## 🎓 Best Practices

1. **Follow the Module Structure** - Maintain consistency across all modules
2. **Use Design Patterns** - Repository, Service, DTO, Factory, Strategy
3. **Write Tests** - Unit, Feature, and Integration tests for all modules
4. **Document Changes** - Update documentation when adding features
5. **Code Reviews** - Ensure architectural consistency
6. **Event-Driven** - Use events for inter-module communication
7. **Permission-Based** - Always check permissions before actions
8. **Institution Scoping** - All data scoped to institution

---

## 🤝 Contributing

When adding a new module:

1. Follow the module creation checklist in the Quick Reference Guide
2. Maintain the standard directory structure
3. Implement required interfaces and contracts
4. Add comprehensive tests
5. Update navigation configuration
6. Document the module's purpose and APIs
7. Submit for architectural review

---

## 📞 Support

For questions or clarifications about the architecture:
- Review the comprehensive documentation
- Check the Quick Reference Guide
- Consult with the architecture team

---

## 📄 License

[Your License Here]

---

**Architecture Version**: 1.0  
**Last Updated**: 2024-01-08  
**Status**: Ready for Implementation

