<?php
foreach ($containerDataColor as $key => $dataBorder) {
?>
    <div class="background-primary display-flex flex-wrap-wrap justify-content-space-evenly align-content-center">
        <div class="display-flex border-width-1 justify-content-center align-items-center flex-1 text-align-center border-all-<?= $dataBorder['color'] ?> margin-all">border-all-<?= $dataBorder['color'] ?> border-width-1</div>
        <div class="display-flex border-width-1 justify-content-center align-items-center flex-1 text-align-center border-right-<?= $dataBorder['color'] ?> margin-all">border-right-<?= $dataBorder['color'] ?> border-width-1</div>
        <div class="display-flex border-width-1 justify-content-center align-items-center flex-1 text-align-center border-top-<?= $dataBorder['color'] ?> margin-all">border-top-<?= $dataBorder['color'] ?> border-width-1</div>
        <div class="display-flex border-width-1 justify-content-center align-items-center flex-1 text-align-center border-left-<?= $dataBorder['color'] ?> margin-all">border-left-<?= $dataBorder['color'] ?> border-width-1</div>
        <div class="display-flex border-width-1 justify-content-center align-items-center flex-1 text-align-center border-bottom-<?= $dataBorder['color'] ?> margin-all">Boborder-bottom-<?= $dataBorder['color'] ?> border-width-1</div>
    </div>

<?php
} //fin foreach création mode de paiement 