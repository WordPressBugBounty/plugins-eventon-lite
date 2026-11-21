<?php
/**
 * font awesome fonts list array
 * @version       5.1
 * @fa_version    7.3.1
 */



$cssFile = AJDE_EVCAL_PATH.'/assets/fonts/all.css';
$cssFileBrands = AJDE_EVCAL_PATH.'/assets/fonts/brands.css';
$cssFileRegular = AJDE_EVCAL_PATH.'/assets/fonts/regular.css';
$cssFileSolid = AJDE_EVCAL_PATH.'/assets/fonts/solid.css';

if (!file_exists($cssFile)) return false;

function get_fa_icon_names($path) {
    if (!file_exists($path)) {
        return [];
    }

    $cssContent = file_get_contents($path);

    // Regex to capture the icon name from the .fa-name pattern
    $pattern = '/\.fa-([a-z0-9\-]+)/i';

    if (preg_match_all($pattern, $cssContent, $matches)) {
        // 1. array_unique: remove duplicates
        // 2. array_filter: ignore 'brands' since it's a prefix class, not an icon name
        return array_filter(array_unique($matches[1]), function($name) {
            return strtolower($name) !== 'brands';
        });
    }

    return [];
}

$allIconNames = get_fa_icon_names($cssFile);

$allIconNames = array_slice($allIconNames, 61);

$brandIconNames = get_fa_icon_names($cssFileBrands);
$brandMap = array_flip($brandIconNames);

$font_ = [];

foreach ($allIconNames as $name) {
    // 4. Check if the current icon name exists in the brands list
    $isBrand = isset($brandMap[$name]);
    $prefix = $isBrand ? 'fab ' : '';
    
    // 5. Build the class name (e.g., 'fa-user' or 'fab fa-facebook')
    $font_[] = $prefix . 'fa-' . $name;
}


	
?>