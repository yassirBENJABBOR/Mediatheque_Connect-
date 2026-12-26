<?php

require_once "../config/db.php";


function getAllouvrage(PDO $pdo) {
      $query = "SELECT * FROM ouvrages";
       $stmt = $pdo->prepare($query);
      $stmt->execute();
      $array = $stmt->fetchAll(PDO::FETCH_ASSOC);
      return $array;
}   


function AjouterOuvrage(PDO $pdo,string $titre ,string $auteur ,string $ISBN,int $annee_publier,int $NB_exemplaire ){

    $query = "INSERT INTO `ouvrages` (`titre`,`auteur`,`ISBN`,`annee_publier`,`NB_exemplaire`) 
        VALUES(:titre,:auteur,:ISBN,:annee_publier,:NB_exemplaire)";
    $stmt = $pdo->prepare($query);
    $stmt->execute([
        'titre' => $titre ,
        'auteur' => $auteur,
        'ISBN' => $ISBN,
        'annee_publier' => $annee_publier,
        'NB_exemplaire' => $NB_exemplaire
    ]);
    return(int) $pdo->lastInsertId();

}


function SuprimerOuvrage(PDO $pdo, int $id){

    $stmt = $pdo->prepare("DELETE FROM ouvrages WHERE ID_ouvrage = ?");
    $stmt-> execute([$_GET["ID_ouvrage"]]); 
    

}



function ModifierOuvrage(PDO $pdo, int $id, string $titre, string $auteur, string $ISBN, int $annee_publier, int $NB_exemplaire): void
{
    $stmt = $pdo->prepare(
        'UPDATE Ouvrages
         SET titre = :titre, auteur = :auteur, ISBN = :ISBN, annee_publier = :annee, NB_exemplaire = :nb
         WHERE ID_ouvrage = :id'
    );
    $stmt->execute([
        'titre' => $titre,
        'auteur' => $auteur,
        'ISBN' => $ISBN,
        'annee' => $annee_publier,
        'nb' => $NB_exemplaire,
        'id' => $id,
    ]);
}
?>