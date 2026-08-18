Vendredi Phase 1 : Conception UML (Use Case + Classes)

Etape 1.1A, Diagrammes de Cas d'Utilisation, 4 fichiers un par acteur

Heure de realisation : 17h00 a 22h00

la Demarche :
Je voulais faire un seul diagramme avec tous les acteurs mais en regardant la vue HTML j'ai vu que il y avait beaucoup de répétition, comme se connecter et se deconnecter qui revenait pour presque tous, et des actions qui se ressemble entre 2 acteurs comme enregistrer un produit qui existe ci admin ak ci Stock aussi. Sur une seul diagramme ça devenait difficile a lire avec trop de fleches aussi je me perdais aussi, donc j'ai fait 1 fichier par acteur pour que ça reste simple et je me perde pas meme si que j'en suis pas sur k c'est une bonne maniere de faire.

Pour savoir quel action va avec quel acteur, j'ai regardé le fichier k tu nous a partager dans vu ci js bi  rolePermissions qui dit les vues que chaque role peut voir, admin tout, vente pos et dettes, stock supplies et catalog, inventaire catalog seulement. J'ai comparé avec les boutons ak yoyou ci vue bi pour bamu leer ci sama bopp.

Difficultes rencontrees :
Pour Stock j'avais mis enregistrer un approvisonnement au debut mais en revérifiant le JS j'ai vu que ce formulaire est dans le Dashboard et Stock a pas accès au Dashboard dans la vue (si jai bien compris).

J'ai eu aussi un bug avec PlantUML, j'ai utilisé le même alias VA pour plesieurs usecase dans le même fichier, ça fusionnait sans montrer d'erreur, donc je perdais des cas d'utilisation te dumako gawa setlu.

Resolutions :
J'ai enlevé enregistrer un approvisonnement de Stock, j'ai gardé juste valider la réception de stock car c'est la seule action que Stock peut faire, recevoir la marchandise mais pas la commander.

Pour les aalias dupliqué, maintenant je vérifie les alias déjà utilisés avant d'écrire un nouveau.

Sur Inventaire j'ai vu un probleme (si j peu lappele comme ca wala ma juum rek ), dama japp ni inventaire c'est juste consultation, mais dans la vue catalogue a aussi les formulaires d'ajout produit client fournisseur, et comme Inventaire a accès a cette vue il peut techniquement ajouter aussi. J'ai décidé de le mettre comme ça dans le diagramme, tel que le la vue a fait vraiment, au lieu di topp sama xalaat.

Concepts appris :
La différence entre un vrai cas d'utilisation et une simple étape d'un autre cas, exemple selectionner articles c'est une étape de valider une vente, mais pas un cas a part.
Faut réelment avant de faire le diagramme, faww lingay def leer la au lieu ngay deviner so bagnee sonal sa bopp.



Etape 1.1B, Diagramme de Classes UML

Heure de realisation : 23h00 a 2h30 du matin

Demarche :
J'ai repris les 7 entités dans la charte, Produit, Client, Fournisseur, Commande, Dette, Paiement, Approvisionnement, et j'ai regardé ma vue HTML pour trouver les attributs de chaque classe. En regardant le détail d'un bon de livraison qui a plesieurs produits avec chacune sa quantité et de son prix, j'ai compris qu'il fallait peut etre 2 classes de plus, LigneCommande et LigneApprovisionnement comme on a l'habitude de faire. Sans ça je pense un commande n'aurait pu avoir qu'un seul produit, alors que dans la vue une vente a plusieurs produits.

J'ai aussi ajouté Utilisateur avec un Role, ADMIN VENTE STOCK INVENTAIRE, que j'avais oublié au debut, alors que mon ci fichier vue bi leer nafa.

Difficultes rencontrees :
Au debut J'avais mis aussi des clés étrangères comme clientId directement dans les classes(suma juumul coach avait dis k ca cest pour les table )

