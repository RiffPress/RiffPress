# Progress

What each round did, and how it was checked. The newest is last.

## The baseline

Taken on `main` at `33142644`, before any change, in a worktree with a site of its own.

- The pre-commit hook's static checks (lint, the generated references, the public surface, isolation, the types, the versions, the workflow scripts' tests): all pass.
- The Playwright player suite (`plugins/riff/tests/e2e/player/`, Chromium, one retry): 168 pass, 10 are skipped, and 1 passes only on its retry. About seven minutes.

## Round 1: one list of the plugins

[Decision 1](decisions/0001-one-list-of-the-plugins.md), task 7. `readme-changelog.js`, `release-attest.test.js` and `extension-surface.test.js` read the plugins from `release-please-config.json`, and a test in `release-check.test.js` holds `plugins/`, `plugin-check.yml`, `.wp-env.json`, `sync-versions.sh`, `phpunit.xml.dist` and `permissions.spec.js` to it.

Checked: the workflow scripts' tests pass; `docs:changelog:check` reports the same six plugins as before; with one plugin taken out of each copy in turn, the new test fails, naming that copy.
