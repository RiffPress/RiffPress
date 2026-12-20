# Tasks

The pool of governance work. Each task names what has more than one owner or implementation today, and the one it should have. Paths are under `plugins/` unless they start elsewhere.

## Ready

| # | Task | Where | Check that holds it |
| --- | --- | --- | --- |
| 5 | The likes have one owner. `P.likes` and its index `likeSet` are two values, and every writer of the first must remember to rebuild the second (`state.md`, Likes). | `riff/assets/player/account.js` | the index is derived inside one setter |
| 6 | Every browser storage key the code uses is in `state.md`'s table, and every key there is used. | `docs/state.md`, a new `.github/scripts` test | the test |
| 9 | "Is a picture playing" has one answer, `P.isVideo()`. `playback.js` keeps a copy of the rule as `isVideoMode()`. | `riff/assets/player/playback.js` | the copy is deleted; `state.md` names `isVideo()` as the one answer |

## Pending a decision

These need a product decision, change public surface or stored data, or sit in files someone else is changing. They are not started.

| Task | Why it waits |
| --- | --- |
| Now Playing's open, sliding and closed states are three DOM flags that seven modules combine (`state.md`, Now Playing open). | The owner is `now-playing.js`, which `fix/pitch-fader-steps` is changing and `refactor/turntable-modules` set out to split. |
| The turntable's state is attributes on `#riff`, read by the stylesheet, the state machine and `deck-gl.js` at once (`state.md`, The turntable). | The same files, and the attributes are a contract with the stylesheet. |
| Browser storage keys use two prefixes, `riff:` and `riff-`, and carry no version. | Renaming one loses what every listener's browser has kept, unless each is migrated. |
| The retired `riff:turntable` key is never removed from a browser that has it. | Deleting a listener's stored data, however stale, is a decision. |
| Who is listening is polled twice, by the player (`together.js`) and by the Listen app (`app/together.js`). | One poll shared between a module of the player and one of the app changes the internal object the player hands the app; it needs a design. |
| The history is kept in three stores and a cookie (`state.md`, Likes, history). | Stored data on the device and the server. |
| Lyrics and chord charts have one editor, the Media Library field in wp-admin, so a site that keeps owners out of wp-admin, such as a hosted network, has none ([#969](https://github.com/RiffPress/RiffPress/issues/969)). | An owner-only editor in the Listen app is a new surface and public API: what it edits, who may, and through which REST route is a product decision. |

## Done

[progress.md](progress.md) says how each was checked.

| # | Task | Decision |
| --- | --- | --- |
| 1 | Browser storage is read and written only through the player's helpers. | [2](decisions/0002-storage-through-the-helpers.md) |
| 2 | The Listen app's `esc()` and `fmt()` are the player's. | [2](decisions/0002-storage-through-the-helpers.md) |
| 3 | `state.md` says what the code does. | none: a correction, in [progress.md](progress.md), round 3 |
| 4 | The volume slider and the mute button follow the element. | none: a fix, in [progress.md](progress.md), round 4 |
| 7 | The list of plugins has one source. | [1](decisions/0001-one-list-of-the-plugins.md) |

## Looked at, and already held

| What | What holds it |
| --- | --- |
| `riff-sing/assets/melody.js` and `midi.js` are copied into `riff-chimera/assets/`, as each plugin ships alone. | `.github/scripts/riff-chimera.test.js` fails when a copy differs. |
| The pre-commit hook and CI's docs job run the same checks. | `.github/scripts/pre-commit.test.js`. |
| Option and meta writes use plugin-owned prefixes or explicitly declared shared keys. | `.github/scripts/isolation.js`. |
