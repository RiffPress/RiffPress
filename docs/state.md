# State

Where Riff keeps what it knows, and which of it is implicit: state with no single owner, read back from somewhere it was only meant to be shown, or written by more than one hand. [player.md](player.md) explains the player's sections; `assets/player/state.js` is the one store the player's sections share (`P`), and "mutable state lives on `P`, never in a section's closure" is its rule.

Each entry gives where it is, what it means, and the risk: **high**, a listener can see the wrong thing or lose something; **medium**, correct today but only while every caller remembers a rule; **low**, contained in one place. Paths are under `plugins/`. When a change moves one of these into a single owner, update its entry here, or remove it.

## The player's facts, and their copies

### Playing

| Where | What | Risk |
| --- | --- | --- |
| `riff/assets/player/state.js` (`P.status()`, `P.playing()`) | The one answer: a track, and the needle cued (`P.held()`) or the element playing and not stopping. `paint()` (`paint.js`) drives `#riff[data-playing]`, the rows' and Up next's `data-playing`, the toggle's label and the Media Session's state from it. | |
| `riff/assets/riff.js` (`api.playing()`) | `P.playing()`. Riff Together, Riff Sing, Riff Chords and Riff Chimera read it. | low |
| `riff/assets/player/resume.js` (`save()`) | `playing` saved as `P.playing()`, so a cued needle is saved as playing. | low |
| `riff/assets/player/now-playing.js` (`turn()`) | Reads `data-riff-turning`, `data-riff-deck` and the cue (`held()`), the deck's own state rather than the last paint, to decide whether the platter starts at once. | low |
| `riff/assets/player/now-playing.js` | `data-riff-turning`, set on `playing`, cleared on `pause`. | low |

### Video or song

| Where | What | Risk |
| --- | --- | --- |
| `P.mode` (`state.js`) | The listener's choice, `song` or `video`; set back to `song` by each new track (`go()`, `playback.js`) and each new queue, held at `song` while a phone has the page in the background, and saved in `riff:state`. | |
| `P.alt` (`state.js`) | Another file the song plays from for now, `{ track, src, at, playing }`: written only by `source()` (`playback.js`, `window.riff.source()`), and set back to null by `start()` (a new track), `dismiss()` and the `error` handler (`media.js`). `songSrc()` (`media.js`) is the one reading of where the song plays from: `el()`, `srcFor()`, `foreign()` and the arm's `where()` (`now-playing.js`) ask it rather than `t.src`. `source()` and the `error` handler read `P.alt` themselves. | low: a reload resumes on the track's own file, as `save()` keeps the track and its time, never the element's file. |
| `P.isVideo()` (`media.js`) | Derived: the track is a video, or it has a video version and the choice is `video`. The one answer to "is a picture playing". | |
| `#riff[data-mode]` (`paint.js`) | `isVideo()`, painted. | low |
| `riff/assets/player/wake-lock.js` | Asks `P.isVideo()`, so a video block's own track (type `video`, mode `song`) keeps the screen on. | low |
| `state.js` (the badges), `paint.js` (captions) | Each tests `P.mode` with the track's own video. | low |
| `playback.js` (`isVideoMode()`) | A copy of `isVideo()`'s rule, which `source()` asks; the hand-off to audio in the background tests `P.mode`. | medium: two statements of one rule. |

### Now Playing open

| Where | What | Risk |
| --- | --- | --- |
| `.riff-np[hidden]`, `#riff.is-open`, `.riff-np.is-in` (`now-playing.js`) | Open, sliding away and closed, as three DOM flags every reader combines (`now-playing.js`, `registry.js`, `controls.js`, `keyboard.js`, `about.js`, `menu.js`, `wake-lock.js`, `level.js`, `deck-gl.js`). | **high**: no one value says which of the three it is. |
| `history.state.riff === 'open'` (`now-playing.js`) | Back closes it. `features/listen/app/views.js` spreads `history.state` into a view it pushes, so a view opened under Now Playing carries `riff: 'open'` too. | medium |
| `.riff-bar-info[aria-expanded]`, `.riff-np[aria-modal]` | ARIA, read back by `keyboard.js` to trap Tab. | low |
| `P.showing` (`now-playing.js`) | The view Now Playing shows, or showed last: it stays after it closes. | medium |
| `showing` in `riff-lyrics/assets/lyrics.js`, `riff-chords/assets/chords.js`, `riff-sing/assets/sing.js`, `riff-chimera/assets/chimera.js` | Each set only from `riff:view`; a script that starts after its view opened stays at false until it opens again. | low: they load with the page. |

