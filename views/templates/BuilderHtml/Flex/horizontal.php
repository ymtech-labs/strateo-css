<h2 class="text-XL border-bottom-primary">Flex Template Horizontal</h2>

<div class="display-flex flex-wrap-wrap gap-20 margin-top-20">
<?php
//On commence la sauvegarde de l'html du modal système de livraison
ob_start();
for ($i = 0; $i < 7; $i++) {
?>
  <div class="flex-3-columns layout-element border-bottom">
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
$flexContent = ob_get_contents();  
ob_end_clean(); // on arrete les sauvegarde du contenu html
//Fonction Builder Modal               
echo $flexContent;
?>
</div>