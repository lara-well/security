# Changelog

All notable changes to `lara-well/security` are documented here. The project follows semantic versioning.

## v0.3.0
- The command is `larawell:security:grant` (vendor, package, action), so the commands of lara-well packages never clash with an application's own.

## v0.2.0
- `php artisan security:grant {email} {role}` with `--create`, `--password`, `--verify` and `--revoke`: gives an account a role, creates the account or sets its password (typed into the prompt only, at least `security.min_password_length` characters), confirms the e-mail; writes to the activity log `security.log_name` when spatie/laravel-activitylog is installed. Texts in English and Slovak.

## v0.1.0
- Migration of the spatie/laravel-permission tables with the key type of lara-well/base; it leaves tables an application created before.
- `Role` and `Permission` models with `HasKey`; the config points at them unless the application chose its own.