Apres en enlevant des chose j'ai eu une erreur PlantUML, j'avais enlevé le nom de la classe a la fin de mes lignes de relation, donc PlantUML savait plus quoi relier a quoi.

Resolutions :

Pour les clés étrangères, j'ai compris que ça va pas dans un diagramme de classe, la ligne de relation avec les chiffres dit déjà le lien entre niari classes, mettre un clientId ak yooyu c'est répéter la même chose 2 fois. Te ci PHP, une classe normalement dafay garde une vraie référence vers l'autre objet, mais pas juste ay numero Les clés étrangères vont aller dans le schema.sql que je vais faire apres, c'est la bas leur place.

Pour lerreur de syntaxe j'ai remise le nom de la classe a la fin de chaque ligne.

Concepts appris :
geun na leer sama bopp tuuti la différence entre un diagramme de classe, objets et relations, et un schema de base de données avec les clés étrangères.
Une LigneCommande peut pas exister sans une Commande.
Enum moo geun(ci context biniou nekk depuis, leeruma nak ndax cest valable partout) classe a part sudee on a un nombre fixe de valeurs yugn xam a l'avance.


Etape 1.2, Schema SQL PostgreSQL et SQLite -----------------------------------


Heure de realisation : apres le diagramme de classe

Demarche :
J'ai transformé chaque classe du diagramme en table SQL, avec les clés étrangères et des contraintes CHECK pour bloquer les valeurs invalides comme prix bu negatif ou un role qui nexiste pas. J'ai fait aussi 2 fichiers, schema.sql pour PostgreSQL et schema_sqlite.sql pour SQLite, meme structure mais syntaxe adaptée a chaque moteur. J'ai testé les deux en creant une vraie base et en executant les tables dedans.

jai toucher encore le fichier schema ndax au debut javais pas mis de CREATE INDEX, je les ai ajoutés apres sur les tables que je vais le plus manipuler, comme commande et dette, parce que ça facilite les recherches et les filtres plus tard. et aussi en comparant mes contraintes CHECK avec la vue HTML, j'ai vu que 2 valeurs correspondaient pas, javais mis Liquides pour le mode de reglement mais ma vue envoie Especes, et javais mis PAS SOLDEE pour le statut d'une dette mais ma vue affiche NON SOLDEE. 

Difficultes rencontrees :

Pour SQLite jai aussi eu un souci pour lexecuter au debut, jetais pas dans le bon dossier du projet.

Resolutions :
Jai corrigé les 2 valeurs dans les 2 fichiers, Liquides devient Especes et PAS SOLDEE devient NON SOLDEE, pour que ça correspondrai ak la vue.

Pour SQLite jai installé sqlite3 avec apt install, puis executé le fichier depuis la racine du projet, et verifié avec la commande .tables jai vu que les 9 tables etaient bien crées.

Concepts appris :
En comparant mes 2 fichiers jai vu que schema.sql et schema_sqlite.sql ils font presque la meme chose, cest juste la syntaxe qui change dun moteur a lautre, comme SERIAL en PostgreSQL ki devient INTEGER PRIMARY KEY AUTOINCREMENT en SQLite.
jai penser aussi sur le pourquoi niou am 2 bases differentes, PostgreSQL et SQLite, dapres les recherche cest pour prevoir le cas ou une des deux marche pas, si PostgreSQL est pas installé ou pas démarré sur une machine, le code va basculer automatiquement vers SQLite pour que l'application continue de fonctionner quand meme, cest ce que je vais coder dans Database.php.
 
 Etape 1.3, Database.php, Singleton avec fallback PostgreSQL vers SQLite ---------------

Concepts appris :
Le Singleton qui consist a garde une seule connexion partagée dans toute l'application, pas de nouvelle connexion a chaque fois qu'on a besoin.

 Phase 2 : Entites POO (Step 2.1) -----------


Ce qui a est fait :
J'ai cree les classes Produit, Client, Fournisseur, Utilisateur et Commande, avec les attributs en private, les getters, et les methodes metier.