### A panel open

| Where | What | Risk |
| --- | --- | --- |
| `P.panelOpen` (`registry.js`) | The panel's id. `P.side` is the `.riff-side` element it opens in. | |
| `.riff-side[hidden]`, `html.riff-panel-open`, each view's `hidden` | The same, painted. | low |
| `localStorage` `riff:panel` (`registry.js`) | The panel last chosen, reopened on the next page: absent for a listener who never chose, who has About in the Listen app (`Riff\About::opens()`, `P.data.panel`); `""` once they close one. Read before the first paint too (`Riff\About::held()`), to keep the panel's room. | low |
| `open` (`together.js`), `showing()` there | A copy for the Together panel. | low |

### Views docked in the sidebar

| Where | What | Risk |
| --- | --- | --- |
| `docked` (`registry.js`) | The sidebar views open in the Listen app's dock, any number of them. Not `P.panelOpen`: a docked view is not a panel. | |
| `[data-riff-dock-opens][aria-expanded]`, `.riff-dock-body[hidden]`, the bar button's `aria-pressed` | The same, painted. | low |
| Where a sidebar view's `[data-riff-panel]` is: under its row of the dock, or in `.riff-side` | Moved by `registry.js` (`rehome()`) as the stylesheet's `--riff-dock` says the sidebar comes or goes. | low |
| `localStorage` `riff:dock` (`registry.js`) | The sidebar views left open, docked or as a panel, opened again in the dock once each says it has something for the track. | low |
| The dock's node (`[data-riff-dock]`, `Registry::dock()`) | Drawn by the server in the sidebar, then kept, never taken out of the page, as `views.js` draws the sidebar again for each view. | **medium**: the one node in the sidebar the app must not replace; `views.js` (`sidebarAgain()`) keeps it. |

### The turntable

`now-playing.js` keeps the deck's state in attributes on `#riff`, with a `MutationObserver` driving the platter from three of them (`data-riff-turning`, `data-riff-coasting`, `data-riff-deck`): `data-riff-deck` (`out`, the record on the platter), `data-riff-cued` (`P.held()`, which `P.status()` reads to say Play or Pause), `data-riff-cue` (where a start or a stop has got to, written by `phase()` alone: `rest`, `cueing`, `hovering`, `down`, `playing`, `lifting`, which `level.js` reads to light its lamps only at `playing`), `data-riff-turning`, `data-riff-coasting`, `data-riff-arriving`, `data-riff-at`, `data-riff-format` (`7` or `12`, which sets the speed), `data-riff-turntable` (`off`), and `data-riff-down`, `data-riff-up` and `data-riff-held` on the arm; with about twenty-five closure variables and function properties (`turn.wait`, `halt.going`, `runout.until`, `deck.opening`) beside them, and `P.ramping`, a boolean, beside a closure `ramping`, a counter. `deck-gl.js`, which draws the deck in WebGL, owns none of it: it reads those attributes and the page's computed styles each frame, takes the arm's geometry from `P.arm`, the side's bands from `P.pressed` and the groove pointed at from `P.cueAt` (all three written by `now-playing.js`) the music's level from `P.loud` (written by `level.js`), and a side being turned over from `--riff-lift` and `--riff-turn`, which `now-playing.js` animates on `.riff-record` and nothing on the page draws, and writes `data-riff-gl`, which tells `riff.css` the canvas has drawn, and `data-riff-camera` (`across`, once the deck is laid where the eye sees it) and `data-riff-deck-box` (where the plinth is drawn) on its own canvas. It also writes an inline `transform` (and `transform-origin`) on `.riff-mount`, `.riff-cue`, `.riff-keys` and each of its keys (with a `filter` as a key goes down), laying the page's own controls where it draws them, `--riff-hit-x` and `--riff-hit-y` on each key and the pitch fader (how far each reaches past what is drawn of it), an inline `transform` on the pitch fader's range and its scale, each in its own plane, and `P.flat`, which `now-playing.js` reads to take a pointer back to the flat deck; it clears them when it stops drawing. It reads `data-riff-offered`, which `now-playing.js` sets on a control's reset key (`data-riff-reset`) while the control is off its `data-riff-default` and the listener is at it, and raises the key while it is there. **Medium**: that is a style the page's deck does not own, so `riff.css` must not set `transform` on any of them. Whether the deck can be drawn is `now-playing.js`'s (`drawable`, which `deck-gl.js` sets through `P.drawable()` when it refuses, gives up, or loses or gets back its context): where it can't, `data-riff-turntable` is `off` and Now Playing is the cover alone. When it stops drawing, for good or for a while, `deck-gl.js` writes why in `data-riff-gl-gone` (`lost`, `slow`, `build`, `forced`); a refusal before it starts (no hardware WebGL2, or a part of the deck missing) writes no reason. It does not judge a card slow through a change of record or side. **Medium**: the attributes are the CSS's and the state machine's at once, so a style change can change behaviour.

