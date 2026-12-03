PRAGMA foreign_keys = ON;

CREATE TABLE UPORABNIK (
    id_uporabnika INTEGER PRIMARY KEY AUTOINCREMENT,
    ime VARCHAR(100) NOT NULL,
    priimek VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    geslo VARCHAR(255) NOT NULL,
    datum_registracije DATE NOT NULL
);

CREATE TABLE SKUPINA (
    id_skupine INTEGER PRIMARY KEY AUTOINCREMENT,
    ime VARCHAR(100) NOT NULL,
    opis TEXT,
    datum_ustvarjanja DATE NOT NULL,
    ustvaril_uporabnik_id INTEGER NOT NULL,

    FOREIGN KEY (ustvaril_uporabnik_id)
        REFERENCES UPORABNIK(id_uporabnika)
);

CREATE TABLE CLANSTVO (
    id_clanstva INTEGER PRIMARY KEY AUTOINCREMENT,
    uporabnik_id INTEGER NOT NULL,
    skupina_id INTEGER NOT NULL,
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
    id_seznama INTEGER PRIMARY KEY AUTOINCREMENT,
    ime VARCHAR(100) NOT NULL,
    opis TEXT,
    datum_ustvarjanja DATE NOT NULL,
    skupina_id INTEGER NOT NULL,

    FOREIGN KEY (skupina_id)
        REFERENCES SKUPINA(id_skupine)
        ON DELETE CASCADE
);

CREATE TABLE ELEMENT (
    id_elementa INTEGER PRIMARY KEY AUTOINCREMENT,
    naziv VARCHAR(255) NOT NULL,
    opis TEXT,
    opravljen INTEGER NOT NULL DEFAULT 0
        CHECK (opravljen IN (0, 1)),
    datum_dodajanja DATE NOT NULL,
    seznam_id INTEGER NOT NULL,

    FOREIGN KEY (seznam_id)
        REFERENCES SEZNAM(id_seznama)
        ON DELETE CASCADE
);
