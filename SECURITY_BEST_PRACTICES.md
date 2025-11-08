# Security Best Practices for HospitalPilot

## Authentication Architecture

HospitalPilot uses **Laravel Sanctum API Token Authentication** (stateless Bearer tokens) instead of SPA cookie-based authentication.

### Why API Tokens?

✅ **Simpler architecture** - No CSRF tokens, no cookies, no sessions  
✅ **Stateless** - Each request is independent, easier to scale  
✅ **Mobile-ready** - Same API works for web and mobile apps  
✅ **No CORS complexity** - Simple CORS configuration  
✅ **Better for microservices** - Easy to integrate with other services  

### Trade-offs

⚠️ **Tokens in localStorage** - Vulnerable to XSS attacks (mitigated below)  
⚠️ **No automatic CSRF protection** - Not needed for stateless APIs  
⚠️ **Manual token management** - Must handle expiration and refresh  

---

## Security Measures Implemented

### 1. Token Expiration

**Backend Configuration:**
- Tokens expire after 24 hours (configurable via `SANCTUM_TOKEN_EXPIRATION` in `.env`)
- Expiration time returned in login response
- Expired tokens automatically rejected by Sanctum

**Implementation:**
```php
// backend/app/Http/Controllers/AuthController.php
$expiresAt = now()->addHours(config('sanctum.expiration', 24));
$token = $user->createToken($tokenName, ['*'], $expiresAt)->plainTextToken;
```

**Recommendation:** Implement token refresh mechanism for better UX

---

### 2. Security Headers

**Implemented via `SecurityHeaders` middleware:**

| Header | Purpose | Value |
|--------|---------|-------|
| `Content-Security-Policy` | Prevent XSS attacks | Restricts script/style sources |
| `X-Frame-Options` | Prevent clickjacking | `DENY` |
| `X-Content-Type-Options` | Prevent MIME sniffing | `nosniff` |
| `X-XSS-Protection` | XSS protection (legacy) | `1; mode=block` |
| `Strict-Transport-Security` | Enforce HTTPS (production) | `max-age=31536000` |
| `Referrer-Policy` | Control referrer info | `strict-origin-when-cross-origin` |
| `Permissions-Policy` | Disable unused features | Blocks geolocation, camera, mic |

**Location:** `backend/app/Http/Middleware/SecurityHeaders.php`

---

### 3. XSS Protection

**Backend:**
- ✅ All user inputs validated and sanitized
- ✅ Laravel's automatic output escaping in Blade templates
- ✅ Content Security Policy headers
- ✅ X-XSS-Protection header

**Frontend:**
- ✅ Vue.js automatic XSS protection (escapes interpolated content)
- ✅ Avoid using `v-html` with user-generated content
- ✅ Sanitize any HTML content before rendering

**Critical:** Never use `v-html` with unsanitized user input!

---

### 4. Token Storage Security

**Current Implementation:**
- Tokens stored in `localStorage`
- Automatically attached to requests via Axios interceptor
- Cleared on logout and 401 errors

**Vulnerabilities:**
- ⚠️ Accessible by JavaScript (XSS risk)
- ⚠️ Persists across browser sessions

**Mitigation:**
1. **Prevent XSS** - Primary defense (see XSS Protection above)
2. **Short token expiration** - Limits damage if token stolen
3. **Token revocation** - Logout endpoint deletes token from database
4. **HTTPS only** - Prevents token interception (production)

**Alternative (more secure but complex):**
- Store tokens in memory only (lost on page refresh)
- Use refresh tokens in HttpOnly cookies
- Implement token refresh flow

---

### 5. CORS Configuration

**Simplified for API tokens:**
```php
// backend/config/cors.php
'paths' => ['api/*'],
'allowed_origins' => [env('FRONTEND_URL')],
'supports_credentials' => false, // No cookies needed
```

**Important:** Update `FRONTEND_URL` in `.env` for production

---

### 6. Rate Limiting

**Recommendation:** Implement rate limiting to prevent brute force attacks

```php
// In routes/api.php
Route::middleware(['throttle:5,1'])->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
});
```

This limits login attempts to 5 per minute per IP.

---

### 7. Input Validation

**All API endpoints validate input:**
```php
$request->validate([
    'email' => 'required|email',
    'password' => 'required|min:8',
]);
```

