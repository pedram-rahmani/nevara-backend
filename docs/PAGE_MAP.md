# نقشه صفحات و پنل‌ها

## ساختار Next.js

```text
src/app/
├── (public)/
├── (auth)/
├── (patient)/
├── (organization)/
├── (practitioner)/
└── (platform)/
```

هر Route Group فقط layout و دسترسی خود را دارد.

## صفحات عمومی

| مسیر | صفحه | توضیح |
|---|---|---|
| `/` | Home | جستجو، دسته‌ها، پیشنهادها |
| `/search` | Search | نتایج جستجو و فیلتر |
| `/providers/[slug]` | Provider Page | صفحه عمومی یک کلینیک یا ارائه‌دهنده |
| `/providers/[slug]/branches/[branchSlug]` | Branch Page | اطلاعات شعبه |
| `/providers/[slug]/doctors/[doctorSlug]` | Doctor Page | پروفایل پزشک |
| `/services/[slug]` | Service Page | توضیح خدمت |
| `/about` | About | درباره NEVARA |
| `/contact` | Contact | تماس |
| `/faq` | FAQ | پرسش‌های متداول |
| `/terms` | Terms | شرایط استفاده |
| `/privacy` | Privacy | حریم خصوصی |

در MVP، `/providers/[slug]` صفحه عمومی همه نوع ارائه‌دهنده را نمایش می‌دهد. صفحه‌های `/clinics/[slug]`، `/labs/[slug]` و `/pharmacies/[slug]` بعداً می‌توانند alias باشند.

## Authentication

| مسیر | صفحه |
|---|---|
| `/login` | ورود |
| `/register` | ثبت‌نام بیمار |
| `/verify-phone` | تایید شماره موبایل |
| `/forgot-password` | فراموشی رمز عبور |
| `/reset-password` | بازنشانی رمز عبور |
| `/invite/[token]` | پذیرش دعوت کارمند |

## پنل بیمار

| مسیر | صفحه |
|---|---|
| `/account` | داشبورد بیمار |
| `/account/profile` | پروفایل و اطلاعات تماس |
| `/account/appointments` | نوبت‌های آینده |
| `/account/appointments/history` | نوبت‌های گذشته |
| `/account/appointments/[id]` | جزئیات نوبت |
| `/account/payments` | پرداخت‌ها |
| `/account/medical-records` | پرونده‌های قابل مشاهده |
| `/account/notifications` | اعلان‌ها |
| `/account/favorites` | علاقه‌مندی‌ها |
| `/account/reviews` | نظرات ثبت‌شده |

## پنل سازمان

این پنل برای Owner، Admin، Receptionist، Accountant و نقش‌های سفارشی است. هر بخش با permission نمایش داده می‌شود.

| مسیر | صفحه |
|---|---|
| `/panel` | داشبورد سازمان |
| `/panel/branches` | لیست شعبه‌ها |
| `/panel/branches/[id]` | جزئیات شعبه |
| `/panel/staff` | کارکنان |
| `/panel/staff/invitations` | دعوت‌ها |
| `/panel/roles` | نقش‌ها و دسترسی‌ها |
| `/panel/practitioners` | پزشکان |
| `/panel/services` | خدمات |
| `/panel/schedules` | برنامه کاری |
| `/panel/appointments` | نوبت‌ها |
| `/panel/appointments/[id]` | جزئیات نوبت |
| `/panel/patients` | بیماران |
| `/panel/patients/[id]` | پروفایل عمومی بیمار |
| `/panel/payments` | پرداخت‌ها |
| `/panel/reports` | گزارش‌ها |
| `/panel/settings` | تنظیمات سازمان |
| `/panel/profile` | صفحه عمومی سازمان |

## پنل پزشک

| مسیر | صفحه |
|---|---|
| `/doctor` | داشبورد پزشک |
| `/doctor/appointments` | نوبت‌های پزشک |
| `/doctor/patients` | بیماران مرتبط |
| `/doctor/patients/[id]` | پرونده بیمار مرتبط |
| `/doctor/schedule` | برنامه کاری |
| `/doctor/profile` | پروفایل پزشکی |
| `/doctor/organizations` | کلینیک‌ها و مطب‌های فعال |

## پنل مدیر پلتفرم

| مسیر | صفحه |
|---|---|
| `/admin` | داشبورد پلتفرم |
| `/admin/providers` | ارائه‌دهندگان |
| `/admin/providers/[id]` | جزئیات ارائه‌دهنده |
| `/admin/verifications` | تایید مدارک |
| `/admin/users` | کاربران |
| `/admin/categories` | دسته‌ها و تخصص‌ها |
| `/admin/payments` | پرداخت‌ها |
| `/admin/reports` | شکایات و گزارش‌ها |
| `/admin/support` | پشتیبانی |
| `/admin/audit` | Audit log |
| `/admin/settings` | تنظیمات پلتفرم |

## رزرو

در MVP، رزرو می‌تواند یک صفحه چندمرحله‌ای باشد:

| مسیر | صفحه |
|---|---|
| `/book/[providerSlug]` | شروع رزرو |
| `/book/[providerSlug]/service` | انتخاب خدمت |
| `/book/[providerSlug]/doctor` | انتخاب پزشک |
| `/book/[providerSlug]/time` | انتخاب زمان |
| `/book/[providerSlug]/confirm` | تایید و اطلاعات بیمار |
| `/book/[providerSlug]/success` | نتیجه رزرو |

برای ساده‌تر شدن MVP، می‌توان همه مراحل در یک route با state چندمرحله‌ای باشد؛ اما URLهای بالا برای توسعه آینده حفظ شوند.

## APIهای اصلی

```text
POST   /api/v1/auth/register
POST   /api/v1/auth/login
POST   /api/v1/auth/logout
POST   /api/v1/auth/forgot-password

GET    /api/v1/public/providers
GET    /api/v1/public/providers/{slug}
GET    /api/v1/public/providers/{slug}/branches
GET    /api/v1/public/providers/{slug}/services
GET    /api/v1/public/providers/{slug}/availability

POST   /api/v1/appointments
GET    /api/v1/patient/appointments
PATCH  /api/v1/patient/appointments/{id}/cancel

GET    /api/v1/organization/dashboard
GET    /api/v1/organization/appointments
PATCH  /api/v1/organization/appointments/{id}/status

GET    /api/v1/practitioner/appointments
GET    /api/v1/practitioner/patients/{id}/medical-record

GET    /api/v1/platform/providers
PATCH  /api/v1/platform/providers/{id}/verification
```