### Volume and mute

| Where | What | Risk |
| --- | --- | --- |
| `audio.volume`, `video.volume`, the slider, `localStorage` `riff:volume` (`seek.js`) | The level, a number from 0 to 1 as a string. The element owns it: the slider only sets the elements, and a `volumechange` listener writes the slider, its spoken value and the saved level, from whichever element changed, and keeps the other to it. | low |
| `audio.muted`, `video.muted`, the mute button's `aria-pressed` (`seek.js`) | Muted, kept for the page only. The button only sets the elements; the same `volumechange` listener writes `aria-pressed`, so a change made elsewhere (the system, a cast device, a script) moves the button too. | low |

### The queue

| Where | What | Risk |
| --- | --- | --- |
| `P.queue`, `P.order`, `P.pos` (`state.js`) | What plays, in play order, and where. | |
| `drawn` (`queue.js`) | The window of Up next drawn, compared to `P.order` by identity while `insert`, `reorder` and `remove` change `P.order` in place; `li[data-pos]` is read back for focus. | medium |
| `kept` (`resume.js`) | What was last saved, compared by identity and a joined order. | low |
| `rows.js` (`sameQueue()`) | The post's rows, compared to the queue by id each paint. | low |

### Likes, history, who is listening

| Where | What | Risk |
| --- | --- | --- |
| `P.likes`, `likeSet` (`account.js`) | The likes and an index of them; every writer of `P.likes` must call `indexLikes()`. | medium |
| `localStorage` `riff-likes`, the user meta `riff_likes`, a row each | A visitor's, and a signed-in listener's. Each tab keeps its own copy; on the server each like is a row of its own, so two at once both stay. | medium |
| `accountHistory` (`account.js`), `localStorage` `riff-history`, the user meta `riff_history` (a row each), the cookie `riff_history` | What was played, three stores and a hint the server reads for Home's room. | medium |
| `room`, `roomVersion` (`together.js`) and `version`, `listeners` (`features/listen/app/together.js`) | Who is listening, polled twice, by the player and the app. | medium |
| `following` (`together.js`) | Whether this tab follows someone: nothing on `P` says so. | medium |

## Browser storage

No key carries a version. A shape that changes is caught only by the reader's own checks.

| Key | Store | Shape | Risk |
| --- | --- | --- | --- |
| `riff:state` (`P.STATE`) | session | `{pos, more, mode, repeat, shuffle, at, playing}`, each field checked on read; also read inline by `Riff\About::held()` before the first paint | low |
| `riff:queue` (`P.QUEUE`) | session | `{queue: Track[], order, from, end}`, the tracks whole, signed addresses included | **medium**: a protected track's signed address expires (`Protect::TTL`), so `playback.js` asks `GET /riff/v1/tracks`, once, for the tracks from the one loading on whose addresses have less than an hour left, and the queue is written again. The track waits for the answer at most three seconds, then loads the address it has; the next track is asked for when the one playing is halfway through, and the queue when a tab left open comes back into sight. That route lists neither a video's own track nor, to a listener who can't upload, a file on a private or password-protected post, so those keep their old address, and play from it only while the listener's cookie lets them through. |
| `riff-history` | local | up to 30 `Track` objects, without `levels`, with `played` | low: kept for good, signed addresses included; a track played from it is signed again as it loads, as the queue's are. |
| `riff-pass` | session | the `riff-pass` the tab was opened with, a host's token | low: sent as X-Riff-Pass on Riff's own requests from the tab; Riff only hands it to `riff_may_play`. |
| `riff-likes` | local | `[{kind, id, at}]`, cleaned on read | low |
| `riff:volume` | local | `"0"`–`"1"` | low |
| `riff:captions` | local | `on`, `off` | low |
| `riff:panel` | local | a panel id, `""` for closed, absent for never chosen | low |
| `riff:dock` | local | sidebar view ids, separated by spaces | low |
| `riff-sidebar` | local | `full`, `mini`; also read inline by `templates/standalone.php` before the first paint | low |
| `riff-rack`, `riff-searches`, `riff-visits`, `riff-install-dismissed`, `riff-visit` (session) | | the Listen app's conveniences | low |
| `riff-chords:instrument`, `riff-sing-tolerance` | local | the extensions' | low |
| `riff:turntable` | local | retired (player.md), never removed | low |

