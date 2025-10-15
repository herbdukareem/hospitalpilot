// Import views
import Dashboard from '@/views/Dashboard.vue';
import Login from '@/views/auth/Login.vue';

// Patient Management
import PatientIndex from '@/views/patients/Index.vue';
import PatientCreate from '@/views/patients/Create.vue';
import PatientShow from '@/views/patients/Show.vue';

// Clinical
import TriageQueue from '@/views/triage/Queue.vue';
import EncounterIndex from '@/views/encounters/Index.vue';
import EncounterEditor from '@/views/encounters/Editor.vue';

// Pharmacy
import PharmacyQueue from '@/views/pharmacy/Queue.vue';
import PharmacyStock from '@/views/pharmacy/Stock.vue';

// Laboratory
import LabOrders from '@/views/lab/Orders.vue';
import LabResults from '@/views/lab/Results.vue';

// Billing
import BillingInvoices from '@/views/billing/Invoices.vue';
import BillingPayments from '@/views/billing/Payments.vue';

// Claims
import ClaimsWorklist from '@/views/claims/Worklist.vue';
import ClaimsReview from '@/views/claims/Review.vue';

// Reports
import Reports from '@/views/reports/Index.vue';

// Administration
import AdminUsers from '@/views/admin/Users.vue';
import AdminFacilities from '@/views/admin/Facilities.vue';
import AdminServices from '@/views/admin/Services.vue';

const routes = [
  {
    path: '/',
    redirect: '/dashboard'
  },
  {
    path: '/login',
    name: 'Login',
    component: Login,
    meta: { requiresGuest: true }
  },
  {
    path: '/dashboard',
    name: 'Dashboard',
    component: Dashboard,
    meta: { requiresAuth: true }
  },
  
  // Patient Management Routes
  {
    path: '/patients',
    name: 'PatientIndex',
    component: PatientIndex,
    meta: { requiresAuth: true, permission: 'patients.view' }
  },
  {
    path: '/patients/create',
    name: 'PatientCreate',
    component: PatientCreate,
    meta: { requiresAuth: true, permission: 'patients.create' }
  },
  {
    path: '/patients/:id',
    name: 'PatientShow',
    component: PatientShow,
    meta: { requiresAuth: true, permission: 'patients.view' }
  },

  // Clinical Routes
  {
    path: '/triage',
    name: 'TriageQueue',
    component: TriageQueue,
    meta: { requiresAuth: true, permission: 'vitals.create' }
  },
  {
    path: '/encounters',
    name: 'EncounterIndex',
    component: EncounterIndex,
    meta: { requiresAuth: true, permission: 'encounters.create' }
  },
  {
    path: '/encounters/:id/edit',
    name: 'EncounterEditor',
    component: EncounterEditor,
    meta: { requiresAuth: true, permission: 'encounters.create' }
  },

  // Pharmacy Routes
  {
    path: '/pharmacy/queue',
    name: 'PharmacyQueue',
    component: PharmacyQueue,
    meta: { requiresAuth: true, permission: 'pharmacy.queue.view' }
  },
  {
    path: '/pharmacy/stock',
    name: 'PharmacyStock',
    component: PharmacyStock,
    meta: { requiresAuth: true, permission: 'stocks.manage' }
  },

  // Laboratory Routes
  {
    path: '/lab/orders',
    name: 'LabOrders',
    component: LabOrders,
    meta: { requiresAuth: true, permission: 'lab.orders.process' }
  },
  {
    path: '/lab/results',
    name: 'LabResults',
    component: LabResults,
    meta: { requiresAuth: true, permission: 'lab.results.enter' }
  },

  // Billing Routes
  {
    path: '/billing/invoices',
    name: 'BillingInvoices',
    component: BillingInvoices,
    meta: { requiresAuth: true, permission: 'invoices.create' }
  },
  {
    path: '/billing/payments',
    name: 'BillingPayments',
    component: BillingPayments,
    meta: { requiresAuth: true, permission: 'payments.record' }
  },

  // Claims Routes
  {
    path: '/claims',
    name: 'ClaimsWorklist',
    component: ClaimsWorklist,
    meta: { requiresAuth: true, permission: 'claims.view' }
  },
  {
    path: '/claims/review',
    name: 'ClaimsReview',
    component: ClaimsReview,
    meta: { requiresAuth: true, permission: 'claims.reviewer.review' }
  },

  // Reports Routes
  {
    path: '/reports',
    name: 'Reports',
    component: Reports,
    meta: { requiresAuth: true, permission: 'reports.view' }
  },

  // Administration Routes
  {
    path: '/admin/users',
    name: 'AdminUsers',
    component: AdminUsers,
    meta: { requiresAuth: true, permission: 'admin.manage' }
  },
  {
    path: '/admin/facilities',
    name: 'AdminFacilities',
    component: AdminFacilities,
    meta: { requiresAuth: true, permission: 'admin.manage' }
  },
  {
    path: '/admin/services',
    name: 'AdminServices',
    component: AdminServices,
    meta: { requiresAuth: true, permission: 'admin.manage' }
  },

  // Catch all route - 404
  {
    path: '/:pathMatch(.*)*',
    name: 'NotFound',
    component: () => import('@/views/NotFound.vue')
  }
];

export default routes;
