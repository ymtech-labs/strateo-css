<?php

/**
 * @param string  $idAccordion ID de l'input et du label de l'accordion pour différencier les différents accordion
 * @param string  $title Titre de l'accordion
 * @param string  $content Contenu de l'accordion
 * @param string  $typeAffichage type d'affichage de l'accordéon par default, simple, input (Valeur par défaut: "default")
 * @param string  $baliseType type de la  balise "H2" par defaut (peut contenir: h2,h3,h4,div)
 * @param string  $opening Mettre la valeur "open" pour l'accordion soit ouvert par défaut (Valeur par défaut: "close");
 * @param string  $autoClose permet de faire en sorte que lorsque que l'on clique sur un accordion les autres se ferme définir la valeur en 'autoClose'
 * @param string  $borderColor couleurs des bordure lorsque l'accordion est ouvert (primary, primary-light, secondary, secondary-light) par defaut value = "primary-light"
 * @param int     $borderWidth border de 1px ou 2px (1 ou 2) par defaut value = "1"
 * @param int     $borderType type de bordure all ou bottom par défaut valeur à bottom
 * @param string  $print par défaut les accordion ne sont pas afficher lors d'une impression (Valeur par défaut: "hidden-print") passer la valeur à "print"
 * @return string $accordionToggle 
 */
function BuilderAccordion($idAccordion, $title, $content, $typeAffichage = 'default', $baliseType = 'h2', $opening = 'close', $autoClose = "", $borderColor = "primary", $borderWidth = "1", $borderType = "bottom", $print = 'hidden-print')
{
    //class utiliser pour l'ouverture de l'accordion
    $classOpenAccordion = 'openAccordion';
    $fontSize = 'S';
    $radioButton = '';
    $borderContent = 'border-all-' . $borderColor . ' without-border-top border-width-1';

    //Ajout de bordure au contenue pour les accordions de type default

    if ($typeAffichage == 'input') {
        $radioButton = '<span class="radioButton" ></span>';
        //$autoClose = "autoClose"; //On force l'autoClose car cela n'a pas de sens de laisser tout les accordion ouvert avec un input
    } else if ($typeAffichage == 'simple') {
        $borderContent = '';
    }

    //Taille du texte en fonction du type de balise utliser
    if ($baliseType == 'h2') {
        $fontSize = 'L';
    } else if ($baliseType == 'h3') {
        $fontSize = 'M';
    }

    //Par défaut les border sont de 1px donc on initilisé la variable $borderThickness seulement si l'epaisseur est de plus de 1px;
    if ($borderWidth == 1) {
        $borderThickness = "border-width-" . $borderWidth;
    } else {
        $borderThickness = "";
    }

    //Permet d'ouvrir l'accordion par defaut
    if ($opening  == "open") {
        $openAccordion = $classOpenAccordion;  //Si l'on définit la valeur open on ajouter l'attribut checked pour l'accordion soit ouvert par defaut
        $ariaExpanded = "true";
    } else if ($opening == "openDesktop") {
        $openAccordion =  $opening;
        $ariaExpanded = "true";
    } else {
        $openAccordion = '';
        $ariaExpanded = "false";
    }

    if ($print == 'hidden-print') {
        $print = 'hidden-print';
    } elseif ($print == 'print') {
        $print = '';
    }

    $BuilderAccordion = '  <div class="accordion  ' . $print . '" >
                            <' . $baliseType . ' class="background-cwhite accordion-title ' . $openAccordion . ' ' . $autoClose . ' accordion-title-' . $typeAffichage . ' border-' . $borderType . '-' . $borderColor . ' ' . $borderThickness . '  text-color-' . $borderColor . ' without-padding-bottom" >  
                                <button id="' . $idAccordion . '" type="button" onClick="openAccordion(\'' . $idAccordion . '\' , \'' . $classOpenAccordion . '\');" class="button button-accordion ' . $typeAffichage . '" aria-label="' . strip_tags($title) . '" aria-expanded="' . $ariaExpanded . '" >
                                    ' . $radioButton . '
                                    <span class="title-accordion text-' . $fontSize . ' text-color-' . $borderColor . '" >' . $title . '</span>
                                </button>                                
                            </' . $baliseType . '>
                            <div id="content_' . $idAccordion . '" class="background-cwhite accordion-content-' . $typeAffichage . ' ' . $borderContent . ' " >
                                ' . $content . '
                            </div><!-- accordion-content-->
                        </div><!-- fin accordion -->';
    return $BuilderAccordion;
}

