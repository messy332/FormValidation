# Remediation Priority Tracker

**Status:** Ready for Implementation  
**Generated:** 2026-08-06  
**Total Issues:** 34 (8 CRITICAL, 12 HIGH, 15 MEDIUM)

---

## 🔴 PRIORITY 1 - CRITICAL (Fix Within 24 Hours)

### P1.1 Remove Hardcoded Email Credentials
- **Issue #3** - CRITICAL
- **File:** src/php/db/db_forgot_pass.php
- **Time Est:** 1 hour
- **Steps:**
  1. Create .env file with email credentials
  2. Create config/env.php loader
  3. Update db_forgot_pass.php to use env()
  4. Regenerate Gmail app password
  5. Test email sending
- **Status:** ⬜ Not Started
- **Assigned To:** 
- **Completed:** 

### P1.2 Implement Server-Side Privilege Verification
- **Issue #1** - CRITICAL
- **File:** src/php/db/db_login.php, new PrivilegeMiddleware.php
- **Time Est:** 2-3 hours
- **Steps:**
  1. Create PrivilegeMiddleware.php
  2. Create AccessControl.php
  3. Update login flow to verify privileges
  4. Add privilege checks to all admin pages
  5. Test privilege enforcement
- **Status:** ⬜ Not Started
- **Assigned To:**
- **Completed:**

### P1.3 Fix Session Fixation Vulnerability  
- **Issue #6** - CRITICAL
- **File:** src/php/db/db_forgot_pass.php, src/php/db/db_login.php
- **Time Est:** 30 minutes
- **Steps:**
  1. Reorder session_regenerate_id() calls
  2. Update all session elevation points
  3. Add session security config
  4. Test session fixation
- **Status:** ⬜ Not Started
- **Assigned To:**
- **Completed:**

### P1.4 Require 3/3 Security Questions
- **Issue #4** - CRITICAL
- **File:** src/php/db/db_forgot_pass.php
- **Time Est:** 30 minutes
- **Changes:** Line ~156 - change `>= 2` to `== 3`
- **Status:** ⬜ Not Started
- **Assigned To:**
- **Completed:**

### P1.5 Add OTP Brute-Force Protection
- **Issue #5** - CRITICAL
- **File:** src/php/db/db_forgot_pass.php
- **Time Est:** 1 hour
- **Steps:**
  1. Add attempt counter to session
  2. Implement 3-attempt limit
  3. Lock OTP after 3 failures
  4. Test brute-force protection
- **Status:** ⬜ Not Started
- **Assigned To:**
- **Completed:**

### P1.6 Fix Pending Registration Bypass
- **Issue #8** - CRITICAL
- **File:** src/php/db/db_login.php, src/php/db/db_register.php
- **Time Est:** 2 hours
- **Steps:**
  1. Review signup/pending_registrations tables
  2. Add check for BOTH table presence
  3. Add UNIQUE constraints
  4. Test duplicate prevention
- **Status:** ⬜ Not Started
- **Assigned To:**
- **Completed:**

### P1.7 Fix Role Promotion Missing Privileges
- **Issue #2** - CRITICAL
- **File:** src/php/pages/dashboard/promotion.php, src/php/pages/dashboard/user.php
- **Time Est:** 1.5 hours
- **Steps:**
  1. Add trigger to create admin_privileges on role change
  2. Validate admin_privileges record exists
  3. Test privilege creation on promotion
- **Status:** ⬜ Not Started
- **Assigned To:**
- **Completed:**

### P1.8 Add Promotion Request Validation
- **Issue #7** - CRITICAL
- **File:** src/php/pages/dashboard/promotion.php
- **Time Est:** 1 hour
- **Steps:**
  1. Check for existing pending promotions
  2. Validate role hierarchy
  3. Add transactional updates
- **Status:** ⬜ Not Started
- **Assigned To:**
- **Completed:**

**P1 Subtotal: 9-10 hours**

---

## 🟠 PRIORITY 2 - HIGH (Fix Within 1 Week)

### P2.1 Fix Activity Logs Foreign Key
- **Issue #9** - HIGH
- **File:** mysql/prem_fitness_gym.sql
- **Time Est:** 1 hour
- **Migration:** database/migrations/001_fix_foreign_keys.sql
- **Status:** ⬜ Not Started
- **Assigned To:**
- **Completed:**

### P2.2 Implement Privilege Revocation Enforcement
- **Issue #10** - HIGH
- **File:** src/php/lib/PrivilegeMiddleware.php
- **Time Est:** 2 hours
- **Steps:**
  1. Add privilege_update_token to session
  2. Invalidate sessions on privilege change
  3. Check token on each request
- **Status:** ⬜ Not Started
- **Assigned To:**
- **Completed:**

### P2.3 Implement Database Rate Limiting
- **Issue #11** - HIGH
- **File:** src/php/lib/RateLimit.php, database schema
- **Time Est:** 2 hours
- **Steps:**
  1. Create login_attempts table
  2. Create RateLimit class
  3. Update login flow
  4. Add cleanup function
