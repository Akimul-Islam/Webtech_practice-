<?php
session_start();

if (
    !isset($_SESSION["role"], $_SESSION["user_email"]) ||
    !in_array($_SESSION["role"], ["admin", "user"], true)
) {
    header("Location: ../view/loginForm.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Theme changes must use POST.");
}

$theme = $_POST["theme"] ?? "";
if (!in_array($theme, ["light", "dark"], true)) {
    http_response_code(400);
    exit("Invalid theme mode.");
}

require_once __DIR__ . "/../model/themeModel.php";

$cookieName = themeModel::getCookieName($_SESSION["user_email"]);
setcookie($cookieName, $theme, [
    "expires" => time() + (365 * 24 * 60 * 60),
    "path" => "/",
    "secure" => !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
    "httponly" => true,
    "samesite" => "Lax",
]);

$dashboard = $_SESSION["role"] === "admin"
    ? "../view/adminDashboard.php"
    : "../view/userDashboard.php";
header("Location: " . $dashboard);
exit();

