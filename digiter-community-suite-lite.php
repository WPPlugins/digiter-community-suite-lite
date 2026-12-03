<?php
/**
 * Plugin Name: Digiter Community Suite Lite
 * Description: A community discussion board with member topics, replies, search and WordPress moderation. All Lite features work without a license.
 * Version: 1.0.1
 * Requires at least: 6.6
 * Requires PHP: 8.2
 * Author: Digiter Team
 * Author URI: https://digiter.org/
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: digiter-community-suite-lite
 *
 * @package DigiterCommunitySuiteLite
 */

defined( 'ABSPATH' ) || exit;
define( 'DGCS_LITE_FILE', __FILE__ );
require_once __DIR__ . '/includes/class-dgcs-lite.php';
require_once __DIR__ . '/includes/class-dgcs-lite-admin.php';
require_once __DIR__ . '/includes/class-dgcs-lite-privacy.php';
DGCS_Lite::boot();
DGCS_Lite_Admin::boot();
DGCS_Lite_Privacy::boot();
