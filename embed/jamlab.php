<?php
// JamLab-embed for artikler i musikkportalen. Viser spilleren og akkordarket uten toppfelt,
// låst til én låt med ?song=<id> (f.eks. stand-by-me). Selve verktøyet ligger i /tools/jamlab/.
// Høyden sendes til artikkelen med samme melding som autoheight.js (rs-embed-height).
$_GET['embed'] = '1';
require $_SERVER['DOCUMENT_ROOT'] . '/tools/jamlab/index.php';