Difficultes / Obstacles :
Pas fini, il me reste LigneCommande, Dette, Paiement, Approvisionnement et LigneApprovisionnement a faire, je vais les terminer demain Inshallaah.

Phase 2, Entites POO, Step 2.1, suite ---------

Ce qui a ete fait :
J'ai termine toutes les entites, Produit, Client, Fournisseur, Commande, LigneCommande, Dette, Paiement, Approvisionnement, LigneApprovisionnement et Utilisateur.

Difficultes rencontrees:
J'ai du mal avec l'emplacement des fonctions, des fois je savais pas si une verification dois aller dans le constructeur ou dans un setter a part ou a kel moment on fait l'une au lieu de l'autres maanaam le quand. J'avais mis les modes valides (comme les modes de paiement) dans un setter separe au debut, mais apres je me suis dit k c'est peutetre mieux de le mettre direct dans le constructeur, nga xamni dinala woor k objet bi du cree wu ci etat bu validul cdes le depar.
 
J'ai eu du mal tamit a utiliser les setters correctement, j'oublie souvent d'assigner la valeur dans le constructeur meme si que la parametre existait, ou je je fasse des verification yu doxul mais sans erreur au lieu de lancer une exception.

J'ai refaire quelques petits calculs dans les methodes metier, comme calculerSouTotal ou le reste du d'un dette, amoon jafe jafee ci multiplication ak soustractions yi.

Resolutions :
Jai remis les verifications dans le constructeur pour les classes comme Paiement, pour que l'objet soit toujours valide. Jai aussi corrige les getters qui avaient un type de retour pas nullable.

Concepts appris :
L'encapsulation, mettre les attributs en private ca empeche de les lire ou les modifier directement depuis a l'exterieur, on doit passer par les getters (et les setters). C'est ce que jai fait a sur tous les entites.

La difference entre un getter simple et une methode metier, un getter renvoie une info, une methode metier applique une regle.

Jai compris aussi que la diagramme de classe c'est nepas fige, des fois en codant on se rend compte que il faut le retoucher, par exemple ajuster un attribut ou remarquer qu'un type nes pas le bon, le code te force a etre plus precise que la diagramme.

Phase 2, Repositories et SQL Securise, Step 2.2 -----------

Ce qui est fait :
J'ai cree ProduitRepository, ClientRepository et FournisseurRepository, chacun avec une connexion recuperee depuis Database::getInstance(), et des requetes preparees. Pour chaque Repository j'ai fais les methodes que je crois necesaire pour le moment je ferais les autres plus tard sumako soxlaa.

Difficultes rencontrees :
maanam dadbord "Repository" rek ma pris du temps a comprendre lzn la beug wax excatement comme dhabitude jai du mal ak les consignes au debut, ca me prend du temps wayei apres dafay leer.

J'ai fait ProduitRepository en premier, et ca ma pris le plus de temps a cause de ces incomprehensions yima wax sankh mais apres les autres (Client, Fournisseur) setaient plus faciles, presque dangay personnaliser rek vu ke je refaisais le meme structure partout.

J'ai demander aussi pourquoi on ecrit VALUES (?, ?, ?) sans les vrai valeurs dans la requete, pour bien comprendre le principe avant de l'utiliser.

Concepts appris :
Jai compris que Repository cest notre pont entre la base de donnees et les entites, cest la classe ki soccupe de transformer une ligne SQL en objet.
Un Repository soccupe seulement de la base de donnees, il transforme une ligne SQL manaam tableau asociatif en objet,et inversement.
Les requetes preparees protege contre linjection SQL en separant la structure de la requete des vraies valeurs.


Hotfix, remplacer les cles etrangeres en objets ---------------

on a apris tay que en POO les cles etrangeres doivent etre representer par objets dans les entites. Jai cree une branche hotfix pour correction.
Jai repris chaque entite une par une et jai remplace les attributs qui pointe vers une autre classe par des objets.