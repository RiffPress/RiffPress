# Changelog

## [6.21.2](https://github.com/RiffPress/RiffPress/compare/riff-v6.21.1...riff-v6.21.2) (2026-12-27)


### Bug Fixes

* a song's link to a protected file as its video or streaming version counts only when the song's author is the file's or may edit it ([#1186](https://github.com/RiffPress/RiffPress/issues/1186)) ([a7b4034](https://github.com/RiffPress/RiffPress/commit/a7b4034bdcc67d03492ca8c4ab84b1220bf0885c))
* **player:** the player takes a page's data, its own element, its tracks and the Listen app only from what WordPress printed ([#1185](https://github.com/RiffPress/RiffPress/issues/1185)) ([ea91f23](https://github.com/RiffPress/RiffPress/commit/ea91f233c6e4de4742771c6c57563a5823314ab1))

## [6.21.1](https://github.com/RiffPress/RiffPress/compare/riff-v6.21.0...riff-v6.21.1) (2026-12-20)


### Bug Fixes

* **player:** the drawn sleeve and the label's colour read a cover from a bucket that sends no Vary: Origin, where Chromium kept the page's own copy without its CORS header ([#1150](https://github.com/RiffPress/RiffPress/issues/1150)) ([3314264](https://github.com/RiffPress/RiffPress/commit/33142644786466d973f4d82ddc493e879fdf7ef9))
* **player:** the player plays where storage is blocked, and every storage call goes through read(), write() and drop() ([#1171](https://github.com/RiffPress/RiffPress/issues/1171)) ([f5acc9a](https://github.com/RiffPress/RiffPress/commit/f5acc9a701816aa6e8751ba91f05cc77a199d819))
* **player:** the volume slider and the mute button follow the element when something else changes it ([#1178](https://github.com/RiffPress/RiffPress/issues/1178)) ([1422290](https://github.com/RiffPress/RiffPress/commit/1422290965d5bafd869d198085092b3e975c87b8))

## [6.21.0](https://github.com/RiffPress/RiffPress/compare/riff-v6.20.2...riff-v6.21.0) (2026-11-15)


### Features

* **player:** the deck's pitch fader is a ridged cap in a recessed slot beside a printed scale, with a key by its zero that sends it back ([#1145](https://github.com/RiffPress/RiffPress/issues/1145)) ([2e8daa1](https://github.com/RiffPress/RiffPress/commit/2e8daa1babdbd40f249d51ab2d5bb1efa150562b))


### Bug Fixes

* **player:** every start on the deck goes through one cue, and the music is let go as the stylus lands ([#1146](https://github.com/RiffPress/RiffPress/issues/1146)) ([5a73033](https://github.com/RiffPress/RiffPress/commit/5a730332702b01fe4d331efa2df13c76f70daac6))

## [6.20.2](https://github.com/RiffPress/RiffPress/compare/riff-v6.20.1...riff-v6.20.2) (2026-11-15)


### Bug Fixes

* **player:** a dark sleeve on the drawn deck has no frame round it, the wall behind it unshaded ([#1139](https://github.com/RiffPress/RiffPress/issues/1139)) ([540845c](https://github.com/RiffPress/RiffPress/commit/540845caa9d4f6420a4644704337ddf305cfaf09))
* **player:** a side is turned over as a hand turns a record, lifted and turned about its diameter at its own size ([#1141](https://github.com/RiffPress/RiffPress/issues/1141)) ([4d3cb6e](https://github.com/RiffPress/RiffPress/commit/4d3cb6e202b9932ea4dee58d5d9f69f3ef8bc4cb))
* **player:** the arm waits on its rest, clear of the record, while a side is turned over, and lands as the new side starts ([#1144](https://github.com/RiffPress/RiffPress/issues/1144)) ([8eef17d](https://github.com/RiffPress/RiffPress/commit/8eef17d60d1b05792a2d129114051bd5e553f4bb))
* **player:** the deck's level lamps light for a track a reload brings back, and stay dark until the music sounds ([#1142](https://github.com/RiffPress/RiffPress/issues/1142)) ([83c8610](https://github.com/RiffPress/RiffPress/commit/83c86103436b36df2fccd89f471dc3fd859dac45))

## [6.20.1](https://github.com/RiffPress/RiffPress/compare/riff-v6.20.0...riff-v6.20.1) (2026-11-15)


### Bug Fixes

* **app:** the record's box casts no shadow over the drawn deck in the Listen app ([#1136](https://github.com/RiffPress/RiffPress/issues/1136)) ([9debc78](https://github.com/RiffPress/RiffPress/commit/9debc78c56a89bed31039ccfdd50cbf26d0c1bcc))

## [6.20.0](https://github.com/RiffPress/RiffPress/compare/riff-v6.19.2...riff-v6.20.0) (2026-11-15)


### Features

* **player:** the drawn deck's repeat key shows one legend, its label is set round the spindle, its sleeve stands whole, and its parts sit on the plinth under one lamp ([#1133](https://github.com/RiffPress/RiffPress/issues/1133)) ([f5dcdb4](https://github.com/RiffPress/RiffPress/commit/f5dcdb4947045aeae37f255787fad7700d9ebfff))

## [6.19.2](https://github.com/RiffPress/RiffPress/compare/riff-v6.19.1...riff-v6.19.2) (2026-11-15)


### Bug Fixes

* **release:** main's versions agree with the release manifest again, at 6.19.1 ([#1129](https://github.com/RiffPress/RiffPress/issues/1129)) ([91dabd5](https://github.com/RiffPress/RiffPress/commit/91dabd5c784d299ad22290616fd057d4d4a70a31))

## [6.19.1](https://github.com/RiffPress/RiffPress/compare/riff-v6.19.0...riff-v6.19.1) (2026-11-15)


### Bug Fixes

* **player:** the drawn sleeve shows a cover served from another origin wherever that origin allows CORS ([#1127](https://github.com/RiffPress/RiffPress/issues/1127)) ([5e739ff](https://github.com/RiffPress/RiffPress/commit/5e739ffbd76eb0862dfeada4a7648215d6c26d5a))

## [6.19.0](https://github.com/RiffPress/RiffPress/compare/riff-v6.18.1...riff-v6.19.0) (2026-11-15)


### Features

* **api:** every route is in the REST reference, internal ones marked, and CI holds the public surface to the last release's ([#1126](https://github.com/RiffPress/RiffPress/issues/1126)) ([2a39d62](https://github.com/RiffPress/RiffPress/commit/2a39d623792cbc00cecd32c00a195f8064bc93dc))
* **player:** everyone sees the deck from one low chair, the page's flat deck is never painted, and the arm moves as a turntable's does ([#1124](https://github.com/RiffPress/RiffPress/issues/1124)) ([a468560](https://github.com/RiffPress/RiffPress/commit/a468560631a8f05d1f92e33d607d7cdd6b85c3b9))
* **player:** everyone sees the deck from one low chair, the page's flat deck is never painted, and the arm moves as a turntable's does ([#1125](https://github.com/RiffPress/RiffPress/issues/1125)) ([a38c407](https://github.com/RiffPress/RiffPress/commit/a38c407bee0ff442eb32e41e80690af9be09856b))


### Bug Fixes

* **player:** a change of record or side is never judged a slow card, and a deck lost mid-change shows its record at rest ([#1120](https://github.com/RiffPress/RiffPress/issues/1120)) ([7e11676](https://github.com/RiffPress/RiffPress/commit/7e11676cba16c1bbb97994bcca303b7232f1c4a6))

## [6.18.1](https://github.com/RiffPress/RiffPress/compare/riff-v6.18.0...riff-v6.18.1) (2026-11-15)


### Bug Fixes

* **release:** main's versions agree with the release manifest again, at 6.18.0 ([#1118](https://github.com/RiffPress/RiffPress/issues/1118)) ([2bf2df8](https://github.com/RiffPress/RiffPress/commit/2bf2df8d784231a37273a126690538a9c8b6faec))

## [6.18.0](https://github.com/RiffPress/RiffPress/compare/riff-v6.17.6...riff-v6.18.0) (2026-11-15)


### Features

* **player:** the drawn deck is seen from a chair across the desk, with its sleeve on a ledge, and leans with the device ([#1113](https://github.com/RiffPress/RiffPress/issues/1113)) ([2042b44](https://github.com/RiffPress/RiffPress/commit/2042b44fef7c7bf7c4475fde473573ca0f3cd535))


### Bug Fixes

* **app:** a card's title wraps in full on the grid, and Recently played's keeps to one line ([#1115](https://github.com/RiffPress/RiffPress/issues/1115)) ([2bef300](https://github.com/RiffPress/RiffPress/commit/2bef3000365aed7dc32f6faac884b6e4a9511649))
* **release:** main's versions agree with the release manifest again, at 6.17.6 ([#1111](https://github.com/RiffPress/RiffPress/issues/1111)) ([50eab80](https://github.com/RiffPress/RiffPress/commit/50eab8065626be64d646e608f72eb89a138cc4bc))

## [6.17.6](https://github.com/RiffPress/RiffPress/compare/riff-v6.17.5...riff-v6.17.6) (2026-11-13)


### Bug Fixes

* **release:** main's versions agree with the release manifest again, at 6.17.5 ([#1109](https://github.com/RiffPress/RiffPress/issues/1109)) ([443ae8a](https://github.com/RiffPress/RiffPress/commit/443ae8a6d00eb44535afd4f2c5f28578ea2b7047))

## [6.17.5](https://github.com/RiffPress/RiffPress/compare/riff-v6.17.4...riff-v6.17.5) (2026-11-13)


### Bug Fixes

* Riff passes Plugin Check with nothing to report, and its readme discloses every outside request and names no other company ([#1107](https://github.com/RiffPress/RiffPress/issues/1107)) ([8f9a3df](https://github.com/RiffPress/RiffPress/commit/8f9a3dfb38d130af718f1a7db44a3ef7bf2d179b))

## [6.17.4](https://github.com/RiffPress/RiffPress/compare/riff-v6.17.3...riff-v6.17.4) (2026-11-13)


### Bug Fixes

* main's versions agree with the release manifest again ([#1104](https://github.com/RiffPress/RiffPress/issues/1104)) ([01ef6fd](https://github.com/RiffPress/RiffPress/commit/01ef6fd72b42ce5bf548be3f175fef68c77473e9))

## [6.17.3](https://github.com/RiffPress/RiffPress/compare/riff-v6.17.2...riff-v6.17.3) (2026-11-13)


### Bug Fixes

* **app:** the offer to keep the app is a quiet row at the end of the library, with the site's name and where it would live ([#1101](https://github.com/RiffPress/RiffPress/issues/1101)) ([2b26209](https://github.com/RiffPress/RiffPress/commit/2b262098d9f22085e5e66b6ea8d73843bd8caee0))
* CI is green again: the Rights meta test registers its keys, the albums route asks once whether any music has an end, and the tests expect the renamed Together and account menu ([#1097](https://github.com/RiffPress/RiffPress/issues/1097)) ([50fefed](https://github.com/RiffPress/RiffPress/commit/50fefed6527db7706c6140a6613eb1f372b7cc1e))

## [6.17.2](https://github.com/RiffPress/RiffPress/compare/riff-v6.17.1...riff-v6.17.2) (2026-11-13)


### Bug Fixes

* **listen:** a view change animates only the view, the app's fonts draw once, and the account menu, install card and Sign In sheet take the app's tokens ([#1095](https://github.com/RiffPress/RiffPress/issues/1095)) ([657630d](https://github.com/RiffPress/RiffPress/commit/657630d46a2081bbb0e9eb9056cd5255e4dedb6e))

## [6.17.1](https://github.com/RiffPress/RiffPress/compare/riff-v6.17.0...riff-v6.17.1) (2026-11-13)


### Bug Fixes

* two saves at once both keep, a sign-in link gets through a private site's gate, and a release with nothing downstream is not red ([#1093](https://github.com/RiffPress/RiffPress/issues/1093)) ([cd81bad](https://github.com/RiffPress/RiffPress/commit/cd81badf5829239d42b8ec6f983109d5972578fd))

## [6.17.0](https://github.com/RiffPress/RiffPress/compare/riff-v6.16.1...riff-v6.17.0) (2026-11-13)


### Features

* **riff:** a host can show listeners its own name and mark in place of Riff's, with riff_brand ([#1089](https://github.com/RiffPress/RiffPress/issues/1089)) ([567475c](https://github.com/RiffPress/RiffPress/commit/567475cad96e6e41bceebad245eb37751b88dff0))
* **rights:** an artist sets who holds their music's rights and its licence, and every play asks riff_may_play ([#1091](https://github.com/RiffPress/RiffPress/issues/1091)) ([7cfe71e](https://github.com/RiffPress/RiffPress/commit/7cfe71e8bbeaee263c16bed889fb50faa26b039f))

## [6.16.1](https://github.com/RiffPress/RiffPress/compare/riff-v6.16.0...riff-v6.16.1) (2026-11-13)


### Bug Fixes

* **import:** a zip that adds no song loses only its file, keeping its private attachment with why ([#1087](https://github.com/RiffPress/RiffPress/issues/1087)) ([67381b5](https://github.com/RiffPress/RiffPress/commit/67381b5161207063eb62d8f2c47d708deb433ce2))

## [6.16.0](https://github.com/RiffPress/RiffPress/compare/riff-v6.15.0...riff-v6.16.0) (2026-11-12)


### Features

* **share:** a link to a Riff previews large, with the site's name, a line about it and a card of its covers ([#1080](https://github.com/RiffPress/RiffPress/issues/1080)) ([440f390](https://github.com/RiffPress/RiffPress/commit/440f390ddc7994d8b37a1caa05639cd497b50088))
* **together:** a host can let signed-in users who don't belong to a site listen together there ([#1079](https://github.com/RiffPress/RiffPress/issues/1079)) ([a863aee](https://github.com/RiffPress/RiffPress/commit/a863aee3dff4253fcc9de891c968934bf9a7efcb))


### Bug Fixes

* **import:** a zip that fails to import loses only its file, keeping its attachment private with why ([#1084](https://github.com/RiffPress/RiffPress/issues/1084)) ([991c01a](https://github.com/RiffPress/RiffPress/commit/991c01a080da9819bdf738abdbf268ae5394bd43))
* **import:** an imported album's zip is removed once it's unpacked, so its tracks are only ever reachable as Protected; wp riff clean-zips removes the ones earlier versions kept ([#1082](https://github.com/RiffPress/RiffPress/issues/1082)) ([24688c5](https://github.com/RiffPress/RiffPress/commit/24688c56416e9acd05f0db781490e434ec221f6a))

## [6.15.0](https://github.com/RiffPress/RiffPress/compare/riff-v6.14.2...riff-v6.15.0) (2026-11-12)


### Features

* **together:** a plugin hears each share and leave, links a member to listen along, and adds listeners from other sites to Together ([#1077](https://github.com/RiffPress/RiffPress/issues/1077)) ([e029154](https://github.com/RiffPress/RiffPress/commit/e029154adbe799dad7e8f5306b4f6b9f77e1b5c5))

## [6.14.2](https://github.com/RiffPress/RiffPress/compare/riff-v6.14.1...riff-v6.14.2) (2026-11-12)


### Bug Fixes

* **listen:** Back, Forward, Home and search are one cluster in the middle of the strip ([#1069](https://github.com/RiffPress/RiffPress/issues/1069)) ([d78c289](https://github.com/RiffPress/RiffPress/commit/d78c2895c6a24109dcdd709e3f11054bf3072599))

## [6.14.1](https://github.com/RiffPress/RiffPress/compare/riff-v6.14.0...riff-v6.14.1) (2026-11-12)


### Bug Fixes

* **listen:** a refused upload's notice stays in sight beside an open panel, and the account menu test waits for the view it opens ([#1068](https://github.com/RiffPress/RiffPress/issues/1068)) ([2378838](https://github.com/RiffPress/RiffPress/commit/237883882973561d9382239ef164f8a5f98b86a0))
* **listen:** the whole head of the sidebar in the frame folds and opens it, not only the icon ([#1066](https://github.com/RiffPress/RiffPress/issues/1066)) ([afcacf7](https://github.com/RiffPress/RiffPress/commit/afcacf7aa472968ce5fb01ec57bd13f02bd751bf))
* main's checks pass again: uninstall removes what Riff keeps between requests, four tests wait for what they check, and the pre-commit hook runs what CI runs ([#1063](https://github.com/RiffPress/RiffPress/issues/1063)) ([2084fe7](https://github.com/RiffPress/RiffPress/commit/2084fe7411a56b1ebaeb7f7013486119bcf56d09))

## [6.14.0](https://github.com/RiffPress/RiffPress/compare/riff-v6.13.0...riff-v6.14.0) (2026-11-12)


### Features

* **chimera:** Riff Chimera sings from the panel beside the page, its heads drawn as large as the panel, and an open docked view no longer covers the sidebar ([#1059](https://github.com/RiffPress/RiffPress/issues/1059)) ([0545a83](https://github.com/RiffPress/RiffPress/commit/0545a83058b6f98f7ed399aa884b9bb47eec8bd5))
* **listen:** About, with its credits, is open beside the page by default, and its cover offers the deck full screen ([#1060](https://github.com/RiffPress/RiffPress/issues/1060)) ([03ddcde](https://github.com/RiffPress/RiffPress/commit/03ddcde2f163056d86e87f05c7f225d1af604dcd))

## [6.13.0](https://github.com/RiffPress/RiffPress/compare/riff-v6.12.0...riff-v6.13.0) (2026-11-12)


### Features

* **player:** the deck's lamps glow the display's amber, its strobe lamp is a turned and fluted knob, and its keys' legends share one line ([#1057](https://github.com/RiffPress/RiffPress/issues/1057)) ([5f1799d](https://github.com/RiffPress/RiffPress/commit/5f1799d7b1b41f96a4ab7285355166cbd0a91fe8))


### Bug Fixes

* **player:** the AudioContext and the WebGL deck start once nothing is moving, and a held-up frame no longer jumps the music's pitch ([#1053](https://github.com/RiffPress/RiffPress/issues/1053)) ([c10c6ec](https://github.com/RiffPress/RiffPress/commit/c10c6ecf887d6055b65229c10dc7989359a3994b))


### Performance Improvements

* **listen:** a view the app fetches is sent alone, tabs are fetched only when wanted, and catalog counts are kept without an object cache ([#1055](https://github.com/RiffPress/RiffPress/issues/1055)) ([614edfb](https://github.com/RiffPress/RiffPress/commit/614edfb800fb78098d7f56646b4ca2bcaf0a0399))

## [6.12.0](https://github.com/RiffPress/RiffPress/compare/riff-v6.11.0...riff-v6.12.0) (2026-11-12)


### Features

* **player:** a plugin's view can live in the Listen app's sidebar, and Riff Chimera sings from there ([#1051](https://github.com/RiffPress/RiffPress/issues/1051)) ([937c3ca](https://github.com/RiffPress/RiffPress/commit/937c3cae5e0e8aaa9d6b464e658999122cb078ab))


### Bug Fixes

* **listen:** an album's header sits square on its cover, with a longer title set smaller and its quieter lines readable on a light cover ([#1049](https://github.com/RiffPress/RiffPress/issues/1049)) ([c1e61f8](https://github.com/RiffPress/RiffPress/commit/c1e61f839953f7af4c4fe0d2359706f4ef927631))

## [6.11.0](https://github.com/RiffPress/RiffPress/compare/riff-v6.10.1...riff-v6.11.0) (2026-11-12)


### Features

* **sing:** a song can name its instrumental version, and Riff Chimera plays it in the recording's place while it sings ([#1045](https://github.com/RiffPress/RiffPress/issues/1045)) ([ecb88d5](https://github.com/RiffPress/RiffPress/commit/ecb88d5ddac71e0785afa6bee0f6126a081be576))

## [6.10.1](https://github.com/RiffPress/RiffPress/compare/riff-v6.10.0...riff-v6.10.1) (2026-11-12)


### Bug Fixes

* **chimera:** main's checks pass again with Riff Chimera, its dictionary vendored as plain text ([#1042](https://github.com/RiffPress/RiffPress/issues/1042)) ([34463fe](https://github.com/RiffPress/RiffPress/commit/34463fef9cad11bf37d4d710b91947340ffa0314))
* **player:** the deck is drawn in WebGL at every size, its keys along the front of a laptop's window ([#1043](https://github.com/RiffPress/RiffPress/issues/1043)) ([397b76c](https://github.com/RiffPress/RiffPress/commit/397b76c20b4e800f265a7ee9048ce1612c7d9993))

## [6.10.0](https://github.com/RiffPress/RiffPress/compare/riff-v6.9.0...riff-v6.10.0) (2026-11-11)


### Features

* Riff Chimera, an experimental view where CHIMERA's simulated voice sings the track's melody with the recording, a voice per singer ([#1040](https://github.com/RiffPress/RiffPress/issues/1040)) ([edd1471](https://github.com/RiffPress/RiffPress/commit/edd1471d98872ff76a5d8c50f471459155479320))

## [6.9.0](https://github.com/RiffPress/RiffPress/compare/riff-v6.8.0...riff-v6.9.0) (2026-11-11)


### Features

* **listen:** what visitors can't see is marked Private for those who can ([#1035](https://github.com/RiffPress/RiffPress/issues/1035)) ([da898f5](https://github.com/RiffPress/RiffPress/commit/da898f5b605250a0c4402715797e2d1588e0b7db))


### Bug Fixes

* **listen:** a cover that can't be shown is a blank record, never a broken image ([#1029](https://github.com/RiffPress/RiffPress/issues/1029)) ([6c6e6cc](https://github.com/RiffPress/RiffPress/commit/6c6e6cca3bec1e5eaa6b740eb23abff104da3547))
* **listen:** a private post or a draft opens and plays for whoever may read it ([#1034](https://github.com/RiffPress/RiffPress/issues/1034)) ([9efb6cf](https://github.com/RiffPress/RiffPress/commit/9efb6cfc98e1adfb864b7e340453ccd7fc7d477e))
* **listen:** the Private mark is an eye with a slash, hidden from others, not a blocked circle ([#1036](https://github.com/RiffPress/RiffPress/issues/1036)) ([fefe23f](https://github.com/RiffPress/RiffPress/commit/fefe23f3cc7330f5567e92aa81a6bb9f6e7c40c8))
* **player:** a pointer left on Now Playing's close button no longer keeps the bar and the switch over a video ([#1033](https://github.com/RiffPress/RiffPress/issues/1033)) ([e2c6cea](https://github.com/RiffPress/RiffPress/commit/e2c6ceaed43980fc415425ddd0826d7b7305b96e))
* **player:** the deck keeps its shape at every size, its controls on its plinth and none under 44px ([#1030](https://github.com/RiffPress/RiffPress/issues/1030)) ([e2cb8f6](https://github.com/RiffPress/RiffPress/commit/e2cb8f634007f08d24cc9f795d28b0313695e097))

## [6.8.0](https://github.com/RiffPress/RiffPress/compare/riff-v6.7.1...riff-v6.8.0) (2026-11-11)


### Features

* **import:** a host decides whether a zip uploaded to the Media Library imports privately, with riff_import_private ([#1020](https://github.com/RiffPress/RiffPress/issues/1020)) ([4cec215](https://github.com/RiffPress/RiffPress/commit/4cec215129c5cbd9ccd5afdc8e32075349d656d2))
* **player:** the turntable is all there is on the screen ([#1019](https://github.com/RiffPress/RiffPress/issues/1019)) ([b6315dd](https://github.com/RiffPress/RiffPress/commit/b6315dd732e3c6633768369d748720259cc26b04))


### Bug Fixes

* **first-run:** the notice's two actions are both core's buttons, and closing it is remembered ([#1016](https://github.com/RiffPress/RiffPress/issues/1016)) ([fc6d6a7](https://github.com/RiffPress/RiffPress/commit/fc6d6a7379991f8d3777edbbd5ae8788a26de014))
* **listen:** a private album's drawn cover is drawn for whoever may read it, and named without "Private:" ([#1025](https://github.com/RiffPress/RiffPress/issues/1025)) ([7982741](https://github.com/RiffPress/RiffPress/commit/7982741962c08e0391f5b2264546ce5fcd99fa98))
* **player:** a change of view no longer writes speed or pitch to the music playing ([#1021](https://github.com/RiffPress/RiffPress/issues/1021)) ([68afa40](https://github.com/RiffPress/RiffPress/commit/68afa402e66f69b82e7dc6d5a5691f3255d52f95))
* **player:** a queue picked up, or a track played again from Recently played, after its signed address ran out is signed again as it loads ([#1022](https://github.com/RiffPress/RiffPress/issues/1022)) ([dd8b10d](https://github.com/RiffPress/RiffPress/commit/dd8b10d80a78aff15244c3b6ac9ec6ce21528ffc))
* **riff:** a Playground link names its authors by display name only, with no email or login ([#1018](https://github.com/RiffPress/RiffPress/issues/1018)) ([b94d374](https://github.com/RiffPress/RiffPress/commit/b94d3741f9665f6709c8722d151de4ed68ef18b8))

## [6.7.1](https://github.com/RiffPress/RiffPress/compare/riff-v6.7.0...riff-v6.7.1) (2026-11-10)


### Bug Fixes

* **import:** a zip that a storage plugin keeps in object storage is brought to the server and imported ([#1012](https://github.com/RiffPress/RiffPress/issues/1012)) ([4610578](https://github.com/RiffPress/RiffPress/commit/4610578a469f2116600443a0902bca1a84f7bb35))
* **multisite:** a deleted site takes its protected files with it when a host keeps them outside uploads ([#1011](https://github.com/RiffPress/RiffPress/issues/1011)) ([4190e0b](https://github.com/RiffPress/RiffPress/commit/4190e0b8fbd0d1eb7c28c5279b3c0d5438f92cdc))

## [6.7.0](https://github.com/RiffPress/RiffPress/compare/riff-v6.6.0...riff-v6.7.0) (2026-11-10)


### Features

* **riff:** the deck is as large as the window allows, holds its scene while a new album arrives, and its keys spring and lean and its record sways in the light as real ones do ([#1009](https://github.com/RiffPress/RiffPress/issues/1009)) ([a11ba3e](https://github.com/RiffPress/RiffPress/commit/a11ba3e7fbac58f6a6c8bafe600b84c504e3b6e1))
* **riff:** the turntable is drawn lit in WebGL where a graphics card can, stands alone in a wide Now Playing with its own keys and display, and a press on the record puts the needle down there ([#1007](https://github.com/RiffPress/RiffPress/issues/1007)) ([6eddbd8](https://github.com/RiffPress/RiffPress/commit/6eddbd827fdb6ca706eb314c498b8a08a0f59885))


### Bug Fixes

* Bindings and Protect forget what they cached when a post or its meta changes, and Export keeps an archive's statements with its own handle ([#1005](https://github.com/RiffPress/RiffPress/issues/1005)) ([e086909](https://github.com/RiffPress/RiffPress/commit/e0869099bed7673aefeadb45a9fba37e7f168224))
* **listen:** an empty riff_profile_url hides Edit profile instead of printing a link that reloads the app ([#1002](https://github.com/RiffPress/RiffPress/issues/1002)) ([df7958f](https://github.com/RiffPress/RiffPress/commit/df7958fdb5ce6b1b422f5d6e334437e965017525))
* one answer to "is it playing", so the button, riff.playing() and the saved state agree while the needle is cued ([#1006](https://github.com/RiffPress/RiffPress/issues/1006)) ([132d58d](https://github.com/RiffPress/RiffPress/commit/132d58dc02ee499d38e96f0a87fb858f9d7a82af))

## [6.6.0](https://github.com/RiffPress/RiffPress/compare/riff-v6.5.0...riff-v6.6.0) (2026-11-09)


### Features

* **listen:** the app's fonts come with it, preloaded with the page and kept by a service worker for every launch after the first ([#990](https://github.com/RiffPress/RiffPress/issues/990)) ([fd28cdc](https://github.com/RiffPress/RiffPress/commit/fd28cdc8971ab6a55eb3d96ccf89fc7baaea242b))


### Bug Fixes

* **listen:** Inter and EB Garamond draw the Latin they are written in, with a fallback of each one's size ([#975](https://github.com/RiffPress/RiffPress/issues/975)) ([fa467d3](https://github.com/RiffPress/RiffPress/commit/fa467d3e0a1566b0cbb1480cf47f1cd7fe5ad4fb))
* **player:** a video on its own keeps the screen on while it plays, as a song's video does ([#986](https://github.com/RiffPress/RiffPress/issues/986)) ([3366bcd](https://github.com/RiffPress/RiffPress/commit/3366bcd3726e35a9c4f13fd55e5a4c0f35cddb9b))
* **riff:** deleting Riff removes its settings, listeners' choices and its hourly job, as isolation.json says ([#989](https://github.com/RiffPress/RiffPress/issues/989)) ([11e2502](https://github.com/RiffPress/RiffPress/commit/11e2502556f0023e346223e9997290e31c015a34))
* **riff:** Download your Riff holds protected files kept outside the web root ([#987](https://github.com/RiffPress/RiffPress/issues/987)) ([ec0ca29](https://github.com/RiffPress/RiffPress/commit/ec0ca29d3b24def71ad308dd2c05afddd1d7d768))
* **settings:** Settings › Riff says what Riff's background jobs and its protected folder setting are, so main's checks pass again ([#985](https://github.com/RiffPress/RiffPress/issues/985)) ([e257284](https://github.com/RiffPress/RiffPress/commit/e257284d6cbdd28cd824d0399b599b6f0f8d0f5c))

## [6.5.0](https://github.com/RiffPress/RiffPress/compare/riff-v6.4.0...riff-v6.5.0) (2026-11-08)


### Features

* a zip imports privately by default, each track Protected and its album's post private, and --no-private imports an artist's own releases ([#950](https://github.com/RiffPress/RiffPress/issues/950)) ([1eab560](https://github.com/RiffPress/RiffPress/commit/1eab560f22c367afd50c21e19fa763531889cc67))
* each plugin declares what it needs in isolation.json, and CI fails code that reaches past it ([#954](https://github.com/RiffPress/RiffPress/issues/954)) ([2f8ba39](https://github.com/RiffPress/RiffPress/commit/2f8ba39bfaaa3bfb2cf2fc445f84b737c691b888))
* experimental sandbox runs an untrusted extension's PHP in php-wasm, behind a bridge that grants only its manifest ([#957](https://github.com/RiffPress/RiffPress/issues/957)) ([0bcd173](https://github.com/RiffPress/RiffPress/commit/0bcd1735b1aa6330870a01ab8a0ad6facaa653c9))
* **player:** a site keeps the music playing across links on a block theme, from Settings &gt; Riff ([#945](https://github.com/RiffPress/RiffPress/issues/945)) ([90fb020](https://github.com/RiffPress/RiffPress/commit/90fb020ef2116efbbea7001084fee61e2a2facdc))
* **player:** the accent comes from the cover playing, muted to read on black, and the site's accent stands in for a grey one ([#952](https://github.com/RiffPress/RiffPress/issues/952)) ([557e798](https://github.com/RiffPress/RiffPress/commit/557e7989ed069c6dfbc2fd5ffd337473e3787723))
* **riff:** abilities for an owner and an assistant, offered over MCP through the MCP Adapter once the site turns it on ([#959](https://github.com/RiffPress/RiffPress/issues/959)) ([3feed2b](https://github.com/RiffPress/RiffPress/commit/3feed2b205941b27320d261d7154faf94f497fb7))
* **riff:** protected files can be kept outside the web root, moved there safely, with a check that warns when the server sends them ([#965](https://github.com/RiffPress/RiffPress/issues/965)) ([429f1bc](https://github.com/RiffPress/RiffPress/commit/429f1bc2f3ddbefc87756b184f8cc2ab9a796df1))
* **riff:** take my Riff with me, the whole site as one archive that boots in Playground ([#958](https://github.com/RiffPress/RiffPress/issues/958)) ([ee3b894](https://github.com/RiffPress/RiffPress/commit/ee3b8940811b52d2d3163e17b906caf9c555aa8d))
* **riff:** typed SDK generated from the code, and a post's blocks as a typed tree over REST ([#960](https://github.com/RiffPress/RiffPress/issues/960)) ([038924f](https://github.com/RiffPress/RiffPress/commit/038924fe661889ef32ca305709f7169651a6d8db))
* **settings:** Settings › Riff lists what each Riff plugin can do, in plain words from its isolation.json, and says it again when one is turned on ([#955](https://github.com/RiffPress/RiffPress/issues/955)) ([1bd4dac](https://github.com/RiffPress/RiffPress/commit/1bd4dac40c7a3bf85ca417ae2f0f9c2b33ca3d81))
* wp riff archive imports what the Library of Congress and Europeana publish for reuse, each item's own rights read and each track credited ([#951](https://github.com/RiffPress/RiffPress/issues/951)) ([e05c00f](https://github.com/RiffPress/RiffPress/commit/e05c00f013db70377786eca14689a71d654b51c2))


### Bug Fixes

* **listen:** a control in focus has one ring of Riff's own, so the round Home button's no longer runs off toward the search field ([#946](https://github.com/RiffPress/RiffPress/issues/946)) ([df2f17f](https://github.com/RiffPress/RiffPress/commit/df2f17fe8cf94886b9c058f014ab1e275b15b671))
* main's checks pass again after the drafts merged untested, each plugin declaring what they added and About crediting only a caption a file has ([#962](https://github.com/RiffPress/RiffPress/issues/962)) ([708dfac](https://github.com/RiffPress/RiffPress/commit/708dfac72716ed9483fb80dd127ce181c9643db1))
* **player:** the seek line is plain, with no filament, and the volume has a slot of its own beside its mute, never over the controls ([#956](https://github.com/RiffPress/RiffPress/issues/956)) ([ebb9de8](https://github.com/RiffPress/RiffPress/commit/ebb9de82e089e5e9b9aac830f3b30347c62e294b))

## [6.4.0](https://github.com/RiffPress/RiffPress/compare/riff-v6.3.0...riff-v6.4.0) (2026-11-08)


### Features

* **listen:** a site can open the Listen app at its own address, and a host can fit the app to it ([#936](https://github.com/RiffPress/RiffPress/issues/936)) ([25d3b33](https://github.com/RiffPress/RiffPress/commit/25d3b33213f9277b26f714280f03080094673bb1))

## [6.3.0](https://github.com/RiffPress/RiffPress/compare/riff-v6.2.3...riff-v6.3.0) (2026-11-07)


### Features

* **app:** someone who may upload adds music in the Listen app, by choosing or dropping it ([#924](https://github.com/RiffPress/RiffPress/issues/924)) ([ac03899](https://github.com/RiffPress/RiffPress/commit/ac038996a9c60c5bbfaf2ea841f13bc9b06d582a))
* **meters:** the VU meter and spectrum move to an experimental plugin, in a place Riff keeps under the turntable ([#927](https://github.com/RiffPress/RiffPress/issues/927)) ([3dd4c50](https://github.com/RiffPress/RiffPress/commit/3dd4c50de38d474a98d7a836de4277fe28bc7b17))
* **private:** a site can be private until its owner opens it, its audio and video with it ([#926](https://github.com/RiffPress/RiffPress/issues/926)) ([89c0956](https://github.com/RiffPress/RiffPress/commit/89c095621f769504152bfa7cf58523d59789d9b1))

## [6.2.3](https://github.com/RiffPress/RiffPress/compare/riff-v6.2.2...riff-v6.2.3) (2026-11-07)


### Bug Fixes

* **player:** a track in Up next is highlighted to the panel's edges, and the panel's words and art stand on one edge ([#923](https://github.com/RiffPress/RiffPress/issues/923)) ([299a8ee](https://github.com/RiffPress/RiffPress/commit/299a8ee8d2f0f3bf8e77985787aff5c2581e60b9))
* **player:** the record stops at the angle it stops at, and keeps it while Now Playing closes ([#920](https://github.com/RiffPress/RiffPress/issues/920)) ([0a00443](https://github.com/RiffPress/RiffPress/commit/0a00443f9a16c95d81a3af36018a5448958cbdc1))
* **player:** the sleeve Riff draws and the record on the turntable are one pressing ([#922](https://github.com/RiffPress/RiffPress/issues/922)) ([7da3ff9](https://github.com/RiffPress/RiffPress/commit/7da3ff94efc2976f0b71ce8c7e969d3922743000))

## [6.2.2](https://github.com/RiffPress/RiffPress/compare/riff-v6.2.1...riff-v6.2.2) (2026-11-07)


### Bug Fixes

* **player:** after a link the body's classes, the canonical address and the admin bar's edit links are the page's own ([#918](https://github.com/RiffPress/RiffPress/issues/918)) ([27ede2e](https://github.com/RiffPress/RiffPress/commit/27ede2e8528e7080dae4d224a529832caa25abb3))
* **player:** in the Listen app on a computer, a panel beside Now Playing stands from the window's top, with no black strip above it ([#917](https://github.com/RiffPress/RiffPress/issues/917)) ([be61ba0](https://github.com/RiffPress/RiffPress/commit/be61ba08b7e141f70c09606d1be376e0280d0ba9))

## [6.2.1](https://github.com/RiffPress/RiffPress/compare/riff-v6.2.0...riff-v6.2.1) (2026-11-07)


### Bug Fixes

* **protect:** a protected file on no post goes only to who may edit it or read a post by someone who may ([#913](https://github.com/RiffPress/RiffPress/issues/913)) ([2f3ee6e](https://github.com/RiffPress/RiffPress/commit/2f3ee6efa6ceef6152ca6e2076af79b29408516d))

## [6.2.0](https://github.com/RiffPress/RiffPress/compare/riff-v6.1.2...riff-v6.2.0) (2026-11-07)


### Features

* **player:** Riff's icons are WordPress's own, with the few it lacks drawn to match ([#909](https://github.com/RiffPress/RiffPress/issues/909)) ([69e11e1](https://github.com/RiffPress/RiffPress/commit/69e11e1a96dd96b58d6951391900c4172dabdb1e))


### Bug Fixes

* Riff is ready to submit to WordPress.org, named for its slug, with a readme that says what browsers do across a link ([#907](https://github.com/RiffPress/RiffPress/issues/907)) ([8f70580](https://github.com/RiffPress/RiffPress/commit/8f705806fccab8ec662707d697ed1b807959b9af))
* Riff Music Player keeps its full name, since Plugin Check wants five letters to make a slug from ([#911](https://github.com/RiffPress/RiffPress/issues/911)) ([18b9cb2](https://github.com/RiffPress/RiffPress/commit/18b9cb28b26c40e0c24d67e286f58c54630b6ae6))

## [6.1.2](https://github.com/RiffPress/RiffPress/compare/riff-v6.1.1...riff-v6.1.2) (2026-11-06)


### Bug Fixes

* **player:** a song playing as its video leaves its format and bit rate out of the badges, and the switch and the bar fade while a video plays untouched ([#902](https://github.com/RiffPress/RiffPress/issues/902)) ([fa9a763](https://github.com/RiffPress/RiffPress/commit/fa9a763c6bdde8d06e789917dbaf14482a5df0a5))
* **player:** About shows all of a track at once beside the album, leaving the cover to the stage ([#903](https://github.com/RiffPress/RiffPress/issues/903)) ([672b0ee](https://github.com/RiffPress/RiffPress/commit/672b0ee5e0f6001417be6b7baa112759723cc7c3))
* **player:** in the Listen app on a computer, a panel beside Now Playing carries on its wash instead of standing on black ([#905](https://github.com/RiffPress/RiffPress/issues/905)) ([6226f18](https://github.com/RiffPress/RiffPress/commit/6226f1818cb83cf14a374cb772ddd53d4080add4))
* **player:** the bar's transport stays in the middle from track to track, and the volume's slider opens over the bar instead of taking room in it ([#906](https://github.com/RiffPress/RiffPress/issues/906)) ([805e0cb](https://github.com/RiffPress/RiffPress/commit/805e0cbc7cf9b8f5eeae1f50c39e060bc6ad56f4))

## [6.1.1](https://github.com/RiffPress/RiffPress/compare/riff-v6.1.0...riff-v6.1.1) (2026-11-05)


### Bug Fixes

* **fixtures:** the demo ships no made-up video, and tests that need one use the test pattern ([#898](https://github.com/RiffPress/RiffPress/issues/898)) ([d947479](https://github.com/RiffPress/RiffPress/commit/d94747931c27997c01688ed9abd95e2e1e130319))
* **player:** a phone on its side sees the turntable to its edges, not the theme's white in the margins Safari leaves ([#899](https://github.com/RiffPress/RiffPress/issues/899)) ([d272abe](https://github.com/RiffPress/RiffPress/commit/d272abe91ca314fff116c7a94f644146a0c77cbc))
* **player:** a press on the bar opens Now Playing, and the album's button in the bar is gone ([#883](https://github.com/RiffPress/RiffPress/issues/883)) ([c481e78](https://github.com/RiffPress/RiffPress/commit/c481e788feca572ad853d7f35267ac085b51ad71))
* **player:** a site that leaves client navigation off keeps its pages streamed ([#894](https://github.com/RiffPress/RiffPress/issues/894)) ([5eca297](https://github.com/RiffPress/RiffPress/commit/5eca297699a1bccfc654fca5ae0ab4b40e456670))
* **player:** a song plays as the song, its video version one press away for that song only, and a video on its own opens as the video ([#897](https://github.com/RiffPress/RiffPress/issues/897)) ([ecc3b63](https://github.com/RiffPress/RiffPress/commit/ecc3b63e583324ee3726013f0e2af7abab0f9283))
* **player:** a tap, a long-press or a double-click on a button never selects its label, while rows, lyrics and chord charts still select ([#882](https://github.com/RiffPress/RiffPress/issues/882)) ([d5f6606](https://github.com/RiffPress/RiffPress/commit/d5f660666f52be3f209e4235ce839db8a4ee7802))
* **player:** each playlist item keeps its own track, and a locked one stays listed, when core leaves out an item with no file ([#895](https://github.com/RiffPress/RiffPress/issues/895)) ([32347b0](https://github.com/RiffPress/RiffPress/commit/32347b0f49875fce61dc246d8b19f0bbed64d9fb))
* **player:** Now Playing on a phone never cuts a name short, its views' buttons are a light row of icons, and on its side shuffle and repeat move to Up next ([#900](https://github.com/RiffPress/RiffPress/issues/900)) ([ef9d17a](https://github.com/RiffPress/RiffPress/commit/ef9d17acd995cf3f833a880a934569e3eae49242))
* **player:** the turntable bends every song, its platter and arm keep the music's speed, and the arm lifts and lowers as a cue lever does ([#885](https://github.com/RiffPress/RiffPress/issues/885)) ([be2e5e4](https://github.com/RiffPress/RiffPress/commit/be2e5e449deccba37563becec2966aec6a2f0fa3))
* **player:** while Now Playing is open the page reaches a phone's edges, so no theme colour shows beside the turntable ([#901](https://github.com/RiffPress/RiffPress/issues/901)) ([9c11ef6](https://github.com/RiffPress/RiffPress/commit/9c11ef6ca3ea753ebbd2c77a879a0f552c30cf46))

## [6.1.0](https://github.com/RiffPress/RiffPress/compare/riff-v6.0.1...riff-v6.1.0) (2026-11-04)


### Features

* **player:** Now Playing's album is the cover where it is upright and the turntable where it is wide, one view with one button ([#875](https://github.com/RiffPress/RiffPress/issues/875)) ([d07506d](https://github.com/RiffPress/RiffPress/commit/d07506d2dbb6529fd46a2674e3fd64dc5102e407))

## [6.0.1](https://github.com/RiffPress/RiffPress/compare/riff-v6.0.0...riff-v6.0.1) (2026-11-03)


### Bug Fixes

* **player:** a view's button shows only for a track it has something for, and an open view gives way to one without ([#873](https://github.com/RiffPress/RiffPress/issues/873)) ([33d83b2](https://github.com/RiffPress/RiffPress/commit/33d83b2bb1e4b34d06ce488e03e3a214d06fa6c5))
* **player:** the turntable's needle drops onto the record when its view opens as the music starts ([#872](https://github.com/RiffPress/RiffPress/issues/872)) ([54748a0](https://github.com/RiffPress/RiffPress/commit/54748a035a49ccbd0dd5e9661a74d73a7b487dc4))

## [6.0.0](https://github.com/RiffPress/RiffPress/compare/riff-v5.9.0...riff-v6.0.0) (2026-11-03)


### ⚠ BREAKING CHANGES

* Riff drops its desktop app, and the Listen app installed from the browser is its one app ([#865](https://github.com/RiffPress/RiffPress/issues/865))

### Features

* Riff drops its desktop app, and the Listen app installed from the browser is its one app ([#865](https://github.com/RiffPress/RiffPress/issues/865)) ([f870eda](https://github.com/RiffPress/RiffPress/commit/f870eda798843d09caceed9a6c976c207bf30c29))


### Bug Fixes

* **app:** standalone mode is laid out as sidebar, rail or tabs from one choice in its stylesheet, and the desktop frame shows where it is sidebar rather than wherever there is a mouse ([#858](https://github.com/RiffPress/RiffPress/issues/858)) ([28cb4f0](https://github.com/RiffPress/RiffPress/commit/28cb4f0897a054df038e90607d4882b69fcdb403))
* **player:** a song pressed in a list that opens as its video opens Now Playing on the picture and plays ([#859](https://github.com/RiffPress/RiffPress/issues/859)) ([f16aa4b](https://github.com/RiffPress/RiffPress/commit/f16aa4b0c9880a4dd6193c441cdf2a95d6f0db93))
* **player:** Go to post opens a new window in the desktop app and the installed Listen app ([#860](https://github.com/RiffPress/RiffPress/issues/860)) ([5226ccf](https://github.com/RiffPress/RiffPress/commit/5226ccfd23e6c05d288255e85b0f6302714e2d04))

## [5.9.0](https://github.com/RiffPress/RiffPress/compare/riff-v5.8.0...riff-v5.9.0) (2026-11-03)


### Features

* a zip of an album imports as its folder does, from wp riff import or uploaded to the Media Library ([#833](https://github.com/RiffPress/RiffPress/issues/833)) ([7847d73](https://github.com/RiffPress/RiffPress/commit/7847d73d66515f3200de01f38f5c9f58ced7072a))
* **chords:** keys for the loop, the speed and transpose, A, S and F, D and U, while the Chords view shows a chart ([#849](https://github.com/RiffPress/RiffPress/issues/849)) ([9fe8131](https://github.com/RiffPress/RiffPress/commit/9fe81310bd5961de8c20e4c126935aa2fe9af3b5))
* **player:** a plugin adds its own items to the track menu with the riff.menu filter ([#831](https://github.com/RiffPress/RiffPress/issues/831)) ([566f6a9](https://github.com/RiffPress/RiffPress/commit/566f6a91c0a30e4d4860c16dba9c0f3b1eeef200))
* **player:** a plugin adds its own keyboard shortcuts with riff_register_shortcut() and window.riff.shortcut(), which follow Riff's single-key rules ([#838](https://github.com/RiffPress/RiffPress/issues/838)) ([e393623](https://github.com/RiffPress/RiffPress/commit/e393623bf964371dd5502e21524dfcf1915c6b5b))
* **player:** an about panel beside the page shows the track playing, its artist and album linked to their pages and the credits its file's tags carry, and a plugin adds a section to it with riff_about_sections ([#799](https://github.com/RiffPress/RiffPress/issues/799)) ([9b430a8](https://github.com/RiffPress/RiffPress/commit/9b430a83f86529fa921ced219cb64ab2cfe26cb1))
* **player:** the turntable presses discs from the tags, cuts grooves from the loudness, clicks in the run-out, and has a VU meter and a spectrum ([#797](https://github.com/RiffPress/RiffPress/issues/797)) ([94e5565](https://github.com/RiffPress/RiffPress/commit/94e5565362db59bc44d5f00c6eb69418d554e0a3))
* **site:** the developer reference moves to developer.riffpress.com, and its old addresses on riffpress.com redirect there ([#800](https://github.com/RiffPress/RiffPress/issues/800)) ([3e5f6d6](https://github.com/RiffPress/RiffPress/commit/3e5f6d6ebfd366048931fdfd735eb4b3e439a416))


### Bug Fixes

* an uploaded zip's albums are its uploader's own, it changes no video they can't edit, and a zip ZipArchive can't read whole is refused rather than inflated by PclZip ([#844](https://github.com/RiffPress/RiffPress/issues/844)) ([bf0b38d](https://github.com/RiffPress/RiffPress/commit/bf0b38d17fbd59992d22ea869eb6065d6fa6d2d7))
* **app:** a narrow window with a mouse, as a car's screen is, keeps the touch layout without the desktop frame laid over it ([#854](https://github.com/RiffPress/RiffPress/issues/854)) ([49cd3cd](https://github.com/RiffPress/RiffPress/commit/49cd3cd19e1ea17cd669cb54b8ae3b1d3d496681))
* **listen:** a header without a cover, as the Tracks view's, starts at the top and lines up with Play and the list, and a stacked cover is half the page wide ([#829](https://github.com/RiffPress/RiffPress/issues/829)) ([6c5bc42](https://github.com/RiffPress/RiffPress/commit/6c5bc420021304b14421a4aba7bc7ccf2336e0ed))
* **listen:** an album, artist or playlist header too narrow for its title beside the cover stacks them, and its cover is sized to the page as its title is ([#828](https://github.com/RiffPress/RiffPress/issues/828)) ([e7ae786](https://github.com/RiffPress/RiffPress/commit/e7ae7868daf996a3c83e3407bd949ceedffd9c82))
* **listen:** an album's title is sized to its header, so it stays whole when Up next or About narrows the page ([#826](https://github.com/RiffPress/RiffPress/issues/826)) ([866f75a](https://github.com/RiffPress/RiffPress/commit/866f75a21481c072fce3d9efef19b0ca89ea8711))
* **listen:** on a computer, a panel that leaves the page too little room beside the library folds the library to its rail, so an album's rows keep their titles ([#835](https://github.com/RiffPress/RiffPress/issues/835)) ([15a1186](https://github.com/RiffPress/RiffPress/commit/15a11861922e559fb47b20206a1662da97394574))
* **player:** a mark typed with AltGr, as [ on a German keyboard, reaches a plugin's shortcut ([#841](https://github.com/RiffPress/RiffPress/issues/841)) ([b6a2134](https://github.com/RiffPress/RiffPress/commit/b6a21343d328531bf6918e7886d391ce1174c661))
* **player:** a track menu first opened before anything played still answers in Up next on a phone ([#847](https://github.com/RiffPress/RiffPress/issues/847)) ([aca9b93](https://github.com/RiffPress/RiffPress/commit/aca9b93489fdbb1d15b68e66166d2b78e220b3e3))

## [5.8.0](https://github.com/RiffPress/RiffPress/compare/riff-v5.7.0...riff-v5.8.0) (2026-11-02)


### Features

* a track says which disc of a set it is on, from the file's tags ([#785](https://github.com/RiffPress/RiffPress/issues/785)) ([83257cc](https://github.com/RiffPress/RiffPress/commit/83257cc637dd25d3f8284865268f42dd2c472d3b))
* **app:** on a computer the strip across the top has back and forward at its left end, Home and search centred as one group and who is listening at its right, reached by the keyboard in that order ([#763](https://github.com/RiffPress/RiffPress/issues/763)) ([0584f52](https://github.com/RiffPress/RiffPress/commit/0584f5214248828579b730a978a16bb75d34b583))
* **extensions:** Riff ships the plugins its manifest names inside itself, each turned on or off from Settings › Riff ([#770](https://github.com/RiffPress/RiffPress/issues/770)) ([cccbfe6](https://github.com/RiffPress/RiffPress/commit/cccbfe6d573997ddcf4e5d5a461382b3cf42934b))
* **player:** a track's … menu offers to listen along with whoever else is playing it ([#793](https://github.com/RiffPress/RiffPress/issues/793)) ([9e6e14f](https://github.com/RiffPress/RiffPress/commit/9e6e14f3f712cad874cab003809bfd2aa4ca33ed))
* **player:** follow another listener, in time with them, and share what you play only if you choose ([#768](https://github.com/RiffPress/RiffPress/issues/768)) ([5b3e2f5](https://github.com/RiffPress/RiffPress/commit/5b3e2f5819883a30d440e2c6d7b8abe7ab91e59f))
* **player:** Now Playing is a view at a time and the bar's controls and views are registered on the server; Lyrics, Sing and Chords are views, Up next and Together are panels, and the tabs are gone ([#794](https://github.com/RiffPress/RiffPress/issues/794)) ([8e083ce](https://github.com/RiffPress/RiffPress/commit/8e083ced4ea929ad4bf9005598e6a1edcdc34d2c))
* **player:** the turntable's arm is set up by Baerwald alignment, and its platter, record and arm move by their physics ([#786](https://github.com/RiffPress/RiffPress/issues/786)) ([b16cb73](https://github.com/RiffPress/RiffPress/commit/b16cb73c50a6ea0cc1ed7b915e9afca9fabe6331))
* **player:** Together in Now Playing lists who is in the session, with Leave, and an album's page shows who is playing from it ([#783](https://github.com/RiffPress/RiffPress/issues/783)) ([d7e4507](https://github.com/RiffPress/RiffPress/commit/d7e45075899bbbeebfc9742fbc18a424c91bbb7e))
* Riff Chords, a chord chart that follows the song, with practice controls to slow it down, loop a part, transpose and set a capo ([#787](https://github.com/RiffPress/RiffPress/issues/787)) ([1d0f16b](https://github.com/RiffPress/RiffPress/commit/1d0f16ba519ed5c1486bb9cd8d05e26c535b7243))
* Riff Sing: sing along with the melody in Now Playing, scored by pitch from a microphone or a MIDI instrument ([#788](https://github.com/RiffPress/RiffPress/issues/788)) ([a649855](https://github.com/RiffPress/RiffPress/commit/a649855959bd3717ff7b0a7144ca9caa9b3eeb28))


### Bug Fixes

* **player:** a row, an Up next item, the bar's track and the Up next handle are named by the words they show ([#780](https://github.com/RiffPress/RiffPress/issues/780)) ([391bc25](https://github.com/RiffPress/RiffPress/commit/391bc25ecfa140bae47fe90a39bc53b1bb110416))
* **sign-in:** the PHP suite runs to its end, and Site Health on a network no longer mistakes WordPress's own mail tidying for a mail service ([#766](https://github.com/RiffPress/RiffPress/issues/766)) ([b8c1fd6](https://github.com/RiffPress/RiffPress/commit/b8c1fd6199daf48a5c7ec156d0279f3ab62a16e3))
* **together:** a scene finds the track it names, and a follower who starts behind the host catches up ([#792](https://github.com/RiffPress/RiffPress/issues/792)) ([602d06c](https://github.com/RiffPress/RiffPress/commit/602d06c482047686571cdfcbf2d2eeeb235bfdb9))


### Performance Improvements

* a library of tens of thousands of tracks loads, lists, plays and imports at the pace of a small one ([#765](https://github.com/RiffPress/RiffPress/issues/765)) ([fa0a5f7](https://github.com/RiffPress/RiffPress/commit/fa0a5f7b7d4dd79057d95186da9c9c6e8bff266a))
* **app:** a first visit to a Listen page loads the app in one wave, and the quality capsule is lit ([#767](https://github.com/RiffPress/RiffPress/issues/767)) ([71e994e](https://github.com/RiffPress/RiffPress/commit/71e994eff8cd26dc682167f45401a7f958ddeb01))
* **player:** the turntable's moving parts no longer give Up next layers of its own, and the filament rests while nothing it lights is in sight ([#782](https://github.com/RiffPress/RiffPress/issues/782)) ([5e1239b](https://github.com/RiffPress/RiffPress/commit/5e1239bde46768670960a5f2534bbb80d73456b4))

## [5.7.0](https://github.com/RiffPress/RiffPress/compare/riff-v5.6.1...riff-v5.7.0) (2026-10-30)


### Features

* **player:** an album's artist opens their page from the album's header ([#755](https://github.com/RiffPress/RiffPress/issues/755)) ([dc12780](https://github.com/RiffPress/RiffPress/commit/dc127804be1046665782213149541e8a40f6ad39))
* **player:** with the Presence API active, a signed-in listener sees who else is playing what under Listening now, and can listen along ([#753](https://github.com/RiffPress/RiffPress/issues/753)) ([099f8e7](https://github.com/RiffPress/RiffPress/commit/099f8e76ca2f83bb7edbfc48b04de067b42f4fc7))
* **sign-in:** listeners can stay in the player, with their profile but no dashboard, toolbar or wp-login.php registration form ([#752](https://github.com/RiffPress/RiffPress/issues/752)) ([23fb7a6](https://github.com/RiffPress/RiffPress/commit/23fb7a6b06ea2b46622ac9cba6630978c09dff0b))


### Bug Fixes

* **app:** on a phone, an artist without a picture shows their initial, the tabs and status bar keep the page from showing past them, a phone on its side is laid out as one at any width, and the install card says why in a phone's terms ([#762](https://github.com/RiffPress/RiffPress/issues/762)) ([7566203](https://github.com/RiffPress/RiffPress/commit/7566203e788c816aa01750abd54bf660e5bbf096))
* **media:** a track's edit screen no longer splits an artist or album with a comma in its name into two ([#756](https://github.com/RiffPress/RiffPress/issues/756)) ([aa645be](https://github.com/RiffPress/RiffPress/commit/aa645be24cbbd1d828644029bf5ede2e9965063f))
* **player:** Jump back in no longer shows the Listen page as a post with nothing in it ([#760](https://github.com/RiffPress/RiffPress/issues/760)) ([f9bd891](https://github.com/RiffPress/RiffPress/commit/f9bd891d9146439753ff7bebd6c362ce0a7a1adc))


### Performance Improvements

* **player:** a deploy that leaves the drawing code alone keeps every drawn cover's address, so covers stay cached ([#757](https://github.com/RiffPress/RiffPress/issues/757)) ([a87fa8b](https://github.com/RiffPress/RiffPress/commit/a87fa8b0ac47a68cddeca8a752ff6c42187aa3dd))
* **player:** a drawn cover is kept as a file in uploads once drawn, so pages link to it and it no longer starts WordPress for each request ([#761](https://github.com/RiffPress/RiffPress/issues/761)) ([2f898f8](https://github.com/RiffPress/RiffPress/commit/2f898f8f3d62fbdd3a2624204757bee89cacbe1c))

## [5.6.1](https://github.com/RiffPress/RiffPress/compare/riff-v5.6.0...riff-v5.6.1) (2026-10-29)


### Bug Fixes

* **media:** FLAC, Ogg and M4A files keep their tags, so the catalog files them by artist and album ([#748](https://github.com/RiffPress/RiffPress/issues/748)) ([bdad10a](https://github.com/RiffPress/RiffPress/commit/bdad10ae133a65fd0d151015363e9bc34772ff04))

## [5.6.0](https://github.com/RiffPress/RiffPress/compare/riff-v5.5.0...riff-v5.6.0) (2026-10-29)


### Features

* **player:** on an unfolded iPhone Duo or a phone on its side the screen is the turntable, and the record comes out of its sleeve as it opens ([#742](https://github.com/RiffPress/RiffPress/issues/742)) ([9c63e62](https://github.com/RiffPress/RiffPress/commit/9c63e620531f9641262df84d39b514cb311937aa))
* **player:** where the screen is the turntable, its deck has start and stop, 33 and 45 and a pitch fader, and the sleeve stands in a rack ([#744](https://github.com/RiffPress/RiffPress/issues/744)) ([b72a5ab](https://github.com/RiffPress/RiffPress/commit/b72a5abb0e8ef1005ad2829a7a9d3d961caf48b8))
* **player:** with the Presence API active, Riff keeps who is listening to what in a listening room, shared and read through riff/v1/together ([#737](https://github.com/RiffPress/RiffPress/issues/737)) ([6031d3c](https://github.com/RiffPress/RiffPress/commit/6031d3c18a21eb31e701dd7ad360a72edfa730a3))
* Riff, Riff Lyrics and Riff Sign In need WordPress 7.1, and on 7.2 Riff's fields also show in the Media Library's new views ([#734](https://github.com/RiffPress/RiffPress/issues/734)) ([2d795af](https://github.com/RiffPress/RiffPress/commit/2d795af263bfdda48427ad1cc6a97ac32215d33c))


### Bug Fixes

* **player:** on a phone the quality is small print between the times ([#740](https://github.com/RiffPress/RiffPress/issues/740)) ([60a5c7b](https://github.com/RiffPress/RiffPress/commit/60a5c7b5134938d9218fe9a9e851fd1b00b2b5eb))
* **player:** the tonearm turns with the hand while it is held ([#741](https://github.com/RiffPress/RiffPress/issues/741)) ([05494f3](https://github.com/RiffPress/RiffPress/commit/05494f398436fa0ffa3ce0bcb29a9e2f231442c3))

## [5.5.0](https://github.com/RiffPress/RiffPress/compare/riff-v5.4.0...riff-v5.5.0) (2026-10-27)


### Features

* **app:** on a phone, Home, Search and Library are tabs along the bottom ([#726](https://github.com/RiffPress/RiffPress/issues/726)) ([7fdf697](https://github.com/RiffPress/RiffPress/commit/7fdf6975045cf40bd3183464093ff0dc772a77ee))
* **player:** the turntable's sleeve puts the record away and plays it again, and its arm is put down on any band of the side, by hand, by two clicks or from the keyboard ([#731](https://github.com/RiffPress/RiffPress/issues/731)) ([3e97e13](https://github.com/RiffPress/RiffPress/commit/3e97e134fa2d920b8a0c93e6b505898c1c9f2331))


### Bug Fixes

* **app:** on a phone an album opens as the apps open one ([#722](https://github.com/RiffPress/RiffPress/issues/722)) ([dabaf27](https://github.com/RiffPress/RiffPress/commit/dabaf273cb51ce3b959410c83b2f29351e739c66))
* **app:** on a phone the cards stand two to a row ([#723](https://github.com/RiffPress/RiffPress/issues/723)) ([410313c](https://github.com/RiffPress/RiffPress/commit/410313cc2a7079f222677cdac9c302dcd1d001c0))
* **player:** on a phone Now Playing's art is as wide as the screen allows ([#724](https://github.com/RiffPress/RiffPress/issues/724)) ([b38a91f](https://github.com/RiffPress/RiffPress/commit/b38a91f5b5dfa070cfe90747acf5156183f5cca8))


### Performance Improvements

* **player:** once Now Playing has slid over the page, the page under it is neither styled nor painted, keeping its height and its place, until Now Playing starts to close ([#727](https://github.com/RiffPress/RiffPress/issues/727)) ([3a74151](https://github.com/RiffPress/RiffPress/commit/3a741518104c39d4aa5dd88146bf5bba9771514a))
* **player:** the run-out etching's layer is the record's square whatever its text, so it is painted once and only turned ([#728](https://github.com/RiffPress/RiffPress/issues/728)) ([f9342c3](https://github.com/RiffPress/RiffPress/commit/f9342c3cbf34c597966987e4205ef98c51f0feed))
* **player:** the seek line's bloom fades in from the line's start on a still frame and out before the knob on the glow that slides, so neither fade is repainted as the music plays ([#729](https://github.com/RiffPress/RiffPress/issues/729)) ([c2e70fa](https://github.com/RiffPress/RiffPress/commit/c2e70fab11903a143bbf19c9afe071accc1478a2))

## [5.4.0](https://github.com/RiffPress/RiffPress/compare/riff-v5.3.0...riff-v5.4.0) (2026-10-26)


### Features

* **player:** the turntable is drawn as a real one is: a steel spindle on the deck, a printed label with the side's tracks, a cradle for the arm, an etched run-out and a strobe rim lit by its lamp ([#701](https://github.com/RiffPress/RiffPress/issues/701)) ([98fda5d](https://github.com/RiffPress/RiffPress/commit/98fda5de0c6e0ac672b128f80acb6c53ac7402c9))


### Bug Fixes

* **player:** the turntable stands only on a stage wide enough for it, so a phone held upright shows the cover alone; the label is printed in zones round the spindle, which shows once the record rests on it ([#720](https://github.com/RiffPress/RiffPress/issues/720)) ([373a50c](https://github.com/RiffPress/RiffPress/commit/373a50ccf5d7220f147f012132a8471f400ac4ed))

## [5.3.0](https://github.com/RiffPress/RiffPress/compare/riff-v5.2.4...riff-v5.3.0) (2026-10-26)


### Features

* **player:** Now Playing is a record in its sleeve, cut to the album's tracks and turned at 33⅓, its tonearm tracking the album, and the Albums view can stand as a shelf ([#694](https://github.com/RiffPress/RiffPress/issues/694)) ([dda424b](https://github.com/RiffPress/RiffPress/commit/dda424b8818e44806d109ef1dd62cd3a22310658))
* **player:** the quality badge is a capsule pressed into the bar, its words lit in the colour of the file's tier: pale for lossy, green at CD quality and gold past it ([#697](https://github.com/RiffPress/RiffPress/issues/697)) ([364bf1c](https://github.com/RiffPress/RiffPress/commit/364bf1c16bf90f446e670efb23fe619660f30b4a))
* **player:** the quality capsule reads on the bar's black, its bevel lit from above and a lossy file's words a cooler white ([#699](https://github.com/RiffPress/RiffPress/issues/699)) ([ec55b9e](https://github.com/RiffPress/RiffPress/commit/ec55b9e19ac9bff5f052fd8871a8adc774ec5954))
* **player:** the sleeve lies flat beside the turntable, as on the desk it stands on, apart from its plinth ([#700](https://github.com/RiffPress/RiffPress/issues/700)) ([dcceac5](https://github.com/RiffPress/RiffPress/commit/dcceac5c8a3b6e075255ca42bc90d8ceb0cd6e57))

## [5.2.4](https://github.com/RiffPress/RiffPress/compare/riff-v5.2.3...riff-v5.2.4) (2026-10-25)


### Bug Fixes

* **app:** a drawn cover's address changes when the drawing does, and its title never leaves one word alone ([#689](https://github.com/RiffPress/RiffPress/issues/689)) ([7bb7c1f](https://github.com/RiffPress/RiffPress/commit/7bb7c1f1aaf85b8d86ecd1a1e52dee971be1b829))

## [5.2.3](https://github.com/RiffPress/RiffPress/compare/riff-v5.2.2...riff-v5.2.3) (2026-10-25)


### Bug Fixes

* **app:** drawn covers no longer use Riff's amber, which is kept for what you press, such as Play ([#682](https://github.com/RiffPress/RiffPress/issues/682)) ([41f004b](https://github.com/RiffPress/RiffPress/commit/41f004b36494b9f787e5e3f7b1a2926c4aaa5ef4))
* **app:** the app's manifest names each icon by the size it really is, so a browser does not skip a site icon set without the Customizer's crop ([#680](https://github.com/RiffPress/RiffPress/issues/680)) ([96283dc](https://github.com/RiffPress/RiffPress/commit/96283dcfe9b9c8321851e0cf33f9b6ee71b7a516))
* **app:** Your Library has no Songs chip that left the library: Liked songs is pinned first under Playlists, as the apps file it ([#679](https://github.com/RiffPress/RiffPress/issues/679)) ([d2e6876](https://github.com/RiffPress/RiffPress/commit/d2e6876c720327cd4188441ab8465996a5bac465))
* **blocks:** the Riff block shows the app in the editor as it is on the page, with the app's own stylesheet ([#684](https://github.com/RiffPress/RiffPress/issues/684)) ([b15a8cc](https://github.com/RiffPress/RiffPress/commit/b15a8cc4682153774d006d98bf5e6e6f798cfc28))

## [5.2.2](https://github.com/RiffPress/RiffPress/compare/riff-v5.2.1...riff-v5.2.2) (2026-10-25)


### Bug Fixes

* **app:** the install card shows Riff's own icon when the site icon's file is gone, rather than a broken image ([#669](https://github.com/RiffPress/RiffPress/issues/669)) ([9edaafc](https://github.com/RiffPress/RiffPress/commit/9edaafc9500a1684fff80eeb626de9677272ae19))
* **player:** Stop shows only on a phone, beside Share, where it stands in for the swipe that stops the player, and Cast sits in the bar beside the volume at every width ([#664](https://github.com/RiffPress/RiffPress/issues/664)) ([51f4142](https://github.com/RiffPress/RiffPress/commit/51f41422458e9f2aa6e9f53249e140f99476778f))

## [5.2.1](https://github.com/RiffPress/RiffPress/compare/v5.2.0...v5.2.1) (2026-10-25)


### Bug Fixes

* **app:** a visitor's Home leaves out the posts and tracks the site no longer has, instead of a card with a broken cover that opens nothing ([#652](https://github.com/RiffPress/RiffPress/issues/652)) ([824557f](https://github.com/RiffPress/RiffPress/commit/824557f292f2f2148c6da4f1ec281279d18de151))
* **player:** Stop says Stop beside its square, so it no longer reads as a checkbox, and the app's tabs keep clear of its width ([#653](https://github.com/RiffPress/RiffPress/issues/653)) ([2bb13b2](https://github.com/RiffPress/RiffPress/commit/2bb13b2014acc95fd4eed22334743a083cc7dc77))

## [5.2.0](https://github.com/RiffPress/RiffPress/compare/v5.1.1...v5.2.0) (2026-10-25)


### Features

* **player:** the single-key shortcuts are a signed-in listener's choice under Personal Options on their profile, and a visitor has only the Shift ones, so Now Playing's header loses its keyboard switch ([#637](https://github.com/RiffPress/RiffPress/issues/637)) ([2067a90](https://github.com/RiffPress/RiffPress/commit/2067a90a59ae88d3295bf2f53e50c641dcdbe8b0))


### Bug Fixes

* **app:** in the installed app, Now Playing's tabs stop short of the head's own buttons instead of sitting under Stop ([#640](https://github.com/RiffPress/RiffPress/issues/640)) ([2a32083](https://github.com/RiffPress/RiffPress/commit/2a320832930f4a644eb67002937489feedbd26ec))
* **player:** the player's controls keep one name each, leave their state to the role, and use the words music apps use: Now Playing, Shuffle, Repeat with its state, Track position, Like &lt;title&gt;, Volume in percent, Stop ([#633](https://github.com/RiffPress/RiffPress/issues/633)) ([da7886b](https://github.com/RiffPress/RiffPress/commit/da7886b7188dad57ab1e02f7ebb919563753a682))

## [5.1.1](https://github.com/RiffPress/RiffPress/compare/v5.1.0...v5.1.1) (2026-10-25)


### Bug Fixes

* **player:** a track that cannot play is said and marked in the list, "Now playing" waits until the sound starts, and the player stops after three failures in a row rather than skipping through the album ([#631](https://github.com/RiffPress/RiffPress/issues/631)) ([fa52fd6](https://github.com/RiffPress/RiffPress/commit/fa52fd6c5d7172808bada9a40683a07edbdda0d4))

## [5.1.0](https://github.com/RiffPress/RiffPress/compare/v5.0.0...v5.1.0) (2026-10-25)


### Features

* captions for a video version, a cover's alt text, a track's language, and the song's transcript; the site's accessibility statement ([#610](https://github.com/RiffPress/RiffPress/issues/610)) ([fff41d1](https://github.com/RiffPress/RiffPress/commit/fff41d1e9648f0cea0a11bfcd8d9b13a83ab3772))
* Riff Sign In: listeners sign in with a passkey or an email code, from a sheet inside the player ([#616](https://github.com/RiffPress/RiffPress/issues/616)) ([a9f896c](https://github.com/RiffPress/RiffPress/commit/a9f896ca9fb56ac98e5239a0c14a11c25f296830))

## [5.0.0](https://github.com/RiffPress/RiffPress/compare/v4.32.1...v5.0.0) (2026-10-25)


### ⚠ BREAKING CHANGES

* Riff needs WordPress 7.2, and registers its media fields with the Entity Fields API so the Media Library's views and forms show them ([#613](https://github.com/RiffPress/RiffPress/issues/613))

### Features

* Riff needs WordPress 7.2, and registers its media fields with the Entity Fields API so the Media Library's views and forms show them ([#613](https://github.com/RiffPress/RiffPress/issues/613)) ([8a7c980](https://github.com/RiffPress/RiffPress/commit/8a7c980407214bdebeafd06e4a4e85627927e617))
* the player says where a track sits in Up next, reads a title in its language, tells what the cover shows, draws a video's captions behind a Captions switch, and stops from a button ([#617](https://github.com/RiffPress/RiffPress/issues/617)) ([7d325df](https://github.com/RiffPress/RiffPress/commit/7d325dff27ca39602eae3cfd57bf0d2c2c2a7873))

## [4.32.1](https://github.com/RiffPress/RiffPress/compare/v4.32.0...v4.32.1) (2026-10-25)


### Bug Fixes

* the bar never covers what has focus, a modal Now Playing keeps Tab, and the surface is held to WCAG 2.2 AA by test ([#605](https://github.com/RiffPress/RiffPress/issues/605)) ([88c6ebc](https://github.com/RiffPress/RiffPress/commit/88c6ebcae6c194bdb018312ebb9d99f41343ea2b))
* the first track pressed is announced, and Up next's rows say what they play, with the artist ([#599](https://github.com/RiffPress/RiffPress/issues/599)) ([9297ddf](https://github.com/RiffPress/RiffPress/commit/9297ddf4dd4ed9824c16de5346011f0c4ced6308))

## [4.32.0](https://github.com/RiffPress/RiffPress/compare/v4.31.0...v4.32.0) (2026-10-24)


### Features

* a Block Bindings source, riff/track, so core blocks show a track's details ([#585](https://github.com/RiffPress/RiffPress/issues/585)) ([d38010a](https://github.com/RiffPress/RiffPress/commit/d38010a03e0b68507ad3f7c7169a0e8d01163993))
* a listener can turn the single-key shortcuts off from the player (WCAG 2.1.4) ([#583](https://github.com/RiffPress/RiffPress/issues/583)) ([ca6eda8](https://github.com/RiffPress/RiffPress/commit/ca6eda8a2d99560f481ae6a9805db1e7cbf0f58e))
* Riff's library, likes and playlists as abilities, through the Abilities API ([#586](https://github.com/RiffPress/RiffPress/issues/586)) ([636395f](https://github.com/RiffPress/RiffPress/commit/636395f085ab56e79db6e84ced744cf6fdb99f7c))
* the player says where the track is, through riff.time and window.riff.time() ([#593](https://github.com/RiffPress/RiffPress/issues/593)) ([c3ebe2c](https://github.com/RiffPress/RiffPress/commit/c3ebe2ca0053f0b3871dea6627d90d54b79a58dd))


### Bug Fixes

* a track with no title shows its file name ([#581](https://github.com/RiffPress/RiffPress/issues/581)) ([d858a99](https://github.com/RiffPress/RiffPress/commit/d858a9942ed89083c9ba6fb3f40317bd682dc333))
* an album with no cover gets a cover drawn for the album, not its post ([#582](https://github.com/RiffPress/RiffPress/issues/582)) ([957bed0](https://github.com/RiffPress/RiffPress/commit/957bed063e8d342edcb6278eb859718e7bbbfa7b))
* an artist or album tag with angle brackets is filed under its whole name ([#579](https://github.com/RiffPress/RiffPress/issues/579)) ([45898a5](https://github.com/RiffPress/RiffPress/commit/45898a50bea0a3a3287b245dbcc911d06c577fd0))
* the keyboard-shortcuts switch sits at the top of Now Playing, out of the transport ([#591](https://github.com/RiffPress/RiffPress/issues/591)) ([5cdc85f](https://github.com/RiffPress/RiffPress/commit/5cdc85f3ff649bc2864e0f775665a289ba8425e2))

## [4.31.0](https://github.com/RiffPress/RiffPress/compare/v4.30.0...v4.31.0) (2026-10-24)


### Features

* Riff's design tokens are one stylesheet, riff-tokens, that its extensions depend on ([#577](https://github.com/RiffPress/RiffPress/issues/577)) ([04799d5](https://github.com/RiffPress/RiffPress/commit/04799d5e2d918bbb76f670c01d0b11fb59b78212))


### Bug Fixes

* in the desktop app the window doesn't stretch past its ends, so the view's corners stay round ([#576](https://github.com/RiffPress/RiffPress/issues/576)) ([ea099d3](https://github.com/RiffPress/RiffPress/commit/ea099d3718c7cd5982695c2ad7f6fd64c5835847))
* signed in, the Listen app and Riff Lyrics ask Riff's and WordPress's routes as the account ([#572](https://github.com/RiffPress/RiffPress/issues/572)) ([3e5d5ba](https://github.com/RiffPress/RiffPress/commit/3e5d5ba7ec405f317b100388f2fe6601de7d4384))

## [4.30.0](https://github.com/RiffPress/RiffPress/compare/v4.29.0...v4.30.0) (2026-10-24)


### Features

* the player's badges, controls and meter are areas Riff's own features fill ([#550](https://github.com/RiffPress/RiffPress/issues/550)) ([444c53a](https://github.com/RiffPress/RiffPress/commit/444c53ac91c4e994111d1803d52b0a6d60f886aa))


### Bug Fixes

* dismissing the install card on a phone leaves the focus on a control that shows ([#559](https://github.com/RiffPress/RiffPress/issues/559)) ([bec5732](https://github.com/RiffPress/RiffPress/commit/bec57323b4b02034e728f41984e776f481fbd4df))
* in a contrast theme the seek line, the current track and what is selected keep showing ([#561](https://github.com/RiffPress/RiffPress/issues/561)) ([c576d2f](https://github.com/RiffPress/RiffPress/commit/c576d2f0f0e8b0333a4e833cf49dcdd47b1f045e))
* screen readers hear the track change, queue edits, notices and each view's title ([#555](https://github.com/RiffPress/RiffPress/issues/555)) ([f15bb20](https://github.com/RiffPress/RiffPress/commit/f15bb2034315091b9c7320a19288e6d65307a600))
* the install card is in Riff's accent, as Liked songs is, not blue ([#571](https://github.com/RiffPress/RiffPress/issues/571)) ([9971f69](https://github.com/RiffPress/RiffPress/commit/9971f69d857a960249505d1e0e17630fd6951b66))
* the keyboard's focus stays visible and in place as Up next and the install card change ([#554](https://github.com/RiffPress/RiffPress/issues/554)) ([810df7c](https://github.com/RiffPress/RiffPress/commit/810df7c4ccf8ab26a5292bb21174a2cca0cb068d))
* the Listen block no longer runs wider than its page, from room borrowed for a focus ring ([#563](https://github.com/RiffPress/RiffPress/issues/563)) ([d1ba577](https://github.com/RiffPress/RiffPress/commit/d1ba577d1a74b38b25c9c8e440c7fe6f27174dc0))
* the seek line, the playing row, Up next and Now Playing tell a screen reader what they are ([#556](https://github.com/RiffPress/RiffPress/issues/556)) ([22fe7c6](https://github.com/RiffPress/RiffPress/commit/22fe7c6c4f8650015570507744350e0a61c08ecd))

## [4.29.0](https://github.com/RiffPress/RiffPress/compare/v4.28.0...v4.29.0) (2026-10-24)


### Features

* the player bar at its full desktop height, with a 4px line, and a rail that doesn't scroll sideways ([#548](https://github.com/RiffPress/RiffPress/issues/548)) ([02f9926](https://github.com/RiffPress/RiffPress/commit/02f99266b0d8433c0dba34f07c177960dd967ff1))


### Bug Fixes

* the seek line's glow fades in from the start of the line, instead of ending in a hard edge ([#545](https://github.com/RiffPress/RiffPress/issues/545)) ([1300947](https://github.com/RiffPress/RiffPress/commit/1300947578e1882316015e39b1f8f53d8e16a90e))

## [4.28.0](https://github.com/RiffPress/RiffPress/compare/v4.27.0...v4.28.0) (2026-10-23)


### Features

* Liked songs opens as a playlist, and Your Library sorts from a menu ([#540](https://github.com/RiffPress/RiffPress/issues/540)) ([abac6b9](https://github.com/RiffPress/RiffPress/commit/abac6b9ede4cf952c29fbe02416668fcaf7bd433))

## [4.27.0](https://github.com/RiffPress/RiffPress/compare/v4.26.0...v4.27.0) (2026-10-23)


### Features

* Riff's logo is its own name, with its ff as a score writes fortissimo ([#531](https://github.com/RiffPress/RiffPress/issues/531)) ([793eba8](https://github.com/RiffPress/RiffPress/commit/793eba8722e9c847c40e23026a3f8cef60ffe77a))


### Bug Fixes

* the line under an album's title keeps its contrast on a light cover's tint ([#536](https://github.com/RiffPress/RiffPress/issues/536)) ([4fdc89e](https://github.com/RiffPress/RiffPress/commit/4fdc89ee3a9fcfdb3bc80395347d18c558f50bb0))

## [4.26.0](https://github.com/RiffPress/RiffPress/compare/v4.25.0...v4.26.0) (2026-10-23)


### Features

* Riff's own mark, a tuning fork drawn from EB Garamond's f, in amber, with no blue anywhere ([#529](https://github.com/RiffPress/RiffPress/issues/529)) ([8adb08d](https://github.com/RiffPress/RiffPress/commit/8adb08d7edeee4e7e6c618f996720ef2b023c326))

## [4.25.0](https://github.com/RiffPress/RiffPress/compare/v4.24.0...v4.25.0) (2026-10-23)


### Features

* listeners can install the app, offered from their second visit ([#518](https://github.com/RiffPress/RiffPress/issues/518)) ([6967427](https://github.com/RiffPress/RiffPress/commit/6967427ba0e86ff569e9deb1ec5b0a6a2bead2db))
* Now Playing in the desktop app, full screen as Tidal's ([#515](https://github.com/RiffPress/RiffPress/issues/515)) ([2bfdc19](https://github.com/RiffPress/RiffPress/commit/2bfdc19a632db94d4bcef91397ccf96b6177f9ff))

## [4.24.0](https://github.com/RiffPress/RiffPress/compare/v4.23.0...v4.24.0) (2026-10-23)


### Features

* Riff for the desktop, an Electron window on a site's Listen page ([#508](https://github.com/RiffPress/RiffPress/issues/508)) ([fcb3022](https://github.com/RiffPress/RiffPress/commit/fcb3022d567eb8c99cab0371a45397380e481e13))
* Denser cards, bold titles and a round Play in the desktop layout ([#523](https://github.com/RiffPress/RiffPress/issues/523)) ([67ed946](https://github.com/RiffPress/RiffPress/commit/67ed9464175ef915f24df763df899a439d1514bc))
* The desktop layout for the Listen app on any computer, in a browser or installed ([#520](https://github.com/RiffPress/RiffPress/issues/520)) ([3096258](https://github.com/RiffPress/RiffPress/commit/3096258fbc7b0624fe9f2ee16d166c80e708ca81))
* the desktop app in the desktop layout, with a Mac icon on Apple's grid ([#510](https://github.com/RiffPress/RiffPress/issues/510)) ([48d075b](https://github.com/RiffPress/RiffPress/commit/48d075bdacec36822a070d016fb50250d7f8ef51))
* Your Library in the sidebar, and a fuller album header ([#514](https://github.com/RiffPress/RiffPress/issues/514)) ([a0d671e](https://github.com/RiffPress/RiffPress/commit/a0d671e247bb9caa55a37be84249ca0784349cfa))


### Bug Fixes

* a protected file on a password-protected post needs the password ([#506](https://github.com/RiffPress/RiffPress/issues/506)) ([877f16c](https://github.com/RiffPress/RiffPress/commit/877f16cb82b69a3654820fdd0fcdf7b1372b6093))
* adding music starts from the Media Library, not from writing a post ([#503](https://github.com/RiffPress/RiffPress/issues/503)) ([3a93d69](https://github.com/RiffPress/RiffPress/commit/3a93d69798d7ea25806ffff446d4f7eaa22538b1))

## [4.23.0](https://github.com/RiffPress/RiffPress/compare/v4.22.0...v4.23.0) (2026-10-20)


### Features

* a listener without a Gravatar sees their initial, not the grey silhouette ([#496](https://github.com/RiffPress/RiffPress/issues/496)) ([b386903](https://github.com/RiffPress/RiffPress/commit/b3869032ef8a04bb5963ca1f12dc832f2ff9e1ea))
* deleting Riff keeps listeners' playlists, likes and history, and Erase Personal Data removes them ([#497](https://github.com/RiffPress/RiffPress/issues/497)) ([e877c11](https://github.com/RiffPress/RiffPress/commit/e877c1141286ff98f5669bf543a8275970acbba8))


### Bug Fixes

* a row's heart is copied from the bar's icons, not parsed from the page's data ([#499](https://github.com/RiffPress/RiffPress/issues/499)) ([cf3218f](https://github.com/RiffPress/RiffPress/commit/cf3218ff11f689d91c621c8b5ae960cf0b2b2af9))

## [4.22.0](https://github.com/RiffPress/RiffPress/compare/v4.21.2...v4.22.0) (2026-10-20)


### Features

* the Listen app shows who is listening, with their picture and a menu, or Sign in ([#488](https://github.com/RiffPress/RiffPress/issues/488)) ([7b98740](https://github.com/RiffPress/RiffPress/commit/7b9874068ae56e05e53a22a3e7851f18d1813928))
* the player's strings are translated in its script modules, from WordPress's script module translations ([#482](https://github.com/RiffPress/RiffPress/issues/482)) ([6bf09e8](https://github.com/RiffPress/RiffPress/commit/6bf09e88859301510575cbb4294e243e954bf13a))


### Bug Fixes

* the order in use in Your Library is underlined, not bolder, so choosing one moves nothing ([#487](https://github.com/RiffPress/RiffPress/issues/487)) ([f20c471](https://github.com/RiffPress/RiffPress/commit/f20c4711bc789c377bf861abc70f57910dbaf13d))
* the player's notices are dark on light with room around them, not white on white ([#486](https://github.com/RiffPress/RiffPress/issues/486)) ([ee41064](https://github.com/RiffPress/RiffPress/commit/ee410641aa522b79b5d01365c1c5050253fc6bf3))
* the seek bar moves on the compositor, so it glides without shaking whatever the page is doing ([#489](https://github.com/RiffPress/RiffPress/issues/489)) ([0f67307](https://github.com/RiffPress/RiffPress/commit/0f67307f02d653157de5bf4d5974c36be64a24c0))
* the seek line stays under the pointer while it is dragged, instead of shaking back to the time playing ([#485](https://github.com/RiffPress/RiffPress/issues/485)) ([d2ebb8f](https://github.com/RiffPress/RiffPress/commit/d2ebb8fbc643b91ff7cb40e53c69bd22d76ab8c0))
* under a block theme, standalone mode has one title and keeps the iPhone safe areas ([#476](https://github.com/RiffPress/RiffPress/issues/476)) ([428da35](https://github.com/RiffPress/RiffPress/commit/428da3569e1d161f70e08bb5d5b5d279a8d654c7))

## [4.21.2](https://github.com/RiffPress/RiffPress/compare/v4.21.1...v4.21.2) (2026-10-20)


### Bug Fixes

* a name that is one long word wraps instead of widening the Listen page ([#469](https://github.com/RiffPress/RiffPress/issues/469)) ([b9f0e39](https://github.com/RiffPress/RiffPress/commit/b9f0e39436114d82dc8e3b7490453bd3a6ab6d54))
* a one-word name wraps inside its card in every row, not only on album pages ([#473](https://github.com/RiffPress/RiffPress/issues/473)) ([ff2e6a7](https://github.com/RiffPress/RiffPress/commit/ff2e6a7f1777ccf18fca0e75eb426d2ea064a365))
* an album of more than 100 tracks lists and plays every track ([#472](https://github.com/RiffPress/RiffPress/issues/472)) ([f74b6b8](https://github.com/RiffPress/RiffPress/commit/f74b6b85ab2ca660f15137154152f811a29e45c7))
* an album of more than 100 tracks plays in track order across its pages ([#468](https://github.com/RiffPress/RiffPress/issues/468)) ([fc0d61c](https://github.com/RiffPress/RiffPress/commit/fc0d61c0f14f44c6df74ae43013fb2548065df3b))
* an empty Posts view tells visitors only that there is nothing to play yet ([#474](https://github.com/RiffPress/RiffPress/issues/474)) ([f345e42](https://github.com/RiffPress/RiffPress/commit/f345e42ee8deea97d17245c27dac6e173f72205a))
* before the first upload, visitors to the Listen page are not told how to add music ([#470](https://github.com/RiffPress/RiffPress/issues/470)) ([62aa776](https://github.com/RiffPress/RiffPress/commit/62aa776cbe25a05feee60986426e4ba5e4876e9d))

## [4.21.1](https://github.com/RiffPress/RiffPress/compare/v4.21.0...v4.21.1) (2026-10-20)


### Bug Fixes

* the Listen app loads without moving ([#465](https://github.com/RiffPress/RiffPress/issues/465)) ([efeef53](https://github.com/RiffPress/RiffPress/commit/efeef530783adb2b13d37a5f384e3ddeb43d90ae))

## [4.21.0](https://github.com/RiffPress/RiffPress/compare/v4.20.0...v4.21.0) (2026-10-19)


### Features

* first run creates the Listen page and points to the first album ([#457](https://github.com/RiffPress/RiffPress/issues/457)) ([cf401c4](https://github.com/RiffPress/RiffPress/commit/cf401c4270fcd4afd1ca6a3e8375221295977fd8))


### Bug Fixes

* every album card's line is its artist, from one shared card ([#461](https://github.com/RiffPress/RiffPress/issues/461)) ([93a1418](https://github.com/RiffPress/RiffPress/commit/93a14184f2516e5c82edf97f830902372f30c63c))
* on a wide screen the seek line sits under the controls, where it is easy to reach ([#466](https://github.com/RiffPress/RiffPress/issues/466)) ([2850ec3](https://github.com/RiffPress/RiffPress/commit/2850ec361a7c26c20ee1208914ffc73d2cb81838))
* security review fixes before the plugin directory ([#463](https://github.com/RiffPress/RiffPress/issues/463)) ([abd37fb](https://github.com/RiffPress/RiffPress/commit/abd37fbb938e5ebf27831fe2c0a34a053412dac2))

## [4.20.0](https://github.com/RiffPress/RiffPress/compare/v4.19.0...v4.20.0) (2026-10-19)


### Features

* likes and Your Library ([#426](https://github.com/RiffPress/RiffPress/issues/426)) ([68fc952](https://github.com/RiffPress/RiffPress/commit/68fc952076a7f815b8cf3a60d7d173fe849d05c4))
* playlists listeners make ([#437](https://github.com/RiffPress/RiffPress/issues/437)) ([1a4fc2c](https://github.com/RiffPress/RiffPress/commit/1a4fc2c95dbe521fb84c331f3c8c07d94464cc16))
* wp-api-coverage, a report of the WordPress APIs a plugin uses and the ones it doesn't yet ([#433](https://github.com/RiffPress/RiffPress/issues/433)) ([b5bc7cb](https://github.com/RiffPress/RiffPress/commit/b5bc7cbd96626ad13d65f16e361e61f3a539832a))


### Bug Fixes

* one heart icon, tidy rows of cards, and a Library that never looks empty ([#434](https://github.com/RiffPress/RiffPress/issues/434)) ([9c41e5a](https://github.com/RiffPress/RiffPress/commit/9c41e5a2c71bf15d9c53740db511ec12cd0f25a9))

## [4.19.0](https://github.com/RiffPress/RiffPress/compare/v4.18.0...v4.19.0) (2026-10-18)


### Features

* a menu on every track to play it next or add it to the queue, and an Up next you can reorder and clear ([#424](https://github.com/RiffPress/RiffPress/issues/424)) ([b923f41](https://github.com/RiffPress/RiffPress/commit/b923f41e31bea06ffc742bd59a9c18950cd6b344))
* an artist page with their picture, their latest tracks and their albums ([#419](https://github.com/RiffPress/RiffPress/issues/419)) ([e4718b9](https://github.com/RiffPress/RiffPress/commit/e4718b9c6f962ec641ba60f568feeb91ef00ceb1))
* search answers as you type, with a top result and recent searches ([#423](https://github.com/RiffPress/RiffPress/issues/423)) ([349f9ce](https://github.com/RiffPress/RiffPress/commit/349f9cee7191e7901c33b0a465e9412ffdf8997e))

## [4.18.0](https://github.com/RiffPress/RiffPress/compare/v4.17.0...v4.18.0) (2026-10-18)


### Features

* an album page tinted from its cover, with more by its artist ([#415](https://github.com/RiffPress/RiffPress/issues/415)) ([bcbf90a](https://github.com/RiffPress/RiffPress/commit/bcbf90a0014aff48951351ef36d7b96b8bd9e20b))
* Home opens the Listen page, with rows of what was played, recently added albums, artists and new posts ([#417](https://github.com/RiffPress/RiffPress/issues/417)) ([c84643b](https://github.com/RiffPress/RiffPress/commit/c84643b1b16a7faf533bd1286c4235467e0c8678))
* protected files, served through WordPress to whoever may play them ([#411](https://github.com/RiffPress/RiffPress/issues/411)) ([9cf19f8](https://github.com/RiffPress/RiffPress/commit/9cf19f8357ea1fd2e4fc125c962f4d24002ecc19))
* the Riff block takes the Site Editor's colour, type, spacing and border settings through to every view inside it ([#413](https://github.com/RiffPress/RiffPress/issues/413)) ([49ad4f9](https://github.com/RiffPress/RiffPress/commit/49ad4f9b1dfc94dffcfd916efd8c93ce52fceff9))


### Bug Fixes

* a playlist post shows each track once when core's block styles print after Riff's ([#408](https://github.com/RiffPress/RiffPress/issues/408)) ([ee36a93](https://github.com/RiffPress/RiffPress/commit/ee36a9354e75c9b3dcd3d9e0629628840835b80a))
* a press on the app's buttons before its script has loaded is held and made once it has ([#416](https://github.com/RiffPress/RiffPress/issues/416)) ([21fbaac](https://github.com/RiffPress/RiffPress/commit/21fbaacb59302163c5435c2cf049c9552b1f272f))
* the sidebar's toggle shows once the script that runs it has loaded ([#409](https://github.com/RiffPress/RiffPress/issues/409)) ([a7d8831](https://github.com/RiffPress/RiffPress/commit/a7d88314fc911f56c8e53d7042759f933ed1e4a0))

## [4.17.0](https://github.com/RiffPress/RiffPress/compare/v4.16.0...v4.17.0) (2026-10-18)


### Features

* riff_can_play locks a track for a visitor, so membership and store plugins can gate music ([#407](https://github.com/RiffPress/RiffPress/issues/407)) ([dce0e18](https://github.com/RiffPress/RiffPress/commit/dce0e18dc2c8efccf0d5285fddee8d2c68f32d97))
* standalone mode has a sidebar on a wide screen, and each row shows its own album's cover ([#393](https://github.com/RiffPress/RiffPress/issues/393)) ([6a4862a](https://github.com/RiffPress/RiffPress/commit/6a4862ab32669ad858bf8a0ecbeee3f63a29a54e))
* standalone mode, the Listen page as an installable player of its own at app/ ([#391](https://github.com/RiffPress/RiffPress/issues/391)) ([08fa295](https://github.com/RiffPress/RiffPress/commit/08fa295d21e6876ba92b2399e2e327f6b46ded58))


### Bug Fixes

* the page stays still behind Now Playing, so only Up next's scrollbar shows ([#402](https://github.com/RiffPress/RiffPress/issues/402)) ([b8d313e](https://github.com/RiffPress/RiffPress/commit/b8d313e2af45af449847d45b7a546f88bd776779))

## [4.16.0](https://github.com/RiffPress/RiffPress/compare/v4.15.0...v4.16.0) (2026-10-18)


### Features

* albums and artists are taxonomies on the Media Library's audio, filed from each file's tags ([#384](https://github.com/RiffPress/RiffPress/issues/384)) ([03773fb](https://github.com/RiffPress/RiffPress/commit/03773fbf15c23c7e683f3b503273ff7b2c0be0d4))
* plugins can add tabs beside Up next in Now Playing ([#383](https://github.com/RiffPress/RiffPress/issues/383)) ([ffabb7b](https://github.com/RiffPress/RiffPress/commit/ffabb7b62a8b82e842af15c54d6fe997a5bc46ca))
* REST routes for tracks, albums and artists from the Media Library, searchable, showing visitors only what is published ([#386](https://github.com/RiffPress/RiffPress/issues/386)) ([8e47d3b](https://github.com/RiffPress/RiffPress/commit/8e47d3b977f5dfb00ea4e4b35d1f21bf53d6036f))
* Riff Lyrics, a Lyrics tab beside Up next, as a plugin built only on Riff's public API ([#388](https://github.com/RiffPress/RiffPress/issues/388)) ([0811809](https://github.com/RiffPress/RiffPress/commit/0811809862fceb70ef058f010959edc964cbfb67))
* the Listen block browses the Media Library by album, artist and track, and searches it ([#387](https://github.com/RiffPress/RiffPress/issues/387)) ([b1f83e8](https://github.com/RiffPress/RiffPress/commit/b1f83e815a11cd938ae068d322b27980b821dd79))
* wp riff import adds a folder of music to the Media Library, one album post per folder ([#378](https://github.com/RiffPress/RiffPress/issues/378)) ([6099ba7](https://github.com/RiffPress/RiffPress/commit/6099ba76a483889e941bb2625369de62179bfef8))

## [4.15.0](https://github.com/RiffPress/RiffPress/compare/v4.14.0...v4.15.0) (2026-10-18)


### Features

* the plugin is Riff Music Player, and its tagline is Own every note ([#377](https://github.com/RiffPress/RiffPress/issues/377)) ([828de07](https://github.com/RiffPress/RiffPress/commit/828de07e80ddbf7329c5b1e8747558de2bab2b10))


### Bug Fixes

* closing Now Playing in Safari returns focus to the bar; WebKit smoke tests and phone-size Listen tests ([#363](https://github.com/RiffPress/RiffPress/issues/363)) ([e9e2443](https://github.com/RiffPress/RiffPress/commit/e9e24439cd54531ad23674c5f5c3e347c6ebe693))

## [4.14.0](https://github.com/RiffPress/RiffPress/compare/v4.13.0...v4.14.0) (2026-10-18)


### Features

* the Riff block takes the theme's colours and fonts ([#357](https://github.com/RiffPress/RiffPress/issues/357)) ([3da8b92](https://github.com/RiffPress/RiffPress/commit/3da8b923c2253a67baa12c1a1feb1f8f9d6b3ae3))


### Bug Fixes

* on a wide screen the seek knob and time are not cut off by Now Playing ([#355](https://github.com/RiffPress/RiffPress/issues/355)) ([08ca68c](https://github.com/RiffPress/RiffPress/commit/08ca68c5fffe47c05190883b340509fa57d8d41a))
* the playing row's bars move with the music on every album, and read on a pale cover ([#359](https://github.com/RiffPress/RiffPress/issues/359)) ([0b75ab1](https://github.com/RiffPress/RiffPress/commit/0b75ab19be57f0178d75351dbc57571afd30de10))
* the seek glow fades out before the knob instead of ending in a square edge ([#358](https://github.com/RiffPress/RiffPress/issues/358)) ([45d6091](https://github.com/RiffPress/RiffPress/commit/45d6091c647b652c07f69bd75f23e848bd0f3226))
* Up next scrolls with a thin dark scrollbar, not the page's light one ([#360](https://github.com/RiffPress/RiffPress/issues/360)) ([28a4804](https://github.com/RiffPress/RiffPress/commit/28a480432d12eebd089c294a87b6f8c2d59d4ecd))

## [4.13.0](https://github.com/RiffPress/RiffPress/compare/v4.12.2...v4.13.0) (2026-10-16)


### Features

* choose a track's artwork and video version from the Media Library ([#350](https://github.com/RiffPress/RiffPress/issues/350)) ([bc920c4](https://github.com/RiffPress/RiffPress/commit/bc920c4c1213329e3cc51ebfd57dae4c581038c3))
* Share links to the track, and the link opens on it without playing ([#353](https://github.com/RiffPress/RiffPress/issues/353)) ([3e1c6eb](https://github.com/RiffPress/RiffPress/commit/3e1c6eb40d798c11859f376907ebc20c91c43544))


### Bug Fixes

* every page of the Listen library is reachable on the first visit and without JavaScript ([#352](https://github.com/RiffPress/RiffPress/issues/352)) ([b1c70ec](https://github.com/RiffPress/RiffPress/commit/b1c70ec1f48f675d38189bd3dee422e51ac9126d))
* Listen says when a cover's Play or Load more could not load ([#351](https://github.com/RiffPress/RiffPress/issues/351)) ([df96b98](https://github.com/RiffPress/RiffPress/commit/df96b9874ba449d1e2238303cd6b980417a901e8))

## [4.12.2](https://github.com/RiffPress/RiffPress/compare/v4.12.1...v4.12.2) (2026-10-15)


### Bug Fixes

* the readme's Contributors line is the wordpress.org username, joefusco ([#338](https://github.com/RiffPress/RiffPress/issues/338)) ([480c968](https://github.com/RiffPress/RiffPress/commit/480c968e90381600f71787d2bb91d7a4455ebe9d))

## [4.12.1](https://github.com/RiffPress/RiffPress/compare/v4.12.0...v4.12.1) (2026-10-14)


### Bug Fixes

* **site:** the Download button is not underlined on its own page ([#337](https://github.com/RiffPress/RiffPress/issues/337)) ([dff893b](https://github.com/RiffPress/RiffPress/commit/dff893b1faa5364cd637d560880a234dda1ea8d4))
* what the developer reference says matches the code ([#334](https://github.com/RiffPress/RiffPress/issues/334)) ([43f178e](https://github.com/RiffPress/RiffPress/commit/43f178e2d8dd9c69c42b26cda1b983b0561103fe))
* WPGraphQL's RiffTrack has every property of the track schema ([#335](https://github.com/RiffPress/RiffPress/issues/335)) ([48ea24f](https://github.com/RiffPress/RiffPress/commit/48ea24f0d5356dc2b8632766df2142c257cdaac0))

## [4.12.0](https://github.com/RiffPress/RiffPress/compare/v4.11.0...v4.12.0) (2026-10-14)


### Features

* a developer reference on the site, generated from the code, one section per language ([#332](https://github.com/RiffPress/RiffPress/issues/332)) ([f89b568](https://github.com/RiffPress/RiffPress/commit/f89b568c30fb4f2d61d625380be11458bd683a4d))

## [4.11.0](https://github.com/RiffPress/RiffPress/compare/v4.10.0...v4.11.0) (2026-10-14)


### Features

* **site:** a second read for writing by rule ([#330](https://github.com/RiffPress/RiffPress/issues/330)) ([1445a1e](https://github.com/RiffPress/RiffPress/commit/1445a1e9b941140cfba6341455c4331975ee2c62))

## [4.10.0](https://github.com/RiffPress/RiffPress/compare/v4.9.0...v4.10.0) (2026-10-14)


### Features

* a lossless track shows its bit depth and sample rate, as WordPress read them from the file ([#321](https://github.com/RiffPress/RiffPress/issues/321)) ([5239781](https://github.com/RiffPress/RiffPress/commit/52397813963b5f000b3ce75fbcdadcde6c6e1649))
* **site:** the copy says what Riff is for, owning your music again, and that it is built to be extended ([#326](https://github.com/RiffPress/RiffPress/issues/326)) ([5be666a](https://github.com/RiffPress/RiffPress/commit/5be666ac244aa839ca541ca81e4dcdd65ca8235d))
* **site:** the demo's nine covers on the site, and the bands warmed with wordpress.org's pomegranate ([#319](https://github.com/RiffPress/RiffPress/issues/319)) ([55df86c](https://github.com/RiffPress/RiffPress/commit/55df86cec957e8a2962a10abde91807e187e4bbb))
* **site:** the guide adds an album with the Playlist block, with screenshots of the demo as it is now ([#329](https://github.com/RiffPress/RiffPress/issues/329)) ([5fdad47](https://github.com/RiffPress/RiffPress/commit/5fdad478e6930acc4c5e3e6eea43b7f95091dad8))
* **site:** wordpress.org's dots between sections, records cropped into the margins, and the cover PNG the ignore rule had kept out ([#323](https://github.com/RiffPress/RiffPress/issues/323)) ([fe86dc0](https://github.com/RiffPress/RiffPress/commit/fe86dc0c0cf74034992d82ec50139330e88a3e19))
* the demo seeds each album as one Playlist block where WordPress has it ([#327](https://github.com/RiffPress/RiffPress/issues/327)) ([7155c66](https://github.com/RiffPress/RiffPress/commit/7155c6650ac41f0b30f7804c2d1ce915b8277376))
* the Riff block previews the library in the editor as it renders on the page ([#324](https://github.com/RiffPress/RiffPress/issues/324)) ([60425b0](https://github.com/RiffPress/RiffPress/commit/60425b05d2b3a465f3ac4f2148456491a0f7701e))


### Bug Fixes

* the bars on the current Up next item follow the music ([#328](https://github.com/RiffPress/RiffPress/issues/328)) ([b161a3f](https://github.com/RiffPress/RiffPress/commit/b161a3fc51ff33766b172952cdc4317a1b9fcaee))

## [4.9.0](https://github.com/RiffPress/RiffPress/compare/v4.8.0...v4.9.0) (2026-10-14)


### Features

* **site:** a download page with the release and its zip, and a header without Live demo ([#317](https://github.com/RiffPress/RiffPress/issues/317)) ([80bb6bf](https://github.com/RiffPress/RiffPress/commit/80bb6bf81ee147b7392da6af81f99e5188db43d7))
* the core Playlist block is a source of tracks, one row per item, with its own player kept off ([#314](https://github.com/RiffPress/RiffPress/issues/314)) ([e95e83c](https://github.com/RiffPress/RiffPress/commit/e95e83c5543921ff2fc7f986ea5482989e2cb982))

## [4.8.0](https://github.com/RiffPress/RiffPress/compare/v4.7.0...v4.8.0) (2026-10-14)


### Features

* **site:** a guide to adding an album, and a header that reaches it and the under-the-hood pages ([#312](https://github.com/RiffPress/RiffPress/issues/312)) ([89ecafa](https://github.com/RiffPress/RiffPress/commit/89ecafa9b67f7b45425f8f8609b3fe3989b693f9))

## [4.7.0](https://github.com/RiffPress/RiffPress/compare/v4.6.0...v4.7.0) (2026-10-14)


### Features

* **site:** a page for every browser API and CSS feature the player uses, linked to the deployed source ([#310](https://github.com/RiffPress/RiffPress/issues/310)) ([3a10d02](https://github.com/RiffPress/RiffPress/commit/3a10d02978cb1d5e8c564ac2f733a5c166293604))

## [4.6.0](https://github.com/RiffPress/RiffPress/compare/v4.5.1...v4.6.0) (2026-10-14)


### Features

* **site:** say why Riff, and set the landing page in wordpress.org's conventions ([#308](https://github.com/RiffPress/RiffPress/issues/308)) ([9cbaeec](https://github.com/RiffPress/RiffPress/commit/9cbaeec0030f20d40c7aaad7ad5d653b8c150b44))

## [4.5.1](https://github.com/RiffPress/RiffPress/compare/v4.5.0...v4.5.1) (2026-10-13)


### Bug Fixes

* a cover's grooves follow the music at half the sway, smoothed, and the demo cover carries its level data ([#302](https://github.com/RiffPress/RiffPress/issues/302)) ([6c5d772](https://github.com/RiffPress/RiffPress/commit/6c5d7721a59f2ff44096f49cebfc96a38ef03d24))
* every cast button follows device availability, two landing page claims are corrected, and a test holds the API list to the code ([#303](https://github.com/RiffPress/RiffPress/issues/303)) ([6595afd](https://github.com/RiffPress/RiffPress/commit/6595afdc50dc9f9cf43dd15371cebeb37ffa28bc))
* the Listen block keeps wordpress.org's content width, with the library grid and the now-playing strip on one edge ([#305](https://github.com/RiffPress/RiffPress/issues/305)) ([5af4773](https://github.com/RiffPress/RiffPress/commit/5af4773d5b548955d3d35604235db395b554f03d))

## [4.5.0](https://github.com/RiffPress/RiffPress/compare/v4.4.0...v4.5.0) (2026-10-13)


### Features

* eight more albums in the demo, streamed from the site, with the music's level data in every cover's grooves ([#298](https://github.com/RiffPress/RiffPress/issues/298)) ([b663ac4](https://github.com/RiffPress/RiffPress/commit/b663ac4b8919fc5ddff5dec983809f90c150c006))
* every drawn cover is the record, one groove per track, in wordpress.org's palette and type ([#296](https://github.com/RiffPress/RiffPress/issues/296)) ([c5423b2](https://github.com/RiffPress/RiffPress/commit/c5423b21523e57c6845769af48e13f3c1c1772a5))

## [4.4.0](https://github.com/RiffPress/RiffPress/compare/v4.3.0...v4.4.0) (2026-10-13)


### Features

* riffpress.com/demo always opens the current demo, so no link has to know the stamp ([#294](https://github.com/RiffPress/RiffPress/issues/294)) ([0a68872](https://github.com/RiffPress/RiffPress/commit/0a68872620a382f158bdbc8431e4e2f3d6acbd76))

## [4.3.0](https://github.com/RiffPress/RiffPress/compare/v4.2.0...v4.3.0) (2026-10-13)


### Features

* a permanent demo on WP Engine, deployed on every release and reset to the seed every night ([#292](https://github.com/RiffPress/RiffPress/issues/292)) ([9527330](https://github.com/RiffPress/RiffPress/commit/95273309166add0ea624827d874ead01e700a57f))


### Bug Fixes

* a drawn cover's byline no longer repeats the artist that sits on the line above ([#287](https://github.com/RiffPress/RiffPress/issues/287)) ([88823fd](https://github.com/RiffPress/RiffPress/commit/88823fd05fdbc234bb2d78cb64a42129a0fdd3d3))
* phone touch targets reach 44px, the Listen block keeps wordpress.org's text weight under any theme, and phones get 1440px desktop shots ([#291](https://github.com/RiffPress/RiffPress/issues/291)) ([b6bed45](https://github.com/RiffPress/RiffPress/commit/b6bed4555749a205ee5954a2ec608a9c71e73f81))
* the demo link carries the commit stamp and the blueprint is never served from a stale cache ([#290](https://github.com/RiffPress/RiffPress/issues/290)) ([2497e2f](https://github.com/RiffPress/RiffPress/commit/2497e2f9cde222913d1d567a67392f62e70fd8be))


### Reverts

* the WP Engine demo workflow, since the demo stays on Playground ([#293](https://github.com/RiffPress/RiffPress/issues/293)) ([96159bc](https://github.com/RiffPress/RiffPress/commit/96159bc8a4697a12fba46f3fec90e0d23a77f819))

## [4.2.0](https://github.com/RiffPress/RiffPress/compare/v4.1.0...v4.2.0) (2026-10-13)


### Features

* a track with a video carries a film mark by its title, in place of the pill on the row's right edge ([#280](https://github.com/RiffPress/RiffPress/issues/280)) ([3bb4f73](https://github.com/RiffPress/RiffPress/commit/3bb4f7300e9450043c9125e0606ff61a6196d1b8))
* the demo and a seeded local site are named Riff and wear the record as their site icon ([#278](https://github.com/RiffPress/RiffPress/issues/278)) ([3714b8c](https://github.com/RiffPress/RiffPress/commit/3714b8c292dc6212f5eef2c00ea4ab0b5a8a7649))
* the demo plays the whole album, seventy minutes, in place of forty-second excerpts ([#279](https://github.com/RiffPress/RiffPress/issues/279)) ([6a058aa](https://github.com/RiffPress/RiffPress/commit/6a058aa9733209ac18f1c86bc1460c6197caceee))
* the seek bar shows what has loaded, the audio graph sleeps when paused, the screen stays on for video, and the page survives the back-forward cache ([#275](https://github.com/RiffPress/RiffPress/issues/275)) ([97cfbb2](https://github.com/RiffPress/RiffPress/commit/97cfbb2fe4358a09f118c2aeabab62148745b67c))


### Bug Fixes

* the skip link sits fully above the page until it is focused ([#281](https://github.com/RiffPress/RiffPress/issues/281)) ([2616762](https://github.com/RiffPress/RiffPress/commit/26167620ab05cddef30118c87969f02266edcfd3))

## [4.1.0](https://github.com/RiffPress/RiffPress/compare/v4.0.1...v4.1.0) (2026-10-13)


### Features

* the playing track shows its format and bit rate in the bar and Now Playing, from what WordPress read on upload ([#270](https://github.com/RiffPress/RiffPress/issues/270)) ([6e44cc5](https://github.com/RiffPress/RiffPress/commit/6e44cc545c0663277e985d36c9c7681f3350e801))


### Bug Fixes

* the bar's end column grows for the quality pill, so the byline no longer runs under it ([#274](https://github.com/RiffPress/RiffPress/issues/274)) ([3648178](https://github.com/RiffPress/RiffPress/commit/3648178be71918e6683d684604ae7baed92ff876))

## [4.0.1](https://github.com/RiffPress/RiffPress/compare/v4.0.0...v4.0.1) (2026-10-13)


### Bug Fixes

* the player is usable by keyboard and screen reader under Now Playing, in right-to-left languages, and with titles in any script ([#268](https://github.com/RiffPress/RiffPress/issues/268)) ([e9b33d0](https://github.com/RiffPress/RiffPress/commit/e9b33d0010e846adc900c6e37ba457ea2c151587))
* the plugin header and readme title read RiffPlayer, which the directory accepts ([#266](https://github.com/RiffPress/RiffPress/issues/266)) ([0913068](https://github.com/RiffPress/RiffPress/commit/09130683b78ee30ca05ced23228ecdf9f640ad5a))

## [4.0.0](https://github.com/RiffPress/RiffPress/compare/v3.0.1...v4.0.0) (2026-10-13)


### ⚠ BREAKING CHANGES

* Riff, a music player for any WordPress site, replaces Callboard ([#239](https://github.com/RiffPress/RiffPress/issues/239))

### Features

* a Listen page template that is the block and nothing else, and the demo lands inside it ([#249](https://github.com/RiffPress/RiffPress/issues/249)) ([b8a1b6b](https://github.com/RiffPress/RiffPress/commit/b8a1b6be81f466e096df4747112564b2604b74a2))
* a public extension surface with a hooks reference, a JavaScript api, sources, a versioned track schema, control regions, and theming ([#247](https://github.com/RiffPress/RiffPress/issues/247)) ([ea2c6c5](https://github.com/RiffPress/RiffPress/commit/ea2c6c597857917fb3be902ee655927d9fc0cdf9))
* Riff, a music player for any WordPress site, replaces Callboard ([#239](https://github.com/RiffPress/RiffPress/issues/239)) ([dc00e8f](https://github.com/RiffPress/RiffPress/commit/dc00e8f17e45b087080744cde4f486c2cd7223df))
* structured data, icons, a new share card, AVIF screenshots, robots, sitemap and a 404 for the landing page ([#253](https://github.com/RiffPress/RiffPress/issues/253)) ([dc47450](https://github.com/RiffPress/RiffPress/commit/dc47450ad2c29256483c791b98803b3a8ade3374))
* the Listen block, a Media Library tracks API, drawn covers, and WordPress.org design ([#240](https://github.com/RiffPress/RiffPress/issues/240)) ([a2c0c4d](https://github.com/RiffPress/RiffPress/commit/a2c0c4d55143c6fb2a02eb7e5c2c919f6fb5d0bd))
* the plugin's author is RiffPress, the organisation behind it ([#256](https://github.com/RiffPress/RiffPress/issues/256)) ([6d7d7eb](https://github.com/RiffPress/RiffPress/commit/6d7d7eb5f4e554ad2454918eed66407f1d2fabc4))


### Bug Fixes

* every Playground link opens in seamless mode, without Playground's own toolbar ([#250](https://github.com/RiffPress/RiffPress/issues/250)) ([ba614ea](https://github.com/RiffPress/RiffPress/commit/ba614eaaf46674282c6e228c71821f23af6411a4))
* name the demo files without commas so raw GitHub can serve them to Playground ([#241](https://github.com/RiffPress/RiffPress/issues/241)) ([757b0a9](https://github.com/RiffPress/RiffPress/commit/757b0a932f334812965d6d4c9abfe4cd35131975))
* password-protected posts stay out of the library, the app works on plain permalinks, and the player restyles less per frame ([#254](https://github.com/RiffPress/RiffPress/issues/254)) ([bd1e7ce](https://github.com/RiffPress/RiffPress/commit/bd1e7ce398bfbe95eb626471f368b23976968bf1))
* Release Please continues from 3.0.1 and releases Riff as 4.0.0 ([#260](https://github.com/RiffPress/RiffPress/issues/260)) ([3c34819](https://github.com/RiffPress/RiffPress/commit/3c34819c2cf47f41ed65b838008eeb6e744e12de))
* the demo reads Written by Riff in Jazz, hides the admin bar, and has a Listen page ([#245](https://github.com/RiffPress/RiffPress/issues/245)) ([9163b43](https://github.com/RiffPress/RiffPress/commit/9163b43c016b67b82741a257053f66a9534fe6de))
* the hero and the nav open the live demo directly instead of scrolling to a second button ([#248](https://github.com/RiffPress/RiffPress/issues/248)) ([60d620c](https://github.com/RiffPress/RiffPress/commit/60d620c17c00b2fb5ff7f261f09fb5cc62aefb5c))
* the hooks reference names the file, not the line, so unrelated edits stop making it stale ([#258](https://github.com/RiffPress/RiffPress/issues/258)) ([54efe0f](https://github.com/RiffPress/RiffPress/commit/54efe0fc0b08d5100d86fb2102aad8e651ddd007))
* the landing page links to the live demo instead of embedding it ([#243](https://github.com/RiffPress/RiffPress/issues/243)) ([03d599e](https://github.com/RiffPress/RiffPress/commit/03d599e8ca70ea9c08d142ef9892eac7bc020594))
* the seed fills artist, album and length from the manifest where PHP cannot read the tags ([#252](https://github.com/RiffPress/RiffPress/issues/252)) ([b9862ed](https://github.com/RiffPress/RiffPress/commit/b9862ed12ee90d313e1f221be6a160fe824c728f))
* the seed takes a track's title from the manifest when the file carries no tag ([#246](https://github.com/RiffPress/RiffPress/issues/246)) ([feda327](https://github.com/RiffPress/RiffPress/commit/feda327a68802a8b851f22e94ec830558e20f082))


### Dependencies

* **deps-dev:** bump globals from 17.12.0 to 17.13.0 in the npm-minor-and-patch group ([#237](https://github.com/RiffPress/RiffPress/issues/237)) ([5c23ae7](https://github.com/RiffPress/RiffPress/commit/5c23ae7c8bef3b2f855c73ea6bbb036968aa0a7f))
* **deps:** bump crate-ci/typos from 1.50.2 to 1.50.3 in the actions-minor-and-patch group ([#238](https://github.com/RiffPress/RiffPress/issues/238)) ([cb3a327](https://github.com/RiffPress/RiffPress/commit/cb3a327c35a083fcc420634b59652b318564790e))

## [3.0.1](https://github.com/promptcorner/callboard/compare/v3.0.0...v3.0.1) (2026-10-11)


### Dependencies

* **deps-dev:** bump @wordpress/e2e-test-utils-playwright from 1.54.0 to 2.1.0 ([#227](https://github.com/promptcorner/callboard/issues/227)) ([fc034df](https://github.com/promptcorner/callboard/commit/fc034df8898ec6716980ed134a5a0c96683eb45c))
* **deps-dev:** bump @wordpress/env from 11.14.0 to 11.16.0 in the npm-minor-and-patch group ([#225](https://github.com/promptcorner/callboard/issues/225)) ([e22cadc](https://github.com/promptcorner/callboard/commit/e22cadcd00b3c356428cf4a156107f071a4d9999))
* **deps-dev:** bump brace-expansion from 1.1.18 to 1.1.21 ([#229](https://github.com/promptcorner/callboard/issues/229)) ([23619c2](https://github.com/promptcorner/callboard/commit/23619c2d40c3fd2c1af1f737da8139eab3104cb6))
* **deps-dev:** bump compression from 1.8.1 to 1.8.2 ([#234](https://github.com/promptcorner/callboard/issues/234)) ([acddd82](https://github.com/promptcorner/callboard/commit/acddd82d342cb5793d7d7fe41f95964e57e2e282))
* **deps-dev:** bump shell-quote from 1.10.0 to 1.12.0 ([#236](https://github.com/promptcorner/callboard/issues/236)) ([04527fa](https://github.com/promptcorner/callboard/commit/04527fa05a46fe66786378a9ca0e1c3933c38375))
* **deps-dev:** bump source-map-js from 1.2.1 to 1.2.2 ([#233](https://github.com/promptcorner/callboard/issues/233)) ([47c1ca0](https://github.com/promptcorner/callboard/commit/47c1ca02d6a5127fc1777881078198299f4c424d))
* **deps-dev:** bump yoast/phpunit-polyfills from 2.0.5 to 4.0.0 ([#224](https://github.com/promptcorner/callboard/issues/224)) ([2be889a](https://github.com/promptcorner/callboard/commit/2be889a6cfe0957518f4adb3346f1d0942e44249))
* **deps:** bump http-cache-semantics from 4.2.0 to 4.3.0 ([#235](https://github.com/promptcorner/callboard/issues/235)) ([59a31ba](https://github.com/promptcorner/callboard/commit/59a31bae3f6e28422a126d91ae8e760b83c9d7c8))
* **deps:** bump ip-address from 10.7.0 to 10.7.2 ([#228](https://github.com/promptcorner/callboard/issues/228)) ([97373a1](https://github.com/promptcorner/callboard/commit/97373a16d9f71405fed2abfd036db433271fcfb0))
* **deps:** bump markdown-it and @wordpress/scripts ([#223](https://github.com/promptcorner/callboard/issues/223)) ([12a22b5](https://github.com/promptcorner/callboard/commit/12a22b59a493eaff03504389e7b06f6bde5ef683))
* **deps:** bump proxy-addr from 2.0.7 to 2.0.8 ([#232](https://github.com/promptcorner/callboard/issues/232)) ([3458544](https://github.com/promptcorner/callboard/commit/3458544fbd13e463c45461ea5a0557b16b1f2de0))
* **deps:** bump the actions-minor-and-patch group with 2 updates ([#226](https://github.com/promptcorner/callboard/issues/226)) ([fff383c](https://github.com/promptcorner/callboard/commit/fff383ce9bc00dc725a8ea52908908fa56e5a16b))

## [3.0.0](https://github.com/promptcorner/callboard/compare/v2.7.0...v3.0.0) (2026-09-25)


### ⚠ BREAKING CHANGES

* remove the A/B loop and lyrics ([#222](https://github.com/promptcorner/callboard/issues/222))
* remove director's notes, count-in, and the Director role ([#220](https://github.com/promptcorner/callboard/issues/220))
* remove calls, the board, and push notifications ([#218](https://github.com/promptcorner/callboard/issues/218))

### Features

* remove calls, the board, and push notifications ([#218](https://github.com/promptcorner/callboard/issues/218)) ([2d47346](https://github.com/promptcorner/callboard/commit/2d473468b7bfc9f8d2d26923573a7af40d8e9617))
* remove director's notes, count-in, and the Director role ([#220](https://github.com/promptcorner/callboard/issues/220)) ([367c8ec](https://github.com/promptcorner/callboard/commit/367c8ec00ab6d700dae8b416a076a1e02d4c970a))
* remove the A/B loop and lyrics ([#222](https://github.com/promptcorner/callboard/issues/222)) ([6c73a68](https://github.com/promptcorner/callboard/commit/6c73a68959bd85d31b009286d3e2245a7d9b97b9))

## [2.7.0](https://github.com/promptcorner/callboard/compare/v2.6.0...v2.7.0) (2026-09-20)


### Features

* add native set publishing workflow ([#209](https://github.com/promptcorner/callboard/issues/209)) ([8b90c16](https://github.com/promptcorner/callboard/commit/8b90c16c0aae2061003a01b20ef9314009aa7725))
* complete offline set-file transfer between phones ([#216](https://github.com/promptcorner/callboard/issues/216)) ([2908bc5](https://github.com/promptcorner/callboard/commit/2908bc566884ffc82e367a6c892a0d1c3af1b542))
* integrate WordPress admin chrome with Callboard ([#210](https://github.com/promptcorner/callboard/issues/210)) ([8ddfeb9](https://github.com/promptcorner/callboard/commit/8ddfeb99f1b6297e578575d4c41c3e936ff2d8ec))
* replace demo audio and generated artwork ([#213](https://github.com/promptcorner/callboard/issues/213)) ([7b1eed1](https://github.com/promptcorner/callboard/commit/7b1eed177cccbb867cf9e060d8a4d8ad74777c1a))
* tighten 2.5.0 polish: accurate landing copy/nav, 664px mobile fixes, and safer local tooling ([#215](https://github.com/promptcorner/callboard/issues/215)) ([cff814f](https://github.com/promptcorner/callboard/commit/cff814f8124c39a6d5dc3f7b78cf0c3c141f6a50))


### Dependencies

* **deps:** bump adm-zip from 0.6.0 to 0.6.1 ([#212](https://github.com/promptcorner/callboard/issues/212)) ([5b9122a](https://github.com/promptcorner/callboard/commit/5b9122a7040e4a0bf5ae26ab8c07a765cf0d1e9d))

## [2.6.0](https://github.com/promptcorner/callboard/compare/v2.5.0...v2.6.0) (2026-09-14)


### Features

* write a set file on a phone and open one, for sharing a set on a USB stick ([#207](https://github.com/promptcorner/callboard/issues/207)) ([a433f8e](https://github.com/promptcorner/callboard/commit/a433f8eb126c64bbd122be457416e9ab184f7c96))

## [2.5.0](https://github.com/promptcorner/callboard/compare/v2.4.0...v2.5.0) (2026-09-14)


### Features

* close Now Playing by dragging it down, and size the player like Tidal's ([#199](https://github.com/promptcorner/callboard/issues/199)) ([c94d7d3](https://github.com/promptcorner/callboard/commit/c94d7d30a5ad0588dd60970f836778395f972e5e))
* register abilities to list playlists, list upcoming calls and post a call ([#201](https://github.com/promptcorner/callboard/issues/201)) ([aa42f9d](https://github.com/promptcorner/callboard/commit/aa42f9d199ae12ed6b3172f6041d623ed4bdd25e))


### Bug Fixes

* keep each network site's maskable icon separate ([#193](https://github.com/promptcorner/callboard/issues/193)) ([382f6bb](https://github.com/promptcorner/callboard/commit/382f6bb36b69384dbeb52581075edef1e030fb33))
* keep extension scripts loading and available offline ([#202](https://github.com/promptcorner/callboard/issues/202)) ([af95d81](https://github.com/promptcorner/callboard/commit/af95d81b2e5bba97a49e29f460753596cc26d42f))
* keep the A-B loop working after moving to another track ([#200](https://github.com/promptcorner/callboard/issues/200)) ([77a6be2](https://github.com/promptcorner/callboard/commit/77a6be25733fbcf2a25a484360af409bdabcfd01))

## [2.4.0](https://github.com/promptcorner/callboard/compare/v2.3.0...v2.4.0) (2026-09-13)


### Features

* let the director pick the track that every following phone opens ([#183](https://github.com/promptcorner/callboard/issues/183)) ([de14c2b](https://github.com/promptcorner/callboard/commit/de14c2b7363c75539d17cf71c1d8bd3a6e001cb7))
* store director notes as callboard_note comments ([#186](https://github.com/promptcorner/callboard/issues/186)) ([857dbf8](https://github.com/promptcorner/callboard/commit/857dbf8e57ff62bc4a6936d5e92dfbef4583626e))
* support multisite networks, with a service worker and manifest for each site ([#179](https://github.com/promptcorner/callboard/issues/179)) ([f48b7d7](https://github.com/promptcorner/callboard/commit/f48b7d71139b75167fae5af59a98687379195851))
* use the site icon for the app icon and splash screens ([#175](https://github.com/promptcorner/callboard/issues/175)) ([b96111a](https://github.com/promptcorner/callboard/commit/b96111a0fb03081d23bf2483e383c6636450620b))


### Bug Fixes

* move third-party extension routes under ext/, reserve namespaces, and add the REST nonce to app data ([#189](https://github.com/promptcorner/callboard/issues/189)) ([0350a84](https://github.com/promptcorner/callboard/commit/0350a84e5162ce2447a616e794b1d957f0e19367))
* notify cast about director notes ([#187](https://github.com/promptcorner/callboard/issues/187)) ([c651c1d](https://github.com/promptcorner/callboard/commit/c651c1de7539b1a618da4dca8d8ee8eeb45aa4ff))

## [2.3.0](https://github.com/promptcorner/callboard/compare/v2.2.0...v2.3.0) (2026-09-12)


### Features

* add an extension API, and rebuild the count-in, audio quality label and Home Screen badge on it ([#137](https://github.com/promptcorner/callboard/issues/137)) ([de885f8](https://github.com/promptcorner/callboard/commit/de885f8ce85947fa8560935538ee9912d02be80b))
* add Director and Cast member roles ([#177](https://github.com/promptcorner/callboard/issues/177)) ([975cfe9](https://github.com/promptcorner/callboard/commit/975cfe972b26c4aa002322cfd44a85693c1dfc58))
* filters on callboard_set_data below priority 5 no longer see a track's top-level bpm and quality ([#137](https://github.com/promptcorner/callboard/issues/137)) ([de885f8](https://github.com/promptcorner/callboard/commit/de885f8ce85947fa8560935538ee9912d02be80b))
* show how much each track was practiced since the last call ([#157](https://github.com/promptcorner/callboard/issues/157)) ([33e7031](https://github.com/promptcorner/callboard/commit/33e70312b85c836ddc9e1bd5fbf123b16abe1f57))
* the track in the callboard:track event is now a frozen copy instead of the player's own track object ([#137](https://github.com/promptcorner/callboard/issues/137)) ([de885f8](https://github.com/promptcorner/callboard/commit/de885f8ce85947fa8560935538ee9912d02be80b))


### Bug Fixes

* clean up extension commands and discard stale badge results ([#164](https://github.com/promptcorner/callboard/issues/164)) ([6e47029](https://github.com/promptcorner/callboard/commit/6e47029f20b146b68f70766c76dd09768cdd2bc0))
* close Now Playing with the back button, Escape or a close button instead of a swipe ([#154](https://github.com/promptcorner/callboard/issues/154)) ([8926af4](https://github.com/promptcorner/callboard/commit/8926af4840c401115b06ae686a5675830d1ad0a6))
* keep player scripts in footer ([#153](https://github.com/promptcorner/callboard/issues/153)) ([24ae648](https://github.com/promptcorner/callboard/commit/24ae648082394c4f3569eee769efa11d3cfd0c71))
* keep the level meter moving on the home page ([#122](https://github.com/promptcorner/callboard/issues/122)) ([0e54d9c](https://github.com/promptcorner/callboard/commit/0e54d9cfb328ec930f9fa6b6e420adb7367bf364))
* load the Playground demo again after the repository moved ([#132](https://github.com/promptcorner/callboard/issues/132)) ([2fd1be5](https://github.com/promptcorner/callboard/commit/2fd1be5f4566f913c2b2412c7126291a191f93a4))
* make the landing page demo preview accurate and easy to start ([#156](https://github.com/promptcorner/callboard/issues/156)) ([a06ad5e](https://github.com/promptcorner/callboard/commit/a06ad5efdb535514823574dd2347e305a582089d))
* only mark a playlist as saved offline once it can open without a connection ([#135](https://github.com/promptcorner/callboard/issues/135)) ([c18ef33](https://github.com/promptcorner/callboard/commit/c18ef33487bc9fa50c8365b5c3054f46838b1520))
* preserve extension assets in the offline cache after updates ([#152](https://github.com/promptcorner/callboard/issues/152)) ([106948c](https://github.com/promptcorner/callboard/commit/106948c976d09cf0d9921fdb12df23dab8534065))
* stabilize extension cache variants and memoize active registry resolution ([#150](https://github.com/promptcorner/callboard/issues/150)) ([d24449d](https://github.com/promptcorner/callboard/commit/d24449d886c9c2af56ec4e26e3548d675c839d70))
* start the gapless loop when both ends are set quickly ([#167](https://github.com/promptcorner/callboard/issues/167)) ([540c31b](https://github.com/promptcorner/callboard/commit/540c31b8b159230986d89df9478232e5dcc968ef))
* stop calling imagedestroy(), which is deprecated in PHP 8.5 ([#136](https://github.com/promptcorner/callboard/issues/136)) ([75c1a70](https://github.com/promptcorner/callboard/commit/75c1a70d5b2f6c2791658487ac89ebd109670ec5))

## [2.2.0](https://github.com/promptcorner/callboard/compare/v2.1.0...v2.2.0) (2026-09-12)


### Features

* declare the data model with register_post_meta ([#115](https://github.com/promptcorner/callboard/issues/115)) ([9fd95b6](https://github.com/promptcorner/callboard/commit/9fd95b66d0a1f680ab4ad93d57a6448331d2de8a))
* give the deck one system, and a size it earns ([#105](https://github.com/promptcorner/callboard/issues/105)) ([cac06fc](https://github.com/promptcorner/callboard/commit/cac06fc36eadd0acfd437523b987ca0fd85ffc93))
* Now Playing is a screen, not a taller bar ([#110](https://github.com/promptcorner/callboard/issues/110)) ([8df5a93](https://github.com/promptcorner/callboard/commit/8df5a93e3c907bc8e980e76ae3fcbc3ad0f3820b))
* PHP unit tests, one Share, and a cover for every set ([#107](https://github.com/promptcorner/callboard/issues/107)) ([baa3df9](https://github.com/promptcorner/callboard/commit/baa3df9f34ea9677472ac9edb68ebe65289f0cd2))
* quality tiers, and a manifest that keeps up with the sets ([#109](https://github.com/promptcorner/callboard/issues/109)) ([6b92f0f](https://github.com/promptcorner/callboard/commit/6b92f0f545a4c20ca0b63116735d47d11942564f))
* real recordings, per-track artist and quality, and a filament that ranges itself ([#94](https://github.com/promptcorner/callboard/issues/94)) ([ad75627](https://github.com/promptcorner/callboard/commit/ad75627a3a75cf395b7397163bcedeff92863538))
* the tab carries the track, and durable storage that actually asks ([#108](https://github.com/promptcorner/callboard/issues/108)) ([bb11417](https://github.com/promptcorner/callboard/commit/bb114176ec9e86131a3a840571d2dcdbd9b36fce))


### Bug Fixes

* a push endpoint must be somewhere the internet can reach ([#117](https://github.com/promptcorner/callboard/issues/117)) ([2324af7](https://github.com/promptcorner/callboard/commit/2324af79709fa53edc317b34dfae0dc16d83b38e))
* fetch the truest copy available, and stop inflating it ([#104](https://github.com/promptcorner/callboard/issues/104)) ([cfb6b82](https://github.com/promptcorner/callboard/commit/cfb6b82aba8d7e70590fb9aeae3f932b376257c5))
* fit a long set name inside its cover ([#93](https://github.com/promptcorner/callboard/issues/93)) ([c28ea57](https://github.com/promptcorner/callboard/commit/c28ea57c188c2d59e025064c4247fb2c831e8485))
* keep the offline badge inside the row ([#106](https://github.com/promptcorner/callboard/issues/106)) ([d2d8ffe](https://github.com/promptcorner/callboard/commit/d2d8ffe9c63b0fbfb2df4e30618956e156529f14))
* one column in Now Playing, and unit symbols that keep their casing ([#112](https://github.com/promptcorner/callboard/issues/112)) ([8380fbb](https://github.com/promptcorner/callboard/commit/8380fbb4cdffa8162d290fcb04319917c430232b))


### Dependencies

* **deps-dev:** bump globals from 16.5.0 to 17.12.0 ([#102](https://github.com/promptcorner/callboard/issues/102)) ([64d28a6](https://github.com/promptcorner/callboard/commit/64d28a68163261de7c2048c0db1f7ead3c5cb277))
* **deps:** bump crate-ci/typos from 1.50.0 to 1.50.1 in the actions-minor-and-patch group ([#103](https://github.com/promptcorner/callboard/issues/103)) ([1a93116](https://github.com/promptcorner/callboard/commit/1a93116c19b4c8258bbdd2cdbe02fdbec1cbe16e))

## [2.1.0](https://github.com/josephfusco/callboard/compare/v2.0.1...v2.1.0) (2026-09-12)


### Features

* export a set as a folder a car stereo can read ([#89](https://github.com/josephfusco/callboard/issues/89)) ([c8e6a1b](https://github.com/josephfusco/callboard/commit/c8e6a1b480601ae78763264c369be76aa1a5ccc5))
* export and import a set as a single .callboard file ([#87](https://github.com/josephfusco/callboard/issues/87)) ([402d2eb](https://github.com/josephfusco/callboard/commit/402d2eb206c8556355442bd0eb80b3fbdff444f7))
* fill a set's offline copies from a file ([#91](https://github.com/josephfusco/callboard/issues/91)) ([a72ad94](https://github.com/josephfusco/callboard/commit/a72ad94e62f6097a1a56010d8ae819e2e741447f))
* gate the front end with whatever auth the site already has ([#90](https://github.com/josephfusco/callboard/issues/90)) ([75e10a8](https://github.com/josephfusco/callboard/commit/75e10a85b95c9c4e0835106070d063317682d094))
* send the playing track to the phone next to you ([#92](https://github.com/josephfusco/callboard/issues/92)) ([20940b1](https://github.com/josephfusco/callboard/commit/20940b1c6fd23d1e589dd4c56875d6a63324b636))

## [2.0.1](https://github.com/josephfusco/callboard/compare/v2.0.0...v2.0.1) (2026-09-11)


### Bug Fixes

* drop a stray screenshot that shipped in the package ([#72](https://github.com/josephfusco/callboard/issues/72)) ([6b30513](https://github.com/josephfusco/callboard/commit/6b30513800080400e9e0ff7351296cfab186a9c7))

## [2.0.0](https://github.com/josephfusco/callboard/compare/v1.6.1...v2.0.0) (2026-09-11)


### ⚠ BREAKING CHANGES

* remove the dot-matrix display ([#71](https://github.com/josephfusco/callboard/issues/71))
* the transport is previous, play, next ([#62](https://github.com/josephfusco/callboard/issues/62))

### Features

* remove the dot-matrix display ([#71](https://github.com/josephfusco/callboard/issues/71)) ([c0fa513](https://github.com/josephfusco/callboard/commit/c0fa5133bb9c4217993907ecca2f1efebef9b2db))
* the deck reads like a dashboard, with a dot-matrix display option ([#67](https://github.com/josephfusco/callboard/issues/67)) ([ef6d468](https://github.com/josephfusco/callboard/commit/ef6d468d80c154dad6689f38ffe38f0f8bf3ef37))
* the dot-matrix display draws its own glyphs, a spectrum, and a swimmer ([#68](https://github.com/josephfusco/callboard/issues/68)) ([6b9b085](https://github.com/josephfusco/callboard/commit/6b9b085cbc00fc6ef8a14c03813518bdbbf5c17c))
* the transport is previous, play, next ([#62](https://github.com/josephfusco/callboard/issues/62)) ([f9fc59d](https://github.com/josephfusco/callboard/commit/f9fc59d0965bc5c1a45ebb5b60b7ceef0365c228))


### Bug Fixes

* re-importing a set no longer deletes its cover ([#65](https://github.com/josephfusco/callboard/issues/65)) ([230150d](https://github.com/josephfusco/callboard/commit/230150df019dd3256d50185c25626c9f7632a2f7))
* the deck as one system ([#69](https://github.com/josephfusco/callboard/issues/69)) ([c8acc53](https://github.com/josephfusco/callboard/commit/c8acc53c8500b5df17b6d8331f5001688b9fa471))
* the list and the deck share one right edge ([#70](https://github.com/josephfusco/callboard/issues/70)) ([e778dc3](https://github.com/josephfusco/callboard/commit/e778dc3bc2c4ae9a8b79f335f510df3fc6bd3fc2))
* the waveform is bars alone, centred, no reflection ([#66](https://github.com/josephfusco/callboard/issues/66)) ([6350082](https://github.com/josephfusco/callboard/commit/6350082375eac029f9411c222ce079efc1bd3695))

## [1.6.1](https://github.com/josephfusco/callboard/compare/v1.6.0...v1.6.1) (2026-09-09)


### Bug Fixes

* open Playground in seamless mode so its toolbar stays off the player ([#56](https://github.com/josephfusco/callboard/issues/56)) ([1ab8882](https://github.com/josephfusco/callboard/commit/1ab88827bc1abbb6cb51386d6a0630cf18aa6bca))
* stamp demo asset URLs with the commit so Pages caching never shows an old build ([#58](https://github.com/josephfusco/callboard/issues/58)) ([bdb1daa](https://github.com/josephfusco/callboard/commit/bdb1daad20000b440b2b7cb74feb3efe1a9867ac))

## [1.6.0](https://github.com/josephfusco/callboard/compare/v1.5.0...v1.6.0) (2026-09-09)


### Features

* a refinement pass on the deck and lists ([#32](https://github.com/josephfusco/callboard/issues/32)) ([9bac90e](https://github.com/josephfusco/callboard/commit/9bac90eb68ba6c04e91aba3ba5f38954015d0fe1))
* an accent colour, and a small developer API ([#47](https://github.com/josephfusco/callboard/issues/47)) ([1542d73](https://github.com/josephfusco/callboard/commit/1542d738445297b9364da20ddc61ae67552e7bda))
* the board ([#40](https://github.com/josephfusco/callboard/issues/40)) ([c72f044](https://github.com/josephfusco/callboard/commit/c72f04481c79cc2212edaa9df6532b10182ad43a))
* the filament behaves like one ([#26](https://github.com/josephfusco/callboard/issues/26)) ([c90b000](https://github.com/josephfusco/callboard/commit/c90b0005715793f649967f4dd0577ba9bbe07d3a))
* the landing page runs a live copy in WordPress Playground ([#49](https://github.com/josephfusco/callboard/issues/49)) ([c2f8dc6](https://github.com/josephfusco/callboard/commit/c2f8dc6d3720c60c96d53da792f2584d1f848ee0))
* the play button answers like a Magic 8-Ball ([#30](https://github.com/josephfusco/callboard/issues/30)) ([329ab25](https://github.com/josephfusco/callboard/commit/329ab25c9c6e0690c9fae9721221f2104e69c8ec))


### Bug Fixes

* an iOS Safari pass on the front end ([#37](https://github.com/josephfusco/callboard/issues/37)) ([0fc0fd7](https://github.com/josephfusco/callboard/commit/0fc0fd725bb4b04c7fd885d494a9dd4b3470e280))
* play and pause the way YouTube does it ([#39](https://github.com/josephfusco/callboard/issues/39)) ([ecce724](https://github.com/josephfusco/callboard/commit/ecce7246e6bba225b4214d0984401a2b998f9dcc))
* switching tracks no longer pauses the new one ([#29](https://github.com/josephfusco/callboard/issues/29)) ([ad4800b](https://github.com/josephfusco/callboard/commit/ad4800b617ec3ac57d111a53a3363259c555aa07))
* the 8-Ball has a real viewing window ([#31](https://github.com/josephfusco/callboard/issues/31)) ([69449de](https://github.com/josephfusco/callboard/commit/69449dee8ffcbbc8aaafdd2b3aff0cf89c963d09))
* the board is a list, not a stack of cards ([#51](https://github.com/josephfusco/callboard/issues/51)) ([9184dea](https://github.com/josephfusco/callboard/commit/9184dea47bb3fdaef7e82cf46207896ceeb28474))
* the filament is the deck's top edge again, and the wave sits flush beneath it ([#34](https://github.com/josephfusco/callboard/issues/34)) ([a65f810](https://github.com/josephfusco/callboard/commit/a65f810547b066b61c8bd88d3270a646a0f88063))
* the play key is a solid disc again ([#35](https://github.com/josephfusco/callboard/issues/35)) ([c4cf101](https://github.com/josephfusco/callboard/commit/c4cf1013598478bb31fe58ebf9fa72cbbef32485))
* the set header keeps to one line on small phones ([#50](https://github.com/josephfusco/callboard/issues/50)) ([27838dc](https://github.com/josephfusco/callboard/commit/27838dcf29197f7d7be9bccf361bc348c725aec0))


### Performance Improvements

* playback moves only compositor transforms ([#52](https://github.com/josephfusco/callboard/issues/52)) ([02e5dfa](https://github.com/josephfusco/callboard/commit/02e5dfa1b4160018119bd31a1dfe926d3823c971))

## [1.5.0](https://github.com/josephfusco/callboard/compare/v1.4.2...v1.5.0) (2026-09-07)


### Features

* a deeper deck, with the controls drawn as things you can press ([#21](https://github.com/josephfusco/callboard/issues/21)) ([604dc52](https://github.com/josephfusco/callboard/commit/604dc52a1fab2512d3555dec8fe90d4d30ec91bc))
* a gapless A/B loop while the page is in front ([#25](https://github.com/josephfusco/callboard/issues/25)) ([d552105](https://github.com/josephfusco/callboard/commit/d552105bc3efa0a517b442f9ca6053d4ed821a12))
* lyric cues as a text track, one player per site, push subscriptions that survive rotation ([#23](https://github.com/josephfusco/callboard/issues/23)) ([2e29e6c](https://github.com/josephfusco/callboard/commit/2e29e6c03973f8ff49f0149f33de31b1454b77bc))
* waveform in the deck, and a deck that keeps one height ([#18](https://github.com/josephfusco/callboard/issues/18)) ([1f85655](https://github.com/josephfusco/callboard/commit/1f8565538f367e91f2e663f634d72b278a98e19a))


### Bug Fixes

* the deck row never collides with the controls, and saving knows about space ([#17](https://github.com/josephfusco/callboard/issues/17)) ([ccb3e89](https://github.com/josephfusco/callboard/commit/ccb3e89582aa6b0bcbfa6ba2dd9d5b3584b918b9))

## [1.4.2](https://github.com/josephfusco/callboard/compare/v1.4.1...v1.4.2) (2026-09-07)


### Bug Fixes

* polish the set header, deck time row, and stylesheet ([#15](https://github.com/josephfusco/callboard/issues/15)) ([a750016](https://github.com/josephfusco/callboard/commit/a750016d2d66dc4a900e57120d7ae19ef9cd8215))

## [1.4.1](https://github.com/josephfusco/callboard/compare/v1.4.0...v1.4.1) (2026-09-07)


### Dependencies

* **deps-dev:** bump @wordpress/scripts to 34 and @wordpress/env to 11 ([#13](https://github.com/josephfusco/callboard/issues/13)) ([98ac56a](https://github.com/josephfusco/callboard/commit/98ac56a16d54b0703c40401ea78e34b7e04d4457))

## [1.4.0](https://github.com/josephfusco/callboard/compare/v1.3.2...v1.4.0) (2026-09-07)


### Features

* AirPlay and Cast from the deck ([#11](https://github.com/josephfusco/callboard/issues/11)) ([29618ec](https://github.com/josephfusco/callboard/commit/29618ec1649509c9d53268dd61dc9a774a87d503))
* share a set from its page ([#12](https://github.com/josephfusco/callboard/issues/12)) ([f86efba](https://github.com/josephfusco/callboard/commit/f86efba4be77587013ceb230d6debdf0e1cf50bf))
* speed chip slows playback and keeps the pitch ([#10](https://github.com/josephfusco/callboard/issues/10)) ([8cfc4ed](https://github.com/josephfusco/callboard/commit/8cfc4ed703dfc11754f291a8849210fa71c21717))


### Bug Fixes

* declare the license in the plugin header and mark tested up to 7.1 ([a50b072](https://github.com/josephfusco/callboard/commit/a50b0726ab724cdd431ba1e3d3e78bf165f97abb))
* haptics fire on iOS taps ([#9](https://github.com/josephfusco/callboard/issues/9)) ([8452c1c](https://github.com/josephfusco/callboard/commit/8452c1c82bc72dc13b25cc6fe632aaa16705325f))


### Dependencies

* **deps:** bump crate-ci/typos from 1.49.0 to 1.50.0 ([#1](https://github.com/josephfusco/callboard/issues/1)) ([6c42db5](https://github.com/josephfusco/callboard/commit/6c42db5426881121bc5ec0ed4623212725ed2244))

## 1.0.0
- First release: sets as posts, tracks as attachments, persistent player, installable app, offline saving, Web Push notices, WP-CLI fetching with yt-dlp, folder import.
