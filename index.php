<?php

require_once __DIR__ . "/classes/Hero.php";
require_once __DIR__ . "/classes/About.php";
require_once __DIR__ . "/classes/Service.php";
require_once __DIR__ . "/classes/Portfolio.php";
require_once __DIR__ . "/classes/Testimonial.php";
require_once __DIR__ . "/classes/WebsiteRenderer.php";

$website = new WebsiteRenderer([
    new Hero(),
    new About(),
    new Service(),
    new Portfolio(),
    new Testimonial()
]);

$website->run();
