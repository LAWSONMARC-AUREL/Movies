# SAE2-01 : Création d'application web : Movies
# Auteurs : 
            - Haas Benjamin
            - Lawson Marc-Aurel 

## Les Classes : 
*   Movie : Cette classe permet de récupérer les informations d'un film. Cette classe possède:
  1) Tous les attributs,getters et les setters
2) Une méthode findById qui renvoie une instance de Movie correspondant au film qui possède comme id, l'id passé en paramètre
3) Une méthode delete permettant de supprimer un film
4) Une méthode insert permettant d'insérer un nouveau film
5) Une méthode update permettant de modifier un film précis
6) Un constructeur privé
7) Une méthode create qui permet de créer une instance de Movie à partir des paramètres nécessaires
8) Une méthode save qui renvoie à la méthode insert ou update en fonction de la précense ou non d'id
<br><br>
* ActorMovies : Cette classe permet de récupérer les informations d'un acteur. Cette classe possède : 
  1) Tous les attributs/getters 
  2) Une méthode findById qui renvoie une instance de ActorMovies correspondant à l'acteur qui possède comme id, l'id passé en paramètre
  3) Une méthode getRole qui prend en paramètre l'id d'un film et qui renvoie le rôle de l'acteur dans ce film 
<br><br>  
* Gender : Cette classe permet de récupérer les informations d'un genre de film. Cette classe possède :
  1) Tous les attributs / getters
  2) Une méthode findById qui renvoie une instance de Gender correspondant au genre qui possède comme id, l'id passé en paramètre
<br><br>
* Image : Cette claase permet 