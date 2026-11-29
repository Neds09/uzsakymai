<?php
include "nustatymai.php";
tik_role("administratorius");
$klaida = "";
$nuo = ""; $iki = ""; $tech = 0;
$rodyti = isset($_GET['rodyti']);
if ($rodyti) {
    $nuo = trim($_GET['nuo']);
    $iki = trim($_GET['iki']);
    $tech = (int)$_GET['tech'];
    if ($nuo != "" && strtotime($nuo) === false) { $klaida = "Neteisingas datos „Nuo“ formatas."; }
    elseif ($iki != "" && strtotime($iki) === false) { $klaida = "Neteisingas datos „Iki“ formatas."; }
    elseif ($nuo != "" && $iki != "" && $nuo > $iki) { $klaida = "Data „Nuo“ negali būti vėlesnė už datą „Iki“."; }
}
// minutės -> "X val. Y min."
function trukme($min) {
    if ($min === null) { return "-"; }
    return floor($min / 60) . " val. " . ($min % 60) . " min.";
}
virsus("Įvykdytų užsakymų ataskaita");
klaida($klaida);
$technikai = eilutes("SELECT id, vardas FROM vartotojai WHERE role='technikas'");
?>
<div class="kortele">
<form method="get" class="forma">
  <label>Nuo <input type="date" name="nuo" value="<?php echo saugiai($nuo); ?>"></label>
  <label>Iki <input type="date" name="iki" value="<?php echo saugiai($iki); ?>"></label>
  <label>Technikas <select name="tech">
    <option value="0">Visi</option>
<?php foreach ($technikai as $t) {
    $sel = ($tech == $t['id']) ? " selected" : "";
    echo '<option value="' . $t['id'] . '"' . $sel . '>' . saugiai($t['vardas']) . '</option>';
} ?>
  </select></label>
  <button name="rodyti">Rodyti ataskaitą</button>
</form>
</div>
<?php
if ($rodyti && $klaida == "") {
    $uzklausa = "SELECT u.id, u.pradeta, u.baigta, k.vardas AS kl, t.vardas AS tech, p.pavadinimas AS pav, p.kaina,
            TIMESTAMPDIFF(MINUTE, u.pradeta, u.baigta) AS trukme
            FROM uzsakymai u
            JOIN vartotojai k ON k.id = u.klientasId
            JOIN vartotojai t ON t.id = u.technikasId
            JOIN paslaugos p ON p.id = u.paslaugaId
            WHERE u.busena = 'ivykdyta'";
    if ($nuo != "") { $uzklausa .= " AND DATE(u.baigta) >= '" . valyti($nuo) . "'"; }
    if ($iki != "") { $uzklausa .= " AND DATE(u.baigta) <= '" . valyti($iki) . "'"; }
    if ($tech > 0) { $uzklausa .= " AND u.technikasId = $tech"; }
    $uzklausa .= " ORDER BY u.baigta DESC";
    $rez = eilutes($uzklausa);
    if (count($rez) == 0) {
        echo '<div class="pran info">Pagal pasirinktus kriterijus įvykdytų užsakymų nėra.</div>';
    } else {
        $viso_min = 0; $viso_kaina = 0;
        echo '<div class="kortele"><h3>Rezultatai</h3><div class="lent-wrap"><table class="lentele"><tr><th>Nr.</th><th>Klientas</th><th>Paslauga</th><th>Technikas</th><th>Pradėta</th><th>Baigta</th><th>Trukmė</th><th>Kaina</th></tr>';
        foreach ($rez as $o) {
            $viso_min += $o['trukme'];
            $viso_kaina += $o['kaina'];
            echo "<tr><td>" . $o['id'] . "</td><td>" . saugiai($o['kl']) . "</td><td>" . saugiai($o['pav']) . "</td><td>" . saugiai($o['tech']) . "</td><td>" . $o['pradeta'] . "</td><td>" . $o['baigta'] . "</td><td>" . trukme($o['trukme']) . "</td><td>" . number_format($o['kaina'], 2) . " €</td></tr>";
        }
        echo '</table></div>';
        echo '<div class="pran ok" style="margin:16px 0 0 0"><b>Iš viso įvykdyta:</b> ' . count($rez) . ' užs. | <b>Bendra trukmė:</b> ' . trukme($viso_min) . ' | <b>Vidutinė trukmė:</b> ' . trukme(round($viso_min / count($rez))) . ' | <b>Bendra suma:</b> ' . number_format($viso_kaina, 2) . ' €</div></div>';
    }
}
apacia();
?>
