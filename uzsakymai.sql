SET NAMES utf8mb4;
DROP DATABASE IF EXISTS uzsakymai;
CREATE DATABASE uzsakymai CHARACTER SET utf8mb4 COLLATE utf8mb4_lithuanian_ci;
USE uzsakymai;

-- ============ LENTELĖS ============
CREATE TABLE vartotojai (
  id INT AUTO_INCREMENT PRIMARY KEY,
  vardas VARCHAR(100) NOT NULL,
  elPastas VARCHAR(120) NOT NULL UNIQUE,
  slaptazodis VARCHAR(255) NOT NULL,
  role ENUM('administratorius','technikas','klientas') NOT NULL
);

CREATE TABLE paslaugos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pavadinimas VARCHAR(120) NOT NULL,
  kaina DECIMAL(8,2) NOT NULL
);

CREATE TABLE uzsakymai (
  id INT AUTO_INCREMENT PRIMARY KEY,
  klientasId INT NOT NULL,
  paslaugaId INT NOT NULL,
  aprasymas TEXT NOT NULL,
  technikasId INT NULL,
  busena ENUM('nauja','priskirta','vykdoma','ivykdyta') NOT NULL DEFAULT 'nauja',
  sukurta DATETIME NOT NULL,
  priskirtaData DATETIME NULL,
  pradeta DATETIME NULL,
  baigta DATETIME NULL,
  FOREIGN KEY (klientasId) REFERENCES vartotojai(id),
  FOREIGN KEY (paslaugaId) REFERENCES paslaugos(id),
  FOREIGN KEY (technikasId) REFERENCES vartotojai(id)
);

-- ============ TESTINIAI DUOMENYS (visų vartotojų slaptažodis: 1) ============
INSERT INTO vartotojai (vardas, elPastas, slaptazodis, role) VALUES
('Administratorius', 'administratorius@test.lt', '$2y$10$7AJ6oIjC3G/Hbsp7tlkFguHfZ8vZVVBX7o.UQQIwzsQMWcd5K4iMu', 'administratorius'),
('Tomas Technikas', 'technikas@test.lt', '$2y$10$7AJ6oIjC3G/Hbsp7tlkFguHfZ8vZVVBX7o.UQQIwzsQMWcd5K4iMu', 'technikas'),
('Jonas Technikas', 'technikas2@test.lt', '$2y$10$7AJ6oIjC3G/Hbsp7tlkFguHfZ8vZVVBX7o.UQQIwzsQMWcd5K4iMu', 'technikas'),
('Rokas Petrauskas', 'technikas3@test.lt', '$2y$10$7AJ6oIjC3G/Hbsp7tlkFguHfZ8vZVVBX7o.UQQIwzsQMWcd5K4iMu', 'technikas'),
('Lukas Jankauskas', 'technikas4@test.lt', '$2y$10$7AJ6oIjC3G/Hbsp7tlkFguHfZ8vZVVBX7o.UQQIwzsQMWcd5K4iMu', 'technikas'),
('Mantas Kazlauskas', 'technikas5@test.lt', '$2y$10$7AJ6oIjC3G/Hbsp7tlkFguHfZ8vZVVBX7o.UQQIwzsQMWcd5K4iMu', 'technikas'),
('Andrius Butkus', 'technikas6@test.lt', '$2y$10$7AJ6oIjC3G/Hbsp7tlkFguHfZ8vZVVBX7o.UQQIwzsQMWcd5K4iMu', 'technikas'),
('Kristina Klientė', 'klientas@test.lt', '$2y$10$7AJ6oIjC3G/Hbsp7tlkFguHfZ8vZVVBX7o.UQQIwzsQMWcd5K4iMu', 'klientas'),
('Ona Kavaliauskienė', 'klientas2@test.lt', '$2y$10$7AJ6oIjC3G/Hbsp7tlkFguHfZ8vZVVBX7o.UQQIwzsQMWcd5K4iMu', 'klientas'),
('Petras Vaitkus', 'klientas3@test.lt', '$2y$10$7AJ6oIjC3G/Hbsp7tlkFguHfZ8vZVVBX7o.UQQIwzsQMWcd5K4iMu', 'klientas'),
('Giedrė Stankevičiūtė', 'klientas4@test.lt', '$2y$10$7AJ6oIjC3G/Hbsp7tlkFguHfZ8vZVVBX7o.UQQIwzsQMWcd5K4iMu', 'klientas'),
('Mindaugas Žukauskas', 'klientas5@test.lt', '$2y$10$7AJ6oIjC3G/Hbsp7tlkFguHfZ8vZVVBX7o.UQQIwzsQMWcd5K4iMu', 'klientas'),
('Rūta Navickienė', 'klientas6@test.lt', '$2y$10$7AJ6oIjC3G/Hbsp7tlkFguHfZ8vZVVBX7o.UQQIwzsQMWcd5K4iMu', 'klientas'),
('Darius Pocius', 'klientas7@test.lt', '$2y$10$7AJ6oIjC3G/Hbsp7tlkFguHfZ8vZVVBX7o.UQQIwzsQMWcd5K4iMu', 'klientas'),
('Eglė Balčiūnaitė', 'klientas8@test.lt', '$2y$10$7AJ6oIjC3G/Hbsp7tlkFguHfZ8vZVVBX7o.UQQIwzsQMWcd5K4iMu', 'klientas'),
('Vytautas Mockus', 'klientas9@test.lt', '$2y$10$7AJ6oIjC3G/Hbsp7tlkFguHfZ8vZVVBX7o.UQQIwzsQMWcd5K4iMu', 'klientas');