/**
 * @param string  $containerHTML tableau contenant les elements HTML: Exemple de tableau:
 * type de la  balise "INPUT, TEXTAREA, SELECT, BUTTON" par defaut (peut contenir: input,textarea,select)
 * Exemple pour des balises HTML basique
 *  $containerHTML = array (
 *     array("HtmlTag" => "input", "id" => "yesProduit", "name" => "produit[]", "title" => 'OUI' ,"value" => "oui","type" => "radio","checked" => "checked"),
 *     array("HtmlTag" => "input", "id" => "noProduit", "name" => "produit[]", "title" => 'NON', "value" => "non", "type" => "radio"),
 *     array("HtmlTag" => "input", "id" => "nom", "name" => "nom", "title" => TXT_PROC_ENTR . " ou " . TXT_CONTACT_NOM ,"type" => "text","required" => "required"),
 *     array("HtmlTag" => "input", "id" => "email", "name" => "email", "title" => TXT_CONTACT_EMAIL, "type" => "email","required" => "required"),
 *     array("HtmlTag" => "input", "id" => "tel", "name" => "tel", "title" => TXT_CONTACT_TEL, "type" => "tel","required" => "required"),
 *  );
 *  Exemple pour un select
 *  Créer un tableau contenant les valeurs des options du select
 *  $options = array(
 *      'value_1' => 'Echelle en bois',
 *      'value_2' => 'Seche serviette rose',
 *      103 => 'Escalier escamotable',
 *      104 => 'Radiateur en fonte'
 *  );
 * $containerHTML = array (
 *      array("HtmlTag" => "select", "id" => "test", "name" => "test", "title" => 'TEST SELECT',"required" => "required","option" => $options),
 *  );    
 * @param array   $colonnes  Gestions des colonnes (Mettre un chiffre pour gérer le nombre de colonnes / 3 colonnes par défaut) - Possibilité d'utiliser flexbox en spécifiant ('flex') au lieu d'un chiffre
 * @return string $builderHTML 
 */


