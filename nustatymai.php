<?php
session_start();
// Prisijungimas prie MySQL (VM: stud / stud)
$jungtis = mysqli_connect("localhost", "stud", "stud", "uzsakymai");
if (!$jungtis) { die("Nepavyko prisijungti: " . mysqli_connect_error()); }
mysqli_set_charset($jungtis, "utf8mb4");

$busenos = array('nauja'=>'Nauja', 'priskirta'=>'Priskirta', 'vykdoma'=>'Vykdoma', 'ivykdyta'=>'Įvykdyta');
$roles = array('administratorius'=>'Administratorius', 'technikas'=>'Technikas', 'klientas'=>'Klientas');

// saugus teksto išvedimas
function saugiai($t) { return htmlspecialchars($t, ENT_QUOTES, 'UTF-8'); }
// saugus teksto įrašymas į SQL
function valyti($t) { global $jungtis; return mysqli_real_escape_string($jungtis, trim($t)); }
// grąžina visas SELECT eilutes masyvu
function eilutes($uzklausa) {
    global $jungtis;
    $r = mysqli_query($jungtis, $uzklausa);
    if (!$r) { die("Klaida: " . mysqli_error($jungtis)); }
    $m = array();
    while ($eilute = mysqli_fetch_assoc($r)) { $m[] = $eilute; }
    return $m;
}
// ar prisijungęs reikiamas vartotojas
function tik_role($role) {
    if (!isset($_SESSION['vartotojas']) || $_SESSION['vartotojas']['role'] != $role) { header("Location: index.php"); exit; }
}
// pranešimas po sėkmingos operacijos
function zinute($tekstas) { $_SESSION['pranesimas'] = $tekstas; }
// spalvotas būsenos ženkliukas
function zymekle($b) { global $busenos; return '<span class="zymekle ' . $b . '">' . $busenos[$b] . '</span>'; }

