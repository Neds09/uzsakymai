<?php
include "nustatymai.php";
if (isset($_SESSION['vartotojas'])) {
    if ($_SESSION['vartotojas']['role'] == 'administratorius') { header("Location: administratorius.php"); }
    if ($_SESSION['vartotojas']['role'] == 'technikas') { header("Location: technikas.php"); }
    if ($_SESSION['vartotojas']['role'] == 'klientas') { header("Location: klientas.php"); }
    exit;
}
$klaida = "";
$el = "";
if (isset($_POST['prisijungti'])) {
    $el = trim($_POST['elPastas']);
    $sl = $_POST['slaptazodis'];
    if ($el == "" || $sl == "") {
        $klaida = "Užpildykite visus laukus.";
    } else {
        $rez = eilutes("SELECT * FROM vartotojai WHERE elPastas='" . valyti($el) . "'");
        if (count($rez) == 1 && password_verify($sl, $rez[0]['slaptazodis'])) {
            $_SESSION['vartotojas'] = $rez[0];
            header("Location: index.php");
            exit;
        }
        $klaida = "Neteisingas el. paštas arba slaptažodis.";
    }
}
virsus("Prisijungimas");
?>
<div class="prisijungimas">
<div class="kortele">
  <h3>Prisijunkite prie sistemos</h3>
  <?php klaida($klaida); ?>
  <form method="post" class="forma">
    <label>El. paštas <input name="elPastas" value="<?php echo saugiai($el); ?>"></label>
    <label>Slaptažodis <input type="password" name="slaptazodis"></label>
    <button name="prisijungti">Prisijungti</button>
  </form>
</div>
<p style="color:#667">Užsakymų priėmimo ir vykdymo sistema<br>Autorius: [Vardas Pavardė]</p>
</div>
<?php apacia(); ?>