function builderHtmlMaterialDesign($containerHTML = [], $colonnes = 3)
{
    //Gestion des columns
    if ($colonnes == 'flex') {
        $columnClass = 'display-flex flex-wrap-wrap';
    } else if (is_int($colonnes)) {
        $columnClass = 'display-grid gap-20 grid-' . $colonnes . '-columns margin-top-20 ';
    } else {
        $columnClass = "";
    }

    //Création du builder HTML
    $builderHTML = '<div class="' . $columnClass . '  align-items-flex-end" >';

    foreach ($containerHTML as $key => $baliseHTML) {

        $fontSize = 'S';
        //Place que l'element va prendre 1 column par defaut soit 100%
        $column = isset($baliseHTML['column']) && $baliseHTML['column'] != "" ? $baliseHTML['column'] : 1;

        //ELEMENT HTML Autorisé par le builder(input, textarea, select...)
        $baliseType = $baliseHTML['HtmlTag'];
        $baliseType = $baliseType  == "input" || $baliseType  == "textarea" || $baliseType  == "select" ? $baliseType : "ERREUR DE TYPAGE";

        //ID de l'élement HTML (OBLIGATOIRE sauf pour les input de type hidden)
        $id = isset($baliseHTML['id']) && $baliseHTML['id'] !=  "" ? $baliseHTML['id'] : "";
        $attrId = $id != '' ? 'id="' . $id . '"' : '';

        //attribut name de l'élement HTML (OBLIGATOIRE)
        $attrName = 'name="' . $baliseHTML['name'] . '"';

        //Libellé de l'élément HTML (OBLIGATOIRE sauf pour les input de type hidden)
        $title = isset($baliseHTML['title']) &&  $baliseHTML['title']  != "" ? '<label class="text-' . $fontSize . '" for="' . $id . '" >' . $baliseHTML['title'] . '</label>' : "";

        //type de balise pour les INPUT
        $type = isset($baliseHTML['type']) && $baliseHTML['type'] != "" ? $baliseHTML['type'] : "";
        $attrType = $type != "" ? 'type="' . $type . '"' : "";

        //attribut onchange
        $onChange = isset($baliseHTML['onChange']) && $baliseHTML['onChange'] != "" ? $baliseHTML['onChange'] : "";

        $value = isset($baliseHTML['value']) && $baliseHTML['value'] != "" ? $baliseHTML['value'] : "";
        //Si l'attribut value des inputs est renseigner on ajoute la classe rempli à l'élément HTML
        $classRempli = $value != "" ? " rempli" : "";

        $required = isset($baliseHTML['required']) && $baliseHTML['required'] == "required" ? $baliseHTML['required'] : "";
        $checked = isset($baliseHTML['checked']) && $baliseHTML['checked'] == "checked" ? $baliseHTML['checked'] : "";

        //SI LE TYPE DE BALISE EST TEXTAREA
        $rowsTextArea = $baliseType == "textarea" ? 'rows="1"' : '';

        //SI LE TYPE DE BALISE EST SELECT      
        $options = isset($baliseHTML['option']) ? $baliseHTML['option'] : "";
        $baliseOptions = $options != '' && $baliseType == 'select' ? '<option value="" selected disabled></option>' : '';
        if ($options != "" && $baliseType == "select") {
            foreach ($options as $key => $val) {
                $valueInput = $val;
                $selected = '';  //remis à zère pour que les autres balise options n'est pas le attribut selected               
                if (is_array($val)) { //On retourne un tableau de valeur dans le cas par exemple ou l'on veut selectionner une valeur ex: page devis                                          
                    $selected = $val['0'] == 'selected' ?  $val['0'] : $val['1'];
                    $valueInput = $val['0'] == 'selected' ? $val['1'] : $val['0'];
                    //Si un élément d'une balise select est selectionner on ajoute la classe rempli à l'élément HTML
                    $classRempli = $selected == 'selected' ? " rempli" : "";
                }
                $baliseOptions .= '<option value="' . $key . '" ' . $selected . ' >' . $valueInput . ' </option>';
            }
        }

        //class de vérification de champs spécifique au input de type email, tel
        $specifiqueRequired = "";
        if ($type == 'email') {
            $specifiqueRequired = ",custom[email]";
        } else if ($type == 'tel') {
            $specifiqueRequired = ",minSize[6],custom[onlyNumberPhone],custom[onlyNumberSp]]";
        }

        //class de vérification de champs 
        $classRequired = $required == "required" ? ' validate[required' . $specifiqueRequired . ']' : "";

        $baliseCommune = $baliseType . ' ' . $attrId . ' ' . $attrName . ' class="materialDesignFields' . $classRequired . $classRempli . '" onfocus="materialDesignEventHandler(\'' . $id . '\', this.value);" onchange="materialDesignEventHandler(\'' . $id . '\', this.value); ' . $onChange . '" onclick="materialDesignEventHandler(\'' . $id . '\', this.value);"';
        if ($baliseType == 'input') {
            $baliseHTML = '<' . $baliseCommune . ' ' . $attrType . ' value="' . $value . '" ' . $required . ' '  . $checked . ' >';
        } else {
            $baliseHTML = '<' . $baliseCommune . '  ' . $rowsTextArea . ' ' . $required . '  >' . $value . '' . $baliseOptions . '</' . $baliseType . '>';
        }

        //Construction de l'html dans un premier temps pour les input de type radio et checkbox et dans le else pour les autres element html
        if ($baliseType == 'input' && ($type == 'radio' || $type == 'checkbox')) {
            $divContainer = 'class="md-' . $type . '" ';
        } else {
            $divContainer = 'class="' . $baliseType . '-container-material-design" style="position:relative;flex:' . $column . ';"';
        }
        $builderHTML .= '<div ' . $divContainer . ' >
                                ' . $baliseHTML . '                             
                                ' . $title . '  
                            </div>';
    }
    $builderHTML .= "</div>";

    return $builderHTML;
}



/**
 * @param string  $idCaptcha identifiant des différents élements
 * @param string  $langueNum numéro de la langue
 * @param int     $siteNum numéro du site
 * @param string  $scriptCaptcha utilisation du script ou non (le script est présent par défaut)
 */