The prefixes are mixed (`riff:` and `riff-`).

## State read back from the page

Besides the turntable and Now Playing above:

- `fig[data-riff-track]` and the Listen app's `data-riff-tracks`, `data-riff-ids`, `data-riff-places`, `data-riff-playlist` and `data-riff-more`: the server's JSON (less a track unliked in Your Library, which `hearts.js` takes out of `data-riff-tracks` in place) is what a press plays, until the view is fetched again; a playlist reordered from its menu is fetched again at once (`ctx.redraw()`), and plays its old order only until the answer comes. Low.
- `[data-riff-app][data-sidebar]` and the toggle's `aria-expanded`, read back to decide which way it folds. Low.
- `img[data-riff-missing]`: the address of a cover that did not load, set by `blank()` in `helpers.js`, which `covers()` calls when it swaps in the blank cover, and read by `cover()` (from `paint.js`) so painting the same track again does not ask for it again. A new address clears it; a reload asks once more. Low.
- `getComputedStyle()` custom properties as layout decisions: `--riff-np-covers`, `--riff-deck`, `--riff-deck-screen`, `--riff-deck-alone` (the deck with nothing else on the screen, which `immerse()` in `now-playing.js` keeps as a closure `alone` and hands `registry.js` as `P.deckAlone()`, so a panel put away for it is not reopened beside it), `--riff-plinth-edge`, `--riff-side-place`, `--riff-dock` (`registry.js`), and `--riff-frame`, which an inline script in `templates/standalone.php` copies to `html[data-riff-frame]`. By design, CSS decides the layout; `roomy.last` caches one read. Low.
- `aria-busy` and `aria-disabled` as guards against a second press while one is in flight. Low.

## URL arguments as state

- The Listen app's: `riff`, `riff_page`, `riff_from`, `riff_view`, `riff_album`, `riff_artist`, `riff_search`, `riff_playlist`, `riff_filter`, `riff_sort` (`class-app.php`, `class-browse.php`). They are the view's address, which is the point. The names reach `features/listen/app.js` as an object keyed by what each is for (`data-riff-browse`, read as `ctx.browse.view`, `.filter`, `.playlist`). Low.
- `riff_liked`: a visitor's likes, sent as an argument (up to 400) so the server can draw Liked songs; each like is a new address and a new entry in the app's cache. Medium.
- `riff_track` (`P.SHARED`): a shared link's track. Low.
- `riff-file`, `riff-expires`, `riff-sig`: a protected file's signed address (`class-protect.php`). See browser storage above.
- `riff_part` (`view`): the app's fetch of a view alone (`class-app.php`, `app/fetch.js`). Low.
- `riff-along`: a link to listen along with someone, read and taken out of the address by `riff.js`. Low.
- `riff-pass`: a host's pass, kept for the tab (browser storage above) and added to the links Share makes. Low.
- `riff_app` (`manifest`, `worker`), `riff-art`, `riff-share`, `riff_create_listen_page`: one-off. Low.

## Options and meta with more than one writer

