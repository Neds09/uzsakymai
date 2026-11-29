<?php
include "nustatymai.php";
tik_role("administratorius");

$klaida = "";
// formų laukų reikšmės (kad po klaidos jos liktų formoje)
$vardas = ""; $el = ""; $tipas = ""; $pav = ""; $kaina = "";

// ---------- 1. VARTOTOJO REGISTRAVIMAS ----------
if (isset($_POST['registruoti'])) {
    $vardas = trim($_POST['vardas']);
    $el = trim($_POST['elPastas']);
    $slaptazodis = $_POST['slaptazodis'];
    $tipas = $_POST['tipas'];

    // tikriname įvestus duomenis
    if (strlen($vardas) < 3) {
        $klaida = "Vardas turi būti bent 3 simbolių.";
    } elseif (!filter_var($el, FILTER_VALIDATE_EMAIL)) {
        $klaida = "Neteisingas el. pašto formatas.";
    } elseif (strlen($slaptazodis) < 6) {
        $klaida = "Slaptažodis turi būti bent 6 simbolių.";
    } elseif ($tipas != "technikas" && $tipas != "klientas") {
        $klaida = "Pasirinkite vartotojo tipą.";
    } else {
        // ar toks el. paštas jau yra?
        $rez = mysqli_query($jungtis, "SELECT id FROM vartotojai WHERE elPastas='" . valyti($el) . "'");
        if (mysqli_num_rows($rez) > 0) {
            $klaida = "Toks el. paštas jau registruotas.";
        } else {
            // viskas gerai - įrašome (slaptažodis šifruojamas)
            $hash = password_hash($slaptazodis, PASSWORD_DEFAULT);
            mysqli_query($jungtis, "INSERT INTO vartotojai (vardas, elPastas, slaptazodis, role)
                VALUES ('" . valyti($vardas) . "', '" . valyti($el) . "', '$hash', '$tipas')");
            zinute("Vartotojas sėkmingai užregistruotas.");
            $vardas = ""; $el = ""; $tipas = "";
        }
    }
}

// ---------- 2. PASLAUGOS PRIDĖJIMAS ----------
if (isset($_POST['paslauga'])) {
    $pav = trim($_POST['pavadinimas']);
    $kaina = str_replace(",", ".", trim($_POST['kaina']));

    if ($pav == "") {
        $klaida = "Įveskite paslaugos pavadinimą.";
    } elseif (!is_numeric($kaina) || $kaina <= 0) {
        $klaida = "Kaina turi būti teigiamas skaičius.";
    } else {
        mysqli_query($jungtis, "INSERT INTO paslaugos (pavadinimas, kaina) VALUES ('" . valyti($pav) . "', $kaina)");
        zinute("Paslauga pridėta.");
        $pav = ""; $kaina = "";
    }
}

// ---------- 3. VYKDYTOJO PRISKYRIMAS / KEITIMAS ----------
if (isset($_POST['priskirti'])) {
    $uzsakymas = (int)$_POST['uzs'];
    $technikas = (int)$_POST['tech'];

    $rez = mysqli_query($jungtis, "SELECT busena FROM uzsakymai WHERE id=$uzsakymas");
    $uzs = mysqli_fetch_assoc($rez);
    $rez = mysqli_query($jungtis, "SELECT id FROM vartotojai WHERE id=$technikas AND role='technikas'");

    if (!$uzs || $uzs['busena'] == 'ivykdyta') {
        $klaida = "Įvykdyto užsakymo vykdytojo keisti negalima.";
    } elseif (mysqli_num_rows($rez) == 0) {
        $klaida = "Pasirinkite techniką.";
    } else {
        mysqli_query($jungtis, "UPDATE uzsakymai SET technikasId=$technikas, busena='priskirta',
            priskirtaData=NOW(), pradeta=NULL WHERE id=$uzsakymas");
        zinute("Vykdytojas priskirtas.");
    }
}

// ---------- 4. UŽSAKYMŲ FILTRAI (iš adreso eilutės) ----------
// rodinys: "nauji" (neįvykdyti) arba "seni" (pabaigti)
$rodinys = "nauji";
if (isset($_GET['rodinys']) && $_GET['rodinys'] == "seni") { $rodinys = "seni"; }
$f_tech = 0;
if (isset($_GET['technikas'])) { $f_tech = (int)$_GET['technikas']; }
$f_pasl = 0;
if (isset($_GET['paslauga'])) { $f_pasl = (int)$_GET['paslauga']; }

// ---------- DUOMENYS PUSLAPIUI ----------
// technikų sąrašas
$technikai = array();
$rez = mysqli_query($jungtis, "SELECT id, vardas FROM vartotojai WHERE role='technikas'");
while ($eilute = mysqli_fetch_assoc($rez)) { $technikai[] = $eilute; }
// paslaugų sąrašas
$paslaugos = array();
$rez = mysqli_query($jungtis, "SELECT id, pavadinimas, kaina FROM paslaugos");
while ($eilute = mysqli_fetch_assoc($rez)) { $paslaugos[] = $eilute; }

// užsakymų skaičiai pagal būseną
function kiek($busena) {
    global $jungtis;
    $rez = mysqli_query($jungtis, "SELECT COUNT(*) AS n FROM uzsakymai WHERE busena='$busena'");
    $eilute = mysqli_fetch_assoc($rez);
    return $eilute['n'];
}
$n_nauja = kiek("nauja");
$n_priskirta = kiek("priskirta");
$n_vykdoma = kiek("vykdoma");
$n_ivykdyta = kiek("ivykdyta");

virsus("Administratoriaus aplinka");
klaida($klaida);
?>

<!-- Suvestinės kortelės -->
<div class="statai">
  <div class="stat" style="border-color:#3b5bdb"><b><?php echo $n_nauja; ?></b>Nauji užsakymai</div>
  <div class="stat" style="border-color:#e0a800"><b><?php echo $n_priskirta; ?></b>Priskirti</div>
  <div class="stat" style="border-color:#e8590c"><b><?php echo $n_vykdoma; ?></b>Vykdomi</div>
  <div class="stat" style="border-color:#2f9e44"><b><?php echo $n_ivykdyta; ?></b>Įvykdyti</div>
</div>

<!-- ===== UŽSAKYMAI ===== -->
<div class="kortele" id="uzsakymai">
<h3>Užsakymai</h3>

<div class="skirtukai">
  <a href="administratorius.php?rodinys=nauji#uzsakymai" <?php if ($rodinys == "nauji") { echo 'class="aktyvus"'; } ?>>Nauji užsakymai (<?php echo $n_nauja + $n_priskirta + $n_vykdoma; ?>)</a>
  <a href="administratorius.php?rodinys=seni#uzsakymai" <?php if ($rodinys == "seni") { echo 'class="aktyvus"'; } ?>>Pabaigti užsakymai (<?php echo $n_ivykdyta; ?>)</a>
</div>

<!-- Filtrai -->
<form method="get" action="administratorius.php#uzsakymai" class="forma">
  <input type="hidden" name="rodinys" value="<?php echo $rodinys; ?>">
  <label>Technikas
    <select name="technikas">
      <option value="0">Visi</option>
      <?php if ($rodinys == "nauji") { ?>
        <option value="-1" <?php if ($f_tech == -1) { echo "selected"; } ?>>Nepriskirta</option>
      <?php } ?>
      <?php foreach ($technikai as $t) { ?>
        <option value="<?php echo $t['id']; ?>" <?php if ($f_tech == $t['id']) { echo "selected"; } ?>><?php echo saugiai($t['vardas']); ?></option>
      <?php } ?>
    </select>
  </label>
  <label>Paslauga
    <select name="paslauga">
      <option value="0">Visos</option>
      <?php foreach ($paslaugos as $p) { ?>
        <option value="<?php echo $p['id']; ?>" <?php if ($f_pasl == $p['id']) { echo "selected"; } ?>><?php echo saugiai($p['pavadinimas']); ?></option>
      <?php } ?>
    </select>
  </label>
  <div>
    <button>Filtruoti</button>
    <a class="mygtukas pilkas" href="administratorius.php?rodinys=<?php echo $rodinys; ?>#uzsakymai">Išvalyti</a>
  </div>
</form>
<br>

<?php
// sudarome užklausą pagal pasirinktą rodinį ir filtrus
if ($rodinys == "seni") {
    $kur = "u.busena = 'ivykdyta'";
} else {
    $kur = "u.busena <> 'ivykdyta'";
}
if ($f_tech > 0) { $kur = $kur . " AND u.technikasId = $f_tech"; }
if ($f_tech == -1) { $kur = $kur . " AND u.technikasId IS NULL"; }
if ($f_pasl > 0) { $kur = $kur . " AND u.paslaugaId = $f_pasl"; }

$uzklausa = "SELECT u.id, u.busena, u.technikasId, k.vardas AS klientas, p.pavadinimas AS paslauga, p.kaina,
             t.vardas AS technikas, TIMESTAMPDIFF(MINUTE, u.pradeta, u.baigta) AS trukme
             FROM uzsakymai u
             JOIN vartotojai k ON k.id = u.klientasId
             JOIN paslaugos p ON p.id = u.paslaugaId
             LEFT JOIN vartotojai t ON t.id = u.technikasId
             WHERE $kur
             ORDER BY u.id DESC";
$rez = mysqli_query($jungtis, $uzklausa);

if (mysqli_num_rows($rez) == 0) {
    echo '<div class="tuscia">Pagal pasirinktus filtrus užsakymų nėra.</div>';
} else {
?>
<div class="lent-wrap">
<table class="lentele">
  <tr><th>Nr.</th><th>Klientas</th><th>Paslauga</th><th>Kaina</th><th>Būsena</th><th>Trukmė</th><th>Vykdytojas</th></tr>
  <?php while ($eilute = mysqli_fetch_assoc($rez)) { ?>
  <tr>
    <td><?php echo $eilute['id']; ?></td>
    <td><?php echo saugiai($eilute['klientas']); ?></td>
    <td><?php echo saugiai($eilute['paslauga']); ?></td>
    <td><?php echo number_format($eilute['kaina'], 2); ?> €</td>
    <td><?php echo zymekle($eilute['busena']); ?></td>
    <td><?php if ($eilute['trukme'] === null) { echo "-"; } else { echo $eilute['trukme'] . " min."; } ?></td>
    <td>
      <?php if ($eilute['busena'] == "ivykdyta") { ?>
        <?php echo saugiai($eilute['technikas']); ?>
        <a href="saskaita.php?id=<?php echo $eilute['id']; ?>" target="_blank">Sąskaita (PDF)</a>
      <?php } else { ?>
        <form method="post" class="vidinis">
          <input type="hidden" name="uzs" value="<?php echo $eilute['id']; ?>">
          <select name="tech">
            <?php foreach ($technikai as $t) { ?>
              <option value="<?php echo $t['id']; ?>" <?php if ($t['id'] == $eilute['technikasId']) { echo "selected"; } ?>><?php echo saugiai($t['vardas']); ?></option>
            <?php } ?>
          </select>
          <button name="priskirti"><?php if ($eilute['technikasId']) { echo "Pakeisti"; } else { echo "Priskirti"; } ?></button>
        </form>
      <?php } ?>
    </td>
  </tr>
  <?php } ?>
</table>
</div>
<?php } ?>
</div>

<!-- ===== PASLAUGOS ===== -->
<div class="kortele" id="paslaugos">
<h3>Paslaugos</h3>
<form method="post" class="forma">
  <label>Pavadinimas <input name="pavadinimas" value="<?php echo saugiai($pav); ?>"></label>
  <label>Kaina (€) <input name="kaina" value="<?php echo saugiai($kaina); ?>"></label>
  <button name="paslauga">Pridėti paslaugą</button>
</form>
<br>
<div class="lent-wrap">
<table class="lentele">
  <tr><th>Paslauga</th><th>Kaina</th></tr>
  <?php foreach ($paslaugos as $p) { ?>
  <tr>
    <td><?php echo saugiai($p['pavadinimas']); ?></td>
    <td><?php echo number_format($p['kaina'], 2); ?> €</td>
  </tr>
  <?php } ?>
</table>
</div>
</div>

<!-- ===== VARTOTOJAI ===== -->
<div class="kortele" id="vartotojai">
<h3>Vartotojai</h3>
<form method="post" class="forma">
  <label>Vardas <input name="vardas" value="<?php echo saugiai($vardas); ?>"></label>
  <label>El. paštas <input name="elPastas" value="<?php echo saugiai($el); ?>"></label>
  <label>Slaptažodis <input type="password" name="slaptazodis"></label>
  <label>Tipas
    <select name="tipas">
      <option value="">-- pasirinkite --</option>
      <option value="technikas" <?php if ($tipas == "technikas") { echo "selected"; } ?>>Technikas</option>
      <option value="klientas" <?php if ($tipas == "klientas") { echo "selected"; } ?>>Klientas</option>
    </select>
  </label>
  <button name="registruoti">Registruoti vartotoją</button>
</form>
<br>
<div class="lent-wrap">
<table class="lentele">
  <tr><th>Vardas</th><th>El. paštas</th><th>Tipas</th></tr>
  <?php
  $rez = mysqli_query($jungtis, "SELECT vardas, elPastas, role FROM vartotojai ORDER BY role, vardas");
  while ($eilute = mysqli_fetch_assoc($rez)) { ?>
  <tr>
    <td><?php echo saugiai($eilute['vardas']); ?></td>
    <td><?php echo saugiai($eilute['elPastas']); ?></td>
    <td><?php echo $roles[$eilute['role']]; ?></td>
  </tr>
  <?php } ?>
</table>
</div>
</div>

<?php apacia(); ?>
