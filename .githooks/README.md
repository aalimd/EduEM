# Git hooks

Versioned hooks for this repository. Git does not track hooks in `.git/hooks`,
so enable them once per clone:

```sh
git config core.hooksPath .githooks
```

## What they do

- **pre-commit**
  - Runs `scripts/security/scan_tracked_secrets.php` on staged PHP/config files
    and **blocks** the commit if a real secret value is detected. Secrets belong
    only in the untracked `.env`.
  - **Blocks** deleting `config/env.php`. That file is the application bootstrap
    loader; its absence caused the 2026-12-02 blank-HTTP-500 outage. It is code,
    not secrets, and must stay version-controlled.
