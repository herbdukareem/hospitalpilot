# Hospital Pilot - Hospital Management System

A modern, modular hospital management system built with Laravel backend and Vue 3 frontend.

## 🎯 Project Overview

Hospital Pilot is a comprehensive hospital management system designed with a modular architecture to handle:
- **Patient Management** - Patient records and information
- **Billing** - Invoice and payment management
- **Claims** - Insurance claims processing
- **Inventory** - Medical supplies and equipment tracking

## 🚀 Quick Start

### Frontend Setup

```bash
cd frontend
npm install
npm run dev
```

**Access:** http://localhost:5173

### Backend Setup (Coming Soon)

```bash
# Laravel backend setup instructions will be added
```

---

## 📋 Documentation

### Getting Started
- **[SETUP_GUIDE.md](./SETUP_GUIDE.md)** - Complete setup and configuration guide
- **[QUICK_REFERENCE.md](./QUICK_REFERENCE.md)** - Quick reference for common tasks

### Project Information
- **[PROJECT_STATUS.md](./PROJECT_STATUS.md)** - Current project status and progress
- **[FRONTEND_SETUP.md](./FRONTEND_SETUP.md)** - Detailed frontend setup information
- **[FRONTEND_CHECKLIST.md](./FRONTEND_CHECKLIST.md)** - Comprehensive setup checklist

### Development
- **[API_SPECIFICATION.md](./API_SPECIFICATION.md)** - Backend API requirements
- **[1. implementation_plan.md](./1.%20implementation_plan.md)** - Architecture and implementation plan
- **[frontend/README.md](./frontend/README.md)** - Frontend-specific documentation

---

## 🏗️ Architecture

### Frontend (Vue 3)
```
frontend/
├── src/
│   ├── api/              # API client
│   ├── modules/          # Feature modules
│   │   ├── PatientManagement/
│   │   ├── Billing/
│   │   ├── Claims/
│   │   └── Inventory/
│   ├── router/           # Vue Router
│   ├── App.vue           # Root component
│   └── main.js           # Entry point
├── tailwind.config.js    # Tailwind CSS
├── vite.config.js        # Vite config
└── package.json          # Dependencies
```

### Backend (Laravel) - Coming Soon
```
app/
├── Modules/
│   ├── PatientManagement/
│   │   ├── Controllers/
│   │   ├── Models/
│   │   ├── Routes/
│   │   └── Services/
│   ├── Billing/
│   ├── Claims/
│   └── Inventory/
└── RouteServiceProvider.php
```

---

## 🛠️ Tech Stack

### Frontend
- **Vue 3** - Progressive JavaScript framework
- **Vite** - Next generation build tool
- **Vuetify 3** - Material Design components
- **Tailwind CSS** - Utility-first CSS
- **Pinia** - State management
- **Vue Router** - Client-side routing
- **Axios** - HTTP client

### Backend (Planned)
- **Laravel** - PHP framework
- **MySQL** - Database
- **JWT** - Authentication

---

## ✨ Features

### ✅ Implemented
- [x] Vue 3 project with Vite
- [x] Vuetify 3 integration
- [x] Tailwind CSS integration
- [x] Pinia state management
- [x] Vue Router configuration
- [x] Axios API client
- [x] Modular architecture
- [x] Navigation system
- [x] Patient Management module
- [x] Comprehensive documentation

### 🔄 In Progress
- [ ] Backend API development
- [ ] Authentication system
- [ ] Component development

### ⏳ Planned
- [ ] Billing module components
- [ ] Claims module components
- [ ] Inventory module components
- [ ] Testing suite
- [ ] Deployment pipeline

---

## 📦 Installation

### Prerequisites
- Node.js 16+ and npm
- (Backend: PHP 8.0+, Laravel 10+, MySQL 8.0+)

### Frontend Installation

```bash
# Clone the repository
git clone <repository-url>
cd hospitalpilot

# Navigate to frontend
cd frontend

# Install dependencies
npm install

# Create environment file
cp .env.example .env

# Start development server
npm run dev
```

---

## 🚀 Running the Application

### Development

```bash
cd frontend
npm run dev
```

