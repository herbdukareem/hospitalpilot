# HospitalPilot – Laravel + Vue System Blueprint

> Stack: **Laravel 11 (PHP 8.2+) + MySQL 8 + Redis + Sanctum** · **Vue 3 + Vite + Pinia + Vue Router + Vuetify + Tailwind (prefix `tw-`)** · **Docker (optional)**

---

## 1) Mission & Scope
HospitalPilot is a modular HMIS/EHR for small–mid size hospitals/clinics around Niger State (scalable to multi‑facility). Core flows: Registration → Triage/Vitals → Consultation → Orders (Labs/Drugs/Procedures) → Billing/Claims → Dispense/Results → Discharge → Reporting.

---

## 2) High‑Level Modules
1. **Admin & Master Data**: Facilities, Departments, Wards, Beds, Providers, Services, Price lists, HMOs/Plans.
2. **Patient Management**: Registration, Demographics, Next of kin, ID scan, Allergies.
3. **Appointments & Queue**: Clinic schedules, triage/consult queues, tokens.
4. **Triage & Vitals**: Height/weight, BP, pulse, temp, MUAC, complaints.
5. **Clinical Encounters**: SOAP notes, diagnoses (ICD‑10), procedures (CPT/ICHI), orders.
6. **Pharmacy**: Formulary, stock, dispensing, prescriptions, ADRs.
7. **Laboratory**: LOINC test catalog, specimen tracking, results, MCS/urinalysis templates.
8. **Billing**: Visits, services, invoices, payments (POS/cash/transfer), refunds.
9. **Claims (HMOs)**: Pre‑auth, claim lines, reviewer/doctor/pharmacist workflows, status tracking.
10. **Reporting & Analytics**: OPD stats, drug consumption, claims aging, revenue, DHIS2‑style exports.
11. **User & Access Control**: Roles, permissions, audit logs, session history, MFA optional.
12. **System**: Notifications, settings, document storage (S3/Drive), backups.

---

## 3) Architecture
- **API‑first monolith** (modular by Domain): `app/Domains/*` (Patient, Encounter, Pharmacy, Lab, Billing, Claims, Admin).
- **Auth**: Laravel **Sanctum** (SPA tokens). Optional SSO later.
- **RBAC**: **spatie/laravel‑permission** with fine‑grained abilities (e.g., `claims.doctor.approve`).
- **Caching/Queue**: Redis for sessions, cache, queues; Horizon for queue monitoring.
- **Search**: Laravel Scout (optional) + Meilisearch/Algolia for patients & drugs.
- **Files**: S3/MinIO via Flysystem; Spatie Media Library for documents/images.
- **Tenancy** (optional): start with single DB + `institution_id` scoping; can upgrade to `stancl/tenancy`.
- **Testing**: Pest + PHPUnit, feature tests per domain.
- **CI/CD**: GitHub Actions → CPanel deploy (rsync/FTP) or Docker to VPS.

---

## 4) Database (Core Tables)
> Prefix columns with `institution_id` for multi‑facility scope.

### Admin/Master
- `institutions(id, name, short_code, timezone)`
- `facilities(id, institution_id, name, type)`
- `departments(id, facility_id, name)`
- `providers(id, facility_id, user_id, cadre, license_no)`
- `services(id, institution_id, code, name, type, price, hmo_billable)`
- `hmos(id, name)` · `hmo_plans(id, hmo_id, name, coverage_json)`

### Users & RBAC
- `users(id, institution_id, username, email, password, ...)`
- `model_has_roles`, `roles`, `permissions`, `role_has_permissions` (Spatie)

### Patient & Clinical
- `patients(id, institution_id, mrn, first_name, last_name, sex, dob, phone, address, next_of_kin, allergies_json)`
- `encounters(id, patient_id, facility_id, provider_id, type, started_at, status)`
- `vitals(id, encounter_id, height_cm, weight_kg, bmi, bp_systolic, bp_diastolic, temp_c, pulse, resp_rate, muac_cm)`
- `diagnoses(id, encounter_id, icd10_code, description, type)`
- `orders(id, encounter_id, order_type, service_id, notes, status)`

### Pharmacy
- `drugs(id, institution_id, code, name, strength, form, atc_code)`
- `drug_stocks(id, facility_id, drug_id, batch_no, qty_on_hand, expires_at)`
- `prescriptions(id, encounter_id, drug_id, dose, frequency, duration, route, qty_prescribed)`
- `dispenses(id, prescription_id, qty_dispensed, dispensed_at, pharmacist_id)`

### Laboratory
- `lab_tests(id, code, name, loinc_code, specimen, price)`
- `lab_orders(id, encounter_id, lab_test_id, priority, status)`
- `lab_results(id, lab_order_id, result_json, result_text, verified_by, verified_at)`

