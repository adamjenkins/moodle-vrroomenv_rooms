# Changes

## 0.2.3 (2026-12-06) — BETA

Needs VR room (mod_vrroom) 0.2.1 or later (version 2026112901), unchanged: every room setting used here (seats,
stairs, slots, lecterns, background sound) is known to that version. Needs Moodle 5.3.

- **Lecterns** beside the screens of the classroom, the meeting room and the lecture theatre: a reading lamp, a
  laptop showing the slide, and slide buttons.
- **Seats on the rooms' own chairs**: 8 in the classroom, 10 in the library (the reading table and two armchairs),
  4 stools in the round table hall, the tree stump and the fallen log at the forest camp, and the 19 chairs of the
  lecture theatre's front row.
- **The lecture theatre has steps down from the stage** to a walkway along the front row, so a presenter can walk
  down to the audience and visitors can take a front-row seat.
- **The science laboratory is set up for groups**: a screen on the north wall with a lectern, and twelve stools in
  four groups of three round four stations.
- **Background sound in seven rooms** (forest camp, mountain lake, cave, town square, space station, spaceship
  corridor, mini market): freely licensed recordings played quietly, well under speech. Each recording is credited
  in its room's credit line, the README and `thirdpartylibs.xml`.
- **No more flicker in a headset**: overlapping faces in 16 rooms that fought for the same pixels are separated, and
  four rooms' colour atlases no longer band as the viewer moves.
- **The museum entrance's walk floor is fixed**: every test walk and stair test now passes (57 of 144 walks and 5 of
  30 stair tests failed before).
- **Up-to-date preview pictures** for the workshop and the science laboratory.
- **Moodle 5.3 only**: Moodle 5.2 support is removed (`requires` Moodle 5.3.0).

### Known gaps

- **Not tried in a headset, with real voices, or by several people at once.** The rooms are checked by script (every
  room's walk routes, stair tests and seat approaches; the manifest test on Moodle 5.3) and by rendered pictures in
  Chromium; they have not been used in a VR headset or in Firefox, and the background sound has not been heard over
  real voice audio.
- **The background sound dips while someone speaks only with VR room 0.2.6 or later.** With older VR room it plays
  at a fixed quiet level (about 28 dB under speech).
- **The meeting room has no seats**: its model has no chairs.