| Key | Writers | Risk |
| --- | --- | --- |
| `_wp_attachment_metadata` | `class-transcode.php` (levels), `class-archives.php` (tags), `class-fields.php` (tag fields), `riff-lyrics` (`unsynchronised_lyric`), core | **medium**: each reads the array again just before it writes (`Tracks::update_metadata()`; Riff Lyrics does the same itself), changes its keys and writes it back, with no lock; two at the same moment can still lose one's key ([#978](https://github.com/RiffPress/RiffPress/issues/978)). `Catalog::on_metadata` re-files the track after each. |
| `_riff_video` | `class-media.php` (the Media Library), `class-fields.php` (DataViews), `class-import.php` | low: each sanitises on its own path. |
| `riff_likes`, `riff_history` (user meta, a row each) | `class-likes.php`; `class-likes-rest.php`'s `rest_forget()` deletes the history | low: each like or play is a row of its own, so two devices at once both stay; `tidy()` deletes only the rows it read. |
| `riff_protected_move_state`, `riff_protected_move_lock` | `class-protected-files.php` (the background pass), `class-protected-cli.php` | medium: the command clears the cursor before taking the lock; the stale-lock steal is a read then a write. |
| `riff_import_failed_{user}` (transient), `_riff_import_error` (attachment meta) | `class-import.php` (each zip import that fails, in WP-Cron, and the admin notice that shows and clears the transient); a host may write its own note beside the meta | low: the transient is read, changed and written with no lock, so two of one person's imports failing at once may lose one's notice; the reason stays on the attachment. |
| `riff_catalog_backfill`, `riff_catalog_backfill_from` | `class-catalog.php` (cron), `class-cli.php` (reset) | low |
| `riff_passkeys` and `riff_passkey_id` | `riff-sign-in/src/class-passkeys.php`, `class-sign-in.php` | medium: two copies of the same keys, kept in step by hand. |

## Static caches

| Where | What | Risk |
| --- | --- | --- |
| `Bindings::$read` (`class-bindings.php`) | Tracks read for block bindings; `flush()` runs on `clean_post_cache` and on any post meta change. | low: keyed by attachment and post only, so a process that switches user or site between renders is handed the first one's track. |
| `Protect::$songs`, `Protect::$playing` | Which songs a file is the video or stream of, which posts play a file; `forget()` runs on `clean_post_cache` and on a change to `_riff_video` or `_riff_stream`. | low: keyed by attachment only, so a switch of site is not seen, nor an author losing `edit_post`, until a post changes. |
| `Export::write()`'s `$statements` | The archive's prepared statements, by table, a local of the one call that writes it; dropped with its handle before the zip reads the database. | none: no static. |
| `UI::$eager`, `UI::$lead` | How many images load eagerly, counted down across every render in a request. | low |
| `Cache::$changed` (`class-cache.php`) | The sites whose posts or terms changed in this request; while one is set, `Cache` reads and writes the request's object cache, not its `riff_kept_*` transients, and `settle()` moves the `riff_changed` stamp again at shutdown. | low: a long process (WP-CLI, cron) that changes posts keeps to the object cache until it ends. |
| The rest (`Permissions`, `Extensions`, `Transcode`, `Cover`, `Art`, `Blocks_Source`, the extensions' REST controllers, and the per-request statics of `Registry`, `Rights`, `Sources`, `Media` and `Standalone`) | Keyed or per request. | low |
| JS: `cache` in `features/listen/app/fetch.js` | The last 30 REST answers the app fetched, for the session; `forget()`, after a like, a playlist change or an upload, clears them with the drawn views. | low |
| JS: `features` in `state.js` | A feature's module, and a failed import cached as nothing for good. | low |

## Hooks that depend on order

- Each extension registers on `plugins_loaded` at 5 and Riff boots at 10: an extension's `register()` must not touch what Riff's `boot()` makes.
- `riff_register`: Riff's own controls and views at 5, so a plugin at 10 can unregister them; the Together view registers at 10 (`features/listen/class-together.php`), so unregistering it takes a later priority.
- `riff_track`: `Protect::sign` at `PHP_INT_MAX`, so the address it signs is final; a filter there after it breaks protected playback.
- `template_include`: `Standalone::template` at 99, `App::part` at 100 (a view alone, for `riff_part`), Riff Sign In's at `PHP_INT_MAX`, which must win. `Standalone::strip` removes core's actions at core's own priorities (0, 1, 50); if core moves one, the removal silently stops.
- `parse_request` at 0 and `rest_authentication_errors` at 200 for a private site.
- In the player, `riff.js` assembles the sections in order with `Object.assign`; a later section returning a key an earlier one returned replaces it silently. `now-playing.js` listens for `ended` in the capture phase so it notes the end before `media.js` moves on.
