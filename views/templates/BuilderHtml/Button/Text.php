<?php
foreach ($containerDataColor as $key => $dataButton) {
?>
    <button class="button text-color-<?= $dataButton['color'] ?> margin-all"><?= $dataButton['color'] ?></button>
<?php
} //fin foreach création mode de paiement 