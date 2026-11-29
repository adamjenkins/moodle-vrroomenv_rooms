# Changes

## 0.2.1 (2026-11-29) — ALPHA

Needs VR room (mod_vrroom) 0.2.1 or later (version 2026112901). VR room 0.2.0 loads these rooms but ignores their
screens, the museum's bench and the walking clearance described below.

- **Screens for your pictures**: the classroom, the meeting room and the lecture theatre each have a screen you can
  show a picture or a slide on in VR room.
- **A bench to sit on** in the museum entrance, with room for three.
- **No background sound.** The museum entrance and the cave no longer play a synthesised background sound: it did
  not sound like the places it was meant for.
- **Nobody gets stuck.** In the atrium house, the theatre and the cliffside meeting room, the floor you can walk on
  now keeps clear of walls, railings and furniture, so walking along a railing or into a corner never traps you.
- **The museum entrance's staircase is easy to use**: one straight flight, wider and open underneath, with room
  to step on and off at the bottom and the top. Signs no longer hang on doors or inside pillars, and nothing passes
  through anything else.
- **The cave's way out** faces the path, and its signs and boulders stand properly on the ground.
- **Every place can be walked to.** In the museum entrance, the atrium, the house and the school, VR room's
  "walk to" now finds a way to every station, stair and level: the museum's pendulum, signs and bench make room,
  the narrow doors of the house and the school can be walked through, and the museum's side stairs can be climbed.
- **Licences and credits** are unchanged, except that the museum entrance's credit now says four of the model's
  barrier posts were removed. README.md lists every source.

### Known gaps

- **The three rooms with a screen have no lectern.** In the classroom, the meeting room and the lecture theatre a
  teacher can put a picture or slide on the screen, but there is no lectern with slide buttons and no place marked
  for a presenter. The built-in raked lecture hall in VR room itself has both.
- **Only the museum entrance has seats.** In the other 19 rooms visitors stand; chairs, stools and benches you can
  see cannot be sat on.
- **13 rooms have no declared walk floor**: the art gallery, classroom, forest camp, kitchen, mountain lake,
  library, mini market, round table hall, science laboratory, spaceship corridor, space station, town square and
  workshop. Each is on one level, and VR room finds its way across a flat floor without one, so walking and "walk
  to" work there; they have no stairs or upper floors to reach.
- **No room has a background sound.**
- **The science laboratory is not set up for a group round an exhibit**: it has no marked standing places, no
  seats and no screen.
- **Moodle 5.3 only is tested.** Continuous integration runs on Moodle 5.3; Moodle 5.2 is declared but not tested.
