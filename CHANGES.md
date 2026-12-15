# Changes

## 0.2.4 (2026-12-15) — BETA

Needs VR room (mod_vrroom) 0.2.1 or later (version 2026112901), unchanged: the rooms use no setting newer than that
version, and an older VR room does not read the composer props. The props appear in the room composer of VR room 0.2.8
or later. Needs Moodle 5.3.

- **Props for the room composer**: 19 of the room kit's models (a wooden and an upholstered chair, a bar stool, an
  armchair, a sofa, a bench, a round and a square table, a desk, a counter, a bookcase, a cabinet, a low shelf, a
  large and a small plant, a floor lamp, a rug, a notice board and a whiteboard) in `composer/props.json`, with their
  names. The seating props carry seat points, so a teacher can make them seats in a composed room.
- **Seats are sat on from in front or beside**: in the classroom, the forest camp and the library, each seat's place
  to stand up to is moved in front of the seat or beside it; behind it only where nothing else is free (the library
  reading table's four end chairs).

### Known gaps

- **Not tried in a headset, with real voices, or by several people at once.** The rooms and props are checked by
  script (every room's walk routes, stair tests and seat approaches; the manifest and props tests on Moodle 5.3) and
  in Chromium and Firefox in the room composer; not in a VR headset.
- **The meeting room has no seats**: its model has no chairs.
