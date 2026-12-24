<?php

/**
 * Pattern "Hero Observation": the current temperature very large, the details stacked beside it. Full width, for the top of a page.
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
<!-- wp:elio/weather-report {"metadata":{"ignoredHookedBlocks":["elio/provider-attribution"]},"align":"full","layout":{"type":"constrained"}} -->
<!-- wp:columns {"verticalAlignment":"bottom","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-bottom"><!-- wp:column {"width":"62%"} -->
<div class="wp-block-column" style="flex-basis:62%"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:elio/condition-icon {"isDecorative":true,"style":{"dimensions":{"width":"28px"}}} /-->

<!-- wp:elio/location {"style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.14em","fontWeight":"600"}},"fontSize":"small"} /--></div>
<!-- /wp:group -->

<!-- wp:elio/temperature {"style":{"typography":{"fontSize":"clamp(5rem, 14vw, 11rem)","fontWeight":"200","letterSpacing":"-0.05em","lineHeight":"0.85"}}} /-->

<!-- wp:elio/condition-description {"style":{"typography":{"fontWeight":"300"}},"fontSize":"x-large"} /--></div>
<!-- /wp:column -->

<!-- wp:column {"width":"38%"} -->
<div class="wp-block-column" style="flex-basis:38%"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"0.75em"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"elio/temperature-feels-like","style":{"dimensions":{"width":"20px"}}} /-->

<!-- wp:elio/temperature {"displayType":"feels-like","showPrefix":true,"prefix":"<?php echo esc_html__('Feels like', 'elio-blocks'); ?>"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.75em"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"elio/wind","style":{"dimensions":{"width":"20px"}}} /-->

<!-- wp:elio/wind-speed {"showPrefix":true,"prefix":"<?php echo esc_html__('Wind', 'elio-blocks'); ?>"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.75em"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"elio/windsock-direction","style":{"dimensions":{"width":"20px"}}} /-->

<!-- wp:elio/wind-direction {"showPrefix":true,"prefix":"<?php echo esc_html__('Direction', 'elio-blocks'); ?>"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.75em"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"elio/droplet","style":{"dimensions":{"width":"20px"}}} /-->

<!-- wp:elio/humidity {"showPrefix":true,"prefix":"<?php echo esc_html__('Humidity', 'elio-blocks'); ?>"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.75em"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"elio/uv-index","style":{"dimensions":{"width":"20px"}}} /-->

<!-- wp:elio/uv-index {"showPrefix":true,"prefix":"<?php echo esc_html__('UV index', 'elio-blocks'); ?>"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}},"fontSize":"small","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group has-small-font-size" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:elio/last-updated /-->

<!-- wp:elio/provider-attribution /--></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
<!-- /wp:elio/weather-report -->
