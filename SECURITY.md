# Security policy

Where this file is silent, the [Simtabi security policy](https://github.com/simtabi/.github/blob/HEAD/SECURITY.md) applies.

## Reporting a vulnerability

Please report security vulnerabilities privately. **Do not open a public issue** for a suspected
vulnerability. Email **security@simtabi.com** with the affected version, a description and its impact, and
steps to reproduce. When the repository is public, GitHub's private vulnerability reporting is the preferred
channel; email remains the fallback.

We aim to acknowledge within three business days and to give a remediation timeline after triage.

## Scope

The plugin runs inside Composer on every install and rewrites package archives. Taken seriously:

- Removing anything outside the configured root-level paths of a package archive.
- Writing to any file other than the archive Composer is about to unpack (the Composer cache included).
- A path in configuration that reaches outside the archive's root.

## Supported versions

The latest `0.1.x` release is supported.
