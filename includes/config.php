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
