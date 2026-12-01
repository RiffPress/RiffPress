# Architecture governance

The working records of an ongoing pass to give each rule, fact and helper in Riff one owner, and to hold that with checks. They sit beside the maps the repository already keeps, and point at them instead of repeating them:

- [state.md](../state.md): where the player keeps what it knows, and which of it has more than one owner. It is the source of this pass's state tasks.
- [player.md](../player.md): the player's sections and its public behaviour.
- [isolation.md](../isolation.md): what each plugin may reach, checked by `.github/scripts/isolation.js`.
- [native.md](../native.md) and [deprecations.md](../deprecations.md): what Riff adds to WordPress, and what it is retiring.

## Here

- [tasks.md](tasks.md): the pool of work, ready, pending a decision, and done.
- [progress.md](progress.md): what each round did and how it was verified.
- [decisions/](decisions/): one record for each standard this pass sets.

## What a round has to do

1. Take a task whose callers have all been found.
2. Have a test that covers the behaviour before changing it.
3. Move every caller to the one implementation, and delete what it replaces, in the same commit.
4. Add the check that fails if the old way comes back.
5. Update `state.md` in the same commit when an owner moves.
6. Stand alone on `main`: the repository squash-merges and takes no stacked branches, so each commit must be one that can be picked into a pull request of its own.

## What it must not do

- Add a build step, or change what `plugins/riff/assets/` and `plugins/riff/features/` ship.
- Rename or remove public surface: a hook, a REST route or argument, a `window.riff` member, a documented CSS custom property, or anything an extension's `isolation.json` names.
- Rename stored data: an option, a meta key, or a browser storage key.
- Change the `#riff` data attributes, which the stylesheet and `deck-gl.js` read.

A task that needs one of those goes under Pending in [tasks.md](tasks.md).
