# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.4.0] - 2026-12-28

### Added

- Add Renovate pull requests for GitHub skill-source updates, preserving caret version constraints and keeping updates subject to review. The current Changelog skill constraint remains `^0.7.1`. ([#29](https://github.com/php-fast-forward/iterators/pull/29))

## [1.3.5] - 2026-12-28

### Changed

- Use the Changelog contributor skill from 0.7.1 or a later 0.7.x release and document PHP 8.3 as the CLI minimum. ([#27](https://github.com/php-fast-forward/iterators/pull/27))

## [1.3.4] - 2026-12-23

### Changed

- Group Dependabot dependency updates by ecosystem and dependency type. ([#16](https://github.com/php-fast-forward/iterators/pull/16))
- Pin the reusable DevTools Wiki workflow to the stable v1.26.0 release so unrelated upstream commits no longer trigger SHA-only dependency updates. ([#19](https://github.com/php-fast-forward/iterators/pull/19))

### Fixed

- Support arrays and non-countable one-shot sources in debugIterable. ([#25](https://github.com/php-fast-forward/iterators/pull/25))
- Preserve unread generator values and original keys when replaying a partially consumed cache. ([#23](https://github.com/php-fast-forward/iterators/pull/23))
- Keep floating-point ranges within their endpoints and align traversal with count across small and large steps. ([#24](https://github.com/php-fast-forward/iterators/pull/24))

## [1.3.3] - 2026-11-11

### Changed

- GitHub Actions(deps): bump php-fast-forward/dev-tools/.github/workflows/wiki-direct.yml from 84e154046e07cafa6ac09a9e12434b1ff5dcb5e0 to 1d623bbe24c50b31ee808f84e0c701778ec225ac

  Update dependencies: `php-fast-forward/dev-tools/.github/workflows/wiki-direct.yml`.

  ([#14](https://github.com/php-fast-forward/iterators/pull/14), @dependabot[bot])

## [1.3.2] - 2026-10-26

### Changed

- GitHub Actions(deps): bump php-fast-forward/dev-tools/.github/workflows/wiki-direct.yml from 65ba0c50cf261ff4ab56ac4fbe6e373e52e2c9dc to 84e154046e07cafa6ac09a9e12434b1ff5dcb5e0

  Update dependencies: `php-fast-forward/dev-tools/.github/workflows/wiki-direct.yml`.

  ([#12](https://github.com/php-fast-forward/iterators/pull/12), @dependabot[bot])

## [1.3.1] - 2026-10-25

### Changed

- Synchronize the bundled local skill automatically and trust Fast Forward Composer
  skill donors through `fast-forward/*`.
  Resolve Changelog contributor skills from stable `0.4.x` releases without a
  redundant skill allowlist.
  Load the project autoloader for PHPDoc checks when DevTools is installed as a
  dependency.

  ([#10](https://github.com/php-fast-forward/iterators/pull/10))

## [1.3.0] - 2026-10-21

### Added

- Bundle the fast-forward-iterators consumer skill with executable examples, optional installation guidance and Composer discovery metadata, distinguishing independent generator-factory traversals from rewindable array inputs for lookahead. ([#8](https://github.com/php-fast-forward/iterators/pull/8))

### Changed

- Automate changelog checks, version pull requests and approved releases with Fast Forward Changelog, preserving existing GitHub release notes when creating the central history and making the project skill available to contributors. ([#7](https://github.com/php-fast-forward/iterators/pull/7))
- GitHub Actions(deps): bump php-fast-forward/dev-tools/.github/workflows/wiki-direct.yml from c637e7f9d8ae6059b8655996e56f6d17f874792c to 65ba0c50cf261ff4ab56ac4fbe6e373e52e2c9dc

  Update dependencies: `php-fast-forward/dev-tools/.github/workflows/wiki-direct.yml`.

  ([#6](https://github.com/php-fast-forward/iterators/pull/6), @dependabot[bot])
- Restore the Changelog skill from its GitHub source during Composer installation instead of committing a generated copy and separate installation receipt. ([#7](https://github.com/php-fast-forward/iterators/pull/7))

## [1.2.0] - 2026-03-31

**Full Changelog**: https://github.com/php-fast-forward/iterators/compare/v1.1.0...v1.2.0

## [1.1.0] - 2025-04-25

- Add new iterators
- Add support to iterable when constructing all iterators

## [1.0.0] - 2025-04-20

Release notes are unavailable for this version.

[1.4.0]: https://github.com/php-fast-forward/iterators/compare/v1.3.5...v1.4.0
[1.3.5]: https://github.com/php-fast-forward/iterators/compare/v1.3.4...v1.3.5
[1.3.4]: https://github.com/php-fast-forward/iterators/compare/v1.3.3...v1.3.4
[1.3.3]: https://github.com/php-fast-forward/iterators/compare/v1.3.2...v1.3.3
[1.3.2]: https://github.com/php-fast-forward/iterators/compare/v1.3.1...v1.3.2
[1.3.1]: https://github.com/php-fast-forward/iterators/compare/v1.3.0...v1.3.1
[1.3.0]: https://github.com/php-fast-forward/iterators/compare/v1.2.0...v1.3.0
[1.2.0]: https://github.com/php-fast-forward/iterators/compare/v1.1.0...v1.2.0
[1.1.0]: https://github.com/php-fast-forward/iterators/compare/v1.0.0...v1.1.0
[1.0.0]: https://github.com/php-fast-forward/iterators/releases/tag/v1.0.0
