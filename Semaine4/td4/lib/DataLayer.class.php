<?php
/**
 * Classe dédiée à l'interrogation de la base de données
 *
 */
class DataLayer {
	// private ?PDO $conn = NULL; // le typage des attributs est valide uniquement pour PHP>=7.4

	private  $conn = NULL; // connexion de type PDO   compat PHP<=7.3

	/**
	 * @param $DSNFileName : file containing DSN
	 */
	function __construct(string $dsn){
		$this->conn = new PDO($dsn);
		// paramètres de fonctionnement de PDO :
		$this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // déclenchement d'exception en cas d'erreur
		$this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC); // fetch renvoie une table associative
		// réglage d'un schéma par défaut :
		// $this->conn->query('set search_path= ....');
	}

	/**
	 * Renvoie la liste des régions,
	 *   chacune avec les attributs reg (code région) et libelle (nom)
	 * @return (string[])[]  liste de régions
	 */
	function getRegions() : array {
		$sql = <<<EOD
			select reg, libelle
			 from tw2.cog.regions
EOD;
		$stmt = $this->conn->prepare($sql);
		$stmt->execute();
		return $stmt->fetchAll();
	}



	function getDepartementsRegions(?string $reg = NULL): array {
    $sql = <<<SQL
        SELECT d.dep, d.reg, d.libelle, r.libelle AS libelle_reg
        FROM cog.departements d
        JOIN cog.regions r ON d.reg = r.reg
        WHERE d.reg LIKE :reg
    SQL;

    $stmt = $this->conn->prepare($sql);
    $stmt->execute(['reg' => $reg ?? '%']);

    return $stmt->fetchAll();
}
}

?>
