<?php
//Langues
include 'translations/langue-fr.php';
$_SESSION['langue'] = 1;
$langue =   $_SESSION['langue'];

//Toutes les fonctions des différents Builders HTML
include 'templates/BuilderHtml.php';
$cssFiles = isset($cssFiles) ? $cssFiles : "./src/assets/css/themes";
?>

<!doctype html>
<html class="no-js" lang="">

<head>
  <meta charset="utf-8">
  <title>FEO Framework</title>
  <meta name="description" content="">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <meta property="og:title" content="">
  <meta property="og:type" content="">
  <meta property="og:url" content="">
  <meta property="og:image" content="">

  <link rel="apple-touch-icon" href="icon.png">
  <!-- Place favicon.ico in the root directory -->
  <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous"/>
  <link rel="stylesheet" href="<?= $cssFiles ?>/theme-blue.css">

</head>

<body class="theme-blue display-flex flex-direction-column ">
  <!-- Navigation -->
  <?php
  $menuData = [
    'accordionBuilder' => 'Accordion',
    'grid' => 'Grid Template',
    'flex' => 'Flex Template',
    'materialDesign' => 'Material Design',
    'modal' => 'Modal',
    'button' => 'Button',
    'border' => 'Border',
    'background' => 'Background',
  ];
  ?>
  <header class="header padding-all-10 background-cwhite border-bottom-primary-light border-width-1">
    <nav class="display-flex flex-wrap-wrap justify-content-space-between align-items-center">
      <span class="text-weight-bold text-XL">FEO Framework</span>
      <div class=" display-flex flex-wrap-nowrap scroll-block-vertical">
        <?php
        foreach ($menuData as $key => $value) {
        ?>
          <a class="button background-cwhite text-capitalize text-color-primary-medium text-M" href="#<?= $key ?>"><?= $value ?></a>
        <?php
        }
        ?>
        <a id="button-theme" class="button border-all-secondary text-M"  aria-label="Settings Themes"><i class="text-color-secondary fas fa-cog without-margin-right"></i></a>
      </div>

    </nav>
  </header>

  <!--main application -->
  <main class="main-application">
    <div id="accordionBuilder" class="background-primary-light">
      <div class="flex-layout">
        <h2 class="text-XL border-bottom-primary">Accordion Builder</h2>
        <?php

        $menuData = [
          ['typeAffichage' => 'Input', 'autoClose' => 'avec'],
          ['typeAffichage' => 'Default', 'autoClose' => 'sans'],
          ['typeAffichage' => 'Simple', 'autoClose' =>  'avec'],
        ];
        ?>
        <?php
        foreach ($menuData as $key => $value) {
        ?>
          <div class="background-cwhite border-all-primary-light margin-top-20">
            <h3 class="text-M margin-top text-align-center">Accordéon de type <?= $value['typeAffichage'] ?> <?= $value['autoClose'] ?> autoClose</h3>
            <?php
            include 'templates/BuilderHtml/Accordion/' . $value['typeAffichage'] . '.php';
            ?>
          </div>
        <?php
        }
        ?>
      </div> <!-- Fin div flex-layout -->
    </div> <!-- Fin div accordionBuilder -->

    <div id="grid">
      <div class="flex-layout">
        <?php
        include 'templates/BuilderHtml/Grid/horizontal.php';
        include 'templates/BuilderHtml/Grid/vertical.php';
        ?>
      </div> <!-- Fin div flexLayout -->
    </div> <!-- Fin div grid template -->

    <div id="flex">
      <div class="flex-layout">
        <?php
        include 'templates/BuilderHtml/Flex/horizontal.php';
        include 'templates/BuilderHtml/Flex/vertical.php';
        ?>
      </div> <!-- Fin div flexLayout -->
    </div> <!-- Fin div grid template -->

    <div id="materialDesign" class="background-primary-light">
      <div class="flex-layout">
        <?php
        include 'templates/BuilderHtml/MaterialDesign/Contact.php';
        ?>
      </div> <!-- flex-layout -->
    </div> <!-- Material design -->


    <div id="modal" class="background-cwhite">
      <div class="flex-layout">
        <h2 class="text-XL border-bottom-primary">Modals</h2>
        <?php
        include 'templates/BuilderHtml/Modal/no-script.php';
        ?>
      </div> <!-- flex-layout -->
    </div> <!-- Modal -->

    <div id="button" class="background-primary-light">
      <div class="flex-layout">
        <h2 class="text-XL border-bottom-primary">Classic Button</h2>
        <?php
        include 'templates/BuilderHtml/Button/Classic.php';
        ?>
        <h2 class="text-XL border-bottom-primary">Border Button</h2>
        <?php
        include 'templates/BuilderHtml/Button/Border.php';
        ?>
        <div class="background-primary without-padding-all border-radius-2 box-shadow-primary">
          <h2 class="text-XL padding-all border-bottom-cwhite">Text Button</h2>
          <?php
          include 'templates/BuilderHtml/Button/Text.php';
          ?>
        </div>
      </div> <!-- flex-layout -->

    </div> <!-- Button -->
    <div id="border" class="background-primary-cwhite">
      <div class="flex-layout">
        <h2 class="text-XL border-bottom-primary without-margin-bottom">Border</h2>
        <?php
        include 'templates/BuilderHtml/Border/Border.php';
        ?>
        <h2 class="text-XL border-bottom-primary margin-top without-margin-bottom">Width 1px</h2>
        <?php
        include 'templates/BuilderHtml/Border/Width.php';
        ?>
      </div> <!-- flex-layout -->
    </div> <!-- border -->

    <div id="text" class="background-primary-light">
      <div class="flex-layout">
        <h2 class="text-XL border-bottom-primary">Text Size</h2>
        <?php
        include 'templates/BuilderHtml/Text/Size.php';
        ?>

        <h2 class="text-XL border-bottom-primary margin-top">Text Color</h2>
        <?php
        include 'templates/BuilderHtml/Text/Color.php';
        ?>
      </div> <!-- flex-layout -->
    </div> <!-- text -->

    <div id="background" class="background-primary-light">
      <div class="flex-layout">
        <h2 class="text-XL border-bottom-primary margin-top">Background</h2>
        <?php
        include 'templates/BuilderHtml/Background/Classic.php';
        ?>
      </div> <!-- flex-layout -->
    </div> <!-- background -->
  </main>
  <footer class="text-align-center background-primary padding-all-10">
    Tous droits réservés - Younès Manjal - FEO Framework - 2021
  </footer>

  <!-- SCRIPT JS -->
  <script src="src/js/helpers.js"></script>
  <script src="src/js/main.js"></script>
  <!-- Google Analytics: change UA-XXXXX-Y to be your site's ID. -->
  <script>
    window.ga = function() {
      ga.q.push(arguments)
    };
    ga.q = [];
    ga.l = +new Date;
    ga('create', 'G-PDGQ3RJK82', 'auto');
    ga('set', 'anonymizeIp', true);
    ga('set', 'transport', 'beacon');
    ga('send', 'pageview')
  </script>
  <script src="https://www.google-analytics.com/analytics.js" async></script>
</body>

</html>