<?php
namespace App\Controllers;

class HomeController
{
    public static function index()
    {
        echo "<h1>Careers Portal (PHP)</h1>";
        echo "<p>Welcome — expand controllers to render templates.</p>";
        echo "<p><a href=\"/jobs\">Jobs</a></p>";
    }

    public static function jobs()
    {
        echo "<h1>Jobs</h1>";
        echo "<p>Jobs listing will be implemented via DB and templates.</p>";
    }

    public static function jobDetail()
    {
        echo "<h1>Job Detail</h1>";
        echo "<p>Detail page (use query param `?id=123` for now).</p>";
    }
}