### Billing & Claims
- `visits(id, patient_id, encounter_id, hmo_plan_id, visit_no)`
- `invoices(id, visit_id, total, status)`
- `invoice_items(id, invoice_id, service_id, qty, unit_price, total)`
- `payments(id, invoice_id, amount, method, ref, paid_at)`
- `claims(id, visit_id, status, submitted_at, adjudicated_at)`
- `claim_lines(id, claim_id, service_id, qty, unit_price, approval_status)`
- `preauths(id, visit_id, hmo_plan_id, status, requested_json, approved_json)`

### System
- `audit_logs(id, user_id, action, subject_type, subject_id, changes_json, ip, created_at)`
- `notifications(id, user_id, type, data, read_at)`

---

## 5) Permissions Matrix (Spatie)
- **admin.***: manage institutions, users, roles, prices
- **reception.***: patients.create/view, appointments.manage
- **nurse.***: vitals.create/view, triage.queue.manage
- **doctor.***: encounters.create, diagnoses.create, orders.create, notes.view
- **pharmacy.***: prescriptions.view, medications.dispense, stocks.manage
- **lab.***: lab_orders.process, lab_results.enter/verify
- **billing.***: invoices.create, payments.record, refunds
- **claims.***: claims.create/submit/withdraw, reviewer.review/approve/reject
- **reports.view**

(Example granular perms to seed shown in §10.)

---

## 6) API Design (REST, JSON)
**Auth**
- `POST /api/auth/login` → Sanctum token
- `POST /api/auth/logout`

**Patients**
- `GET /api/patients?query=`
- `POST /api/patients` (create MRN)
- `GET /api/patients/{id}`
- `PUT /api/patients/{id}`

**Encounters & Vitals**
- `POST /api/patients/{id}/encounters`
- `POST /api/encounters/{id}/vitals`

**Orders**
- `POST /api/encounters/{id}/orders` (type: lab|drug|procedure)

**Pharmacy**
- `GET /api/prescriptions?status=pending`
- `POST /api/dispenses`

**Lab**
- `POST /api/lab/orders/{id}/collect`
- `POST /api/lab/orders/{id}/result`

**Billing & Claims**
- `POST /api/visits/{id}/invoice`
- `POST /api/invoices/{id}/pay`
- `POST /api/claims/{id}/submit`

**Admin**
- `GET /api/services`, `POST /api/services`

---

## 7) Vue App Structure
```
src/
  api/ (axios clients per domain)
  stores/ (Pinia: usePatientStore, useQueueStore, useClaimStore)
  views/
    Dashboard.vue
    Patients/
      Index.vue, Create.vue, Show.vue
    Triage/
      Queue.vue, VitalsForm.vue
    Encounters/
      Editor.vue (SOAP)
    Pharmacy/
      Queue.vue, Dispense.vue, Stock.vue
    Lab/
      Orders.vue, Results.vue
    Billing/
      Invoices.vue, Payments.vue
    Claims/
      Worklist.vue, Review.vue
  components/
    PatientSearch.vue
    VitalsCard.vue
    OrderComposer.vue
    InvoiceTable.vue
    ClaimLinesTable.vue
  router/
    index.ts (route‑level guards by permission)
  styles/
    tailwind.css (prefix `tw-`)
```

**UI**: Vuetify for layout + form inputs; Tailwind for utility (use `tw-` prefix). Use reusable data tables with server‑side paging.

---

## 8) Key Workflows (Happy Paths)

### A) OPD Visit
1) Reception registers patient → assigns **visit** & clinic.
2) Nurse records **vitals** (queue token).
3) Doctor adds **SOAP**, **diagnoses**, and **orders** (labs/drugs).
4) Billing auto‑creates **invoice** from services.
5) Pharmacy dispenses; Lab collects → enters **results** → doctor views.
6) Visit closed; optional **claim** submitted to HMO.

### B) Claim Review (3‑step)
- **Doctor** validates diagnoses & treatments → `claims.doctor.approve`
- **Pharmacist** validates medications → `claims.pharmacist.approve`
- **Reviewer** adjudicates claim lines → `claims.reviewer.approve` → submit to HMO.

---

## 9) Validation & Coding Systems
- **ICD‑10** for diagnoses; **LOINC** for lab tests; **ATC** for drugs; **CPT/ICHI** for procedures.
- Seed minimal catalogs; allow CSV import.

---

