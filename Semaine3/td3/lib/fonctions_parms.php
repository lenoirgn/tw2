<?php
 require(__DIR__."/color_defs.php"); // definit la constante COLOR_KEYWORDS

 /**
  *  prend en compte le paramètre $name passé en mode GET
  *   qui doit représenter une couleur CSS
  *  @return : valeur retenue
  *   - si le paramètre est absent ou vide, renvoie  $defaultValue
  *   - si le paramètre est incorrect, déclenche une exception ParmsException
  *
  */
 function checkColor(string $name, string $defaultValue) : string {
      if (!isset($_GET[$name]) || $_GET[$name] == "") {
        $value = $defaultValue;
    } else {
        $value = $_GET[$name];

        if ( $value != "transparent" && !isset(COLOR_KEYWORDS[$value])&& !preg_match(COLOR_REGEXP, $value)) {
            throw new ParmsException();
        }
    }

    return $value;
  }
  
 /**
  *  prend en compte le paramètre $name passé en mode GET
  *   qui doit représenter un entier sans signe
  *  @return : valeur retenue, convertie en int.
  *   - si le paramètre est absent ou vide, renvoie  $defaultValue
  *   - si le paramètre est incorrect, déclenche une exception ParmsException
  *
  */
 function checkUnsignedInt(string $name, int $defaultValue) : int {
       /* à compléter */
     if ( !isset($_GET[$name]) || ($_GET[$name] == "")){
          $value = $defaultValue;

     }else{
          if (!ctype_digit($_GET[$name])) {
          throw new ParmsException();
      }
          $value =  (int) $_GET[$name];
     }
     return $value;
  }
     
 ?>