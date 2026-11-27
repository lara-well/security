# Rules for AI agents: lara-well/security

- Namespace `Larawell\Security\`, PHP ^8.5, Laravel 13, spatie/laravel-permission ^8.5, Pest + Orchestra Testbench (SQLite in memory).
- The package holds only what every application shares: the permission tables with the key type of lara-well/base (`Keys` helpers, never `ulid()` by hand) and the `Role`/`Permission` models with `HasKey`. Role names, guards, who may do what and commands that create accounts belong to the application.
- The migration must stay safe for applications that created the tables before: it returns when the `permissions` table exists.
- No user-facing text so far; if one comes, translation keys in English under `security::`, files in `resources/lang/{en,sk}`.
- The service provider lives in `src/Providers/` (namespace `…\Providers`), like in every lara-well package.
- Before a commit: `composer test`, `composer analyse` (Larastan level 8), `composer format`.

## Repository and development
The package has its own repository, `https://github.com/lara-well/security`. Locally it sits in a `lara-well/` folder next to the applications that use it; they link `../lara-well/*` with a Composer path repository (symlink), and their CI clones the public repositories their `composer.lock` takes from that folder.

Run the checks here after `composer install` (the path repository `../*` finds the sibling lara-well packages): `composer test`, `composer analyse`, `composer format`. An application that links the package may run the suite on its own autoloader instead, so the folder needs no `vendor`.

Keep `version` in `composer.json` equal to the newest tag (`0.1.0` and `v0.1.0`): a path repository reads the version from the file, Packagist checks it against the tag. Raise both together with the changelog.
