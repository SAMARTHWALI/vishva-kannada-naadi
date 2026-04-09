# Vishva Kannada Naadi (VKN) - System Specifications

# 1. PROJECT OVERVIEW

- **Project Name**: Vishva Kannada Naadi (VKN)
- **Description**: A production-grade multi-platform digital news ecosystem consisting of a staff-facing content management system (CMS), a public-facing REST API, and a high-performance React Native mobile application. The system is designed specifically for Kannada language news publication with premium aesthetics and intelligent personalization.
- **Core Objectives**:
    - Centralize editorial workflows for news staff.
    - Provide a secure, high-speed delivery layer for public content.
    - Deliver a personalized, premium reading experience on mobile devices.
    - Track user behavior to drive engagement through smart recommendations.
- **Key Features**:
    - **Multilingual Support**: Full Kannada Unicode integration across CMS and App.
    - **Smart Recommendation Engine**: Behavior-based content weighting (10pts per preference, 1pt per view, 5pts per like).
    - **Device-Based Security**: Hardware-locked author logins with superadmin approval.
    - **Unified Tracking**: Centralized logging for both guest and registered users.
    - **Rich Media Support**: Integrated handling for images, YouTube embeds, and direct video uploads.
    - **Push Notifications**: Automated FCM-based alerts for new articles with deep-linking support.
    - **Premium UI/UX**: Professional newsroom dashboard (CMS) with a "Fox New York" inspired premium magazine reading experience (App).

---

# 2. SYSTEM ARCHITECTURE

- **High-Level Architecture**: Monolithic Shared Database with decoupled service layers.
- **Component Breakdown**:
    - **CMS (Staff App)**: Internal PHP application for editors/writers.
    - **Public API (Backend)**: RESTful service layer for the mobile app and future web frontends.
    - **Mobile App (Frontend)**: React Native application (Target: Android/iOS/Web).
- **Communication Flow**:
    - CMS $\rightarrow$ MySQL: Direct CRUD for content management.
    - Mobile App $\rightarrow$ Public API: JSON over HTTPS for content consumption and tracking.
    - Public API $\rightarrow$ MySQL: Content retrieval and user logging.
- **Backend Interaction Model**: REST API (Clean PHP controllers) using PDO for prepared statements.
- **Data Flow**:
    1. Writer creates article in CMS.
    2. Article is stored in MySQL `articles` table.
    3. Guest User opens Mobile App; App requests `register-token` from API.
    4. User selects categories; preferences saved to `user_category_preferences`.
    5. App requests `feed.php`; API calculates personal scores and returns a sorted JSON list.
    6. User views article; App hits `view.php`; API increments `view_count` and logs behavior.

---

# 3. APPLICATIONS

## APP 1: STAFF CMS (Admin Panel)
- **Purpose**: Internal management of news content, categories, and editorial staff.
- **Target Users**: Editors (Admins) and Journalists (Writers).
- **Features**:
    - **Dashboard**: Article metrics, staff activity, and system health.
    - **Article Editor**: TinyMCE 6 with "Perfect Kannada" support (Google Transliteration API) providing floating word suggestions in both Title and Content.
    - **Staff Management**: Role-based access control (RBAC).
    - **Device Authorization**: Zero-trust security requiring admin approval for new hardware (Staff Devices).
    - **Media Library**: Reusable asset management system for images/videos.
- **Component Hierarchy**:
    - `Layout` (Header, Sidebar, Footer)
    - `DashboardWidgets`
    - `ArticleComposer`
    - `MediaGallery`
    - `StaffTable`
- **State Management**: PHP Session-based state with server-side rendering (SSR).

    - **Premium Magazine Layout**: High-contrast, editorial grid with a centered masthead.
    - **Editorial Typography**: Advanced serif typography optimized for professional readability (Playfair Display & Frank Ruhl Libre).
    - **Interaction**: Single-tap Likes and unique View tracking.
- **Differences from App 1**:
    - High focus on performance and animations.
    - Read-only content (except for user preferences and engagement stats).
    - Guest-first onboarding (no mandatory login).

---

# 4. BACKEND DESIGN

- **Tech Stack**: Core PHP 8.x, MySQL 8.0, Apache/XAMPP.
- **Folder Structure**:
    - `/api/articles/`: feed, detail, view, like handlers.
    - `/api/guest/`: token registration, preference saving.
    - `/api/config/`: Database and environment configs.
    - `/api/utils/`: Generic response formatters and validators.
    - `/api/logging/`: Unified `user_log` interface.
- **Layered Architecture**:
    - **Routing Layer**: PHP filename-based routing.
    - **Controller Layer**: Inline logic in API files.
    - **Data Layer (Repository)**: Central `db.php` using PDO.
