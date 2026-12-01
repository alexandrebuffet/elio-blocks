<?php

/**
 * Pattern "Compact Observation": the current conditions in a column: location and date, temperature, feels-like temperature, wind, humidity and precipitation.
 *
 * Registered by RegisterBlockPatterns, which gives its title and description.
 * Layout only: no color, border, background nor font family, the theme gives
 * them. The prefixes are translated here, in the attributes of their blocks.
 *
 * @package ElioBlocks
 */

// Exit if called directly.
if (! defined('ABSPATH')) {
    die;
}
?>
<!-- wp:elio/weather-report {"metadata":{"ignoredHookedBlocks":["elio/provider-attribution"]}} -->
<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:elio/location {"level":3} /-->

<!-- wp:elio/datetime {"displayType":"date","format":"D j M","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.12em","fontWeight":"600"}},"fontSize":"small"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:elio/condition-icon {"isDecorative":true,"style":{"dimensions":{"width":"64px"}}} /-->

<!-- wp:elio/temperature {"style":{"typography":{"fontSize":"clamp(3rem, 8vw, 4.5rem)","fontWeight":"200","letterSpacing":"-0.04em","lineHeight":"1"}}} /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.25em"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:elio/condition-description {"fontSize":"large"} /-->

<!-- wp:elio/temperature {"displayType":"feels-like","showPrefix":true,"prefix":"<?php echo esc_html__('Feels like', 'elio-blocks'); ?>","fontSize":"small"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"0.35em"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"elio/wind","ariaLabel":"<?php echo esc_attr__('Wind', 'elio-blocks'); ?>","style":{"dimensions":{"width":"18px"}}} /-->

<!-- wp:elio/wind-speed /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.35em"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"elio/droplet","ariaLabel":"<?php echo esc_attr__('Humidity', 'elio-blocks'); ?>","style":{"dimensions":{"width":"18px"}}} /-->

<!-- wp:elio/humidity /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.35em"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"elio/umbrella","ariaLabel":"<?php echo esc_attr__('Precipitation', 'elio-blocks'); ?>","style":{"dimensions":{"width":"18px"}}} /-->

<!-- wp:elio/precipitation /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:elio/provider-attribution /-->
<!-- /wp:elio/weather-report -->
