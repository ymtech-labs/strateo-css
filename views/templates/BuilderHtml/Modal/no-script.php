<label class="button background-secondary" for="ModalNoScript">
    <i style="color: white;" class="fas fa-sync-alt" aria-hidden="true"></i>
    <span class="hidden-sm">Lorem ipsum dolor sit</span>
</label>
<?php
//On commence la sauvegarde de l'html du modal système de livraison
ob_start();
?>

<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur quis ligula tincidunt, iaculis nibh ac, iaculis enim. Curabitur tincidunt commodo elit. Proin eu augue et nulla varius pulvinar. Cras tincidunt mi scelerisque pellentesque bibendum. Maecenas porttitor ipsum viverra, feugiat tortor eget, scelerisque nunc. Ut sapien mauris, maximus sed interdum sit amet, finibus hendrerit diam. Cras condimentum, nibh in volutpat pulvinar, ante diam congue urna, in lacinia ante metus et ante. Sed volutpat quam in arcu sodales, sit amet dignissim enim feugiat. Fusce porta nec lorem in imperdiet. In at metus a nunc rhoncus tristique sollicitudin pretium eros. Curabitur vulputate dui ligula, in lobortis dui ullamcorper nec. Pellentesque vehicula justo interdum metus ullamcorper, sed auctor nunc hendrerit. Phasellus lorem lorem, porttitor et nibh at, ultrices fermentum lorem. Integer velit libero, pellentesque scelerisque lacus ut, fringilla suscipit orci.

    Nulla hendrerit, turpis vitae porta sollicitudin, ipsum ex feugiat tortor, in placerat lorem leo ut neque. Sed pellentesque purus elit, eu consectetur sem interdum ut. Nullam sed velit porttitor, lobortis odio ac, maximus felis. Mauris ut luctus nulla. Etiam arcu mi, ultrices eu elementum a, iaculis id orci. Mauris ac dictum lectus, vel consequat justo. Vestibulum sit amet metus molestie, tincidunt mauris et, vehicula erat. Aliquam sodales velit sed leo porta, eu ullamcorper erat imperdiet. Mauris gravida leo elit, non pretium dui ultricies eu. Duis egestas orci vel nibh molestie facilisis mollis et magna. Etiam hendrerit arcu velit, vel eleifend leo porta ultrices. Maecenas molestie eros quis orci blandit, a posuere arcu egestas.

    Vivamus sodales tempor erat. Nunc diam libero, auctor ut nisi dignissim, efficitur efficitur mauris. Duis tincidunt est non elit mattis, lobortis lacinia sem tempus. Maecenas vitae magna finibus, pellentesque ipsum nec, tincidunt lectus. Vivamus maximus volutpat pretium. Quisque nec rutrum velit. Integer volutpat metus ut rutrum varius. Nullam vitae euismod risus. Integer id purus libero. Vestibulum mi neque, accumsan non ex posuere, placerat sollicitudin orci.

    Maecenas at arcu ligula. Praesent mauris mi, auctor id pulvinar ac, lacinia id erat. Curabitur facilisis turpis nec consequat sollicitudin. Curabitur pellentesque ullamcorper velit eu iaculis. Etiam tincidunt purus in placerat fermentum. Mauris vel placerat velit. Duis rhoncus, tortor et tincidunt cursus, nunc ligula bibendum enim, eget sodales nisi erat in libero. Vestibulum sed ex efficitur, vestibulum ex sit amet, pretium ligula. Integer lorem nisi, imperdiet bibendum ligula id, tincidunt suscipit nulla. Suspendisse iaculis porttitor tortor sed accumsan. Sed rutrum semper massa, id bibendum sapien.</p>

<?php
$modalContent = ob_get_contents();  //Contenu pour le modal "système de livraison" 
ob_end_clean(); // on arrete les sauvegarde du contenu html
//Fonction Builder Modal                  
echo builderModal('ModalNoScript', 'Raesent mauris mi', $modalContent, 'no-script');
?>