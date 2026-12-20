# 1. release-please-config.json is the one list of the plugins

## What was wrong

The plugins were written out in nine files: `release-please-config.json`, `readme-changelog.js`, `plugin-check.yml` (four times), `.wp-env.json` (twice), `scripts/sync-versions.sh`, `phpunit.xml.dist`, and three tests (`release-attest.test.js`, `extension-surface.test.js` and the Listen app's `permissions.spec.js`). A new plugin had to be added to each by hand, and nothing said when one was missed: a plugin left out of `plugin-check.yml` is simply never checked, and one left out of `phpunit.xml.dist` never has its PHP tests run.

## What was decided

`release-please-config.json` is the list, read through `packages()` in `.github/scripts/release-check.js`, as the release checks already did.

- A script that can read JSON reads it: `readme-changelog.js`, `release-attest.test.js` and `extension-surface.test.js` no longer have a list of their own.
- A file that can't (a workflow's matrix, a shell's `case`, wp-env's config, phpunit's config) keeps its copy, and `release-check.test.js` fails when a copy, or the folders under `plugins/`, differ from the list. So does `permissions.spec.js`, which pairs each extension with what Settings › Riff shows for it; the test holds its copy too.

## What was not done

Generating the workflow's matrix from the JSON at run time. It would remove four copies, at the cost of a job that computes a matrix for another, in a workflow a person must merge; a test that fails on drift costs nothing at run time.
