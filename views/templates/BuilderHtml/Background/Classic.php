<div class="display-grid gap-20 grid-4-columns">
    <?php
    foreach ($containerDataColor as $key => $dataButton) {
    ?>
        <div class="display-flex justify-content-center align-items-center background-<?= $dataButton['color'] ?> margin-all" style="height:100px  ">background-<?= $dataButton['color'] ?></div>
    <?php
    } //fin foreach création mode de paiement
    ?>
</div>