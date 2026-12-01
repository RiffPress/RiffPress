# 1. release-please-config.json is the one list of the plugins

## What was wrong

The plugins were listed in six places: `release-please-config.json`, `readme-changelog.js`, `plugin-check.yml` (four times), `.wp-env.json` (twice) and `scripts/sync-versions.sh`. A new plugin had to be added to each by hand, and nothing said when one was missed: a plugin left out of `plugin-check.yml` is simply never checked.

## What was decided

`release-please-config.json` is the list, read through `packages()` in `.github/scripts/release-check.js`, as the release checks already did.

- A script that can read JSON reads it: `readme-changelog.js` no longer has a list of its own.
- A file that can't (a workflow's matrix, a shell's `case`, wp-env's config) keeps its copy, and `release-check.test.js` fails when a copy, or the folders under `plugins/`, differ from the list.

## What was not done

Generating the workflow's matrix from the JSON at run time. It would remove four copies, at the cost of a job that computes a matrix for another, in a workflow a person must merge; a test that fails on drift costs nothing at run time.
