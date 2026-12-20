# 2. Browser storage goes through the player's helpers

## What was wrong

`read()`, `write()` and `drop()` in `plugins/riff/assets/player/helpers.js` are storage that never throws, and most of the player used them. Five places called `localStorage` and `sessionStorage` themselves, each inside a `try` of its own: the Listen app's start, its sidebar, its recent searches and its install card, and the player forgetting a saved queue. A sixth written without the `try` would break the app in a private window, and nothing would say so.

The Listen app's helpers also kept their own `esc()` and `fmt()` beside the player's. The app's `esc()` left `'` alone, and its `fmt()` handed the value to `String.replace()` as a pattern, so a playlist named `$&` was announced as `%s`.

## What was decided

- Riff's scripts name `localStorage` and `sessionStorage` only as the first argument of `read()`, `write()` and `drop()`. ESLint fails a member read off either (`no-restricted-syntax`, in `eslint.config.js`) anywhere under `plugins/riff/assets/` and `plugins/riff/features/` but the helpers themselves.
- `riff-app/helpers` has no function of its own. It names the player's helpers the app uses, so there is one `esc()` and one `fmt()`.

## What was not done

- The extensions (Riff Sing, Riff Chords) keep their own storage calls. An extension may import nothing of Riff's ([isolation.md](../../isolation.md)), and `read()` and `write()` are not on `window.riff`; making them public is a promise the two lines they would save don't justify.
- The keys are still named where they are used. One list of them is [task 6](../tasks.md).
