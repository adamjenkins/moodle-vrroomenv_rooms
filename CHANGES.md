# Changes

## 0.2.2 (2026-12-01) — BETA

Needs VR room (mod_vrroom) 0.2.1 or later (version 2026112901), unchanged. No room changes in this release.

- **Maturity: beta.** The pack moves from alpha to beta.
- **An icon on the plugins page**: Site administration > Plugins now shows a floor-plan icon for the pack.
- **Continuous integration**: each push to a branch has a run of its own, so a later commit no longer cancels a
  release commit's run.

### Known gaps

- **The three rooms with a screen have no lectern.** In the classroom, the meeting room and the lecture theatre a
  teacher can put a picture or slide on the screen, but there is no lectern with slide buttons and no place marked
  for a presenter.
- **Only the museum entrance has seats.** In the other 19 rooms visitors stand.
- **13 rooms have no declared walk floor**: the art gallery, classroom, forest camp, kitchen, mountain lake,
  library, mini market, round table hall, science laboratory, spaceship corridor, space station, town square and
  workshop. Each is on one level, and VR room finds its way across a flat floor without one.
- **No room has a background sound.**
- **The science laboratory is not set up for a group round an exhibit**: it has no marked standing places, no
  seats and no screen.
- **The museum entrance's walk floor needs another look**: a walk check on VR room's own walking code (2026-11-29)
  could not reach some stations and random points from the start (105 of 324 test walks), with VR room 0.2.2 and
  0.2.3 alike. The cause is not found yet.
- **Moodle 5.3 only is tested.** Continuous integration runs on Moodle 5.3; Moodle 5.2 is declared but not tested.
