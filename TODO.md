# BNET (ISP ওয়েবসাইট) — প্রজেক্ট টু-ডু লিস্ট

স্ট্যাক: Laravel 10 + Livewire 3, ফ্রন্টএন্ড = কেনা HTML থিম (`theme/` ফোল্ডার, Bootstrap + Flaticon) থেকে সরাসরি আনা।
শেষ অডিট: 2026-12-22

---

## ✅ ইতিমধ্যে কমপ্লিট

### Backend (Admin panel — `/admin`)
- [x] Admin login / logout (`adminauth` middleware)
- [x] District CRUD, City CRUD
- [x] FTP Server CRUD, Live TV (Movie Links) CRUD
- [x] Internet Package CRUD
- [x] Service CRUD (create / edit / list)
- [x] Media library (Image upload/manager + ImageUploader helper)
- [x] Site Setting (title, tagline, logo, favicon, ঠিকানা, ফোন, ইমেইল, সোশ্যাল লিংক)
- [x] Home page সেকশন এডিটর: Banner, Price, Video, Service, CTA, Offer, Top Package
- [x] About page সেকশন এডিটর

### Frontend
- [x] Home page — Banner, Pricing, Video, Services, CTA, Special Offer, Subscribe ডাইনামিক (DB থেকে)
- [x] Header / Menu (FTP ও Movie links ডাইনামিক), Footer, Header-top ডাইনামিক
- [x] About page (text, counter, experience ডাইনামিক)
- [x] Get a Quote ফর্ম (DB-তে `quotes` সেভ হয়, package নির্বাচন সহ)
- [x] Bkash payment নির্দেশনা পেজ
- [x] Contact পেজে Quote form বসানো

---

## ❌ বাকি কাজ — Functionality

### P1 — জরুরি (সাইট লাইভ করার আগে)
- [x] **Admin: Quote/Connection Request ম্যানেজমেন্ট** — `/admin/quote`: লিস্ট, সার্চ/সর্ট/স্ট্যাটাস ফিল্টার, স্ট্যাটাস (new/contacted/connected/rejected), নোট, ডিলিট; সাইডবারে new-ব্যাজ
- [x] **Quote জমা হলে নোটিফিকেশন** — সাইডবার ব্যাজ + Setting-এর ইমেইলে মেইল (ফেইল করলে লগ হয়)। ⚠️ `.env`-এ আসল SMTP দিতে হবে (এখন `mailpit`); SMS বাকি
- [x] **Admin Dashboard** — আসল পরিসংখ্যান ও সর্বশেষ ৮টি request
- [x] **Subscribe সেকশন ও Contact পেজ** — যাচাই: Subscribe আসলে 'Top Package' সেকশন (ফর্ম নেই), Contact-এ Quote ফর্মই কাজ করে; তাদের ভাঙা `pricing.html`/`contact.html` লিংক ঠিক করা হয়েছে
- [x] **Services পেজ** (`/service`) — ভাঙা ছবির পাথ ঠিক। বাকি: `service/text`-এর টেক্সট এখনো হার্ডকোড; মেনুতে লিংক কমেন্ট-আউট (চাইলে চালু করবে)
- [x] **Service Details পেজ** — `/service/{slug}` রুট+ভিউ, Services কার্ড ও footer থেকে লিংক
- [~] **ভাঙা লিংক ঠিক করা** — Banner/CTA/Video/About/Footer/Services-এর থিম-লিংক ঠিক; footer-এর ফালতু shop-categories বদলে সার্ভিস লিংক। বাকি: Blog সেকশনের `blog*.html` (Blog মডিউলের সাথে, P2)

