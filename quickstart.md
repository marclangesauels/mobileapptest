# Quickstart Guide - Sauels Mobile Platform

## 1. Browser Development (UI & Logic)

Use this mode for rapid UI development with Tailwind CSS and Livewire logic.
**Note:** Native components (e.g., `<native:top-bar>`) will **NOT** be visible in the browser.

### Command

```bash
composer run dev
```

### Access

- Open **[http://mobileapptest.test](http://mobileapptest.test)** (served via Laravel Herd).
- Hot Module Replacement (HMR) is active for CSS/JS changes.

---

## 2. Android Emulator (Full Native Experience)

Use this mode to test native components, device features, and the final look & feel.

### Prerequisites (Crucial)

- **Java 17+**: Ensure `JAVA_HOME` points to a compatible JDK (e.g., inside Android Studio).

  ```powershell
  $env:JAVA_HOME = "C:\Program Files\Android\Android Studio\jbr"
  ```

- **Android Studio**: Must be installed with an active Emulator.

### Command

```bash
php artisan native:run
```

This will:

1. Compile the Android app.
2. Boot the emulator (if configured).
3. Install and launch the app.
4. Watch for changes (Hot Reload).

### Troubleshooting

**Build Failed (Exit Code 1)?**

- Check `nativephp/android-build.log`.
- Verify you are NOT using Java 8 (`java -version`).
- Ensure `NATIVEPHP_APP_ID` is set in your `.env`.
