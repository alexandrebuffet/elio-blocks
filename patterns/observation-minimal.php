<?php

/**
 * Pattern "Minimal Observation": the current condition icon and temperature on one line, for a header or a sidebar.
 *
 * Registered by RegisterBlockPatterns, which gives its title and description.
 * Layout only: no color, border, background nor font family, the theme gives
 * them. The icon is not decorative: it is the only word of the condition.
 *
 * @package ElioBlocks
 */

// Exit if called directly.
if (! defined('ABSPATH')) {
    die;
}
?>
<!-- wp:elio/weather-report {"metadata":{"ignoredHookedBlocks":["elio/provider-attribution"]}} -->
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:elio/condition-icon {"style":{"dimensions":{"width":"40px"}}} /-->

<!-- wp:elio/temperature {"style":{"typography":{"fontWeight":"300","lineHeight":"1"}},"fontSize":"x-large"} /--></div>
<!-- /wp:group -->

<!-- wp:elio/provider-attribution /-->
<!-- /wp:elio/weather-report -->