### P2 — গুরুত্বপূর্ণ
- [x] **FAQ** — Admin CRUD (`/admin/faq`), ফ্রন্টএন্ড ডাইনামিক (না থাকলে সেকশন লুকায়), ৫টি ডিফল্ট প্রশ্ন seed
- [x] **Blog / News** — `posts` টেবিল, Admin CRUD (`/admin/post`, ছবি+রিচ-টেক্সট+draft/schedule), `/news` ও `/news/{slug}`, হোমে সর্বশেষ ৩টি; পোস্ট না থাকলে হোম সেকশন ও মেনু লুকায়
- [x] **Brands / Partners** — Admin CRUD (`/admin/brand`), ফ্রন্টএন্ড ডাইনামিক (না থাকলে লুকায়)। ⚠️ এখন থিমের ডেমো লোগো আর দেখায় না — Admin থেকে নিজের পার্টনার লোগো যোগ করতে হবে
- [x] **Skills** — টেবিল, মডেল ও seeder বাদ দেওয়া হয়েছে (About-এর `skill_section_*` ফিল্ড আলাদা, যেমন আছে তেমন)
- [x] **About পেজ Admin** — আসলে পুরো About এডিটরই ছিল না (খালি stub)। এখন `/admin/about-page` (title, intro, ২ ছবি, ৪ counter, skill/experience সেকশন) ও `/admin/about-list` (bullet points)। ফ্রন্টএন্ডের হার্ডকোড T-Mobile টেক্সট সরানো; `skill_section_video` fillable-এর typo ঠিক
- [x] **Contact পেজের Map** — Site Setting-এ Google Map embed ফিল্ড (iframe বা URL; শুধু google.com/maps/embed গ্রহণ করে), খালি থাকলে লুকায়
- [x] **Quote Modal** — Site Setting-এ on/off সুইচ
- [x] **Coverage area** — Quote ফর্মে District → City (নির্ভরশীল সিলেক্ট, ঐচ্ছিক), Admin Quote লিস্ট/ডিটেইলে এলাকা, মেইলেও। (শুধু যাচাই: ডাটাবেসে এখন ১টি district/city — বেশি যোগ করতে হবে)
- [x] **Admin: প্রোফাইল ও পাসওয়ার্ড পরিবর্তন** (`/admin/profile`); হেডারে আসল নাম/ইমেইল। ইউজার/রোল ম্যানেজমেন্ট বাকি (সম্ভবত দরকার নেই)
- [x] **Bkash পেজ** — পারসোনাল নম্বর Site Setting থেকে এডিটযোগ্য (আগের নম্বর রেখে migrate করা হয়েছে)

- [ ] **থিমের বাকি ডেমো টেক্সট** — DB কনটেন্টে এখনো "Netfix", "T-Mobile" আছে (Admin → Home Page সেকশন থেকে বদলাও; `HomePageSeeder`/`SettingSeeder`/`AboutPageSeeder`-ও আপডেট করা দরকার); `special-offer` ভিউতে হার্ডকোড "For Students"

### P3 — মান ও নিরাপত্তা
- [x] **ভ্যালিডেশন ও spam** — BD মোবাইল regex (+88/স্পেস/হাইফেন সহ), honeypot, IP প্রতি ৫ রিকোয়েস্ট/ঘণ্টা throttle
- [~] **Delete কনফার্মেশন** — সব নতুন/পুরনো CRUD-এ কনফার্ম মডাল আছে; soft delete করা হয়নি (দরকার হলে বলো — Quote-এ সবচেয়ে কাজের)
- [x] **Pagination / search / filter** — Admin লিস্টে আছে (Quote-এ স্ট্যাটাস ফিল্টারসহ)
- [x] **SEO** — meta description, canonical, Open Graph, per-page override, ডাইনামিক `/sitemap.xml` ও `/robots.txt` (`/admin` disallow)
- [x] **Performance (Setting)** — `Setting::current()` ক্যাশ (সেভ করলে ক্লিয়ার), ১৩+ কুয়েরি → ১টি। বাকি: ছবি WebP/lazy-load ও অব্যবহৃত থিম CSS/JS বাদ দেওয়া (ডিজাইন কাজের সাথে D1/D4-এ)
- [ ] **Vite/asset বিল্ড** — ডিজাইন রিফ্যাক্টরের সময় (D1) করাই ভালো, এখন করলে ডাবল কাজ
- [x] **টেস্ট** — ২০টি Feature test (Quote ফর্ম, Admin access/CRUD/পাসওয়ার্ড, ফ্রন্টএন্ড পেজ, sitemap, ক্যাশ); in-memory SQLite, MySQL ডাটা ছোঁয় না
- [x] **Seeder** — Location, AdminUser (`ADMIN_EMAIL/ADMIN_PASSWORD` থেকে, ডিফল্ট পাসওয়ার্ড নেই), Package (ডেমো, শুধু খালি থাকলে), FAQ; `.env.example` আপডেট
- [~] **প্রোডাকশন** — README-তে চেকলিস্ট আছে। তোমার `.env`-এ এখনো `APP_DEBUG=true` ও `MAIL_HOST=mailpit` — লাইভে বদলাতে হবে। 404/500 ডিজাইন → D3
- [x] **README** — সেটআপ, admin মেনু, প্রোডাকশন চেকলিস্ট, টেস্ট

