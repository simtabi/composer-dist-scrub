# Release

Release tags are final: each release gets its own `vX.Y.Z` tag on a merged commit of `main`, with a release
candidate (`vX.Y.Z-rc.N`) first. A tag is never moved or reused. Changes collect under `[Unreleased]` in
`CHANGELOG.md` until a release pull request moves them into the new version's section.

The package is installed from a clone of the repository and is not published to Packagist.

---

[← Docs index](../README.md#documentation)
