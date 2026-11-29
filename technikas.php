<?php
include "nustatymai.php";
tik_role("technikas");
$id = (int)$_SESSION['vartotojas']['id'];
$klaida = "";
if (isset($_POST['pradeti']) || isset($_POST['baigti'])) {
    $uzs = (int)$_POST['uzs'];
    if (isset($_POST['pradeti'])) {
        if (count(eilutes("SELECT id FROM uzsakymai WHERE id=$uzs AND technikasId=$id AND busena='priskirta'")) == 1) {
            mysqli_query($jungtis, "UPDATE uzsakymai SET busena='vykdoma', pradeta=NOW() WHERE id=$uzs");
            zinute("Vykdymas pradėtas.");
        } else { zinute("Šios operacijos atlikti negalima."); }
    } else {
        if (count(eilutes("SELECT id FROM uzsakymai WHERE id=$uzs AND technikasId=$id AND busena='vykdoma'")) == 1) {
            mysqli_query($jungtis, "UPDATE uzsakymai SET busena='ivykdyta', baigta=NOW() WHERE id=$uzs");
            zinute("Užsakymas pažymėtas kaip įvykdytas.");
        } else { zinute("Šios operacijos atlikti negalima."); }
    }
    header("Location: technikas.php"); exit;
}
virsus("Techniko aplinka");
$uzs_sar = eilutes("SELECT u.*, k.vardas AS kl, p.pavadinimas AS pav FROM uzsakymai u
        JOIN vartotojai k ON k.id = u.klientasId JOIN paslaugos p ON p.id = u.paslaugaId
        WHERE u.technikasId = $id ORDER BY u.id DESC");
?>
<div class="kortele">
<h3>Man paskirti užsakymai</h3>
<?php if (count($uzs_sar) == 0) { echo '<div class="tuscia">Šiuo metu paskirtų užsakymų neturite.</div>'; } else { ?>
<div class="lent-wrap"><table class="lentele">
<tr><th>Nr.</th><th>Klientas</th><th>Paslauga</th><th>Aprašymas</th><th>Būsena</th><th>Veiksmas</th></tr>
<?php
foreach ($uzs_sar as $o) {
    echo "<tr><td>" . $o['id'] . "</td><td>" . saugiai($o['kl']) . "</td><td>" . saugiai($o['pav']) . "</td><td>" . saugiai($o['aprasymas']) . "</td><td>" . zymekle($o['busena']) . "</td><td>";
    if ($o['busena'] == 'priskirta') {
        echo '<form method="post" class="vidinis"><input type="hidden" name="uzs" value="' . $o['id'] . '"><button name="pradeti">Pradėti vykdyti</button></form>';
    } elseif ($o['busena'] == 'vykdoma') {
        echo '<form method="post" class="vidinis"><input type="hidden" name="uzs" value="' . $o['id'] . '"><button name="baigti">Pažymėti įvykdytu</button></form>';
    } else { echo "-"; }
    echo "</td></tr>";
}
?>
</table></div>
<?php } ?>
</div>
<?php apacia(); ?>
