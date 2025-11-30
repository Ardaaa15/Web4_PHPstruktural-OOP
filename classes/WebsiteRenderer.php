<?php

class WebsiteRenderer {

    private array $sections;

    public function __construct(array $sections) {
        $this->sections = $sections;
    }

    public function run() {
        foreach ($this->sections as $section) {
            echo $section->render();
            echo "\n-------------------------------------------\n";
        }
    }
}
