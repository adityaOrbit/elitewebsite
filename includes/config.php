<?php
const SITE_URL = 'https://elitefurnaces.com';

// true  = every page tells search engines noindex, nofollow (staging)
// false = pages can be indexed. Set this to false before going live.
const NOINDEX = true;

/** Name of the page being shown, e.g. "tube-furnaces" (home is "index"). */
function page_slug(): string
{
    return basename($_SERVER['SCRIPT_NAME'], '.php');
}

/** Returns "active" for the main-menu item of the page being shown. */
function nav_active(string $slug): string
{
    return page_slug() === $slug ? 'active ' : '';
}

// Adds a version to our own style and script links, so browsers fetch a file again as soon as it changes.
function versioned(string $html): string
{
    return preg_replace_callback('~(?<=["\'])(?:assets/[\w./-]+|tipuesearch)\.(?:css|js)(?=["\'])~', static function (array $m): string {
        $file = dirname(__DIR__) . '/' . $m[0];
        return is_file($file) ? $m[0] . '?v=' . substr(md5_file($file), 0, 8) : $m[0];
    }, $html);
}

/** Breadcrumb at the top left of a photo banner. $parents is [address => name] for pages between Home and this one. */
function hero_crumbs(string $current, array $parents = []): void
{
    echo '<nav class="hm-wrap hm-trail" aria-label="Breadcrumb"><ol class="hm-crumbs">';
    foreach (['./' => 'Home'] + $parents as $href => $name) {
        echo "<li><a href=\"$href\">$name</a></li>";
    }
    echo "<li aria-current=\"page\">$current</li></ol></nav>";
}
