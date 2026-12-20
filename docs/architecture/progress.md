# Progress

What each round did, and how it was checked. The newest is last.

## The baseline

Taken on `main` at `33142644`, before any change, in a worktree with a site of its own.

- The pre-commit hook's static checks (lint, the generated references, the public surface, isolation, the types, the versions, the workflow scripts' tests): all pass.
- The Playwright player suite (`plugins/riff/tests/e2e/player/`, Chromium, one retry): 168 pass, 10 are skipped, and 1 passes only on its retry. About seven minutes.

## Round 1: one list of the plugins

[Decision 1](decisions/0001-one-list-of-the-plugins.md), task 7. `readme-changelog.js`, `release-attest.test.js` and `extension-surface.test.js` read the plugins from `release-please-config.json`, and a test in `release-check.test.js` holds `plugins/`, `plugin-check.yml`, `.wp-env.json`, `sync-versions.sh`, `phpunit.xml.dist` and `permissions.spec.js` to it.

Checked: the workflow scripts' tests pass; `docs:changelog:check` reports the same six plugins as before; with one plugin taken out of each copy in turn, the new test fails, naming that copy.

## Round 2: storage through the helpers, and one `esc()` and `fmt()`

[Decision 2](decisions/0002-storage-through-the-helpers.md). The five places that called `localStorage` and `sessionStorage` themselves use `read()`, `write()` and `drop()`, which now take the store by name and reach it inside their `try`, so `helpers.js` is the one file that names it; the Listen app's own `esc()` and `fmt()` are gone, and its helpers name the player's. The install card counts a visit only once the visit's mark is kept, as it did with a `try` of its own.

Checked: ESLint passes, and reports ten errors from the new rule against the code as it was; the Listen app's and the player's Playwright suites pass.

Two things a listener could notice, both fixes: a `'` in a name is escaped in markup the app writes, and a name holding `$&` or `$1` is announced as it is written. A third, where a site blocks storage outright: the player and the app no longer stop at the first storage call.

## Round 3: state.md against the code

Every claim in [state.md](../state.md) was read against the code by a reviewer with no part in the rounds above, and the ones that no longer held were corrected. No code changed.

- Fixed since they were written, and still listed as risks: the wake lock asking `P.mode` (it asks `P.isVideo()`), `riff.playing()` ignoring the cued needle ([#977](https://github.com/RiffPress/RiffPress/issues/977), closed: `P.playing()` is the one answer), `turn()` reading the last paint, and likes and history written as one value with no lock (each is a row of its own).
- Wrong or short: where the Listen app's URL arguments are defined, what `P.side` is, which modules read whether Now Playing is open, what writes `data-riff-cue`, which elements `deck-gl.js` lays out, and three URL arguments and one `template_include` filter that were not listed.
- Found: `playback.js` keeps a second copy of `isVideo()`'s rule ([task 9](tasks.md)).

Not checked, and left as written: the count of the turntable's closure variables, and what the `/tracks` route leaves out.

## Round 4: the volume follows the element

Task 4. A `volumechange` listener on the audio and the video element is the one writer of what the slider and the mute button show and of the saved level, and keeps the other element to the one that changed. The slider and the button only set the elements. The key stays `riff:volume`, and muting is still for the page only.

Checked: a Playwright test in `areas.spec.js` sets `volume` and `muted` on the audio element directly and expects the slider, its spoken value, the button, the video element and the saved level to follow; it fails with the fix reversed (the slider stays at 100) and passes with it. The volume test beside it passes unchanged.

Not done, from [#991](https://github.com/RiffPress/RiffPress/issues/991): the level and the mute saved together under a versioned key, which renames stored data.
