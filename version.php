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

/**
 * Version details for the Bundled rooms pack of VR room.
 *
 * @package    vrroomenv_rooms
 * @copyright  2026 Adam Jenkins <adam@wisecat.net>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$plugin->component = 'vrroomenv_rooms';
$plugin->version = 2026120600;
$plugin->release = '0.2.3';
$plugin->maturity = MATURITY_BETA;
// Moodle 5.3.0 (the v5.3.0 tag's public/version.php: 2026100500.00). Moodle 5.2 is not supported (owner, 2026-12-05).
$plugin->requires = 2026100500;
$plugin->supported = [503, 503];
// Screen slots, seats and walkclear (the path-finder's clearance) need mod_vrroom 0.2.1.
$plugin->dependencies = ['mod_vrroom' => 2026112901];
