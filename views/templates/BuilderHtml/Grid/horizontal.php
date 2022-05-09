<h2 class="text-XL border-bottom-primary">Grid Template Horizontal</h2>

<div class="display-grid gap-20 grid-2-columns margin-top-20">
<?php
//On commence la sauvegarde de l'html du modal système de livraison
ob_start();
for ($i = 0; $i < 7; $i++) {
?>  
  <div class="layout-element border-center">
    <a class="display-block" href="grid" aria-label="fake-img">
      <div class="position-column gap-10 title-left">
        <div class="header-element text-left">
          <h3 class="title-element text-M">
            Lorem Ipsum
          </h3>
          <div class="subtitle-element ">Lorem ipsum dolor sit amet consectetur adipisicing elit. Maxime, similique! Quos, voluptatum!</div>
        </div>
        <!--header-list-prod -->
        <figure class="content-element text-center">
          <div class="container-img" style="margin:10px 0;">
            <img class="img-responsive" src="https://fakeimg.pl/150x100/" data-src="https://inc.matisere.com/images/echelledirect/image/accueil/echelle-simple.jpg" alt="echelle-simple" style="max-height:200px;">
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