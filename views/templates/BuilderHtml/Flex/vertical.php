<h2 class="text-XL border-bottom-primary margin-top-40">Flex Template Vertical</h2>

<div class="display-flex gap-20 margin-top-20">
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
        <div class="flex-3-columns margin-all padding-all border-all-primary">
            <div class="display-flex flex-wrap-wrap" >
                <?php
                for ($nbColonnes = 0, $colonnesMax = $nbColonnesMax; $nbColonnes < $colonnesMax; ++$nbColonnes) {
                ?>
                <div class="flex-1-columns vertical-layout layout-element border-bottom">
                    <a class="display-block" href="flex" aria-label="fake-img">
                    <div class="position-column title-bottom">
                        <div class="header-element text-center">
                        <h3 class="title-element text-M">
                            Lorem Ipsum
                        </h3>
                        <div class="subtitle-element ">Lorem ipsum dolor sit amet consectetur adipisicing elit.<br> Maxime, similique! Quos, voluptatum!<br> Nobis saepe aliquid voluptatum, ducimus veritatis dignissimos ipsa? </div>
                        </div>
                        <!--header-element -->
                        <figure class="content-element text-center">
                        <div class="container-img" style="min-height:200px; margin:10px 0;">
                            <img class="img-responsive" src="https://fakeimg.pl/200x200/" alt="fake-img" style="max-height:200px;">
                        </div>
                        </figure>
                    </div>
                    <!--position-column-->
                    </a>
                </div>
                <?php
                }
                ?>
            </div> <!-- fin div grid colonne 1 -->
        </div>

    <?php
    }
    ?>
</div> <!-- fin div grid colonne 3 -->