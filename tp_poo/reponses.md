/* 
0.3:
Non, $v1 et $v2 ne partagent pas la même valeur de $marque. Chaque instance "new" possède son propre espace mémoire pour ses propriétés.
*/ 



/*
1.1 : Chacune des trois lignes provoque une erreur fatale (Fatal error: Uncaught Error) :
	• echo $p->cin; \(\rightarrow \) Cannot access private property Personne::cin
	• echo $p->dateNaissance; \(\rightarrow \) Cannot access private property Personne::dateNaissance
	• echo $p->getAge(); → Call to private method Personne::getAge() from global scope
  
1.2 : Laisser cin en public permettrait à n'importe quelle partie externe du code de le lire librement (atteinte à la confidentialité) et surtout de le modifier sans contrôle (ex: $p->cin = ""), brisant l'intégrité des données.

1.3 : Non, elle n'est pas inutile : une méthode private sert de sous-routine interne à la classe. Elle peut être appelée à l'intérieur d'une autre méthode public (comme __toString() ou une future méthode afficherProfil()).

1.4 : Non, le comportement depuis l'extérieur ne change pas : protected bloque également l'accès depuis le script principal (l'accès n'est autorisé que dans Personne et ses futures classes filles) 
*/



/* 
2.1.a :
	• new Voiture("Noire") fonctionne et initialise $couleur à "Noire" et $vitesse à 0 (valeur par défaut).
	• new Voiture(120) passe 120 au premier paramètre ($couleur). En mode typage faible (par défaut en PHP), 120 est converti implicitement en chaîne "120". Avec declare(strict_types=1);, cela déclenche une TypeError.

2.1.b (Promotion de propriétés) :
    public function __construct(
        public string $couleur = "Blanche",
        public int $vitesse = 0
    ) {} 


2.2.a : PHP déclenche une erreur fatale : Cannot redeclare Personne::__construct(). Contrairement à Java ou C++, PHP ne supporte pas la surcharge de méthodes (avoir plusieurs méthodes portant le même nom dans une même classe).

2.2.b : On utilise un seul constructeur avec des valeurs par défaut :
    public function __construct(
        public string $nom = "",
        public string $prenom = ""
    ) {
        echo "Création " . __CLASS__ . PHP_EOL;
    }

2.2.c (Bonus - Named constructor) : Une méthode statique de fabrique permet d'offrir plusieurs façons d'instancier un objet avec des noms explicites.


2.3.a :
	1. Voiture Blanche créée.
	2. Voiture Blanche détruite. (déclenché immédiatement par unset())
	3. Fin du script.

2.3.b : Sans unset(), Fin du script. s'affiche avant Voiture Blanche détruite., car PHP détruit automatiquement les objets restants à la toute fin de l'exécution du script.

2.3.c : Ils sont détruits dans l'ordre inverse de leur création (LIFO - Last In, First Out) : $b est détruit en premier, puis $a.

2.3.d :
    public function __destruct() {
        echo "Détruire " . __CLASS__ . PHP_EOL;
    }
*/



/*
3.2 : 
Sans __set, $p->nom = "X" déclenche une erreur fatale (Cannot access private property). Avec __set, PHP intercepte la tentative d'écriture et exécute le code de __set à la place.

3.3 : 
Oui, un __set naïf (qui fait simplement $this->$name = $value) revient à rendre toutes les propriétés publiques. Pour préserver l'encapsulation, il faut y intégrer des règles de validation (filtrage, vérification de longueur, format) avant d'affecter la valeur.
*/



/*
4.1 : 
L'appel $this->getAge() est effectué à l'intérieur de la classe Personne (dans __toString()). Une méthode private est toujours accessible par les autres méthodes de sa propre classe.

4.2 : 
Si __toString() retourne un entier (ex: return 42;), PHP le convertit automatiquement en chaîne "42" (sauf en mode strict declare(strict_types=1); où une TypeError est levée car le type de retour imposé est string).

4.3 (Bonus) : 
__toString() permet de traiter l'objet directement comme une chaîne de caractères sans appeler explicitement de méthode. Exemples :
	1. Affichage direct via echo $personne; ou interpolation dans une chaîne ("Client : $personne").
	2. Journalisation (logs) ou affichage dans une liste déroulante HTML.
*/



