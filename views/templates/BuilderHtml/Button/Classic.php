<?php
foreach ($containerDataColor as $key => $dataButton) {
?>
    <button class="button background-<?= $dataButton['color'] ?> border-radius-2 margin-all"><?= $dataButton['color'] ?></button>
<?php
} //fin foreach création mode de paiement 