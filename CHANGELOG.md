# Changelog

All notable changes to `lara-well/security` are documented here. The project follows semantic versioning.

## v0.1.0
- Migration of the spatie/laravel-permission tables with the key type of lara-well/base; it leaves tables an application created before.
- `Role` and `Permission` models with `HasKey`; the config points at them unless the application chose its own.
