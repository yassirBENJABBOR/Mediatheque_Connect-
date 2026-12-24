
create database médiathèque;

use médiathèque;

CREATE TABLE Adherents (
	ID_adherent INT primary key AUTO_INCREMENT not null ,
    nom_adherent varchar(50) not null,
    prenom_adherent varchar(50),
    email varchar(100) unique,
    telephone varchar(10),
    date_inscription date not null ,
    status enum ("active","suspendu") default "active" not null

);


INSERT INTO Adherents (nom_adherent,prenom_adherent,email,telephone,date_inscription,status)
VALUES 
	("yassir","benjabbor","mohammed.yassir@gmail.com","0766978619","2026-11-11","active"),
    ("sohayb","benani","sohayb.benani@gmail.com","0766375673","2026-09-21","active"),
    ("sara","hafsi","sara.hafsi@gmail.com","0766929141","2025-11-13","suspendu"),
    ("abdo","kinani","abdo.kinani@gmail.com","0637978646","2025-12-24","active"),
    ("youssef","benahmed","youssef.benahmed@gmail.com","0627978630","2026-01-13","suspendu"),
    ("meryem","mardi","meryem.mardi@gmail.com","0723778648","2026-06-20","active"),
    ("omar","fikri","omar.fikri@gmail.com","0728378610","2026-03-12","suspendu"),
    ("zakaria","abohamza","zakaria.abohamza@gmail.com","0634978613","2025-11-11","active"),
    ("ahmed","ahmedi","ahmed.ahmedi@gmail.com","076629031","2025-09-19","active"),
    ("achraf","lahlou","achraf.lahlou@gmail.com","0761038624","2025-03-19","suspendu");



CREATE TABLE Ouvrages (
	ID_ouvrage INT primary key AUTO_INCREMENT not null,
    titre  Varchar (100),
    auteur   Varchar (50),
    ISBN Varchar (50) unique,
    annee_publier SMALLINT UNSIGNED NOT NULL,
    NB_exemplaire  INT
);

INSERT INTO Ouvrages (titre,auteur,ISBN,annee_publier,NB_exemplaire)
VALUES 
	("Le Petit Prince","Antoine de Saint-Exupéry", "9782070612758", YEAR('1993-01-01'), 5),
    ("L'Étranger","Albert Camus", "9782070360024", YEAR("1942-01-01"), 4),
    ("Les Misérables","Victor Hugo", "9782253096344", YEAR("1862-01-01"), 3),
    ("L'Alchimiste","Paulo Coelho", "9782290349229", YEAR("1988-01-01"), 6),
    ("Le Père Goriot","Honoré de Balzac", "9782070414583", YEAR("1835-01-01"), 3),
    ("Notre-Dame de Paris","Victor Hugo", "9782253098560", YEAR("1831-01-01"), 2),
    ("Germinal","Émile Zola", "9782070413112", YEAR("1885-01-01"), 4),
    ("Candide","Voltaire", "9782070412641", YEAR("1759-01-01"), 3),
    ("L'Avare","Molière", "9782070412788", YEAR("1668-01-01"), 5),
    ("Le Rouge et le Noir","Stendhal", "9782070412399", YEAR("1830-01-01"), 2),
    ("Harry Potter à l'école des sorciers","JK Rowling", "9782070584628", YEAR("1997-01-01"), 7),
    ("Harry Potter et la Chambre des secrets","JK Rowling", "9782070584635", YEAR("1998-01-01"), 5),
    ("Le Comte de Monte-Cristo","Alexandre Dumas", "9782253096337", YEAR("1844-01-01"), 3),
    ("La Peste","Albert Camus", "9782070360420", YEAR("1947-01-01"), 4),
    ("L'Écume des jours","Boris Vian", "9782070364237", YEAR("1947-01-01"), 3),
    ("Une si longue lettre","Mariama Bâ", "9782708703645", YEAR("1943-01-01"), 5),
    ("Le Pain nu","Mohamed Choukri", "9789953682036", YEAR("1973-01-01"), 3),
    ("Antigone","Jean Anouilh", "9782253002865", YEAR("1944-01-01"), 5),
    ("Le Tour du monde en 80 jours","Jules Verne", "9782253006321", YEAR("1873-01-01"), 4),
    ("L'École des femmes","Molière", "9782070412764", YEAR("1662-01-01"), 2);
    


