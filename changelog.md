# Changelog

All notable changes to this plugin are documented here. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

## [Unreleased]

## [0.2.4] - 2026-12-15

### Added

- Composer props (`composer/props.json`, schema `vrroom-props/1`, models in `composer/props/`): 19 of the room kit's
  props for VR room's room composer: `chairwood`, `chairfabric`, `stool`, `armchair`, `sofa`, `bench`, `tableround`,
  `tablesquare`, `desk`, `counter`, `bookcase`, `cabinet`, `shelf`, `plantlarge`, `plantsmall`, `floorlamp`, `rug`,
  `noticeboard`, `whiteboard`; each with its palette group, size, whether it blocks walking, and seat points on the
  seating props. Prop names as `prop_<id>` strings. A test (`tests/composer_props_test.php`) checks the document, the
  files and the strings.

### Changed

- Seat approaches (manifest key `seats`, `approach`) in `classroom`, `forest-camp` and `library`: in front of the seat
  or beside it; behind only where nothing else is free (the `library` reading table's four end chairs). The forest
  camp's `log_1` approach is now `[10.7, 0, 3.0]`.

## [0.2.3] - 2026-12-06

### Added

- Lecterns (manifest key `lecterns`, room nodes `lectern-prev`, `lectern-next`, `lectern-monitor`) beside the screens of
  `classroom`, `meeting-room` and `lecture-theatre`: the room kit's lectern with a reading lamp, a laptop showing the
  slide and slide buttons with arrows.
- `science-lab`: a screen slot `wall_screen` on the north wall, a lectern beside it, and twelve stools in four groups
  of three round four stations, each a seat.
- Seats (manifest key `seats`) on the chairs already in the rooms: `classroom` (8 pupils' chairs), `library` (8 at
  the reading table, 2 armchairs), `round-table-hall` (4 stools), `forest-camp` (the tree stump and 2
  places on the fallen log).
- `lecture-theatre`: steps down from the stage's south corner to the floor in front of the first row (manifest key
  `stairs`, node `stage-steps`; the yellow bumper cut back where they meet the stage, its ends rounded off), a walk
  floor from the stage down the steps along the front row (bounds down to the audience floor), and the front row's 19
  chairs as seats facing the stage.
