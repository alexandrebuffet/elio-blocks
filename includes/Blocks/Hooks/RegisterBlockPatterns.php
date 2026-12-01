<?php

namespace ElioBlocks\Blocks\Hooks;

use ElioBlocks\Contracts\HookInterface;

// Exit if called directly.
if (! defined('ABSPATH')) {
    die;
}

/**
 * Registers the patterns of the Weather Report, offered by its "Choose" and
 * "Change design" buttons and in the Patterns tab of the inserter.
 *
 * A pattern is named after the weather words of a bulletin, its family, then
 * its layout: "Compact Observation", "Daily Forecast List". A new one
 * takes a family and a layout, a new family when none fits (tides, warnings).
 * Its slug never changes once released: WordPress saves it in the content it
 * inserts (`metadata.patternName`). A redesign is a new slug, the old one
 * kept with `'inserter' => false`.
 */
class RegisterBlockPatterns implements HookInterface
{
    public const CATEGORY = 'elio-weather';

    /**
     * @param string $pluginPath Plugin directory, with a trailing slash.
     */
    public function __construct(private string $pluginPath)
    {
    }

    public function initHooks(): void
    {
        add_action('init', array( $this, 'registerBlockPatterns' ));
    }

    public function registerBlockPatterns(): void
    {
        register_block_pattern_category(
            self::CATEGORY,
            array(
                'label'       => __('Weather', 'elio-blocks'),
                'description' => __('Layouts of the Weather block.', 'elio-blocks'),
            )
        );

        foreach ($this->getPatterns() as $slug => $pattern) {
            register_block_pattern(
                'elio/' . $slug,
                array_merge(
                    $pattern,
                    array(
                        'categories' => array( self::CATEGORY ),
                        'blockTypes' => array( 'elio/weather-report' ),
                        'filePath'   => $this->pluginPath . 'patterns/' . $slug . '.php',
                    )
                )
            );
        }
    }

    /**
     * Title, description and keywords of each pattern, by slug (the file in
     * patterns/). The keywords carry the words a search uses that the family
     * of the title does not: a Bulletin is found by "forecast".
     *
     * @return array<string, array{title: string, description: string, keywords: list<string>}>
     */
    public function getPatterns(): array
    {
        return array(
            'observation-compact'   => array(
                'title'       => __('Compact Observation', 'elio-blocks'),
                'description' => __('The current conditions in a column: location and date, temperature, feels-like temperature, wind, humidity and precipitation.', 'elio-blocks'),
                'keywords'    => array( _x('current', 'pattern keyword', 'elio-blocks'), _x('conditions', 'pattern keyword', 'elio-blocks'), _x('now', 'pattern keyword', 'elio-blocks') ),
            ),
            'observation-hero'      => array(
                'title'       => __('Hero Observation', 'elio-blocks'),
                'description' => __('The current temperature very large, the details stacked beside it. Full width, for the top of a page.', 'elio-blocks'),
                'keywords'    => array( _x('current', 'pattern keyword', 'elio-blocks'), _x('conditions', 'pattern keyword', 'elio-blocks'), _x('now', 'pattern keyword', 'elio-blocks') ),
            ),
            'observation-minimal'   => array(
                'title'       => __('Minimal Observation', 'elio-blocks'),
                'description' => __('The current condition icon and temperature on one line, for a header or a sidebar.', 'elio-blocks'),
                'keywords'    => array( _x('current', 'pattern keyword', 'elio-blocks'), _x('now', 'pattern keyword', 'elio-blocks'), _x('temperature', 'pattern keyword', 'elio-blocks') ),
            ),
            'bulletin-compact'      => array(
                'title'       => __('Compact Bulletin', 'elio-blocks'),
                'description' => __('The current conditions on one line, then the next five days in columns.', 'elio-blocks'),
                'keywords'    => array( _x('forecast', 'pattern keyword', 'elio-blocks'), _x('daily', 'pattern keyword', 'elio-blocks'), _x('week', 'pattern keyword', 'elio-blocks') ),
            ),
            'daily-forecast-list'   => array(
                'title'       => __('Daily Forecast List', 'elio-blocks'),
                'description' => __('The next seven days in rows: day, condition, chance of rain, lowest and highest temperatures.', 'elio-blocks'),
                'keywords'    => array( _x('forecast', 'pattern keyword', 'elio-blocks'), _x('daily', 'pattern keyword', 'elio-blocks'), _x('week', 'pattern keyword', 'elio-blocks') ),
            ),
            'bulletin-strip'        => array(
                'title'       => __('Bulletin Strip', 'elio-blocks'),
                'description' => __('The current conditions on one line, then the next twelve hours side by side.', 'elio-blocks'),
                'keywords'    => array( _x('forecast', 'pattern keyword', 'elio-blocks'), _x('hourly', 'pattern keyword', 'elio-blocks'), _x('hours', 'pattern keyword', 'elio-blocks') ),
            ),
            'almanac-sun'           => array(
                'title'       => __('Sun Almanac', 'elio-blocks'),
                'description' => __('The day and the sun, centered: date, sunrise, sunset and UV index.', 'elio-blocks'),
                'keywords'    => array( _x('sun', 'pattern keyword', 'elio-blocks'), _x('sunrise', 'pattern keyword', 'elio-blocks'), _x('sunset', 'pattern keyword', 'elio-blocks'), _x('UV', 'pattern keyword', 'elio-blocks') ),
            ),
        );
    }
}
