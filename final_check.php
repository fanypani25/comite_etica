<?php
require 'vendor/autoload.php';
$r = new ReflectionClass('Filament\Pages\Page');
$ng = $r->getProperty('navigationGroup');
$ni = $r->getProperty('navigationIcon');
$t = $r->getProperty('title');
echo "NG_STATIC: " . ($ng->isStatic() ? '1' : '0') . "\n";
echo "NI_STATIC: " . ($ni->isStatic() ? '1' : '0') . "\n";
echo "T_STATIC: " . ($t->isStatic() ? '1' : '0') . "\n";
echo "NG_TYPE: " . ($ng->hasType() ? $ng->getType() : 'none') . "\n";
echo "NI_TYPE: " . ($ni->hasType() ? $ni->getType() : 'none') . "\n";
echo "T_TYPE: " . ($t->hasType() ? $t->getType() : 'none') . "\n";