/*
5.1 : 
La chaîne sérialisée ressemble à : O:11:"Utilisateur":2:{s:3:"nom";s:5:"Alice";s:3:"age";i:25;}. 
Le mot de passe n'y figure pas.

5.2 : 
Sans __serialize(), le mot de passe apparaît en clair dans la chaîne 
(s:23:"UtilisateurmotDePasse";s:9:"secret123";). 
Risque : Si la chaîne sérialisée est stockée dans un cookie, un cache ou un fichier accessible, le mot de passe est compromis.

5.3 : 
Après unserialize(), $motDePasse vaut "" (chaîne vide). Dans une vraie application, il faudrait soit ne pas stocker le mot de passe en mémoire dans l'objet session, soit recharger l'utilisateur depuis la base de données via son identifiant (id) lors de la désérialisation.

5.4 (Sécurité) : 
La faille PHP Object Injection survient lorsqu'un attaquant forge une chaîne sérialisée malveillante passée à unserialize(). Lors de la reconstruction, PHP exécute automatiquement des méthodes magiques 
(__destruct(), __wakeup()), ce qui peut permettre à l'attaquant d'exécuter du code arbitraire ou de supprimer des fichiers. 
Alternative : Utiliser json_encode() et json_decode(), qui ne manipulent que des données brutes sans instancier d'objets ni exécuter de méthodes
*/



/*
6.1.b : 
Non, $c->miauler() déclenche une erreur (Call to undefined method Chien::miauler()). 
Chien et Chat héritent tous deux d'Animal, mais ce sont des classes sœurs qui ne partagent pas leurs méthodes spécifiques.


6.2.a : 
Sans parent::__construct($nom), $this->nom n'est jamais initialisé. 
L'appel à $e->presentation() génère une Typed property Personne::$nom must not be accessed before initialization.

6.2.b : Si $nom était private, Etudiant ne pourrait pas y accéder directement (bien que parent::presentation() fonctionnerait). protected permet à Etudiant de manipuler directement $this->nom.


6.3.a :
	1. Redéfinir afficher() : Fatal error: Cannot override final method Base::afficher()
	2. Hériter de Outil : Fatal error: Class SousOutil cannot extend final class Outil
	3. Modifier $p->reference : Fatal error: Cannot modify readonly property Produit::$reference
6.3.b :
	• readonly : Numéro de facture, identifiant unique (UUID), date de création d'un compte.
	• final : Classe gérant la cryptographie ou le calcul de taxes critiques (pour empêcher qu'une sous-classe ne contourne les règles de sécurité).

6.4.a : 
Si getAge() est private dans Personne, l'appel $this->getAge() dans Etudiant génère une erreur fatale 
(Call to private method Personne::getAge() from scope Etudiant). 
Il faut passer sa visibilité à protected.

6.4.b : 
Même si Etudiant hérite de Personne, la visibilité private est strictement limitée à la classe qui déclare la propriété (Personne). 
Les classes filles n'y ont pas accès.

6.4.c : 
Réutiliser parent::__toString() évite la duplication de code (principe DRY) : 
si le format d'affichage d'une Personne évolue, Etudiant en bénéficie automatiquement.
*/



/*
7.1 (Erreur de syntaxe) : 
Dans un_an(), il manque un opérateur entre $this->montant et 
1 dans ($this->montant 1 * $this->interet / 100), 
ce qui provoque une ParseError.

7.2 (Erreur mathématique) : 
Multiplier le montant par lui-même ferait exploser le capital de façon quadratique. 
La bonne formule des intérêts composés sur un an est :
Montant = Montant x {1 + (intérêt / 100)}

7.3 (Ordre des paramètres) : 
L'ordre ($interet, $montantInitial) est inversé par rapport à l'énoncé (« un montant initial et un intérêt »). Comme les deux paramètres sont numériques (float), PHP ne signalera aucune erreur si un développeur les inverse à l'appel, mais le calcul financier sera complètement faux.
*/



/* Réponses aux questions de synthèse:

1.Différence entre classe et objet : 
La classe est le plan de fabrication (le modèle abstrait définissant les attributs et méthodes), 
tandis que l'objet est une instance concrète créée en mémoire à partir de ce plan avec le mot-clé new.

2.Trois avantages de la POO :
	• Modularité et organisation : Le code est découpé en entités logiques autonomes faciles à maintenir.
	• Réutilisabilité : Grâce à l'héritage et à la composition, on réutilise du code existant sans le réécrire.
	• Sécurité des données (Encapsulation) : On protège l'état interne des objets contre les modifications incohérentes.

3.Pourquoi private ou protected pour les attributs : 
Pour garantir l'encapsulation, c'est-à-dire empêcher l'accès direct depuis l'extérieur et obliger le passage par des méthodes contrôlées (accesseurs/mutateurs) capables de valider les données.

4.Différence entre private et protected avec l'héritage : 
Un membre private n'est accessible que dans la classe où il est déclaré. 
Un membre protected est accessible dans la classe mère et dans toutes ses classes filles.

5.Visibilité des méthodes magiques : 
Oui, les méthodes magiques doivent être déclarées public car elles sont invoquées par le moteur PHP depuis l'extérieur de l'objet. Les seules exceptions tolérées sont __construct() et __clone() qui peuvent être private ou protected, notamment pour implémenter le patron de conception Singleton.
*/