---

## 🎨 ফ্রন্টএন্ড ডিজাইন — ইউনিকনেস (থিম কপি থেকে নিজস্ব পরিচয়)

বর্তমান অবস্থা: ক্রেতা-থিমের (`theme/`) লেআউট, সেকশন ক্রম, ছবি, আইকন, রং সবই প্রায় হুবহু। লক্ষ্য: BNET-এর নিজস্ব ব্র্যান্ড-লুক।

### D1 — ব্র্যান্ড ফাউন্ডেশন (আগে এটা)
- [~] **ব্র্যান্ড আইডেন্টিটি** — প্যালেট ঠিক হয়েছে: Teal `#0A8577` (primary), Navy `#0B2545` (heading/footer/hover), Amber `#FFB400` (ছোট accent); সব টেক্সট-কনট্রাস্ট WCAG AA। বাকি: **আসল লোগো** (এখনকার লোগো white-box ছবি, ফুটারে সাদা বক্সে দেখায়) — স্বচ্ছ-ব্যাকগ্রাউন্ড SVG/PNG আর সাদা ভার্সন আপলোড দরকার
- [x] **CSS ডিজাইন টোকেন** — `public/assets/frontend/css/brand.css` (থিমের ফাইল ছোঁয়া হয়নি, শুধু style.css-এর আইকন/ফন্ট ঠিক); রং/ফন্ট/radius/shadow একটা `:root`-এ
- [x] **টাইপোগ্রাফি** — Hind Siliguri (বাংলা+ইংরেজি বডি) + Plus Jakarta Sans (ইংরেজি হেডিং), self-hosted woff2 (`fonts.css`, ৪৭২KB, Google-এ রিকোয়েস্ট নেই)
- [~] **আইকন সেট** — ✅ FontAwesome **Pro (লাইসেন্স ঝুঁকি)** সরিয়ে Free 6.5.1 বসানো; `fal` → `fas`; থিমের লাল/সবুজ PNG টিক → ব্র্যান্ড SVG। বাকি: Flaticon (থিম-লাইসেন্স) — সার্ভিস আইকন বদলাতে চাইলে পরে
- [ ] **ছবি/ইলাস্ট্রেশন** — ✅ ব্রেডক্রাম্বের মাস্ক-পরা স্টক ছবি বদলে ব্র্যান্ড গ্রেডিয়েন্ট+নেটওয়ার্ক প্যাটার্ন। বাকি (আমি বানাতে পারব না, আসল ছবি লাগবে): Banner (TV+দম্পতি), About (অফিস/টিম), CTA, ভিডিও/সার্ভিস ছবি — নিজের টিম/ইনস্টলেশন/অফিসের ছবি
- [x] **Preloader, বাটন, কার্ড, section title** — signal-ring লোডার, rounded-rect বাটন + lift hover (থিমের pill+circle-fill বাদ), কার্ড shadow/hover, accent-bar section title, নেভি ফুটার, `prefers-reduced-motion` সাপোর্ট

### D2 — হোম পেজ রিডিজাইন
- [x] **Hero/Banner** — নতুন split hero (navy গ্রেডিয়েন্ট, chip, CTA ×২, starting-price, ৩টি stat, ছবি ফ্রেমে, **স্পিড-গজ** কার্ড = সবচেয়ে দ্রুত প্যাকেজ থেকে অটো, কল কার্ড); সব Admin → Home Page → Banner থেকে এডিটযোগ্য
- [x] **Pricing কার্ড** — বড় স্পিড সংখ্যা + তুলনামূলক স্পিড-বার, খালি feature লুকানো, **"Most popular" ব্যাজ** (Admin → Package-এ সুইচ; migration `is_popular`)। মাসিক/বার্ষিক টগল করা হয়নি (বার্ষিক দামের ডাটা নেই)
- [x] **সেকশন ক্রম** — Hero → কভারেজ চেকার → প্যাকেজ → BDIX → সার্ভিস → ৩ ধাপ → ভিডিও → টপ-প্যাকেজ → অফার → CTA → FAQ → নিউজ → ব্র্যান্ড
- [~] **নতুন সেকশন** — ✅ BDIX FTP/Movie হাইলাইট (FTP/LiveTV ডাটা থেকে অটো, না থাকলে লুকায়), কভারেজ চেকার (District/City → Quote ফর্মে prefill), ৩-ধাপ প্রসেস। ❌ বাকি: কাস্টমার রিভিউ (মডেল+Admin দরকার)
- [~] **ডিভাইডার/ব্যাকগ্রাউন্ড** — hero-তে curved divider, সার্ভিস সেকশনে alt surface, BDIX নেভি। বাকি সেকশনে আরও পরে
- [~] **মাইক্রো-ইন্টারঅ্যাকশন** — নতুন সেকশনে IntersectionObserver reveal (JS ছাড়া/reduced-motion-এ সরাসরি দেখায়), গজ অ্যানিমেশন, কার্ড hover। বাকি: পুরনো সেকশনের `wow.js` সরানো

