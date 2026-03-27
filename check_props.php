<?php
require 'vendor/autoload.php';
$reflection = new ReflectionClass('Filament\Pages\Page');
foreach (['navigationGroup', 'navigationIcon', 'title'] as $prop) {
    try {
        $p = $reflection->getProperty($prop);
        echo "Property: $prop\n";
        echo "  Static: " . ($p->isStatic() ? 'Yes' : 'No') . "\n";
        echo "  Type: " . ($p->hasType() ? $p->getType() : 'None') . "\n";
    } catch (Exception $e) {
        echo "Property: $prop - NOT FOUND\n";
    }
}
