# Tasks

The pool of governance work. Each task names what has more than one owner or implementation today, and the one it should have. Paths are under `plugins/` unless they start elsewhere.

## Ready

| # | Task | Where | Check that holds it |
| --- | --- | --- | --- |
| 1 | Browser storage is read and written only through `read()`, `write()` and `drop()` in `riff/assets/player/helpers.js`. Five places call `localStorage` and `sessionStorage` themselves, each with its own `try`. | `riff/features/listen/app.js`, `app/install.js`, `app/sidebar.js`, `app/search.js`, `riff/assets/player/resume.js` | ESLint, `no-restricted-syntax` |
| 2 | The Listen app's `esc()` and `fmt()` are the player's. The app keeps weaker copies of both: its `esc()` leaves `'` alone and its `fmt()` fills one value. | `riff/features/listen/app/helpers.js` | ESLint, with task 1 |
| 3 | `state.md` says what the code does. Its wake lock entry describes a bug already fixed. | `docs/state.md` | none yet; see task 6 |
| 4 | The volume slider and the mute button follow the element. Nothing listens for `volumechange`, so a change made elsewhere leaves them behind (`state.md`, Volume and mute). | `riff/assets/player/seek.js` | a Playwright test |
| 5 | The likes have one owner. `P.likes` and its index `likeSet` are two values, and every writer of the first must remember to rebuild the second (`state.md`, Likes). | `riff/assets/player/account.js` | the index is derived inside one setter |
| 6 | Every browser storage key the code uses is in `state.md`'s table, and every key there is used. | `docs/state.md`, a new `.github/scripts` test | the test |
| 7 | The list of plugins has one source. It is written out in `readme-changelog.js`, `plugin-check.yml`, `sync-versions.sh`, `.wp-env.json` and `release-please-config.json`. | `.github/scripts`, `.github/workflows` | a test that each list is the folders under `plugins/` |
| 8 | `riff-sing/assets/melody.js` and `riff-chimera/assets/melody.js` are the same file twice. Each plugin ships alone and may import nothing of another's, so the copy is deliberate; nothing keeps the two the same. | `.github/scripts` | a test that they match |

## Pending a decision

These need a product decision, change public surface or stored data, or sit in files someone else is changing. They are not started.

| Task | Why it waits |
| --- | --- |
| `window.riff.playing()` and the painted `data-playing` disagree while the needle is cued ([#977](https://github.com/RiffPress/RiffPress/issues/977)). | `riff.playing()` is public surface that Riff Together, Riff Sing and Riff Chords read; which answer is right is a product decision. |
| Now Playing's open, sliding and closed states are three DOM flags that seven modules combine (`state.md`, Now Playing open). | The owner is `now-playing.js`, which `fix/pitch-fader-steps` is changing and `refactor/turntable-modules` set out to split. |
| The turntable's state is attributes on `#riff`, read by the stylesheet, the state machine and `deck-gl.js` at once (`state.md`, The turntable). | The same files, and the attributes are a contract with the stylesheet. |
| Browser storage keys use two prefixes, `riff:` and `riff-`, and carry no version. | Renaming one loses what every listener's browser has kept, unless each is migrated. |
| The retired `riff:turntable` key is never removed from a browser that has it. | Deleting a listener's stored data, however stale, is a decision. |
| Who is listening is polled twice, by the player (`together.js`) and by the Listen app (`app/together.js`). | One poll shared between a module of the player and one of the app changes the internal object the player hands the app; it needs a design. |
| The history is kept in three stores and a cookie (`state.md`, Likes, history). | Stored data on the device and the server. |

## Done

See [progress.md](progress.md).