- Background sound (manifest key `ambient`, `ambient.ogg` in the room's folder, gain 0.08) in `forest-camp`, `lake`,
  `cave`, `town-square`, `space-station`, `space-hallway` and `mini-market`: freely licensed recordings (CC0; the town
  square's CC BY 4.0, "Down-town Calm 140124_01" by klankbeeld), mono loops, quiet under speech. Credits in each room's
  credit line, README and `thirdpartylibs.xml`.
- `tests/manifest_test.php`: no sampler shrinks with NEAREST, NEAREST_MIPMAP_NEAREST or LINEAR_MIPMAP_NEAREST; every
  room with a screen has a lectern whose screen, buttons and monitor exist.

### Fixed

- The workshop's and the science laboratory's preview pictures show the rooms as they are: the workshop's from its
  start point as moved on 2026-11-26, the laboratory's with its stools and lectern.
- `thirdpartylibs.xml`: the credit lines of `classroom`, `meeting-room`, `science-lab` and `lecture-theatre` match the
  rooms' own (they lacked the lectern, the stools and the steps).
- Flicker in a headset: coplanar faces of different colours that fought for the same pixels in 16 rooms (space
  station about 830 m2 of it, town square 169, mini market 108, science lab 28, cave 18, library 18, school 12, round
  table hall 8, spaceship corridor 7, lecture theatre 2, six more under 1 m2) are separated: a face drawn back to back
  against another gets a single-sided copy of its material, the smaller of two faces facing the same way is lifted
  3 mm (6 mm in the town square).
- The palette atlases of `library`, `mini-market`, `science-lab` and `space-station` shrank with
  NEAREST_MIPMAP_NEAREST (colour bands that move with the viewer); they use LINEAR_MIPMAP_LINEAR.
- `museum-entrance`: 57 of 144 test walks and 5 of 30 stair tests failed. The walk floor had a seam and a 6 cm ridge
  where a barrier post had been taken out, the arcade's pier gaps were too narrow for the path-finder (one is now
  0.7 m) and a sliver beside the east stair read as a stair of its own. Now every walk and stair test passes.

### Removed

- Moodle 5.2 support: `version.php` requires 2026100500 (Moodle 5.3.0) and `supported` is `[503, 503]`;
  `composer.json` requires `moodle/moodle` `>=5.3 <5.4`; README and the camp listing say Moodle 5.3.

## [0.2.2] - 2026-12-01

### Changed

- Maturity: beta (`$plugin->maturity = MATURITY_BETA`; was alpha).
- CI (`.github/workflows/ci.yml`): the concurrency group is the commit's sha for pushes and the ref for pull
  requests, and only pull requests cancel their older runs, so a later commit no longer cancels a release commit's run.

### Added

- `pix/icon.svg`: the icon shown on Site administration > Plugins.

## [0.2.1] - 2026-11-29

### Added

- `museum-entrance`: a bench of three seats (manifest key `seats`) against the north wall.
- Screen slots (manifest key `slots`, kind `screen`, for VR room's picture drop zones): `classroom` `front_screen` on the
  front wall above the teacher's desk (1.8 x 1.0 m), `meeting-room` `wall_screen` between the north windows
  (2.4 x 1.35 m), `lecture-theatre` `stage_screen` on the stage's back wall (3.2 x 1.8 m); each 1.5 cm proud of its
  wall, and each room's `bounds` raised to take it in (the registry drops a slot outside the bounds).

### Removed

- `ambient.mp3` and the manifest key `ambient` from `museum-entrance` and `cave` (owner, 2026-11-27: the synthesised
  loops sounded wrong; a room gets sound only from a real, licence-checked recording the owner has approved).

### Changed

- `walk.glb` of `atrium`, `lecture-theatre` and `meeting-room`: cut 0.3 m (the walker's body radius) back from every
  wall, railing and piece of furniture between knee and head height (room kit `packsafe.py`), so a walker's body
  can never stand overlapping a railing it cannot see.
- `museum-entrance` rebuilt with the room kit's safety checks: the gallery stair (node `gallery-stair`) is one
  straight flight of 27 risers (176 mm, 37.8 degrees), 1.2 m wide, open underneath, with landings of 1.5 m at its
  foot and 2.0 m at its head; two of the model's barrier posts at its foot removed (credit extended); signs off
  doors, piers and mouldings; entrance door on a landing; pendulum ring smaller; station 0 at (-2.2, 0, 0.5).
- `cave` rebuilt with the same checks: exit yaw -90 (was -60, facing downhill off the walk mesh); way-out sign out
  of a rock pillar; boundary boulders resting on the ground (21 of 22); bats no longer bob into the roof.
- Reachability with VR room's own path-finder (nav.js), from the start to every station's viewing spot, level start,
  seat and stair end:
  - `atrium`, `lecture-theatre`, `meeting-room`: `"walkclear": 0.3` (their walk meshes are already cut back 0.3 m;
    without it the path-finder cut again and lost the atrium's east room).
  - `house`, `school`: a `walk.glb` (`"walk"`, `"walkclear": 0.3`), the floors of the model cut back 0.3 m, 0.15 m in
    the 0.7 m doors and corridor of the house and in the school's doorways.
  - `museum-entrance`: the walk mesh is the model's floor cut once (it had been cut twice); the east stairs' ramps
    re-laid at 36.7 degrees (VR room drops walk triangles steeper than 40); the pendulum moved west of the diorama,
    the sign posts at least 1.5 m apart, the bench against the north wall; the upper gallery cut back 0.2 m (it is
    1 m wide); two more of the model's barrier posts removed (credit extended: four); the east station on the south
    gallery faces west, along the gallery (yaw -90, was 180).
- `$plugin->dependencies` is now `mod_vrroom` 2026112901 (0.2.1; was 2026112700, 0.2.0): `slots`, `seats` and
  `walkclear` are read only from that version on (mod_vrroom ba54eb2, 16de3ed, 99245b3); 0.2.0 ignores them.
  README.md's requirement line updated to match (it still named 2026100804).

## [0.2.0] - 2026-11-27

### Added

- Walk meshes (`walk.glb`) for `museum-entrance` (with a new staircase to the upper gallery), `lecture-theatre`,
  `atrium`, `meeting-room` and `cave`.
- `museum-entrance` and `cave`: signs in English, a clock (museum), animations (`loop:*`), a synthesised
  `ambient.mp3`, and the manifest keys `view`, `ambient` and `env`.

### Changed

- `museum-entrance` re-finished: stone walls, a terrazzo floor, marble columns, an oak gallery floor, a setting with a
  forecourt and an entrance. The geometry is unchanged, and the credit is extended.
- `cave`: land and hills round it, lanterns, a boundary of boulders at the end of the walkable ground, and the rock
  tinted warmer. The credit is extended.
- `$plugin->version` 2026112700, `$plugin->release` 0.2.0, dependency `mod_vrroom` 2026112700; Composer requires
  `adamjenkins/moodle-mod_vrroom` `^0.2`.

## [0.1.2] - 2026-11-15

### Added

- `composer.json` (package `adamjenkins/moodle-vrroomenv_rooms`, type `moodle-vrroomenv`, requiring `moodle/moodle` `>=5.2 <5.4` and `moodle/composer-installer` `^1.0`, plus `adamjenkins/moodle-mod_vrroom` `^0.1`) for installing from Packagist.

### Changed

- CI (`.github/workflows/ci.yml`) clones the public `mod_vrroom` repository without a token.

## [0.1.1] - 2026-10-11

### Added

- Camp listing screenshots with captions (`.camp/screenshots/`, `screenshots:` in `.camp/listing.yml`).
- `.gitattributes` with export-ignore rules (`.github`, `.gitattributes`, `.gitignore`, `.camp`,
  `tests`, `node_modules`), which camp's release workflow requires; v0.1.0 failed to publish to
  camp without it.

### Changed

- `$plugin->version` 2026101100, `$plugin->release` 0.1.1. No code changes.

## [0.1.0] - 2026-10-11

### Added

- camp registry listing (`.camp/listing.yml`) and release workflow
  (`.github/workflows/camp-release.yml`).
- First version: room pack `vrroomenv_rooms` for the `vrroomenv` sub-plugin type of `mod_vrroom`
  (2026100804 or later), with 20 rooms in `rooms/<id>/` (`room.glb`, `preview.jpg`) and the manifest
  `environments.json` (schema `vrroom-envpack/1`).
- Small rooms: `kitchen` (`zonesize` 1.5) and `workshop` (`zonesize` 2.0) set `small: true`, with 2
  places for stations each.
- `space-hallway`: a spaceship corridor (CC BY 4.0).
- Credits for every room in `README.md`, `thirdpartylibs.xml` and the manifest; licence texts in
  `LICENSES/`.
- PHPUnit test of the pack's manifest, files, strings, credits, licence texts and small rooms.
- GitHub Actions workflow (Moodle 5.3; PHP 8.3 + MariaDB 11.4, PHP 8.4 + PostgreSQL 17), installing
  `mod_vrroom` first.
- `tests/manifest_test.php`: every start point is at least 0.5 m inside its room's bounds, and every
  anchor and exit is inside them.

### Changed

- `kitchen`: a north wall, a west wall and a ceiling added (the source has walls on two sides only);
  start moved to (-1.8, 0.3). `workshop` start moved to (1.45, 0.62), facing 65, inside the 0.3 m
  walking margin and away from the first station; `lecture-theatre` start x 8.6 to 8.5.
  `$plugin->version` 2026100900 so browsers fetch the new files.

### Removed

- `mission-control` (NASA mission control room, provenance unclear) and its usage note
  `LICENSES/NASA-media-guidelines.txt`. Activities that used it fall back to a plain hall, and
  teachers see a notice asking them to choose another room.
