<?php

/**
 * construit une ligne de table HTML représentant une région
 * @param string[] $r tableau associatif contenant au moins les clés reg et libelle
 */
function regionToRow(array $r):string{
    return "<tr><td>{$r["reg"]}</td><td>{$r["libelle"]}</td></tr>";
}

/**
 * construit une table HTML représentatnt une liste de régions
 * @param (string[])[] $regions liste de tableaux associatifs représentant une région
 */
function regionsToTable(array $regions):string{
 $rows = implode(array_map('regionToRow',$regions));
 return "<table><tbody>$rows</tbody></table>";
}
/* d'autres fonctions seront à créer ici pour l'exercice 1 */
 function construireTableDepartements(array $departements): string {
    $html = "<table>";
    $html .= "<tr><th>Code</th><th>Département</th><th>Région</th></tr>";

    foreach ($departements as $dep) {
        $html .= "<tr>";
        $html .= "<td>{$dep['dep']}</td>";
        $html .= "<td>{$dep['libelle']}</td>";
        $html .= "<td>{$dep['libelle_reg']}</td>";
        $html .= "</tr>";
    }

    $html .= "</table>";

    return $html;
}

function regionsToOptions(array $regions): string {
    $html = "";

    foreach ($regions as $region) {
        $html .= "<option value='{$region['reg']}'>{$region['libelle']}</option>";
    }

    return $html;
}
?>
