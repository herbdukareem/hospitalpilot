# Hospital Pilot - Frontend

A modern Vue 3 frontend for the Hospital Management System built with Vite, Vuetify, and Tailwind CSS.

## Tech Stack

- **Vue 3** - Progressive JavaScript framework
- **Vite** - Next generation frontend tooling
- **Vuetify 3** - Material Design component framework
- **Tailwind CSS** - Utility-first CSS framework
- **Pinia** - State management
- **Vue Router** - Client-side routing
- **Axios** - HTTP client

## Project Structure

```
src/
├── api/
│   └── client.js          # Axios API client with interceptors
├── modules/               # Feature modules
│   ├── PatientManagement/
│   │   ├── components/
│   │   ├── stores/        # Pinia stores
│   │   └── views/
│   ├── Billing/
│   ├── Claims/
│   └── Inventory/
├── router/
│   └── index.js           # Vue Router configuration
├── App.vue                # Root component with navigation
├── main.js                # Application entry point
└── style.css              # Global styles with Tailwind
```

## Getting Started

### Prerequisites

- Node.js 16+ and npm

### Installation

```bash
cd frontend
npm install
```

### Development

```bash
npm run dev
```

The application will be available at `http://localhost:5173` (or the next available port).

### Build

```bash
npm run build
```

### Preview

```bash
npm run preview
```

## Environment Variables

Create a `.env` file in the frontend directory:

```
VITE_API_BASE_URL=http://localhost:8000/api
```

## Features

### Modular Architecture

Each module (PatientManagement, Billing, Claims, Inventory) is self-contained with:
- **Components** - Reusable Vue components
- **Stores** - Pinia state management
- **Views** - Page-level components

### State Management (Pinia)

Example store usage:

```javascript
import { usePatientStore } from '@/modules/PatientManagement/stores/patientStore'

const patientStore = usePatientStore()
await patientStore.fetchPatients()
```

### API Client

The API client (`src/api/client.js`) includes:
- Base URL configuration
- Request/response interceptors
- Automatic token injection
- 401 error handling

### Styling

- **Vuetify** - Material Design components
- **Tailwind CSS** - Utility classes for custom styling
- Both can be used together seamlessly

## Available Scripts

- `npm run dev` - Start development server
- `npm run build` - Build for production
- `npm run preview` - Preview production build

## Contributing

When adding new features:

1. Create a new module in `src/modules/`
2. Add components, stores, and views
3. Register routes in `src/router/index.js`
4. Use Pinia for state management
5. Use Vuetify components for UI

## License

MIT
