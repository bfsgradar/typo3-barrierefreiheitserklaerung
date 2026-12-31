<?php

$EM_CONF[$_EXTKEY] = [
    'title' => 'Barrierefreiheitserklärung (BFSG/BITV)',
    'description' => 'Barrierefreiheitserklärung nach § 14 BFSG für Unternehmen: Inhaltselement mit den Angaben nach Anlage 3 BFSG (auch BaFG, Österreich) und Footer-Link. Auch für öffentliche Stellen (BGG, BITV 2.0, Landesrecht).',
    'category' => 'fe',
    'author' => 'BFSG-Radar',
    'author_email' => 'hallo@bfsgradar.de',
    'state' => 'stable',
    'version' => '1.1.0',
    'constraints' => ['depends' => ['typo3' => '13.4.0-14.3.99', 'fluid_styled_content' => '13.4.0-14.3.99']],
];