- **Status:** ⬜ Not Started
- **Assigned To:**
- **Completed:**

### P2.4 Implement OTP Request Rate Limiting
- **Issue #12** - HIGH
- **File:** src/php/db/db_forgot_pass.php
- **Time Est:** 1 hour
- **Steps:**
  1. Track OTP request count
  2. Limit to 3 per hour
  3. Add cooldown between requests
- **Status:** ⬜ Not Started
- **Assigned To:**
- **Completed:**

### P2.5 Add Pending Registrations Error Handling
- **Issue #13** - HIGH
- **File:** src/php/components/form/form_register.php
- **Time Est:** 30 minutes
- **Changes:** Add try-catch, graceful fallback
- **Status:** ⬜ Not Started
- **Assigned To:**
- **Completed:**

### P2.6 Implement Feature Access Request Validation
- **Issue #14** - HIGH
- **File:** src/php/pages/dashboard/req.php
- **Time Est:** 1 hour
- **Steps:**
  1. Create feature whitelist
  2. Validate on backend
  3. Reject invalid features
- **Status:** ⬜ Not Started
- **Assigned To:**
- **Completed:**

### P2.7 Add Promotion Role Validation
- **Issue #15** - HIGH
- **File:** src/php/pages/dashboard/promotion.php
- **Time Est:** 1 hour
- **Steps:**
  1. Validate role hierarchy
  2. Check role exists
  3. Reject downward changes
- **Status:** ⬜ Not Started
- **Assigned To:**
- **Completed:**

### P2.8 Implement Privilege Change Audit Trail
- **Issue #16** - HIGH
- **File:** src/php/lib/AuditLog.php, database schema
- **Time Est:** 1.5 hours
- **Steps:**
  1. Create privilege_audit table
  2. Create PrivilegeAuditLog class
  3. Log changes from admin pages
- **Status:** ⬜ Not Started
- **Assigned To:**
- **Completed:**

### P2.9 Fix Soft-Delete Enforcement
- **Issue #17** - HIGH
- **File:** src/php/pages/dashboard/payment.php, others
- **Time Est:** 1 hour
- **Steps:**
  1. Audit all SELECT queries
  2. Add WHERE is_deleted=0 to all queries
  3. Create helper function
- **Status:** ⬜ Not Started
- **Assigned To:**
- **Completed:**

### P2.10 Implement Field Encryption
- **Issue #18** - HIGH
- **File:** src/php/lib/Encryption.php
- **Time Est:** 3 hours
- **Steps:**
  1. Create encryption class
  2. Encrypt PII fields on insert
  3. Decrypt on display
  4. Add encryption key management
- **Status:** ⬜ Not Started
- **Assigned To:**
- **Completed:**

**P2 Subtotal: 15 hours**

---

## 🟡 PRIORITY 3 - MEDIUM (Fix Within 2 Weeks)

### P3.1 Implement Email Validation & Verification
- **Issue #19** - MEDIUM
- **File:** src/php/db/db_register.php
- **Time Est:** 2 hours
- **Status:** ⬜ Not Started

### P3.2 Add Class Cancellation Tracking
- **Issue #20** - MEDIUM
- **File:** mysql/prem_fitness_gym.sql
- **Time Est:** 1.5 hours
- **Status:** ⬜ Not Started

### P3.3 Fix Attempt Table Structure
- **Issue #21** - MEDIUM
- **File:** mysql/prem_fitness_gym.sql
- **Time Est:** 1 hour
- **Status:** ⬜ Not Started

### P3.4 Implement Activity Log Cleanup Policy
- **Issue #22** - MEDIUM
- **File:** mysql/prem_fitness_gym.sql
- **Time Est:** 2 hours
- **Status:** ⬜ Not Started

