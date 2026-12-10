  <?php
  class ParmsException extends Exception {}
  ?>
dans le script horloge.php prenez en compte un paramètre HTTP (GET) hands qui doit
représenter une couleur (choisissez une couleur par défaut). Rangez la valeur retenue dans la
variable $hands.
3. modifiez clockComponent.php pour remplacer (dans le style) la couleur actuelle des aiguilles
heures et minutes (rebeccapurple) par la valeur de $hands