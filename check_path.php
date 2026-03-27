<?php
require 'vendor/autoload.php';
$r = new ReflectionClass('Filament\Pages\Page');
echo "File: " . $r->getFileName() . "\n";
echo "Page -> navigationGroup: " . ($r->getProperty('navigationGroup')->isStatic() ? 'STATIC' : 'INSTANCED') . "\n";
echo "Page -> navigationIcon: " . ($r->getProperty('navigationIcon')->isStatic() ? 'STATIC' : 'INSTANCED') . "\n";
echo "Page -> title: " . ($r->getProperty('title')->isStatic() ? 'STATIC' : 'INSTANCED') . "\n";
