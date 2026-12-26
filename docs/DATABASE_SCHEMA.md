# طرح دیتابیس

## قواعد کلی

- همه جدول‌های سازمانی دارای `organization_id` هستند
- هر جدول حساس دارای `created_at` و `updated_at` است
- کلیدهای اصلی از UUID استفاده می‌کنند
- وضعیت‌ها با enum یا status table مشخص می‌شوند
- Soft delete فقط برای داده‌هایی استفاده می‌شود که نیاز به بازیابی دارند
- داده‌های پزشکی در جدول‌های جداگانه و محدود نگهداری می‌شوند

## جداول MVP

### Identity و Authentication

#### users

- `id`
- `name`
- `phone`
- `email`
- `password`
- `phone_verified_at`
- `email_verified_at`
- `status`
- `mfa_enabled`
- `timestamps`

#### platform_memberships

- `id`
- `user_id`
- `role_id`
- `status`
- `starts_at`
- `expires_at`
- `timestamps`

#### invitations

- `id`
- `organization_id`
- `invited_by`
- `email`
- `phone`
- `role_id`
- `branch_scope`
- `token_hash`
- `expires_at`
- `accepted_at`
- `timestamps`

### Organizations

#### organizations

- `id`
- `type`
- `name`
- `slug`
- `description`
- `phone`
- `email`
- `status`
- `verification_status`
- `logo_path`
- `timestamps`

#### organization_memberships

- `id`
- `organization_id`
- `user_id`
- `role_id`
- `branch_scope`
- `status`
- `starts_at`
- `expires_at`
- `timestamps`

#### branches

- `id`
- `organization_id`
- `name`
- `slug`
- `phone`
- `address`
- `city_id`
- `latitude`
- `longitude`
- `status`
- `timestamps`

#### organization_types

- `id`
- `code`
- `name`
- `is_active`
- `timestamps`

#### organization_modules

- `id`
- `organization_id`
- `module_code`
- `status`
- `settings`
- `timestamps`

### Practitioners

#### practitioners

- `id`
- `user_id`
- `display_name`
- `slug`
- `bio`
- `license_number`
- `verification_status`
- `timestamps`

#### practitioner_memberships

- `id`
- `practitioner_id`
- `organization_id`
- `branch_id`
- `status`
- `starts_at`
- `expires_at`
- `timestamps`

#### specialties

- `id`
- `name`
- `slug`
- `parent_id`
- `timestamps`

#### practitioner_specialties

- `practitioner_id`
- `specialty_id`
- `is_primary`
- `timestamps`

### Services و Schedule

#### services

- `id`
- `organization_id`
- `name`
- `slug`
- `description`
- `duration_minutes`
- `price`
- `currency`
- `status`
- `timestamps`

#### branch_services

- `branch_id`
- `service_id`
- `is_active`
- `price_override`
- `timestamps`

#### practitioner_services

- `practitioner_id`
- `service_id`
- `organization_id`
- `branch_id`
- `is_active`
- `timestamps`

#### schedule_templates

- `id`
- `organization_id`
- `practitioner_id`
- `branch_id`
- `name`
- `timezone`
- `status`
- `timestamps`

#### schedule_days

- `id`
- `schedule_template_id`
- `weekday`
- `start_time`
- `end_time`
- `slot_minutes`
- `capacity`
- `timestamps`

#### schedule_exceptions

- `id`
- `organization_id`
- `practitioner_id`
- `branch_id`
- `date`
- `start_time`
- `end_time`
- `type`
- `reason`
- `timestamps`

### Appointments

#### patient_profiles

- `id`
- `user_id`
- `national_code`
- `birth_date`
- `gender`
- `phone`
- `emergency_phone`
- `timestamps`

#### appointments

- `id`
- `organization_id`
- `branch_id`
- `practitioner_id`
- `patient_profile_id`
- `service_id`
- `starts_at`
- `ends_at`
- `status`
- `source`
- `cancellation_reason`
- `timestamps`

#### appointment_services

- `appointment_id`
- `service_id`
- `price`
- `duration_minutes`
- `timestamps`

#### appointment_status_histories

- `id`
- `appointment_id`
- `from_status`
- `to_status`
- `changed_by`
- `reason`
- `timestamps`

### Payments و Notifications

#### payments

- `id`
- `appointment_id`
- `user_id`
- `amount`
- `currency`
- `provider`
- `provider_reference`
- `status`
- `paid_at`
- `timestamps`

#### notifications

- `id`
- `user_id`
- `type`
- `channel`
- `payload`
- `read_at`
- `timestamps`

### Medical Records

#### medical_records

- `id`
- `patient_profile_id`
- `organization_id`
- `practitioner_id`
- `status`
- `timestamps`

#### medical_record_entries

- `id`
- `medical_record_id`
- `practitioner_id`
- `entry_type`
- `title`
- `content`
- `is_sensitive`
- `timestamps`

#### medical_record_access_logs

- `id`
- `medical_record_id`
- `user_id`
- `action`
- `reason`
- `scope`
- `expires_at`
- `timestamps`

### RBAC و Audit

#### roles و permissions

جدول‌های استاندارد Spatie Permission استفاده می‌شوند. برای roleهای سازمانی، `team_id` برابر `organization_id` خواهد بود.

#### audit_logs

- `id`
- `actor_id`
- `organization_id`
- `action`
- `target_type`
- `target_id`
- `before`
- `after`
- `ip_address`
- `user_agent`
- `timestamps`

#### idempotency_keys

- `id`
- `key`
- `user_id`
- `endpoint`
- `request_hash`
- `response`
- `expires_at`
- `timestamps`

## جداول مرحله بعد

### مشاوره آنلاین

- `consultation_sessions`
- `consultation_messages`
- `consultation_participants`

### آزمایشگاه

- `lab_tests`
- `lab_orders`
- `lab_order_items`
- `lab_results`

### داروخانه

- `pharmacy_products`
- `prescriptions`
- `prescription_items`
- `pharmacy_orders`
- `inventory_items`

### Reviews

- `reviews`
- `review_media`
- `review_reactions`

## Indexهای ضروری

- `organizations.slug` unique
- `branches.organization_id`
- `organization_memberships.organization_id, user_id`
- `practitioner_memberships.practitioner_id, organization_id, branch_id`
- `appointments.organization_id, starts_at, status`
- `appointments.practitioner_id, starts_at`
- `appointments.patient_profile_id, starts_at`
- `payments.appointment_id`
- `medical_records.patient_profile_id, organization_id`
- `audit_logs.organization_id, created_at`

## ترتیب Migration

1. users
2. organization_types
3. organizations
4. organization_memberships
5. branches
6. invitations
7. practitioners
8. practitioner_memberships
9. specialties
10. services
11. schedule_templates
12. schedule_days
13. schedule_exceptions
14. patient_profiles
15. appointments
16. payments
17. medical_records
18. audit_logs
19. notifications