- **Middleware**:
    - Token Validation (Check valid `browser_token`).
    - Input Validation (Utility-based `validateRequired`).

---

# 5. API DESIGN

### Auth APIs
- `POST /api/guest/register-token.php`: Generates and stores unique `browser_token`.
- `POST /api/user/login.php`: Authenticates registered users (Bcrypt).

### Content APIs
- `GET /api/articles/feed.php?type=[latest|trending]`:
    - **Description**: Returns sorted articles based on recommendation or explicit type.
    - **Response**: `200 OK` with `data: Article[]`, `meta: { count, total_pages }`.
- `GET /api/articles/detail.php?id=[id]`: Single article payload with metadata.
- `GET /api/categories/list.php`: Returns all available news categories.

### Interaction APIs
- `POST /api/articles/view.php`: Increments view count; requires `article_id` and `browser_token`.
- `POST /api/articles/like.php`: Toggles like status (409 if duplicate).

---

# 6. DATABASE DESIGN

- **Type**: SQL (MySQL/MariaDB)

### Core Tables
1.  **`staff_users`**:
    - `id` (PK), `name`, `email` (Unique), `password`, `role` (Admin/Writer), `status`.
2.  **`articles`**:
    - `id` (PK), `title`, `slug` (Unique), `content`, `category_id` (FK), `author_id` (FK), `status` (Draft/Published), `view_count`, `like_count`.
3.  **`categories`**:
    - `id` (PK), `category_name`.
4.  **`browser_users`**:
    - `id` (PK), `browser_token` (Unique), `device_type`, `os`, `platform`.
5.  **`user_category_preferences`**:
    - `id` (PK), `user_type`, `user_id` (FK), `browser_token`, `category_id` (FK), `is_initial_selection`.
6.  **`user_log`**:
    - `id` (PK), `action_type`, `platform`, `session_id`, `created_at`.

- **Relationships**: 1:N (Staff to Articles), N:M (Users to Categories via Preferences).
- **Indexing Strategy**: B-Tree indexes on `slug`, `browser_token`, and composite index on `(user_type, action_type)`.

---

# 7. AUTHENTICATION & AUTHORIZATION

- **Login Flow**: Standard email/password for staff; Token registration for guests.
- **Security**: Bcrypt (cost 10) for passwords.
- **RBAC**:
    - `Admin`: Full control over staff, content, and device approvals.
    - `Writer`: Can only manage their own articles; cannot access admin dashboard.
- **Hardware Lock**: Writer login is blocked if the `device_fingerprint` cookie is missing or unapproved in `staff_devices` table.

---

# 8. BUSINESS LOGIC

### Recommendation Scoring
1.  API fetches User Preferences (10pts per category).
2.  API fetches User Logs (1pt per View, 5pts per Like).
3.  Calculates `Total Score` per Category.
4.  Fetches articles, filtering out already viewed IDs.
5.  Sorts by `Category Score DESC`, then `created_at DESC`.

### Device Authorization
1.  User enters credentials.
2.  System checks if `role == 'admin'`. If yes, bypass.
3.  If `writer`, checks for `vkn_device_token` cookie.
4.  If cookie missing, creates "Pending" entry and redirects to "Pending Approval".
5.  Superadmin approves device; Writer can now login.

---

# 9. FRONTEND DESIGN (MOBILE APP)

- **Tech Stack**: React Native, Expo, React Navigation, Axios.
- **Routing**: `Stack.Navigator` (Splash $\rightarrow$ Onboarding $\rightarrow$ Home $\rightarrow$ Detail).
- **UI System**:
    - **Aesthetic**: Premium Editorial / Compact Magazine Grid.
    - **Header Strategy**: Optimized vertical footprint using a "Concentrated Masthead" (36px logo) and compact utility bars (32px/44px) to maximize story visibility.
    - **Theme**: High-contrast monochrome (Pure White BG: `#FFFFFF`, Headline Black: `#000000`) with Crimson accent (`#E21F26`).
    - **Masthead**: Centered typographic brand-mark with thin-line separators.
    - **Grid**: Responsive 3-column magazine layout for web.

---

# 10. STATE MANAGEMENT

- **CMS**: PHP Superglobals (`$_SESSION`, `$_POST`).
- **Mobile App**: `AsyncStorage` for local persistence of `browser_token` and `categories`. React `useState` for UI state.
- **Data Sync**: Pull-to-refresh on feed; real-time view/like state updates.

---

# 11. DEPENDENCIES

| Library | Purpose |
| :--- | :--- |
| **Google Transliteration** | Professional-grade phonetic Kannada typing engine |
| **Firebase (FCM)** | Real-time push notification delivery |
| **TinyMCE 6** | Rich text editing with custom IME hook |

---

# 12. TESTING STRATEGY

