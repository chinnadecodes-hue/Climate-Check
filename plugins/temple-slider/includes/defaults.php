<?php
/**
 * Slides the plugin starts with. After activation, edit them in the admin menu.
 */

defined( 'ABSPATH' ) || exit;

function tsl_default_options() {
	return array(
		'delay'  => 6,
		'fonts'  => 1,
		'slides' => array(
			array(
				'image'       => 'https://heritejindia.com/wp-content/uploads/2026/11/SIDE-STEPS.jpg',
				'alt'         => 'Stone steps rising between carved walls to a temple doorway guarded by dvarapalas',
				'title'       => 'Side Steps',
				'subtitle'    => 'An approach that changes direction',
				'description' => '[t]Flights of steps[/t] climb from the courtyard on the [o]north and south[/o]. You turn towards a [t]side entrance[/t], then ascend between [o]projecting walls[/o] to reach the [t]raised threshold[/t]. From here, the route continues into the [o]hall[/o].',
				'caption'     => 'The [t]dvarapalas[/t] stand on [o]either side of the doorway[/o]. Notice their [t]bent knees, heavy ornaments[/t] and the way each body [o]turns towards the entrance[/o].',
			),
			array(
				'image'       => 'https://heritejindia.com/wp-content/uploads/2026/11/59.jpeg',
				'alt'         => 'Temple wall with sculpted niches framed by pilasters and cornices in two registers',
				'title'       => 'The Walls',
				'subtitle'    => 'Each niche becomes a small shrine',
				'description' => 'The [t]sanctuary walls[/t] carry sculptures in [o]two horizontal registers[/o]. Each large niche has a frame of [t]pilasters and cornices[/t], giving the deity a small [o]architectural setting[/o] of its own. [t]Dakshinamurti, Shiva as teacher[/t], occupies the [o]central southern niche[/o]; [t]Brahma[/t] appears on the north. [o]Smaller figures[/o] flank several principal images.',
				'caption'     => 'Read one [t]complete frame[/t] before [o]moving to the next[/o].',
			),
		),
	);
}
