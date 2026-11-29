<?php
include "nustatymai.php";
tik_role("klientas");
$id = (int)$_SESSION['vartotojas']['id'];
$klaida = "";
$paslauga = ""; $aprasymas = "";
if (isset($_POST['uzsakyti'])) {
    $paslauga = (int)$_POST['paslauga'];
    $aprasymas = trim($_POST['aprasymas']);
    if (count(eilutes("SELECT id FROM paslaugos WHERE id=$paslauga")) == 0) { $klaida = "Pasirinkite paslaugą."; }
    elseif (mb_strlen($aprasymas) < 5) { $klaida = "Aprašymas turi būti bent 5 simbolių."; }
    else {
        mysqli_query($jungtis, "INSERT INTO uzsakymai (klientasId, paslaugaId, aprasymas, sukurta) VALUES ($id, $paslauga, '" . valyti($aprasymas) . "', NOW())");
        zinute("Užsakymas sėkmingai pateiktas.");
        header("Location: klientas.php"); exit;
    }
}
virsus("Kliento aplinka");
klaida($klaida);
?>
<div class="kortele" id="naujas">
<h3>Naujas užsakymas</h3>
<form method="post" class="forma">
  <label>Paslauga <select name="paslauga">
    <option value="">-- pasirinkite --</option>
<?php foreach (eilutes("SELECT * FROM paslaugos") as $p) {
    $sel = ($paslauga == $p['id']) ? " selected" : "";
    echo '<option value="' . $p['id'] . '"' . $sel . '>' . saugiai($p['pavadinimas']) . ' (' . number_format($p['kaina'], 2) . ' €)</option>';
} ?>
  </select></label>
  <label class="visa">Aprašymas <textarea name="aprasymas" rows="3"><?php echo saugiai($aprasymas); ?></textarea></label>
  <div class="visa"><button name="uzsakyti">Pateikti užsakymą</button></div>
</form>
</div>
<div class="kortele" id="mano">
<h3>Mano užsakymai</h3>
<div class="lent-wrap"><table class="lentele">
<tr><th>Nr.</th><th>Paslauga</th><th>Kaina</th><th>Pateikta</th><th>Būsena</th><th>Įvykdyta</th><th>Sąskaita</th></tr>
<?php
$uzklausa = "SELECT u.*, p.pavadinimas AS pav, p.kaina FROM uzsakymai u JOIN paslaugos p ON p.id = u.paslaugaId WHERE u.klientasId = $id ORDER BY u.id DESC";
foreach (eilutes($uzklausa) as $o) {
    echo "<tr><td>" . $o['id'] . "</td><td>" . saugiai($o['pav']) . "</td><td>" . number_format($o['kaina'], 2) . " €</td><td>" . $o['sukurta'] . "</td><td>" . zymekle($o['busena']) . "</td><td>" . ($o['baigta'] ? $o['baigta'] : "-") . "</td><td>" . ($o['busena'] == 'ivykdyta' ? '<a href="saskaita.php?id=' . $o['id'] . '" target="_blank">Atsisiųsti PDF</a>' : "-") . "</td></tr>";
}
?>
</table></div>
</div>
<?php apacia(); ?>
