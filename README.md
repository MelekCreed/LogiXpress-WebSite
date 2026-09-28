# <div align="center">LogiXpress</div>

<div align="center">
  <strong>Smart logistics orchestration platform with delivery operations, packaging workflows, biometric experiments, notification pipelines, and forecasting utilities.</strong>
</div>

<br>

<div align="center">

![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Relational%20Core-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Python](https://img.shields.io/badge/Python-AI%20Modules-3776AB?style=for-the-badge&logo=python&logoColor=white)
![Leaflet](https://img.shields.io/badge/Leaflet-Geospatial-199900?style=for-the-badge&logo=leaflet&logoColor=white)
![Firebase](https://img.shields.io/badge/Firebase-Realtime%20Sync-FFCA28?style=for-the-badge&logo=firebase&logoColor=black)
![Status](https://img.shields.io/badge/Status-Portfolio%20Ready-0A7B83?style=for-the-badge)
![Security](https://img.shields.io/badge/Security-Secrets%20Scrubbed-2E7D32?style=for-the-badge)

</div>

---

## 🚀 Overview

LogiXpress is a legacy full-stack logistics project centered on **delivery operations**, **route visibility**, **packaging commerce**, **claims management**, **interview workflows**, and a set of **AI/ML-adjacent experiments** for cashflow forecasting, facial login, voice authentication, and fingerprint comparison.

This repository has been cleaned and prepared as a **professional portfolio artifact**:

- secrets and API credentials were removed from source files
- runtime configuration was externalized into environment variables
- noisy runtime artifacts, debug traces, and template docs were removed
- screenshots and project assets were reorganized for GitHub presentation
- the README was upgraded to reflect the real system shape instead of only the UI layer

> Portfolio note: this is **not yet a turnkey production deployment**. The app still depends on a missing MySQL schema/dump and optional local services, but it is now documented honestly and structured for public review.

---

## ✨ Core Modules

| Module | Scope | Key Capabilities | Status |
|---|---|---|---|
| Delivery Management | Front-office + back-office | delivery creation, listing, route views, status handling | Implemented |
| Geolocation Tracking | PHP + Leaflet + Firebase endpoints | courier/live location visualization, map-based tracking | Implemented with local service assumptions |
| Packaging / Emballage | Catalog + ordering flows | packaging selection, cart-oriented UI, PDF/export hooks | Implemented |
| Claims / Reclamations | Customer/admin flows | claim submission, threaded responses, moderation | Implemented |
| HR / Interviews | Candidate + entretien workflows | candidate intake, interview scheduling, PDF/export, email notifications | Implemented |
| SMS Notifications | Twilio integration | maintenance reminders / outbound SMS monitoring | Implemented, requires secrets |
| Forecasting | Dash + scikit-learn | delivery/cashflow prediction dashboards | Experimental |
| Biometrics | Flask/Python services | face login, voice authentication, fingerprint comparison | Experimental / research-grade |

---

## 🧠 Architecture

```mermaid
flowchart LR
    A[Browser UI<br/>Front Office / Back Office] --> B[PHP Application Layer]
    B --> C[(MySQL Database)]
    B --> D[Firebase Realtime Database]
    B --> E[Twilio / SMTP / External APIs]

    F[Dash Forecast Service<br/>:8050] --> C
    G[Flask Face Login<br/>:5000] --> C
    G --> D
    H[Flask Voice Auth] --> C
    I[Fingerprint Compare Scripts] --> C
    I --> D

    A --> F
    A --> G
    A --> H
```

### Runtime shape

1. **PHP/MySQL** drives the core business workflows.
2. **Leaflet-based map views** call local PHP API endpoints for courier and delivery positions.
3. **Firebase** is used as a realtime synchronization layer for some tracking/biometric flows.
4. **Twilio + SMTP** cover notification use cases.
5. **Python services** are optional sidecars, not hard requirements for the basic CRUD parts of the app.

---

## 🛠 Tech Stack

### Backend

| Layer | Technologies |
|---|---|
| Web application | PHP |
| Database access | PDO, mysqli |
| Realtime / external integration | Firebase PHP SDK, Twilio SDK |
| Document generation | TCPDF |
| Mail | PHPMailer |

### Frontend

| Layer | Technologies |
|---|---|
| UI | HTML, CSS, Bootstrap |
| Client scripting | JavaScript, jQuery |
| Visualization | Chart.js, DataTables |
| Mapping | Leaflet, OpenStreetMap |

### AI / ML / Experimental Services

| Service | Technologies |
|---|---|
| Forecasting | Dash, Plotly, pandas, NumPy, scikit-learn, SQLAlchemy |
| Face recognition | Flask, OpenCV, MediaPipe, face_recognition |
| Voice authentication | Flask, SpeechRecognition, pydub, resemblyzer, librosa |
| Fingerprint comparison | OpenCV, scikit-image, firebase-admin |

---

## 🔌 API & Service Endpoints

### PHP endpoints

| Path | Purpose |
|---|---|
| `View/Back_Office/api/updateLocation.php` | updates / relays location data |
| `View/Back_Office/api/getLivreursLocation.php` | returns courier locations |
| `View/Back_Office/api/getLivraisonLocation.php` | returns delivery locations |
| `View/Back_Office/api/check_livreur.php` | checks connected courier presence |
| `View/Back_Office/api/fire_livraison.php` | syncs delivery records to Firebase |
| `View/Back_Office/api/firelivreur.php` | syncs courier records to Firebase |

### Python services

| Service | Default route(s) | Notes |
|---|---|---|
| `View/Acceuil/signin/face_login.py` | `/`, `/video_feed` | browser webcam facial login |
| `View/Back_Office/api/projet/app.py` | `/`, `/face_login` | alternate face login API |
| `View/Back_Office/api/voice/voice.py` | `/authenticate` | voiceprint authentication |
| `View/Acceuil/pages/voice_login/app.py` | `/`, `/login` | voice password workflow |
| `View/cashflow_prediction/scripts/predict_cashflow.py` | Dash app | embeds in iframe from `127.0.0.1:8050` |

---

## 📁 Directory Structure

```text
.
├── config/                     # database config, base URL, env helpers
├── Controller/                 # PHP controllers / business logic
├── Model/                      # PHP models / entities
├── Public/                     # frontend assets, JS, CSS, public vendor assets
├── View/
│   ├── Acceuil/                # front-office pages, auth, packaging, client flows
│   ├── Back_Office/            # admin dashboard, users, deliveries, HR, claims
│   └── cashflow_prediction/    # Dash forecasting side-project
├── assets/
│   └── screenshots/            # GitHub README visuals
├── .env.example                # public env template
├── composer.json               # PHP dependency manifest
└── requirements.txt            # Python dependency manifest for optional services
```

---

## 📸 Screenshots

| Branding / Entry | Packaging Assistant |
|---|---|
| ![Hero overview](assets/screenshots/hero-overview.png) | ![Packaging assistant](assets/screenshots/packaging-chat-assistant.png) |
| ![Signin branding](assets/screenshots/signin-branding.png) | ![Kraft bag](assets/screenshots/packaging-kraft-bag.jfif) |

| Packaging Variants | Packaging Variants |
|---|---|
| ![Corrugated box](assets/screenshots/packaging-corrugated-box.jfif) | ![Clothing box](assets/screenshots/packaging-clothing-box.jfif) |

| AI Forecasting Dashboard | Realtime SMS Monitor |
|---|---|
| ![AI delivery forecast dashboard](assets/screenshots/ai-delivery-forecast-dashboard.png) | ![SMS monitor](assets/screenshots/sms-monitor.png) |

| Courier Tracking Map | Packaging Premium Variant |
|---|---|
| ![Courier tracking map](assets/screenshots/courier-tracking-map.png) | ![Gift box](assets/screenshots/packaging-gift-box.jfif) |

The full screenshot inventory is documented in [assets/screenshots/README.md](assets/screenshots/README.md).

---

## ⚙️ Installation

### 1. Prerequisites

| Tool | Expected version | Notes |
|---|---|---|
| PHP | `8.1+` | not detected on the current PATH during audit |
| Composer | latest stable | not detected on the current PATH during audit |
| MySQL / MariaDB | local instance | expected DB name: `db` |
| Python | `3.10+` recommended | `python 3.13.5` was available during audit |
| Local web server | XAMPP / Apache | project assumes a `localhost/Project` style setup |

### 2. Clone and configure

```bash
git clone https://github.com/MoallaMelek/LogiXpress-WebSite.git
cd LogiXpress-WebSite
cp .env.example .env
```

### 3. Install PHP dependencies

```bash
composer install
```

### 4. Install Python dependencies for optional AI services

```bash
pip install -r requirements.txt
```

### 5. Serve the PHP application

Recommended local layout:

- place the project under `htdocs/Project` if using XAMPP
- use Apache + MySQL from XAMPP/WAMP
- open the login entrypoint at:

```text
http://localhost/Project/View/Acceuil/signin/basic.php
```

### 6. Optional sidecar services

```bash
python View/Acceuil/signin/face_login.py
python View/Back_Office/api/voice/voice.py
python View/Acceuil/pages/voice_login/app.py
python View/cashflow_prediction/scripts/predict_cashflow.py
```

---

## 🔐 Environment Variables

The repository template is provided in [`.env.example`](.env.example).

### Core application

| Variable | Purpose |
|---|---|
| `APP_BASE_URL` | base URL for local deployment |
| `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD` | MySQL connection |

### Authentication & integrations

| Variable | Purpose |
|---|---|
| `GOOGLE_CLIENT_ID` | Google sign-in |
| `GOOGLE_RECAPTCHA_SECRET` | login anti-bot verification |
| `FIREBASE_*` | frontend + backend Firebase configuration |
| `MAIL_*` | SMTP notifications |
| `TWILIO_*` | SMS workflows |
| `WEBPURIFY_API_KEY` | profanity filtering |

---

## 🧪 Execution Reality Check

### What appears runnable

- classic PHP CRUD modules
- packaging/catalog flows
- claims UI
- admin/user pages
- map views, if local endpoints and Firebase are configured

### What is still missing or fragile

- the **MySQL schema / SQL dump** is not present in the repository
- several flows still assume a **`localhost/Project`** hosting pattern
- optional biometric services require **heavy Python dependencies**
- some modules remain **legacy and inconsistent** in coding style / auth handling

---

## 🧭 Detected Gaps

| Gap | Impact |
|---|---|
| Missing SQL dump / migrations | prevents first-time database bootstrap |
| No turnkey `.env` values | secrets must be provided manually |
| Optional Python services without orchestration | multiple local processes must be started manually |
| Legacy direct `localhost` references | deployment outside XAMPP-style layout will need patching |
| Project is multi-module rather than fully consolidated | some areas feel academic/experimental |

---

## 🗺 Roadmap

- [ ] export and document the full database schema
- [ ] replace remaining hardcoded localhost URLs with config-driven helpers
- [ ] consolidate auth flows and password handling
- [ ] add route/service health checks
- [ ] containerize PHP + MySQL + Python services
- [ ] add mobile-first walkthrough captures and short GIF demos
- [ ] split experimental AI services into dedicated modules or microservices

---

## 🙏 Acknowledgments

- Original project collaborators and academic contributors behind LogiXpress
- Open-source ecosystem powering the stack: PHP, Bootstrap, Leaflet, Firebase, Twilio, Dash, Flask, OpenCV, and scikit-learn

---

## 📌 Repository Description

> Full-stack logistics platform with delivery tracking, packaging workflows, notifications, and experimental AI-assisted modules built with PHP, MySQL, Firebase, and Python.
