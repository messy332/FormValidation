# Tailwind CSS v3 Offline Setup

## Project Structure

```
project-root/
├── tailwindcss.exe          ← standalone CLI (you need to download this)
├── tailwind.config.js       ← tells Tailwind which files to scan
├── src/
│   └── css/
│       ├── tailwind.input.css   ← Tailwind directives (source)
│       └── tailwind.min.css     ← generated output (used by PHP pages)
```

---

## Step 1 — Download the Tailwind v3 CLI (one time only)

Run one of these in your project root:

```bash
# Option A: curl
curl -sLo tailwindcss.exe https://github.com/tailwindlabs/tailwindcss/releases/download/v3.4.17/tailwindcss-windows-x64.exe
```

```powershell
# Option B: PowerShell
powershell -Command "Invoke-WebRequest -Uri 'https://github.com/tailwindlabs/tailwindcss/releases/download/v3.4.17/tailwindcss-windows-x64.exe' -OutFile 'tailwindcss.exe'"
```

---

## Step 2 — Build the CSS

```bash
./tailwindcss.exe -i ./src/css/tailwind.input.css -o ./src/css/tailwind.min.css --minify
```

This scans all `.php` and `.js` files in `src/`, collects every Tailwind class used, and outputs a minified `tailwind.min.css`.

> Re-run this command whenever you add new Tailwind classes to your project.

---

## Step 3 — Running the UI offline

Yes — once `tailwind.min.css` is generated, the UI works fully offline.

All PHP pages already reference it locally:
```html
<link rel="stylesheet" href="../../css/tailwind.min.css">
```

You still need a local PHP server running (e.g. XAMPP or Laragon). The CSS itself has zero internet dependency after the build step.

### Note on images
Some images in `home.php` are loaded from external URLs (Unsplash, Freepik). Those will not load offline. To fix that, download those images and serve them from `src/images/`.

---

## Files overview

| File | Purpose |
|------|---------|
| `tailwind.config.js` | Content paths so Tailwind knows which classes to include |
| `src/css/tailwind.input.css` | Source file with `@tailwind` directives |
| `src/css/tailwind.min.css` | Generated output — commit this to your repo |
| `tailwindcss.exe` | CLI tool — do NOT commit this (add to `.gitignore`) |
