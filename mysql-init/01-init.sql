-- Skrypt inicjalizacyjny - wykona się przy pierwszym uruchomieniu kontenera MySQL
-- Tworzy przykładową strukturę typową dla zadań INF.03

USE szkola;

CREATE TABLE IF NOT EXISTS uczniowie (
    id INT AUTO_INCREMENT PRIMARY KEY,
    imie VARCHAR(50) NOT NULL,
    nazwisko VARCHAR(50) NOT NULL,
    klasa VARCHAR(10),
    data_urodzenia DATE,
    email VARCHAR(100)
);

CREATE TABLE IF NOT EXISTS przedmioty (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nazwa VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS oceny (
    id INT AUTO_INCREMENT PRIMARY KEY,
    uczen_id INT,
    przedmiot_id INT,
    ocena DECIMAL(2,1),
    data_wystawienia DATE,
    FOREIGN KEY (uczen_id) REFERENCES uczniowie(id),
    FOREIGN KEY (przedmiot_id) REFERENCES przedmioty(id)
);

INSERT INTO uczniowie (imie, nazwisko, klasa, data_urodzenia, email) VALUES
('Jan', 'Kowalski', '3TP', '2008-05-12', 'jan.kowalski@szkola.pl'),
('Anna', 'Nowak', '3TP', '2008-03-22', 'anna.nowak@szkola.pl'),
('Piotr', 'Wiśniewski', '3TI', '2008-09-01', 'piotr.w@szkola.pl'),
('Maria', 'Wójcik', '3TP', '2008-11-15', 'maria.w@szkola.pl');

INSERT INTO przedmioty (nazwa) VALUES
('Programowanie'),
('Bazy danych'),
('Sieci komputerowe'),
('Matematyka');

INSERT INTO oceny (uczen_id, przedmiot_id, ocena, data_wystawienia) VALUES
(1, 1, 5.0, '2026-05-10'),
(1, 2, 4.5, '2026-05-12'),
(2, 1, 4.0, '2026-05-10'),
(2, 2, 5.0, '2026-05-12'),
(3, 3, 3.5, '2026-05-11'),
(4, 1, 4.5, '2026-05-10');
