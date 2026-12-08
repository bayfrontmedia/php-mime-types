# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

- `Added` for new features.
- `Changed` for changes in existing functionality.
- `Deprecated` for soon-to-be removed features.
- `Removed` for now removed features.
- `Fixed` for any bug fixes.
- `Security` in case of vulnerabilities

## [2.2.0] - 2026.12.08

### Added

- Added `resetMimeTypes()` method to restore the default MIME type definitions.
- Added `aif`, `aiff`, `docm`, `jxl`, `m4a`, `m4v`, `mkv`, `tgz`, `tsv`, `wasm`, `webmanifest`, `xlsm`, `xz` and `zst`
MIME types.
- Added PHPUnit tests, PHPStan analysis and a GitHub Actions workflow.
- Tested up to PHP v8.5.

### Changed

- `fromExtension()` and `hasExtension()` match the extension case-insensitively and ignore any leading period.
- `addMimeType()` stores extensions in lowercase without any leading period, so they are matched by `fromFile()`.
- `hasExtension()` uses strict comparison.
- Sorted MIME type definitions alphabetically.

### Fixed

- Fixed `getExtension()` returning part of the directory path when a directory name contains a period
(e.g. `dir.v2/README`).
- Fixed `addMimeType()` losing extensions which are numeric (e.g. `264`).
- Fixed `mid` and `midi` returning the invalid MIME type `audio/midi audio/x-midi`. They now return `audio/midi`.
- Fixed misspelled `webmainifest` extension. It remains for backwards compatibility, alongside `webmanifest`.

## [2.1.0] - 2025.12.21

### Added

- Added additional MIME types

## [2.0.1] - 2024.12.23

### Added

- Tested up to PHP v8.4.
- Updated GitHub issue templates

## [2.0.0] - 2023.01.26

### Added

- Added support for PHP 8.

## [1.1.0] - 2022.06.07

### Added

- Added additional MIME types.

## [1.0.0] - 2020.07.27

### Added

- Initial release.