# Team Git & Pull Request Workflow

To avoid merge conflicts across all 4 team members, follow this branch model and workflow strictly.

---

## Branch Structure

| Branch | Purpose | Protection |
| :--- | :--- | :--- |
| `main` | Stable, reviewed release branch | Only merge via tested PR from `develop` |
| `develop` | Shared team integration branch | All feature branches merge here via PR |
| `feature/auth-and-setup` | Member 1 — Setup, Auth, Roles, Docs | Member 1 |
| `feature/blade-layouts` | Member 2 — Blade Layouts & Public UI | Member 2 |
| `feature/shop-and-cart` | Member 3 — Products, Cart, Orders | Member 3 |
| `feature/inquiries-and-admin` | Member 4 — Services, BOQ Inquiries, Admin CRUD | Member 4 |

---

## Daily Teammate Workflow

### 1. Start from an up-to-date `develop`
```bash
git checkout develop
git pull origin develop
```

### 2. Switch to (or create) your feature branch
```bash
# Example for Member 3:
git checkout -b feature/shop-and-cart
```
*(If the branch already exists on origin: `git checkout feature/shop-and-cart && git pull origin feature/shop-and-cart`.)*

### 3. Work, test, and commit small logical changes
```bash
# Run tests before committing
php artisan test

git add .
git commit -m "feat(shop): add Product migration, model, and seeder"
```

### 4. Keep your branch synced with `develop`
Whenever another member's PR is merged into `develop`, pull it into your branch:
```bash
git checkout develop
git pull origin develop
git checkout feature/shop-and-cart
git merge develop
```
If new migrations were pulled in:
```bash
php artisan migrate --seed
```

### 5. Push and open a Pull Request
```bash
git push -u origin feature/shop-and-cart
```
Open a Pull Request on GitHub targeting **`develop`** (not `main`), fill out the PR template, and request review from **Member 1 (Team Lead)** or another teammate.

---

## Golden Rules (Do Not Break)

1. **Never commit `.env`, `/vendor`, or `/node_modules`.** Share environment changes in `.env.example` instead.
2. **Never push directly to `main`.** Always use a Pull Request.
3. **Never share manual `.sql` dumps.** Every schema change must be a timestamped Laravel migration (`php artisan make:migration`) and repeatable seeder.
4. **Always run `php artisan test` and `npm run build` before requesting review.**
5. **Respect file ownership:**
   - Need a shared change in `routes/web.php` or `resources/views/layouts/navigation.blade.php`? Keep additions clean and pull `develop` first to minimize merge conflicts.