**Best Practices:**
- ✅ Validate all user inputs
- ✅ Use Laravel Form Requests for complex validation
- ✅ Sanitize inputs before database queries
- ✅ Use parameterized queries (Eloquent does this automatically)

---

### 8. SQL Injection Protection

**Laravel Eloquent provides automatic protection:**
- ✅ Parameterized queries
- ✅ Query builder escapes values
- ✅ Never use raw SQL with user input

**Avoid:**
```php
// DANGEROUS - SQL injection risk
DB::raw("SELECT * FROM users WHERE email = '{$email}'");
```

**Use:**
```php
// SAFE - Parameterized query
User::where('email', $email)->first();
```

---

### 9. Password Security

**Implemented:**
- ✅ Bcrypt hashing (Laravel default)
- ✅ Minimum password length validation
- ✅ Passwords never logged or exposed in responses

**Recommendation:** Add password complexity requirements

---

### 10. HTTPS Enforcement

**Production Requirements:**
- ✅ Force HTTPS for all requests
- ✅ HSTS header enabled (see SecurityHeaders middleware)
- ✅ Secure cookie flag (if using cookies)

**Laravel Configuration:**
```php
// In production .env
APP_URL=https://yourdomain.com
FRONTEND_URL=https://app.yourdomain.com
```

---

## Security Checklist

### Before Deployment

- [ ] Update `FRONTEND_URL` in backend `.env` to production URL
- [ ] Enable HTTPS and force redirect
- [ ] Review and adjust Content Security Policy
- [ ] Implement rate limiting on authentication endpoints
- [ ] Add password complexity requirements
- [ ] Set up monitoring and logging
- [ ] Review all user inputs for validation
- [ ] Audit third-party dependencies
- [ ] Enable Laravel's maintenance mode for updates
- [ ] Set up automated backups
- [ ] Configure proper error logging (don't expose stack traces)
- [ ] Review file upload security (if applicable)
- [ ] Implement API request logging
- [ ] Set up intrusion detection

### Regular Maintenance

- [ ] Update Laravel and dependencies monthly
- [ ] Review security logs weekly
- [ ] Rotate API keys and secrets quarterly
- [ ] Audit user permissions monthly
- [ ] Test backup restoration quarterly
- [ ] Review and update CSP headers as needed
- [ ] Monitor for suspicious login attempts
- [ ] Keep SSL certificates up to date

---

## Recommended Enhancements

### 1. Token Refresh Mechanism

Implement refresh tokens to improve UX:
- Short-lived access tokens (1 hour)
- Long-lived refresh tokens (7 days)
- Refresh endpoint to get new access token

### 2. Two-Factor Authentication (2FA)

Add 2FA for sensitive accounts:
- TOTP (Time-based One-Time Password)
- SMS verification
- Email verification codes

### 3. Audit Logging

Log all security-relevant events:
- Login attempts (success and failure)
- Password changes
- Permission changes
- Data access (especially patient records)

### 4. IP Whitelisting

For admin accounts, consider IP restrictions:
- Limit admin access to specific IPs
- Alert on access from new locations

### 5. Session Management

Track active sessions:
- Show users their active sessions
- Allow users to revoke sessions
- Automatic logout on suspicious activity

---

## Incident Response

### If Token Compromised

1. **Immediate:** Revoke all user tokens
   ```php
   $user->tokens()->delete();
   ```

2. **Force password reset** for affected users

3. **Review logs** for unauthorized access

4. **Notify affected users**

### If XSS Vulnerability Found

1. **Patch immediately**
2. **Revoke all active tokens**
3. **Review all user-generated content**
4. **Audit all uses of `v-html`**
5. **Update CSP headers**

---

## Resources

- [Laravel Security Best Practices](https://laravel.com/docs/security)
- [OWASP Top 10](https://owasp.org/www-project-top-ten/)
- [Laravel Sanctum Documentation](https://laravel.com/docs/sanctum)
- [Vue.js Security](https://vuejs.org/guide/best-practices/security.html)
- [Content Security Policy](https://developer.mozilla.org/en-US/docs/Web/HTTP/CSP)

---

## Contact

For security concerns, contact: [security@hospitalpilot.com](mailto:security@hospitalpilot.com)

**Do not disclose security vulnerabilities publicly.**