Access at: http://localhost:5173

### Production Build

```bash
npm run build
npm run preview
```

---

## 📝 Environment Configuration

### Frontend (.env)
```env
VITE_API_BASE_URL=http://localhost:8000/api
```

---

## 🔌 API Integration

The frontend is pre-configured to connect to a Laravel backend API. See [API_SPECIFICATION.md](./API_SPECIFICATION.md) for detailed API requirements.

### Example API Endpoints
- `GET /api/patients` - List all patients
- `POST /api/patients` - Create patient
- `PUT /api/patients/{id}` - Update patient
- `DELETE /api/patients/{id}` - Delete patient

---

## 📚 Module Structure

Each module follows a consistent structure:

```
Module/
├── components/          # Reusable Vue components
├── stores/             # Pinia state management
│   └── [module]Store.js
└── views/              # Page-level components
    └── [Module]List.vue
```

### Adding a New Module

1. Create directory in `src/modules/[ModuleName]`
2. Create subdirectories: `components/`, `stores/`, `views/`
3. Create Pinia store in `stores/`
4. Create main view in `views/`
5. Add route in `src/router/index.js`
6. Add menu item in `src/App.vue`

---

## 🎨 Styling

### Vuetify Components
Pre-built Material Design components for consistent UI.

```vue
<v-btn color="primary">Button</v-btn>
<v-card>
  <v-card-title>Title</v-card-title>
  <v-card-text>Content</v-card-text>
</v-card>
```

### Tailwind CSS
Utility-first CSS for custom styling.

```html
<div class="p-6 bg-blue-500 text-white rounded-lg">
  Custom styling
</div>
```

---

## 🔐 Authentication

The API client includes built-in support for Bearer token authentication:

```javascript
// Token is automatically injected from localStorage
// 401 errors redirect to login page
```

---

## 📊 State Management

Using Pinia for global state:

```javascript
import { usePatientStore } from '@/modules/PatientManagement/stores/patientStore'

const store = usePatientStore()
await store.fetchPatients()
```

---

## 🧪 Testing

Testing setup coming soon.

---

## 📖 Documentation Files

| File | Purpose |
|------|---------|
| [SETUP_GUIDE.md](./SETUP_GUIDE.md) | Complete setup guide |
| [QUICK_REFERENCE.md](./QUICK_REFERENCE.md) | Quick reference |
| [PROJECT_STATUS.md](./PROJECT_STATUS.md) | Project status |
| [FRONTEND_SETUP.md](./FRONTEND_SETUP.md) | Frontend details |
| [FRONTEND_CHECKLIST.md](./FRONTEND_CHECKLIST.md) | Setup checklist |
| [API_SPECIFICATION.md](./API_SPECIFICATION.md) | API requirements |
| [frontend/README.md](./frontend/README.md) | Frontend docs |

---

## 🤝 Contributing

When contributing:
1. Follow the modular architecture
2. Use Vue 3 `<script setup>` syntax
3. Use Pinia for state management
4. Use Vuetify components for UI
5. Add appropriate documentation

---

## 📞 Support

For issues or questions:
1. Check the documentation files
2. Review the [QUICK_REFERENCE.md](./QUICK_REFERENCE.md)
3. Check the [API_SPECIFICATION.md](./API_SPECIFICATION.md)

---

## 📄 License

MIT

---

## 🎉 Status

**Frontend: ✅ READY FOR DEVELOPMENT**

The frontend is fully set up and running. The development server is available at http://localhost:5173

**Backend: ⏳ PENDING**

Backend development will follow the specifications in [API_SPECIFICATION.md](./API_SPECIFICATION.md)

---

## 📞 Quick Links

- [Vue 3 Documentation](https://vuejs.org/)
- [Vuetify Documentation](https://vuetifyjs.com/)
- [Tailwind CSS Documentation](https://tailwindcss.com/)
- [Pinia Documentation](https://pinia.vuejs.org/)
- [Vue Router Documentation](https://router.vuejs.org/)
- [Vite Documentation](https://vitejs.dev/)

---

**Happy coding! 🚀**

Start with `cd frontend && npm run dev` to begin development.