### P3.5 Implement Weight Log Privacy
- **Issue #23** - MEDIUM
- **File:** src/php/pages/dashboard/*
- **Time Est:** 2 hours
- **Status:** ⬜ Not Started

### P3.6 Implement Concurrent Login Prevention
- **Issue #24** - MEDIUM
- **File:** src/php/lib/SessionManager.php
- **Time Est:** 2 hours
- **Status:** ⬜ Not Started

### P3.7 Improve Error Messages
- **Issue #25** - MEDIUM
- **File:** src/php/db/db_login.php, others
- **Time Est:** 1.5 hours
- **Status:** ⬜ Not Started

### P3.8 Add CSRF Protection
- **Issue #26** - MEDIUM
- **File:** src/php/lib/CsrfToken.php, all forms
- **Time Est:** 3 hours
- **Status:** ⬜ Not Started

### P3.9 Implement Session Timeout
- **Issue #27** - MEDIUM
- **File:** src/php/lib/SessionManager.php
- **Time Est:** 1 hour
- **Status:** ⬜ Not Started

### P3.10 Add Input Length Validation
- **Issue #28** - MEDIUM
- **File:** All forms, PHP validators
- **Time Est:** 2 hours
- **Status:** ⬜ Not Started

### P3.11 Implement 2FA
- **Issue #29** - MEDIUM
- **File:** New src/php/lib/TwoFactor.php
- **Time Est:** 4 hours
- **Status:** ⬜ Not Started

### P3.12 Enhance XSS Protection
- **Issue #30** - MEDIUM
- **File:** All templates
- **Time Est:** 2 hours
- **Status:** ⬜ Not Started

### P3.13 Improve Input Sanitization
- **Issue #31** - MEDIUM
- **File:** Form files
- **Time Est:** 1.5 hours
- **Status:** ⬜ Not Started

### P3.14 Fix Authorization Bypass in Promotions
- **Issue #32** - MEDIUM
- **File:** src/php/pages/dashboard/promotion.php
- **Time Est:** 1 hour
- **Status:** ⬜ Not Started

### P3.15 Implement Deleted User Filtering
- **Issue #33** - MEDIUM
- **File:** src/php/pages/dashboard/req.php
- **Time Est:** 30 minutes
- **Status:** ⬜ Not Started

### P3.16 Add Class Schedule Conflict Prevention
- **Issue #34** - MEDIUM
- **File:** mysql/prem_fitness_gym.sql
- **Time Est:** 1 hour
- **Status:** ⬜ Not Started

**P3 Subtotal: 28 hours**

---

## Summary

| Priority | Count | Hours | Deadline | Status |
|----------|-------|-------|----------|--------|
| CRITICAL | 8 | 9-10 | 24 hours | 🔴 Not Started |
| HIGH | 10 | 15 | 1 week | 🟠 Not Started |
| MEDIUM | 16 | 28 | 2 weeks | 🟡 Not Started |
| **TOTAL** | **34** | **52-53** | | |

---

## Implementation Strategy

### Week 1
- **Days 1-2 (24 hrs):** Complete all CRITICAL issues (P1.1-P1.8)
- **Days 3-5 (3 days):** Complete P2.1-P2.10 (HIGH issues)
- Checkpoint: Full security hardening complete

### Week 2
- **Days 6-10 (5 days):** Complete P3.1-P3.16 (MEDIUM issues)
- **Day 11:** Full regression testing
- **Day 12:** Documentation & deployment

### Week 3
- **Post-Deployment:** Monitor logs, collect feedback
- **Plan:** Consider implementing optional enhancements

---

## Documentation Generated

1. **SYSTEM_AUDIT_REPORT.md** - Comprehensive findings with 34 issues
2. **REMEDIATION_GUIDE.md** - Step-by-step fixes with code examples
3. **PRIORITY_TRACKER.md** - This file - tracking implementation progress

---

## Files Created/Modified

### New Files to Create
- `src/php/config/env.php` - Environment loader
- `src/php/lib/PrivilegeMiddleware.php` - Privilege verification
- `src/php/lib/AccessControl.php` - Permission checks
- `src/php/lib/RateLimit.php` - Login rate limiting
- `src/php/lib/AuditLog.php` - Privilege audit logging
- `src/php/lib/CsrfToken.php` - CSRF protection
- `src/php/lib/Encryption.php` - Field encryption
- `src/php/lib/SessionManager.php` - Session controls
- `src/php/lib/TwoFactor.php` - 2FA implementation
- `.env` - Environment configuration
- `database/migrations/001_fix_foreign_keys.sql` - Database fixes

### Files to Modify
- `src/php/db/db_login.php`
- `src/php/db/db_forgot_pass.php`
- `src/php/db/db_register.php`
- `src/php/pages/dashboard/user.php`
- `src/php/pages/dashboard/promotion.php`
- `src/php/pages/dashboard/req.php`
- All form files (add CSRF tokens)
- `mysql/prem_fitness_gym.sql`

---

## Review Checkpoints

**After P1 (24 hrs):**
- [ ] No exposed credentials in codebase
- [ ] Admin privileges verified server-side
- [ ] Security questions require 3/3 answers
- [ ] OTP protected with rate limiting
- [ ] Sessions protected from fixation attacks

**After P2 (1 week):**
- [ ] Database integrity maintained
- [ ] Audit trails complete
- [ ] Rate limiting functional
- [ ] Encryption implemented
- [ ] All automated tests passing

**After P3 (2 weeks):**
- [ ] Full OWASP compliance
- [ ] GDPR/HIPAA readiness
- [ ] Security best practices implemented
- [ ] Load testing completed
- [ ] Penetration testing planned

---

## Questions to Address

1. **Backup Plan:** Have you backed up current database?
2. **Testing:** Do you have test users for each role?
3. **Deployment:** Can you deploy to production safely?
4. **Monitoring:** Do you have error logging/monitoring?
5. **Support:** Who will handle rollback if issues occur?

---

## Next Steps

1. Print/save this tracker
2. Assign team members to issues
3. Start with P1.1 (move credentials)
4. Complete P1.1-P1.8 before moving to P2
5. Update tracker as you progress
6. Schedule code review for each completed section

---

**Last Updated:** 2026-08-06  
**Next Update:** Upon completion of first issue
