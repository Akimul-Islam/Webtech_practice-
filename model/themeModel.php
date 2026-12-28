<?php

class themeModel
{
    public static function getCookieName($email)
    {
        return "theme_" . hash("sha256", strtolower(trim($email)));
    }

    public static function getCurrentTheme($email)
    {
        $theme = $_COOKIE[self::getCookieName($email)] ?? "light";

        return in_array($theme, ["light", "dark"], true) ? $theme : "light";
    }
}
