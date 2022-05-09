<h2 class="text-XL border-bottom-primary margin-top-40">Grid Template Vertical</h2>

<div class="display-grid gap-20 grid-3-columns margin-top-20">
    <?php
    for ($nbArbo = 1, $maxArbo = 4; $nbArbo < $maxArbo; ++$nbArbo) {
        if ($nbArbo == 1) {
            $nbColonnesMax = 6;
        } else if ($nbArbo == 2) {
            $nbColonnesMax = 4;
        } else {
            $nbColonnesMax = 5;
        }
    ?>
        <div class="padding-all border-all-primary">
            <div class="display-grid gap-20 grid-1-columns" style="grid-auto-rows: 1fr; margin:auto;">
                <?php
                for ($nbColonnes = 0, $colonnesMax = $nbColonnesMax; $nbColonnes < $colonnesMax; ++$nbColonnes) {
                ?>
                    <div class="grid-element templateVertical background-primary-light" style="height:200px;"></div>
                <?php
                }
                ?>
            </div> <!-- fin div grid colonne 1 -->
        </div>

    <?php
    }
    ?>
</div> <!-- fin div grid colonne 3 -->