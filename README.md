# Alvexa Blackjack AI

> AI-powered Blackjack assistant — Flutter mobile app + Laravel admin panel
> WebView içinde oynanan blackjack oyunlarında kartları okuyup AI ile hit/stand önerisi yapan mobil asistan

[![Flutter](https://img.shields.io/badge/Flutter-3.0+-02569B?logo=flutter)](https://flutter.dev)
[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?logo=laravel)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php)](https://www.php.net)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

---

## 🇹🇷 Türkçe

**Alvexa Blackjack AI**, kullanıcıların mobil uygulama içinden online blackjack sitelerine WebView üzerinden giriş yapmasını ve ekrandaki kartları otomatik tanıyarak AI tabanlı hit / stand / split önerisi almasını sağlayan bir mobil asistandır.

Sistem iki ayaktan oluşur:
- **Mobil uygulama** (Flutter) — kullanıcının cihazında çalışır, WebView ile siteleri açar, ekran görüntüsünden kartları tanır, AI'a gönderir, öneri gösterir.
- **Admin panel** (Laravel + MySQL) — kullanıcı yönetimi, lisans takibi, AI kullanım maliyeti raporu, mobil APK versiyon yönetimi.

### Özellikler
- 📱 **WebView entegrasyonu** — herhangi bir blackjack sitesinde çalışır
- 👁 **ML Kit OCR** — kart tanıma (Google ML Kit Vision)
- 🧠 **AI öneri motoru** — OpenAI API üzerinden hit/stand/split kararı
- 🔐 **Lisans sistemi** — gün bazlı abonelik, otomatik aktivasyon/iptal
- 📊 **Detaylı log** — kullanıcı/AI/lisans aktiviteleri panelde raporlanır
- 🔄 **Versiyon yönetimi** — APK upload + zorunlu güncelleme bildirimi
- 📩 **İletişim formu** — popup ile destek talebi paneline iletilir

## 🇬🇧 English

**Alvexa Blackjack AI** is a mobile assistant that lets users browse online blackjack sites through an embedded WebView, automatically recognises cards on screen, and returns AI-powered hit / stand / split recommendations.

The system consists of two parts:
- **Mobile app** (Flutter) — runs on the user's device, opens sites via WebView, recognises cards via ML Kit OCR, queries the AI, and displays the recommendation.
- **Admin panel** (Laravel + MySQL) — user management, license tracking, AI usage cost reporting, mobile APK version control.

### Features
- WebView integration with any blackjack site
- ML Kit OCR for card recognition (Google Vision)
- AI recommendation engine via OpenAI API
- License system with day-based subscriptions
- Detailed activity log for users, AI calls, and licenses
- APK upload + force-update flow
- In-app contact form forwarding to admin support inbox

---

## 🛠 Tech Stack

| Layer | Technology |
|---|---|
| **Mobile** | Flutter 3+ · Dart · Riverpod (state) · WebView Flutter · Google ML Kit · Dio · Shared Preferences |
| **Admin Panel** | Laravel 12 · PHP 8.2+ · Sanctum (auth) · Livewire / Blade |
| **Frontend** | Vite · TailwindCSS · Alpine.js |
| **Database** | MySQL 5.7+ |
| **AI** | OpenAI API (vision + recommendation) |
| **Platforms** | Android · iOS (release builds via Flutter) |

---

## 📂 Repository Structure

```
blackjac_ai/
├── blackjack_ai/           Flutter mobile application
│   ├── lib/                  state, services, screens, providers
│   ├── android/ios/          platform configs
│   └── pubspec.yaml
├── blackjack_ai_panel/     Laravel admin panel
│   ├── app/                  controllers, models, services
│   ├── routes/               api.php + web.php
│   └── .env.example
├── logolar/                Brand logos
└── roadmap                 Project vision and feature list (Turkish)
```

---

## 🚀 Setup / Kurulum

### Mobile (Flutter)

```bash
cd blackjack_ai
flutter pub get
flutter run                  # debug build
flutter build apk --release  # production APK
```

API endpoint configured in `lib/core/constants.dart` — point it to your panel installation.

### Admin Panel (Laravel)

```bash
cd blackjack_ai_panel
composer install
npm install
cp .env.example .env
php artisan key:generate
# Configure DB + OPENAI_API_KEY in .env
php artisan migrate --seed
npm run build
php artisan serve
```

### Environment Variables (panel)

```env
DB_HOST=127.0.0.1
DB_DATABASE=blackjack_ai_panel
DB_USERNAME=root
DB_PASSWORD=
OPENAI_API_KEY=
```

---

## 📊 Status / Durum

- ✅ Auth + login flow (mobile + panel)
- ✅ Site management, license activation
- ✅ WebView game loading
- ✅ License system with subscription tracking
- ✅ Version control + APK upload
- 🟡 ML Kit card detection (partially done)
- 🟡 AI recommendation pipeline (in progress)
- ⏳ Comprehensive logging UI
- ⏳ Production deployment + signed APK

---

## 📜 License

[MIT](LICENSE) © 2026 Şeyhmus Kaya

---

## 👤 Author

**Şeyhmus Kaya** — Full-Stack Developer
[github.com/SeyhmusKaya](https://github.com/SeyhmusKaya) · seyhkaya21@gmail.com
