<?php

require_once 'lib/fonctions_html.php';
require_once 'lib/fonctions_parms.php';

spl_autoload_register(function ($class) {
    require __DIR__ . "/lib/$class.class.php";
});
$dsn_tw2 = require('lib/dsn_tw2_def.php');

$db = new DataLayer($dsn_tw2);

$departements = $db->getDepartementsRegions();

$table_departements = construireTableDepartements($departements);

$reg = checkString('reg', NULL, FALSE);

$departements = $db->getDepartementsRegions($reg);

require 'views/pageDepartements.php';