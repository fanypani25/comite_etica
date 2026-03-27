<?php
require 'vendor/autoload.php';
function check($class, $prop) {
    try {
        $r = new ReflectionClass($class);
        if (!$r->hasProperty($prop)) return "NOT FOUND";
        $p = $r->getProperty($prop);
        $static = $p->isStatic() ? 'STATIC' : 'INSTANCED';
        $type = $p->hasType() ? (string)$p->getType() : 'NO TYPE';
        return "$static | $type";
    } catch (Exception $e) { return "ERROR: " . $e->getMessage(); }
}

echo "Page -> navigationGroup: " . check('Filament\Pages\Page', 'navigationGroup') . "\n";
echo "Page -> navigationIcon: " . check('Filament\Pages\Page', 'navigationIcon') . "\n";
echo "Page -> title: " . check('Filament\Pages\Page', 'title') . "\n";
echo "ChartWidget -> heading: " . check('Filament\Widgets\ChartWidget', 'heading') . "\n";
echo "ChartWidget -> maxHeight: " . check('Filament\Widgets\ChartWidget', 'maxHeight') . "\n";
