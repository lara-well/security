# Rules for AI agents: lara-well/security

- Namespace `Larawell\Security\`, PHP ^8.5, Laravel 13, spatie/laravel-permission ^8.5, Pest + Orchestra Testbench (SQLite in memory, activity log off).
- The package holds only what every application shares: the permission tables with the key type of lara-well/base (`Keys` helpers, never `ulid()` by hand), the `Role`/`Permission` models with `HasKey` and `larawell:security:grant` (role to an account, optional account creation, password and e-mail verification). Role names, guards and who may do what belong to the application.
- `larawell:security:grant` never takes a password as an argument or option: only the prompt, twice. It works with any `auth.providers.users.model` that has `HasRoles`; keep it free of assumptions about the columns beyond `email`, `password`, optional `name` and `email_verified_at`.
- The migration must stay safe for applications that created the tables before: it returns when the `permissions` table exists.
- Commands of lara-well packages are named `larawell:<package>:<action>` (owner's choice).
- No hardcoded text: translation keys in English under `security::`, files in `resources/lang/{en,sk}` (Slovak formal address); a test checks that both have the same keys.
- The service provider lives in `src/Providers/` (namespace `…\Providers`), like in every lara-well package.
- Before a commit: `composer test`, `composer analyse` (Larastan level 8), `composer format`.

## Repository and development
The package has its own repository, `https://github.com/lara-well/security`. Locally it sits in a `lara-well/` folder next to the applications that use it; they link `../lara-well/*` with a Composer path repository (symlink), and their CI clones the public repositories their `composer.lock` takes from that folder.

Run the checks here after `composer install` (the path repository `../*` finds the sibling lara-well packages): `composer test`, `composer analyse`, `composer format`. An application that links the package may run the suite on its own autoloader instead, so the folder needs no `vendor`.

Keep `version` in `composer.json` equal to the newest tag (`0.1.0` and `v0.1.0`): a path repository reads the version from the file, Packagist checks it against the tag. Raise both together with the changelog.