// puslapio viršus (CSS: išorinis W3 + globalūs stiliai)
function virsus($pavadinimas) {
    global $roles;
    echo '<!DOCTYPE html><html lang="lt"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>' . saugiai($pavadinimas) . '</title>
<link rel="stylesheet" href="https://www.w3schools.com/lib/w3.css">
<style type="text/css">
body { font-family: "Segoe UI", Roboto, Arial, sans-serif; background: #eef1f7; color: #2b2f3a; margin: 0; }
.virsus { background: linear-gradient(90deg, #1e2a4a, #3b5bdb); color: #fff; padding: 0 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; }
.virsus a { color: #fff; text-decoration: none; padding: 16px 12px; display: inline-block; opacity: .85; }
.virsus a:hover { opacity: 1; background: rgba(255,255,255,.14); }
.logo { font-size: 20px; font-weight: 700; margin-right: 24px; }
.vartotojas { font-size: 14px; }
.vartotojas small { opacity: .75; }
.turinys { max-width: 1100px; margin: 24px auto; padding: 0 16px; }
h2 { color: #1e2a4a; margin: 0 0 18px 0; }
.kortele { background: #fff; border-radius: 12px; padding: 20px; margin-bottom: 24px; box-shadow: 0 2px 10px rgba(30,42,74,.08); }
.kortele h3 { margin: 0 0 14px 0; color: #1e2a4a; }
.statai { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 16px; margin-bottom: 24px; }
.stat { background: #fff; border-radius: 12px; padding: 16px 18px; box-shadow: 0 2px 10px rgba(30,42,74,.08); border-left: 6px solid #3b5bdb; color: #667; }
.stat b { display: block; font-size: 30px; color: #1e2a4a; }
.forma { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px; align-items: end; }
.forma label { display: flex; flex-direction: column; font-size: 13px; font-weight: 600; color: #556; }
.forma input, .forma select, .forma textarea { padding: 9px; border: 1px solid #ccd3e0; border-radius: 8px; margin-top: 5px; font-size: 14px; font-family: inherit; }
.forma .visa { grid-column: 1 / -1; }
button, .mygtukas { background: #3b5bdb; color: #fff; border: 0; border-radius: 8px; padding: 10px 18px; cursor: pointer; font-size: 14px; text-decoration: none; display: inline-block; }
button:hover, .mygtukas:hover { background: #2f4ac0; }
.lent-wrap { overflow-x: auto; }
table.lentele { width: 100%; border-collapse: collapse; }
table.lentele th { text-align: left; background: #f3f5fb; color: #44506b; font-size: 12px; text-transform: uppercase; padding: 10px; white-space: nowrap; }
table.lentele td { padding: 10px; border-top: 1px solid #eef0f6; vertical-align: middle; }
table.lentele tr:hover td { background: #f8f9fe; }
form.vidinis { display: flex; gap: 6px; margin: 0; }
form.vidinis select { padding: 6px; border-radius: 6px; border: 1px solid #ccd3e0; }
form.vidinis button { padding: 7px 12px; }
.zymekle { padding: 3px 11px; border-radius: 12px; font-size: 12px; font-weight: 700; white-space: nowrap; }
.nauja { background: #e7ecff; color: #3b5bdb; } .priskirta { background: #fff3cd; color: #8a6d00; }
.vykdoma { background: #ffe5d0; color: #c05600; } .ivykdyta { background: #d3f4de; color: #1b7a3d; }
.pran { padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; font-weight: 600; }
.pran.ok { background: #d3f4de; color: #1b7a3d; } .pran.err { background: #fde2e2; color: #b42318; } .pran.info { background: #fff3cd; color: #8a6d00; }
.prisijungimas { max-width: 420px; margin: 60px auto; text-align: center; }
.prisijungimas .forma { grid-template-columns: 1fr; text-align: left; }
.skirtukai { margin-bottom: 16px; }
.skirtukai a { display: inline-block; padding: 9px 18px; border-radius: 8px; text-decoration: none; background: #e7ecff; color: #3b5bdb; margin-right: 6px; font-weight: 600; }
.skirtukai a.aktyvus { background: #3b5bdb; color: #fff; }
.mygtukas.pilkas { background: #e7ecff; color: #3b5bdb; }
.tuscia { color: #889; text-align: center; padding: 20px; }
</style></head><body>
<div class="virsus"><div><span class="logo">&#9881; Užsakymų sistema</span>';
    if (isset($_SESSION['vartotojas'])) {
        $r = $_SESSION['vartotojas']['role'];
        if ($r == 'administratorius') { echo '<a href="administratorius.php#uzsakymai">Užsakymai</a><a href="administratorius.php#paslaugos">Paslaugos</a><a href="administratorius.php#vartotojai">Vartotojai</a><a href="ataskaitos.php">Ataskaitos</a>'; }
        if ($r == 'technikas') { echo '<a href="technikas.php">Mano užsakymai</a>'; }
        if ($r == 'klientas') { echo '<a href="klientas.php#naujas">Naujas užsakymas</a><a href="klientas.php#mano">Mano užsakymai</a>'; }
    }
    echo '</div>';
    if (isset($_SESSION['vartotojas'])) {
        echo '<div class="vartotojas">' . saugiai($_SESSION['vartotojas']['vardas']) . ' <small>(' . $roles[$_SESSION['vartotojas']['role']] . ')</small><a href="atsijungti.php">Atsijungti</a></div>';
    }
    echo '</div><div class="turinys"><h2>' . saugiai($pavadinimas) . '</h2>';
    if (isset($_SESSION['pranesimas'])) {
        echo '<div class="pran ok">' . saugiai($_SESSION['pranesimas']) . '</div>';
        unset($_SESSION['pranesimas']);
    }
}
function klaida($tekstas) { if ($tekstas != "") { echo '<div class="pran err">' . saugiai($tekstas) . '</div>'; } }
function apacia() { echo '</div></body></html>'; }
?>
