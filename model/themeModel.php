<?php

class themeModel
{
    public static function getCookieName($email)
    {
        // Hashing keeps each account's cookie separate without exposing its email in the cookie name.
        return "theme_" . hash("sha256", strtolower(trim($email)));
    }

    public static function getCurrentTheme($email)
    {
        $theme = $_COOKIE[self::getCookieName($email)] ?? "light";

        // Ignore unknown cookie values so they cannot select an unexpected stylesheet.
        return in_array($theme, ["light", "dark"], true) ? $theme : "light";
    }
}