CREATE TABLE Prets (
	ID_pret INT primary key AUTO_INCREMENT ,
    date_sortie DATE NOT NULL,
    date_retour_prevue Date NOT NULL ,
    check (date_retour_prevue >= date_sortie) ,
    date_retour_reelle  Date ,
    check (
		date_retour_reelle is null or 
		date_retour_reelle >= date_sortie
	)  ,
    ID_adherent INT not null,
    ID_ouvrage INT NOT NULL,
    foreign key (ID_adherent) references Adherents(ID_adherent) on delete restrict,
    FOREIGN KEY (ID_ouvrage) references Ouvrages(ID_ouvrage) 
)  ;

INSERT INTO Prets (date_sortie,date_retour_prevue,date_retour_reelle,ID_adherent,ID_ouvrage)
VALUES 
	('2026-09-15','2026-12-20','2026-12-04',3,1),
    ('2026-10-07','2026-10-20','2026-10-16',1,4),
    ('2026-12-14','2027-01-20',null,2,3),
    ('2026-10-01','2026-12-20','2026-12-10',4,7),
    ('2026-11-01','2026-11-20','2026-11-20',7,16),
    ('2026-03-08','2026-11-20','2026-05-13',8,12),
    ('2026-10-20','2026-11-20','2026-11-03',4,14),
    ('2026-04-01','2026-06-20',null,2,5),
    ('2026-12-15','2027-02-10','2027-01-20',10,6),
    ('2026-05-01','2026-09-20','2026-09-20',9,9),
    ('2027-01-18','2027-05-14','2027-04-13',2,7),
    ('2026-08-25','2026-10-15',null,1,8),
    ('2026-04-02','2026-07-30','2026-06-20',5,18),
    ('2026-02-14','2026-11-19','2026-11-19',6,20),
    ('2026-09-01','2026-12-20',null,10,18)
;



CREATE TABLE Categories (
	ID_category INT primary key auto_increment NOT NULL  ,
    libelle  Varchar (50),
    description TEXT
);

INSERT INTO Categories (libelle,description)
VALUES 
	('Roman', 'Œuvres littéraires fictives'),
	('Science', 'Livres scientifiques et découvertes'),
	('Histoire', 'Événements et personnages historiques'),
	('Informatique', 'Programmation et technologies'),
	('Développement personnel', 'Livres sur l amélioration de soi'),
	('Jeunesse', 'Livres destinés aux jeunes lecteurs'),
	('Philosophie', 'Réflexions sur la vie et la pensée'),
	('Biographie', 'Récits de vies de personnes réelles'),
	('Poésie', 'Recueils de poèmes'),
	('Économie', 'Livres sur la finance et la gestion')
;


CREATE TABLE Ouvrage_categories(
	id int primary key auto_increment not null ,
	ID_category INT NOT NULL ,
    ID_ouvrage INT NOT NULL ,
	foreign key (ID_category) references Categories(ID_category) on delete cascade,
    foreign key (ID_ouvrage) references Ouvrages(ID_ouvrage) on delete cascade
);

INSERT INTO Ouvrage_categories (ID_ouvrage,ID_category)
VALUES 
	(1, 1), (1, 2),
	(2, 1), (2, 4),
	(3, 1), (3, 5),
	(4, 1), (4, 4),
	(5, 1), (5, 3),
	(6, 1), (6, 5),
	(7, 1), (7, 3),
	(8, 1), (8, 4),
	(9, 1), (9, 3),
	(10, 1), (10, 3),
	(11, 1), (11, 2),
	(12, 1), (12, 2),
	(13, 1), (13, 7),
	(14, 1), (14, 3),
	(15, 1), (15, 3),
	(16, 1), (16, 3),
	(17, 1), (17, 8),
	(18, 3), (18, 9),
	(19, 2), (19, 7),
	(20, 3), (20, 9)
;

select * from Adherents;
select * from Ouvrages;
select * from Prets;	
SELECT * FROM Categories;
select * from Ouvrage_categories



		