## 10) Seeders & Permissions (example)
```php
// database/seeders/RolesAndPermissionsSeeder.php
public function run(): void {
  app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

  $perms = [
    'patients.create','patients.view','patients.edit',
    'vitals.create','vitals.view',
    'encounters.create','diagnoses.create','orders.create',
    'pharmacy.queue.view','medications.dispense','stocks.manage',
    'lab.orders.process','lab.results.enter','lab.results.verify',
    'invoices.create','payments.record','refunds.process',
    'claims.create','claims.view','claims.submit','claims.withdraw',
    'claims.doctor.review','claims.doctor.approve','claims.doctor.reject',
    'claims.pharmacist.review','claims.pharmacist.approve','claims.pharmacist.reject',
    'claims.reviewer.review','claims.reviewer.approve','claims.reviewer.reject',
    'reports.view','admin.manage'
  ];
  foreach($perms as $p){ Permission::firstOrCreate(['name'=>$p]); }

  $roles = [
    'Admin' => ['admin.manage','reports.view','*'],
    'Reception' => ['patients.*'],
    'Nurse' => ['vitals.*','patients.view'],
    'Doctor' => ['encounters.create','diagnoses.create','orders.create','patients.view','claims.doctor.*'],
    'Pharmacist' => ['pharmacy.queue.view','medications.dispense','stocks.manage','claims.pharmacist.*'],
    'Lab' => ['lab.*','patients.view'],
    'Billing' => ['invoices.create','payments.record','reports.view'],
    'ClaimsReviewer' => ['claims.view','claims.reviewer.*','claims.submit']
  ];
  foreach($roles as $name=>$perms){
    $r = Role::firstOrCreate(['name'=>$name]);
    if(in_array('*',$perms)){$r->givePermissionTo(Permission::all());}
    else{$r->syncPermissions($perms);}  
  }
}
```

---

## 11) Example Controllers (snippets)
```php
// app/Domains/Patient/Http/Controllers/PatientController.php
public function store(PatientRequest $req){
  $data = $req->validated();
  $data['institution_id'] = auth()->user()->institution_id;
  $data['mrn'] = MRNService::generate();
  $patient = Patient::create($data);
  return new PatientResource($patient);
}
```

```php
// app/Domains/Encounter/Http/Controllers/VitalsController.php
public function store(Encounter $enc, StoreVitalsRequest $req){
  $v = $enc->vitals()->create($req->validated());
  $v->bmi = BMI::from($v->height_cm, $v->weight_kg);
  $v->save();
  return response()->json(['ok'=>true,'vitals'=>$v]);
}
```

---

## 12) Frontend Patterns
- **Data layer**: `api/*.ts` axios instances; interceptors attach Sanctum token, `institution_id` header.
- **State**: Pinia stores per domain; optimistic UI for queues.
- **Tables**: Server‑side filtering/sort/pagination; export CSV.
- **Forms**: Zod/Yup + vee‑validate; reusable Field components.
- **Access**: Route guard checks permission (fetched once, cached in Pinia).

---

## 13) Dev Environment & Commands
**Backend**
```
composer create-project laravel/laravel hospitalpilot
php artisan install:api
composer require spatie/laravel-permission predis/predis laravel/sanctum spatie/laravel-medialibrary
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan migrate --seed
```

**Frontend**
```
npm create vue@latest hospitalpilot-spa
cd hospitalpilot-spa && npm i vuetify pinia vue-router axios @intlify/unplugin-vue-i18n
npm i -D tailwindcss postcss autoprefixer && npx tailwindcss init
```

**CORS/Sanctum**: set `SANCTUM_STATEFUL_DOMAINS`, `SESSION_DOMAIN` and CORS to allow SPA origin.

---

## 14) Security & Compliance
- **NDPR‑aligned** consent & privacy; audit logs on PHI access.
- **Row‑level scoping** by `institution_id` + policies/gates.
- **Input validation**, rate limiting, MFA option, strong password policy.
- **Backups**: nightly DB + S3 object versioning; .env secrets in CI.

---

## 15) Reporting Ideas (MVP)
- Daily OPD count by clinic/facility
- Average triage‑to‑consult wait time
- Top 20 diagnoses
- Drug stock below reorder level
- Claims aging (0‑30, 31‑60, 61‑90, >90 days)

---

## 16) Roadmap (8–10 weeks MVP)
1. Week 1–2: Auth, RBAC, Institutions, Patients
2. Week 3: Appointments/Queue + Vitals
3. Week 4: Encounters + Diagnoses + Orders
4. Week 5: Pharmacy + Lab minimal
5. Week 6: Billing auto‑invoice + Payments
6. Week 7: Claims mini‑workflow
7. Week 8: Reports + UAT + hardening

---

## 17) Nice‑to‑Have (Post‑MVP)
- DHIS2 interoperability (FHIR later)
- Offline kiosk registration (PWA)
- SMS/WhatsApp reminders (Termii/Twilio)
- E‑prescription QR
- Device integrations (vital signs monitors via BLE/serial)

---

## 18) Sample .env (key parts)
```
SESSION_DRIVER=redis
CACHE_DRIVER=redis
QUEUE_CONNECTION=redis
SANCTUM_STATEFUL_DOMAINS=localhost:5173
SESSION_DOMAIN=localhost
```

---

## 19) Data Imports
- CSV uploaders: patients, drugs, lab tests, services, ICD‑10 subset.
- Background jobs process & validate; dry‑run preview before commit.

---

## 20) Definition of Done (MVP)
- Role‑based demo users seeded
- End‑to‑end visit flow executed
- Basic analytics dashboard visible
- Unit + feature tests passing in CI
- Deployed on CPanel/VPS with HTTPS

