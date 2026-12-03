CREATE TABLE UPORABNIK (

    id_uporabnika INT AUTO_INCREMENT PRIMARY KEY,

    ime VARCHAR(100) NOT NULL,

    priimek VARCHAR(100) NOT NULL,

    email VARCHAR(255) NOT NULL UNIQUE,

    geslo VARCHAR(255) NOT NULL,

    datum_registracije DATE NOT NULL

);

CREATE TABLE SKUPINA (

    id_skupine INT AUTO_INCREMENT PRIMARY KEY,

    ime VARCHAR(100) NOT NULL,

    opis TEXT,

    datum_ustvarjanja DATE NOT NULL,

    ustvaril_uporabnik_id INT NOT NULL,

    FOREIGN KEY (ustvaril_uporabnik_id)

    REFERENCES UPORABNIK(id_uporabnika)

);

CREATE TABLE CLANSTVO (

    id_clanstva INT AUTO_INCREMENT PRIMARY KEY,

    uporabnik_id INT NOT NULL,

    skupina_id INT NOT NULL,

    vloga VARCHAR(50) NOT NULL,

    datum_pridruzitve DATE NOT NULL,

    FOREIGN KEY (uporabnik_id)

    REFERENCES UPORABNIK(id_uporabnika)

    ON DELETE CASCADE,

    FOREIGN KEY (skupina_id)

    REFERENCES SKUPINA(id_skupine)

    ON DELETE CASCADE,

    UNIQUE (uporabnik_id, skupina_id)

);

CREATE TABLE SEZNAM (

    id_seznama INT AUTO_INCREMENT PRIMARY KEY,

    ime VARCHAR(100) NOT NULL,

    opis TEXT,

    datum_ustvarjanja DATE NOT NULL,

    skupina_id INT NOT NULL,

    FOREIGN KEY (skupina_id)

    REFERENCES SKUPINA(id_skupine)

    ON DELETE CASCADE

);

CREATE TABLE ELEMENT (

    id_elementa INT AUTO_INCREMENT PRIMARY KEY,

    naziv VARCHAR(255) NOT NULL,

    opis TEXT,

    opravljen BOOLEAN NOT NULL DEFAULT FALSE,

    datum_dodajanja DATE NOT NULL,

    seznam_id INT NOT NULL,

    FOREIGN KEY (seznam_id)

    REFERENCES SEZNAM(id_seznama)

    ON DELETE CASCADE

);
