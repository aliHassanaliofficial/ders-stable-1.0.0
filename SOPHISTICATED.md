# Alternative Architectures & Design Trade-offs

This document analyzes the current Electron-based architecture and evaluates superior alternatives for the DERS ClinicOS desktop application.

---

## 1. Current Architecture (Chosen)

**Electron + Laravel (php artisan serve) + SQLite + AES-256-GCM**

### Rationale
- **Zero changes to Laravel codebase** – Blade templates, controllers, and routes remain untouched.
- **Fastest time-to-market** – The app works within days, not weeks.
- **Single responsibility** – Electron handles only windowing and lifecycle; Laravel handles all business logic.

### Drawbacks
- **200 MB+ bundle** – Bundles PHP 8.2 runtime (~30 MB), vendor dir (~40 MB), Electron (~70 MB), and app code.
- **Two-process overhead** – Node.js main process + PHP CLI process. Each consumes 50–120 MB RAM.
- **CDN-dependent frontend** – The current Blade templates load Tailwind/Alpine from CDN. Offline requires interception or bundling.
- **Source code visibility** – ASAR can be extracted. PHP source is readable. JS obfuscation is bypassable.
- **php artisan serve is a dev server** – Single-threaded, no keep-alive, not designed for production.

---

## 2. Recommended: Tauri v2 + Rust Backend

**Architecture:** Rust binary with embedded PHP-like logic.

### Why Tauri v2?
| Aspect | Electron | Tauri v2 |
|--------|----------|----------|
| Bundle size | 150–250 MB | 5–15 MB |
| RAM usage | 150–300 MB | 30–80 MB |
| Security | ASAR extractable | Native binary, harder to reverse |
| Obfuscation | JS-level only | Compiled Rust, trivial to harden |

### Required Effort
1. **Rewrite business logic in Rust** – All controllers, models, and services must be ported.
2. **Rewrite frontend** – Replace Blade with a SPA (React/Svelte/Lepos) that talks to Rust via Tauri commands.
3. **File storage** – Use `std::fs` or `rusqlite` for SQLite + encryption.
4. **License system** – Inline Rust validation, trivial to harden.

### Migration Path (Phased)
1. Extract the Blade UI as a static HTML/JS app (keep Tailwind + Alpine).
2. Expose all Laravel data operations via a JSON API (create routes/api.php).
3. Build a Tauri shell that calls the API, with Laravel still running.
4. Rewrite one endpoint at a time in Rust, swapping Laravel routes for Tauri commands.
5. Eventually remove Laravel entirely.

**Estimated effort: 3–6 months for a solo developer.**

---

## 3. Alternative: Native Windows App (C# WinUI 3 / WPF)

**Architecture:** .NET 8 desktop app with SQLite + EF Core.

### Pros
- Smallest bundle (< 50 MB with self-contained publish).
- Native Windows integration (taskbar, notifications, printing).
- Direct hardware access for HWID binding.
- SQLite encryption via `Microsoft.Data.Sqlite` + `System.Security.Cryptography`.

### Cons
- Windows-only (irrelevant for this requirement).
- Must rewrite all business logic in C#.
- Must rebuild the entire UI (no Blade reuse – only the CSS/Tailwind design system can be ported).

**Estimated effort: 4–8 months.**

---

## 4. Hybrid: Laravel API + Electron SPA

**Architecture:** Convert Laravel to headless API (Laravel Sanctum), build a SPA frontend (React/Vue) in Electron.

### Pros
- Drop `php artisan serve` – use FrankenPHP or Laravel Octane for performance.
- Frontend is truly offline-capable (all assets local).
- Smaller vendor footprint (API-only, no Blade rendering).

### Cons
- Still two processes (PHP + Node.js).
- Still 150+ MB bundle.
- Major frontend refactor from Blade to React/Vue.

**Estimated effort: 2–3 months.**

---

## 5. Pure PHP Desktop: PHP Desktop / NativePHP

**Architecture:** Use `phpdesktop` (embedded WebView + PHP) or NativePHP (Electron but from PHP).

### Tools
- **phpdesktop** – Embeds PHP in a WebView. Tiny (~15 MB). No Node.js. No license system built-in.
- **NativePHP** – Electron wrapper for PHP art. More ergonomic but same Electron baggage.

### Verdict
- `phpdesktop` is the most compact solution, but you lose: auto-update, native menus, DB encryption (would need PHPs `openssl`), and license validation.
- Suitable only if you accept a thinner feature set.

---

## 6. Summary Decision Matrix

| Solution | Bundle | Effort | Security | Offline | License | Maintainability |
|----------|--------|--------|----------|---------|---------|-----------------|
| **Electron + Laravel** (current) | ~200 MB | 1 week | Medium | Partial | Built-in | Easy |
| **Tauri v2 + Rust** | ~15 MB | 3–6 mo | High | Full | Built-in | Medium |
| **C# WinUI 3** | ~50 MB | 4–8 mo | High | Full | Built-in | Medium |
| **Laravel API + Electron SPA** | ~180 MB | 2–3 mo | Medium | Full | Built-in | Medium |
| **PHP Desktop** | ~15 MB | 2 weeks | Low | Full | Manual | Easy |
| **NativePHP** | ~200 MB | 1 week | Medium | Partial | Built-in | Easy |

**Greenfield recommendation:** If starting from scratch, choose **Tauri v2 + Rust**. Rewriting the PHP backend in Rust yields the smallest, fastest, most secure app. The investment pays back in lower distribution costs, faster startup, and harder-to-crack licensing.

**Brownfield recommendation (this project):** The current **Electron + Laravel** approach is the pragmatic choice. It preserves the existing codebase, requires minimal changes, and delivers a working desktop app in days. Accept the 200 MB footprint as a trade-off for zero rewrite risk.

---

*Last updated: May 2026*