function builderHtmlCaptcha($idCaptcha, $langueNum, $siteNum, $scriptCaptcha = 'script')
{
    //Lignes requises pour la vérification de robot :         
    $nobot = time() . '_' . rand(50000, 60000);

    //Sauvegarge du code
    ob_start();
?>

    <input id="nobotHidden<?= $idCaptcha; ?>" type="hidden" name="nobotHidden" value="<?= $nobot; ?>">

    <div class="display-flex justify-content-center align-items-center text-color-secondary text-weight-bold">
        <input id="nobotHumain<?= $idCaptcha; ?>" class="validate[required]" style="margin:0 5px;" type="checkbox" name="nobotHumain" value="<?php echo md5($nobot); ?>" />
        <?= TXT_CONTACT_CONFIRMATION_HUMAIN ?>
    </div>
    <div style="position: absolute; visibility: hidden; left: -5000px; top : -5000px">
        <input id="nobotSpamBot<?= $idCaptcha; ?>" type="checkbox" name="nobotSpamBot" value="<?php echo time(); ?>" />
    </div>

    <!-- LANGUE ET NUM DU SITE -->
    <input id="langue<?= $idCaptcha; ?>" type="hidden" name="langue" value="<?= $langueNum ?>">
    <input id="siteNum<?= $idCaptcha; ?>" type="hidden" name="site_num" value="<?= $siteNum  ?>">

<?php
    $builderHtmlCaptcha = ob_get_contents();
    ob_end_clean(); // on arrete les sauvegarde du contenu html
    return $builderHtmlCaptcha;
}

/**
 * @param string  $id identifiant du modal pour les modal en ajax et id de l'input pour les modal full css
 * @param string  $buttonName nom du bouton qui ouvre le model
 * @param int     $modalTitle titre du modal
 * @param string  $modalContent contenu du modal
 * @param string  $buttonCustomization personnalisation du bouton d'ouverture du modal (icon, couleur...)
 */
function builderModal($id, $modalTitle, $modalContent, $modalType = "script", $maxWidth = "1150")
{
    $site_num = 1;
    $langue =  1;
    $proto = 'https';

    //Rechercher le site actuel et son extension
    $site_actuel = 'FEO Framework';

    //Recherche url page contact
    $link_contact = $proto . '://www/forerveyroneshop.fr/contact';

    $siteTel = '06 13 52 18 38';
    //numéro de téléphone
    $siteTelLangue = $siteTel;
    $siteTelLangueHref = preg_replace('/\s/', '', $siteTelLangue);

    $modalClass = "modal fade";
    $inputNoScript = '';
    $labelNoScript = '';
    $buttonClose = '<button type="button" class="button without-padding-all text-XL" data-dismiss="modal" >&times;</button>';

    if ($modalType == "no-script") {
        $modalClass = "modal-no-script";
        $inputNoScript = '<input class="modal-state" id="' . $id . '" type="checkbox" />';
        $labelNoScript = '<label class="modal-bg-YM" for="' . $id . '"></label>'; //ajouter div englobante 'general-content-YM' en dessous modal-no-script
        $buttonClose = '<label class="modal__close" for="' . $id . '"></label>';
        $idNoInput = '';
    } else {
        $idNoInput = 'id="' . $id . '"'; //Utile seulement lorsque c'est un modal cree avec openModal
    }

    $builderModal = '
        ' . $inputNoScript . '    
        <div ' . $idNoInput . ' class="' . $modalClass . '" role="dialog" style="z-index:1050;" >
            ' . $labelNoScript . '
            <div class="general-content-YM"  style="max-width:' . $maxWidth . 'px" >                
                <div class="header-YM display-flex justify-content-space-between padding-all align-items-center background-primary-light" >
                    <span class="text-transform-uppercase text-M"> ' . $modalTitle . '</span>
                    ' . $buttonClose . '
                </div>
                <div class="content-YM padding-all-20 background-cwhite" >
                    <div class="body-YM ">
                    ' . $modalContent . '  
                    </div>                            
                    <div class="footer-YM border-top-primary margin-top-20 display-flex align-items-center" >
                        <a class="button background-primary" target="_blank" href="' . $link_contact . '" aria-label="' . TXT_CONTACTEZ_NOUS . '" ><i class="fas fa-envelope"></i>' . TXT_CONTACTEZ_NOUS . '</a>
                        <a class="button icon-left without-padding-all margin-left-20  " href="tel:' . $siteTelLangueHref . '"><i class="fa fa-mobile fa-2x "></i>' . $siteTelLangue . '</a>
                    </div>
                </div>                      
            </div>
        </div>';
    return $builderModal;
}


//Color Data
$containerDataColor = array(
    array("color" => 'cwhite',        "other" => ""),
    array("color" => 'corange',       "other" => ""),
    array("color" => 'cred',          "other" => ""),
    array("color" => 'cblue',         "other" => ""),
    array("color" => 'cgreen-light',  "other" => ""),
    array("color" => 'corange-light', "other" => ""),
    array("color" => 'cred-light',    "other" => ""),
    array("color" => 'cblue-light',   "other" => ""),
);
