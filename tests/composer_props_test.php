<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace vrroomenv_rooms;

/**
 * Checks the pack's composer props (composer/props.json, schema vrroom-props/1) and their files and strings.
 *
 * @package    vrroomenv_rooms
 * @category   test
 * @copyright  2026 Adam Jenkins <adam@wisecat.net>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversNothing]
final class composer_props_test extends \advanced_testcase {
    /** @var string[] The palette's groups a prop may belong to. */
    private const CATEGORIES = ['seating', 'tables', 'storage', 'plants', 'lighting', 'decor', 'equipment'];

    /** @var int The largest prop file, in bytes (2 MB). */
    private const MAXBYTES = 2 * 1024 * 1024;

    /**
     * The pack's root directory.
     *
     * @return string
     */
    private function pack_dir(): string {
        return dirname(__DIR__);
    }

    /**
     * The decoded composer/props.json.
     *
     * @return array
     */
    private function document(): array {
        $file = $this->pack_dir() . '/composer/props.json';
        $this->assertFileExists($file);
        $doc = json_decode(file_get_contents($file), true);
        $this->assertIsArray($doc, 'composer/props.json is not valid JSON.');
        return $doc;
    }

    /**
     * Whether a value is a list of exactly $count finite numbers.
     *
     * @param mixed $value The value.
     * @param int $count How many numbers.
     * @return bool
     */
    private function is_numbers($value, int $count): bool {
        if (!is_array($value) || !array_is_list($value) || count($value) !== $count) {
            return false;
        }
        foreach ($value as $v) {
            if (!(is_int($v) || is_float($v)) || !is_finite((float) $v)) {
                return false;
            }
        }
        return true;
    }

    /**
     * The document has the schema and a non-empty list of props, every id well formed and unique.
     */
    public function test_schema_and_ids(): void {
        $doc = $this->document();
        $this->assertSame('vrroom-props/1', $doc['schema'] ?? null);
        $this->assertIsArray($doc['props'] ?? null);
        $this->assertTrue(array_is_list($doc['props']));
        $this->assertNotEmpty($doc['props']);
        $ids = [];
        foreach ($doc['props'] as $k => $prop) {
            $this->assertIsArray($prop, "Prop {$k} is not an object.");
            $id = $prop['id'] ?? null;
            $this->assertIsString($id, "Prop {$k} has no id.");
            $this->assertMatchesRegularExpression('/^[a-z][a-z0-9]{1,29}$/', $id, "Prop {$k}: bad id.");
            $this->assertArrayNotHasKey($id, $ids, "Prop id {$id} is not unique.");
            $ids[$id] = true;
        }
    }

    /**
     * Every prop's category, size, obstacle flag, seats and budget figures are as the schema says.
     */
    public function test_prop_fields(): void {
        $seen = [];
        foreach ($this->document()['props'] as $prop) {
            $id = $prop['id'];
            $this->assertContains($prop['category'] ?? null, self::CATEGORIES, "Prop {$id}: unknown category.");
            $seen[$prop['category']] = true;
            $this->assertTrue($this->is_numbers($prop['size'] ?? null, 3), "Prop {$id}: size is not three numbers.");
            foreach ($prop['size'] as $v) {
                $this->assertGreaterThan(0, $v, "Prop {$id}: a size is not positive.");
            }
            $this->assertIsBool($prop['obstacle'] ?? null, "Prop {$id}: obstacle is not a boolean.");
            $this->assertIsArray($prop['seats'] ?? null, "Prop {$id}: seats is not a list.");
            $this->assertTrue(array_is_list($prop['seats']), "Prop {$id}: seats is not a list.");
            foreach ($prop['seats'] as $k => $seat) {
                $this->assertTrue($this->is_numbers($seat['position'] ?? null, 3), "Prop {$id} seat {$k}: bad position.");
                $this->assertTrue($this->is_numbers([$seat['yaw'] ?? null], 1), "Prop {$id} seat {$k}: bad yaw.");
                [$x, $y, $z] = $seat['position'];
                [$w, $h, $d] = $prop['size'];
                // A seat point lies within the prop's box (local frame: base y 0, centred on x and z).
                $this->assertLessThanOrEqual($w / 2 + 0.001, abs($x), "Prop {$id} seat {$k}: outside the box in x.");
                $this->assertLessThanOrEqual($d / 2 + 0.001, abs($z), "Prop {$id} seat {$k}: outside the box in z.");
                $this->assertGreaterThan(0, $y, "Prop {$id} seat {$k}: at or below the base.");
                $this->assertLessThanOrEqual($h + 0.001, $y, "Prop {$id} seat {$k}: above the box.");
            }
            $this->assertIsInt($prop['triangles'] ?? null, "Prop {$id}: triangles is not an integer.");
            $this->assertGreaterThan(0, $prop['triangles'], "Prop {$id}: no triangles.");
            $this->assertIsInt($prop['bytes'] ?? null, "Prop {$id}: bytes is not an integer.");
            $this->assertGreaterThan(0, $prop['bytes'], "Prop {$id}: no bytes.");
        }
        foreach (self::CATEGORIES as $category) {
            $this->assertArrayHasKey($category, $seen, "No prop in the category {$category}.");
        }
    }

    /**
     * Every prop's file is a .glb under composer/props/, exists, is a glTF 2.0 binary, at most 2 MB, and its size
     * matches `bytes`.
     */
    public function test_prop_files(): void {
        $dir = $this->pack_dir();
        foreach ($this->document()['props'] as $prop) {
            $id = $prop['id'];
            $file = $prop['file'] ?? null;
            $this->assertIsString($file, "Prop {$id}: no file.");
            $this->assertMatchesRegularExpression(
                '~^composer/props/[a-z0-9][a-z0-9_-]*\.glb$~',
                $file,
                "Prop {$id}: the file is not a .glb under composer/props/."
            );
            $path = $dir . '/' . $file;
            $this->assertFileExists($path, "Prop {$id}: {$file} is missing.");
            $bytes = filesize($path);
            $this->assertLessThanOrEqual(self::MAXBYTES, $bytes, "Prop {$id}: {$file} is over 2 MB.");
            $this->assertSame($bytes, $prop['bytes'], "Prop {$id}: bytes does not match the file.");
            $head = unpack('Vmagic/Vversion/Vlength', file_get_contents($path, false, null, 0, 12));
            $this->assertSame(0x46546C67, $head['magic'], "Prop {$id}: {$file} is not a GLB.");
            $this->assertSame(2, $head['version'], "Prop {$id}: {$file} is not glTF 2.0.");
            $this->assertSame($bytes, $head['length'], "Prop {$id}: {$file} has a wrong length in its header.");
        }
    }

    /**
     * Every file under composer/props/ is named by props.json (nothing stray ships).
     */
    public function test_no_stray_files(): void {
        $named = array_map(fn($prop) => $prop['file'], $this->document()['props']);
        $dir = $this->pack_dir();
        foreach (glob($dir . '/composer/props/*') as $path) {
            $rel = substr($path, strlen($dir) + 1);
            $this->assertContains($rel, $named, "{$rel} is not named in composer/props.json.");
        }
    }

    /**
     * Every prop has its name string prop_<id> in the pack's language file.
     */
    public function test_prop_names_exist(): void {
        $strings = get_string_manager();
        foreach ($this->document()['props'] as $prop) {
            $key = 'prop_' . $prop['id'];
            $this->assertTrue(
                $strings->string_exists($key, 'vrroomenv_rooms'),
                "The string {$key} is missing from lang/en/vrroomenv_rooms.php."
            );
        }
    }
}