- [ ] **হোমের পুরনো থিম-সেকশন** (Video, Subscribe/Top-package, Offer, CTA) এখনো থিমের লেআউট — Offer ও Top-package দেখতে প্রায় একই; একটা বাদ/মার্জ করার সিদ্ধান্ত দরকার

### D3 — ভেতরের পেজ
- [ ] **Header/Footer** — নতুন নেভ স্টাইল (sticky glass/compact), মোবাইল মেনু রিডিজাইন, footer-এ কুইক লিংক + পেমেন্ট আইকন (bKash/Nagad) + হেল্পলাইন
- [ ] **Breadcrumb** — থিমের ব্যানার-ইমেজ ব্রেডক্রাম্ব বদলে সরল/ব্র্যান্ডেড হেডার
- [ ] **About পেজ** — থিমের লেআউটের বদলে স্টোরি + টাইমলাইন + টিম
- [ ] **Contact পেজ** — কুইক অ্যাকশন (কল / WhatsApp / bKash), অফিস ম্যাপ, সাপোর্ট টাইম
- [ ] **Quote/Get Connection ফর্ম** — মাল্টি-স্টেপ ফর্ম, প্যাকেজ ভিজ্যুয়াল সিলেক্টর, সাকসেস স্ক্রিন/অ্যানিমেশন
- [ ] **Bkash পেজ** — স্টেপ-বাই-স্টেপ ভিজ্যুয়াল গাইড, কপি-বাটন নম্বরে
- [ ] **FTP / Movie Links** — মেনু ড্রপডাউনের বদলে নিজস্ব ল্যান্ডিং পেজ (কার্ড গ্রিড, সার্চ, স্ট্যাটাস অনলাইন/অফলাইন)
- [ ] **404 / 500 পেজ** — ব্র্যান্ডেড ডিজাইন

### D4 — UX / প্রযুক্তিগত
- [ ] **Mobile-first পরীক্ষা** (বেশিরভাগ ইউজার মোবাইলে) — টাচ-ফ্রেন্ডলি CTA, স্টিকি "কানেকশন নিন"/কল বাটন
- [ ] **বাংলা/ইংরেজি ভাষা টগল** (ঐচ্ছিক, লোকাল ইউজারদের জন্য বড় সুবিধা)
- [ ] **ডার্ক মোড** (ঐচ্ছিক)
- [ ] **অ্যাক্সেসিবিলিটি** — কনট্রাস্ট, alt টেক্সট, ফোকাস স্টেট
- [ ] **ফ্লোটিং WhatsApp/কল উইজেট**, ফেসবুক মেসেঞ্জার চ্যাট (Live Chat বাটন এখন `href="#"`)
- [ ] **অব্যবহৃত থিম ফাইল পরিষ্কার** — `theme/` ফোল্ডার ও `public/assets/frontend`-এর অপ্রয়োজনীয় CSS/JS/ছবি; থিমের লাইসেন্স/ক্রেডিট কমেন্ট যাচাই

---

## প্রস্তাবিত ক্রম
1. **P1 ফাংশনালিটি** (Quote ম্যানেজমেন্ট, নোটিফিকেশন, ড্যাশবোর্ড, ভাঙা পেজ/লিংক)
2. **D1 ব্র্যান্ড ফাউন্ডেশন** (রং, ফন্ট, আইকন, ছবি)
3. **D2 হোম পেজ রিডিজাইন** → **D3 ভেতরের পেজ**
4. **P2 কনটেন্ট মডিউল** (FAQ, Blog, Brands) — রিডিজাইনের সাথে একসাথে করলে ডাবল কাজ কমে
5. **P3 মান/সিকিউরিটি/SEO/টেস্ট**, তারপর লাইভ
