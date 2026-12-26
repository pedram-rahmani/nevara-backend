# نقش‌ها و ماتریس دسترسی

## تفکیک حساب کاربری و عضویت

یک `User` حساب ورود دارد. دسترسی او در هر سازمان از طریق `OrganizationMembership` تعیین می‌شود.

```text
User
├── PlatformMembership
└── OrganizationMembership[]
    ├── organization_id
    ├── role_id
    ├── branch_scope
    └── status
```

## نقش‌های بیمار

| نقش | دسترسی |
|---|---|
| Patient | مشاهده نوبت‌های خود، پروفایل، پرداخت و پرونده قابل مشاهده |
| Guest | جستجو و مشاهده صفحه عمومی |

## نقش‌های سازمان

| نقش | دسترسی اصلی |
|---|---|
| Organization Owner | همه دسترسی‌های سازمان، بدون دسترسی پزشکی خودکار |
| Organization Admin | مدیریت شعبه، کارکنان، خدمات، نوبت و گزارش |
| Receptionist | ایجاد و مدیریت نوبت، اطلاعات عمومی بیمار |
| Doctor | نوبت‌های خود، بیماران مرتبط و پرونده پزشکی مرتبط |
| Nurse | دسترسی محدود به اطلاعات اولیه و یادداشت مجاز |
| Accountant | پرداخت، صورتحساب و گزارش مالی |
| Viewer | مشاهده محدود |

## نقش‌های پلتفرم

| نقش | دسترسی اصلی |
|---|---|
| Platform Owner | مدیریت کامل پلتفرم، بدون دسترسی پزشکی خودکار |
| Platform Operations | وضعیت سرویس‌ها، Queue و مشکلات فنی |
| Provider Approval | تایید یا رد سازمان و پزشک |
| Content Moderator | بررسی محتوای عمومی، نظرات و تصاویر |
| Finance Admin | تراکنش‌ها، بازگشت وجه و تسویه |
| Support Admin | وضعیت نوبت و پرداخت، بدون پرونده پزشکی |
| Risk & Compliance | گزارش‌ها، تخلف‌ها و Audit log |
| Analytics Viewer | گزارش‌های کلی و آمار |

## دسترسی‌های کلیدی

```text
organizations.manage
branches.manage
staff.invite
staff.manage
roles.manage

services.manage
schedules.manage
appointments.view
appointments.create
appointments.update
appointments.cancel
appointments.check_in

patients.view_basic
patients.create
patients.update

medical_records.view
medical_records.write
medical_records.emergency_access

payments.view
payments.refund
reports.view
reports.export
```

## Scope

هر permission باید scope داشته باشد:

- `all` برای همه شعبه‌ها
- `branches` برای شعبه‌های مشخص
- `self` برای نوبت‌های خود کاربر
- `linked_patients` برای بیماران مرتبط
- `medical` برای دسترسی پزشکی

## تصمیم‌های امنیتی

- Platform Owner به پرونده پزشکی دسترسی ندارد
- Organization Owner به پرونده پزشکی دسترسی ندارد مگر نقش پزشک داشته باشد
- پزشک فقط به بیماران مرتبط با نوبت‌های خود دسترسی دارد
- پشتیبانی به پرونده پزشکی دسترسی ندارد
- دسترسی اضطراری دارای MFA، دلیل، تاریخ انقضا و Audit log است
- MFA برای Platform Owner، Organization Owner و Admin الزامی است
- آخرین Owner قابل حذف نیست
- تغییر نقش و دسترسی همیشه ثبت می‌شود