- **Unit Tests**: Utility function testing (slug generation, date formatting).
- **Manual Verification**: Cross-browser testing for CMS; Physical device testing for App.
- **Load Testing**: Siege/JMeter targeting `feed.php` to ensure recommendation query isn't a bottleneck.

---

# 13. DEPLOYMENT

- **Environments**: Local (XAMPP), Staging (AWS EC2), Production (Main Domain).
- **CI/CD**: Git-based deployment.
- **Host**: Linux/Apache (LAMP Stack).

---

# 14. ENVIRONMENT VARIABLES

```env
DB_HOST=localhost
DB_NAME=vishwa_kannada_naadi
DB_USER=root
DB_PASS=secret
API_BASE_URL=http://localhost:8081/api
AUTH_SECRET=unique_uuid_key
```

---

# 15. PERFORMANCE OPTIMIZATION

- **Backend**: SQL Indexing on `created_at` and `slug`. Personalization queries cached in session.
- **Frontend**: Image memoization in React Native; Lazy loading for feed items.

---

# 16. EDGE CASES

- **Cookie Blocking**: Fallback to IP-based session if writer blocks cookies (Security warning triggered).
- **Broken Media**: Placeholder injection if image/video upload fails.
- **Concurrent Likes**: Atomic DB increments (`SET like_count = like_count + 1`).

---

# 17. FUTURE IMPROVEMENTS

- **Multi-tenant CMS**: Support for multiple regional news bureaus.
- **AI Tagger**: Automatic category detection from content.
- **Offline Mode**: Local caching of last 20 articles in mobile app.

---

# 18. COMPLETE CODE STRUCTURE

#### Backend / API Structure
```
/api/
├── config/db.php           # PDO Initialization
├── articles/
│   ├── feed.php            # Recommendation Engine
│   ├── detail.php          # Content Fetcher
│   └── view.php            # Analytics Handler
└── utils/response.php      # Generic API JSON Formatter
```

**Snippet: `api/config/db.php`**
```php
<?php
$host = 'localhost'; $db = 'vishwa_kannada_naadi'; $user = 'root'; $pass = '';
$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) { die("DB Error: " . $e->getMessage()); }
?>
```

**Snippet: `api/articles/feed.php` (Core Scoring)**
```php
<?php
// Calculate scores
foreach ($preferences as $p) $scores[$p['category_id']] += 10;
foreach ($views as $v) $scores[$v['category_id']] += 1;
foreach ($likes as $l) $scores[$l['category_id']] += 5;

// Fetch and Sort
$sql = "SELECT * FROM articles WHERE status='published' AND id NOT IN (?)";
$articles = $db->query($sql, [$viewed_ids]);
usort($articles, fn($a, $b) => ($scores[$b['category_id']] <=> $scores[$a['category_id']]) ?: ($b['created_at'] <=> $a['created_at']));
echo json_encode(['data' => $articles]);
?>
```

#### CMS Structure
```
/vishwakannadanaadi/
├── dashboard.php           # Analytics Overview
├── articles/
│   ├── create.php          # Composer
│   └── index.php           # Listing
└── auth/session.php        # RBAC Middleware
```

**Snippet: `auth/session.php`**
```php
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /vishwakannadanaadi/index.php");
    exit();
}
function isAdmin() { return $_SESSION['user_role'] === 'admin'; }
?>
```

#### App Structure
```
/mobile-app/src/
├── components/ArticleCard.js
├── screens/HomeScreen.js
├── navigation/AppNavigator.js
└── theme/colors.js
```

**Snippet: `navigation/AppNavigator.js`**
```javascript
import { createStackNavigator } from '@react-navigation/stack';
const Stack = createStackNavigator();
export const AppNavigator = () => (
    <Stack.Navigator screenOptions={{ headerShown: false }}>
        <Stack.Screen name="Splash" component={SplashScreen} />
        <Stack.Screen name="Home" component={HomeScreen} />
        <Stack.Screen name="Detail" component={ArticleDetailScreen} />
    </Stack.Navigator>
);
```

---

# 📜 VERSION HISTORY & CHANGELOG

| Date | Author | Change Description | Affected Components |
| :--- | :--- | :--- | :--- |
| 2026-04-09 | Antigravity | Upgraded Kannada IME to Google Transliteration API for perfect accuracy. | CMS Editor |
| 2026-04-09 | Antigravity | Integrated FCM Push Notifications for published articles. | Backend / Mobile App |
| 2026-04-09 | Antigravity | Resolved Admin Panel layout issues and root-relative pathing. | Staff CMS UI |
| 2026-04-09 | Antigravity | Fixed TinyMCE iframe positioning for the recommendation menu. | CMS Editor |

---
**Documentation maintained by Antigravity AI.**
