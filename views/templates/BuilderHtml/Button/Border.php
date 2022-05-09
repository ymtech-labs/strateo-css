<?php
foreach ($containerDataColor as $key => $dataButton) {
?>
    <button class="button border-all-<?= $dataButton['color'] ?> border-radius-50 margin-all"><?= $dataButton['color'] ?></button>
<?php
} //fin foreach création mode de paiement 