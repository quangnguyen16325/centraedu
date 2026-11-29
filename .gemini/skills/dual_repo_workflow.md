# Dual-Repo Workflow: Laravel Backend + Flutter Mobile App

## Repository Structure

This workspace contains TWO separate Git repositories:

1. **Laravel Backend** — Root: `d:\xampp\htdocs\vku_dt`
   - Remote: `git@github.com:bluestardn/vku_dt.git`
   - Branch convention: `prod` (default), feature branches via PR

2. **Flutter Mobile App** — Root: `d:\xampp\htdocs\vku_dt\mobile_app`
   - Remote: `git@github.com:bluestardn/vku_dt_app.git`
   - Branch convention: `main` (default)
   - This is a **nested git repo** (ignored by parent `.gitignore`)

## Working With Flutter Code

- Flutter/Dart source code lives in `mobile_app/lib/`
- The Flutter app consumes the Laravel API endpoints defined in `routes/api*.php`
- When editing Flutter files, always run git commands with `Cwd` set to `d:\xampp\htdocs\vku_dt\mobile_app`

## Commit Workflow

When a task involves changes to **both** Laravel and Flutter code, commit them separately:

### Step 1: Commit Laravel changes
```powershell
# Cwd: d:\xampp\htdocs\vku_dt
git add <changed-laravel-files>
git commit -m "<ticket>: <description>"
git push origin
```

### Step 2: Commit Flutter changes
```powershell
# Cwd: d:\xampp\htdocs\vku_dt\mobile_app
git add <changed-flutter-files>
git commit -m "<ticket>: <description>"
git push origin main
```

### Commit Message Convention
- Use the same ticket ID prefix for related changes across both repos
- Example: `MOB-600: Add attendance API` (Laravel) + `MOB-600: Wire attendance screen` (Flutter)

## Important Rules

1. **Never mix repos**: Do NOT run `git add` from the Laravel root expecting it to capture Flutter changes — `mobile_app/` is gitignored.
2. **Always specify Cwd**: When running git commands for Flutter, explicitly set `Cwd` to `mobile_app/`.
3. **API contract**: When adding/modifying Laravel API endpoints, update the corresponding Dart API constants in `mobile_app/lib/core/constants/api_constants.dart`.
4. **Test both sides**: After changing an API endpoint, verify both the Laravel route and the Flutter provider/repository still work.