INSERT INTO paslaugos (pavadinimas, kaina) VALUES
('Kompiuterio diagnostika', 20.00),
('Operacinės sistemos diegimas', 35.00),
('Tinklo konfigūravimas', 50.00),
('Nešiojamo kompiuterio valymas', 25.00),
('Antivirusinės programos diegimas', 15.00),
('Duomenų atstatymas', 60.00),
('Spausdintuvo konfigūravimas', 20.00),
('Interneto ryšio diagnostika', 30.00),
('Serverio priežiūra', 120.00),
('Ekrano keitimas', 85.00),
('Programinės įrangos atnaujinimas', 18.00);

INSERT INTO uzsakymai (klientasId, paslaugaId, aprasymas, technikasId, busena, sukurta, priskirtaData, pradeta, baigta) VALUES
(16, 1, 'Prarasti svarbūs failai', NULL, 'nauja', '2026-09-24 16:16:00', NULL, NULL, NULL),
(11, 10, 'Reikia atnaujinti programas', 5, 'ivykdyta', '2026-09-25 13:38:00', '2026-09-25 16:22:00', '2026-09-25 19:38:00', '2026-09-26 00:00:00'),
(8, 10, 'Neįsijungia nešiojamas kompiuteris', 2, 'ivykdyta', '2026-09-25 17:24:00', '2026-09-25 20:03:00', '2026-09-25 23:36:00', '2026-09-26 00:21:00'),
(13, 6, 'Nepavyksta prijungti spausdintuvo', 7, 'vykdoma', '2026-09-27 10:23:00', '2026-09-27 12:29:00', '2026-09-27 13:14:00', NULL),
(12, 8, 'Neįsijungia nešiojamas kompiuteris', 4, 'ivykdyta', '2026-09-27 12:32:00', '2026-09-27 14:11:00', '2026-09-27 17:27:00', '2026-09-27 18:28:00'),
(10, 6, 'Sugedo ekranas', 3, 'ivykdyta', '2026-10-01 09:39:00', '2026-10-01 12:31:00', '2026-10-01 14:35:00', '2026-10-01 20:08:00'),
(13, 5, 'Reikia atnaujinti programas', 5, 'priskirta', '2026-10-02 17:47:00', '2026-10-02 20:12:00', NULL, NULL),
(14, 3, 'Reikia atnaujinti programas', 4, 'ivykdyta', '2026-10-04 11:58:00', '2026-10-04 12:27:00', '2026-10-04 17:22:00', '2026-10-04 22:35:00'),
(9, 2, 'Reikia nustatyti elektroninį paštą', 5, 'vykdoma', '2026-10-05 10:41:00', '2026-10-05 11:12:00', '2026-10-05 12:35:00', NULL),
(13, 2, 'Lėtai veikia sistema', NULL, 'nauja', '2026-10-06 11:13:00', NULL, NULL, NULL),
(14, 11, 'Kompiuteris užsikrėtė virusu', NULL, 'nauja', '2026-10-06 12:50:00', NULL, NULL, NULL),
(10, 1, 'Reikalinga profilaktika', 3, 'ivykdyta', '2026-10-06 15:21:00', '2026-10-06 18:03:00', '2026-10-06 22:15:00', '2026-10-07 04:11:00'),
(12, 9, 'Nepavyksta prijungti spausdintuvo', 5, 'ivykdyta', '2026-10-07 13:22:00', '2026-10-07 13:50:00', '2026-10-07 15:00:00', '2026-10-07 19:42:00'),
(11, 1, 'Lėtai veikia sistema', 2, 'ivykdyta', '2026-10-09 16:45:00', '2026-10-09 17:18:00', '2026-10-09 22:10:00', '2026-10-10 02:07:00'),
(16, 7, 'Lėtai veikia sistema', NULL, 'nauja', '2026-10-10 16:30:00', NULL, NULL, NULL),
(13, 11, 'Nebeveikia interneto ryšys kabinete', 2, 'priskirta', '2026-10-11 14:30:00', '2026-10-11 15:25:00', NULL, NULL),
(13, 8, 'Reikia nustatyti elektroninį paštą', 6, 'ivykdyta', '2026-10-12 13:45:00', '2026-10-12 14:41:00', '2026-10-12 16:55:00', '2026-10-12 17:56:00'),
(16, 6, 'Reikalinga profilaktika', 6, 'priskirta', '2026-10-15 15:16:00', '2026-10-15 17:37:00', NULL, NULL),
(11, 1, 'Reikia atnaujinti programas', 6, 'vykdoma', '2026-10-17 11:51:00', '2026-10-17 14:19:00', '2026-10-17 15:29:00', NULL),
(8, 4, 'Reikia atnaujinti programas', 4, 'ivykdyta', '2026-10-20 11:35:00', '2026-10-20 13:52:00', '2026-10-20 14:43:00', '2026-10-20 16:28:00'),
(14, 6, 'Lėtai veikia sistema', 7, 'ivykdyta', '2026-10-21 15:55:00', '2026-10-21 16:50:00', '2026-10-21 18:17:00', '2026-10-21 20:35:00'),
(9, 10, 'Reikalinga profilaktika', NULL, 'nauja', '2026-10-22 10:17:00', NULL, NULL, NULL),
(11, 4, 'Neįsijungia nešiojamas kompiuteris', 5, 'ivykdyta', '2026-10-23 09:29:00', '2026-10-23 11:10:00', '2026-10-23 11:34:00', '2026-10-23 12:08:00'),
(11, 2, 'Reikia nustatyti elektroninį paštą', 3, 'vykdoma', '2026-10-23 12:47:00', '2026-10-23 15:00:00', '2026-10-23 15:10:00', NULL),
(11, 1, 'Reikalinga profilaktika', 5, 'vykdoma', '2026-10-24 13:42:00', '2026-10-24 13:53:00', '2026-10-24 15:17:00', NULL),
(11, 2, 'Reikia nustatyti elektroninį paštą', 3, 'ivykdyta', '2026-10-25 16:39:00', '2026-10-25 19:22:00', '2026-10-25 19:58:00', '2026-10-25 21:10:00'),
(15, 7, 'Prarasti svarbūs failai', 6, 'ivykdyta', '2026-10-27 11:05:00', '2026-10-27 13:35:00', '2026-10-27 16:07:00', '2026-10-27 22:28:00'),
(13, 3, 'Sugedo ekranas', 6, 'ivykdyta', '2026-10-27 18:00:00', '2026-10-27 20:56:00', '2026-10-27 21:58:00', '2026-10-28 02:47:00'),
(8, 10, 'Sugedo ekranas', 3, 'ivykdyta', '2026-10-29 12:21:00', '2026-10-29 12:37:00', '2026-10-29 13:23:00', '2026-10-29 21:10:00'),
(12, 9, 'Reikia atnaujinti programas', 7, 'priskirta', '2026-10-29 14:37:00', '2026-10-29 15:11:00', NULL, NULL),
(13, 3, 'Kompiuteris užsikrėtė virusu', 5, 'ivykdyta', '2026-10-31 09:54:00', '2026-10-31 11:37:00', '2026-10-31 12:16:00', '2026-10-31 16:55:00'),
(9, 5, 'Nebeveikia interneto ryšys kabinete', 5, 'priskirta', '2026-11-01 13:19:00', '2026-11-01 15:56:00', NULL, NULL),
(10, 7, 'Neįsijungia nešiojamas kompiuteris', 3, 'ivykdyta', '2026-11-03 13:47:00', '2026-11-03 15:11:00', '2026-11-03 19:37:00', '2026-11-03 22:00:00');
