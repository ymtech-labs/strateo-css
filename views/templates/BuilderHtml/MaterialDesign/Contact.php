<?php

//Données
$site_nom_page = 'Feo Framework';
$site_num = 1;

//Téléphone
$siteTel = ' Tél: 06 13 52 18 38';
$siteEmail = 'foreveryoneshop38[at]gmail.com';

//VARIABLE SYSTEME ACCORDION   
$typeAffichage = 'default';
$baliseType = 'h2';
$opening = 'openDesktop';
$autoClose = 'autoClose';
$borderColor = 'primary';
$borderWidth = '1';
$borderType = "bottom";

//FORMULAIRE DEMANDE D'INFORMATION
//SELECT : Objet du mail / INPUT TYPE TEXT : REF PRODUITS
$optionsSelectObjet = array(
    TXT_CONTACT_INFO_PRODUIT => TXT_CONTACT_INFO_PRODUIT,
    TXT_CONTACT_SUIVI_COMMANDE => TXT_CONTACT_SUIVI_COMMANDE,
    TXT_CONTACT_RETOUR_MATERIEL => TXT_CONTACT_RETOUR_MATERIEL,
    TXT_CONTACT_COMMANTAIRE_SERVICES => TXT_CONTACT_COMMANTAIRE_SERVICES
);
$tableElementsObjetMail = array(
    array("HtmlTag" => "select", "id" => "categorie", "name" => "categorie", "title" => TXT_CONTACT_OBJET, "required" => "required", "option" => $optionsSelectObjet),
);
$tableElementsObjetRef = array(
    array("HtmlTag" => "input", "id" => "ref", "name" => "ref", "title" => TXT_CONTACT_REF, "type" => "text"),
);
//INPUT : Nom, Email, Tel
$tableElementsCoordonnees = array(
    array("HtmlTag" => "input", "id" => "nom", "name" => "nom", "title" => TXT_CONTACT_NOM, "type" => "text", "required" => "required"),
    array("HtmlTag" => "input", "id" => "email", "name" => "email", "title" => TXT_CONTACT_EMAIL, "type" => "email", "required" => "required"),
    array("HtmlTag" => "input", "id" => "tel", "name" => "tel", "title" => TXT_CONTACT_TEL, "type" => "tel"),
);
//TEXTAREA MESSAGE
$tableElementsMessage = array(
    array("HtmlTag" => "textarea", "id" => "message", "name" => "message", "title" => TXT_CONTACT_MESSAGE, "required" => "required"),
);


//formulaire commercial
$tableElementsObjetRefCommercial = array(
    array("HtmlTag" => "input", "id" => "refCommercial", "name" => "ref", "title" => TXT_CONTACT_REF, "type" => "text"),
);
//INPUT : Nom, Email, Tel
$tableElementsCoordonneesCommercial = array(
    array("HtmlTag" => "input", "id" => "nomCommercial", "name" => "nom", "title" => TXT_CONTACT_NOM, "type" => "text", "required" => "required"),
    array("HtmlTag" => "input", "id" => "emailCommercial", "name" => "email", "title" => TXT_CONTACT_EMAIL, "type" => "email", "required" => "required"),
    array("HtmlTag" => "input", "id" => "telCommercial", "name" => "tel", "title" => TXT_CONTACT_TEL, "type" => "tel"),
);

//TEXTAERA MESSAGE COMMERCIAL
$tableElementsMessageCommercial = array(
    array("HtmlTag" => "textarea", "id" => "messageCommercial", "name" => "message", "title" => TXT_CONTACT_MESSAGE, "required" => "required"),
);

?>

<h2 class="text-XL border-bottom-primary margin-top-40"><?= utf8_encode($site_nom_page) ?></h2>

<?php
//On commence la sauvegarde de l'html du contenu DEMANDE D'INFORMATION  
ob_start();

// $linkActionsForms est définit dans le main
?>
<form id="formId" method="POST" enctype="multipart/form-data">

    <div class="margin-bottom-20">

        <div class="grid-3-columns">
            <div class="margin-top-20" style="flex:1">
                <?= builderHtmlMaterialDesign($tableElementsObjetMail, ''); ?>
            </div>
            <div class="margin-top-20" style="flex:1">
                <?= builderHtmlMaterialDesign($tableElementsObjetRef, ''); ?>
            </div>
        </div>


        <?= builderHtmlMaterialDesign($tableElementsCoordonnees); ?>
        <div class="display-flex justify-content-flex-end">
            <small><?php echo TXT_CONTACT_FORM_INFO; ?></small>
        </div>
    </div>
    <div class="margin-bottom-20">
        <?= builderHtmlMaterialDesign($tableElementsMessage, 1); ?>
    </div>
    <fieldset class="margin-bottom-20">
        <input type="hidden" name="MAX_FILE_SIZE" value="5300000">
        <input id="fichier" name="fichier" type="file" class="inputfile inputfile-6" data-multiple-caption="{count} fichiers sélectionnés" />
        <label for="fichier">
            <span></span>
            <span class="btn-inputfile"><i class="fa fa-download" aria-hidden="true"></i>
                <?= TXT_CONTACT_FICHIER; ?>&hellip;
                <span class="hidden-xs hidden-sm"><?= TXT_CONTACT_FICHIER_FACULTATIF ?></span>
            </span>
        </label>
        <div>
            <small class="text-muted"><?php echo TXT_CONTACT_EXT; ?> jpg, jpeg, gif, png, pdf, doc, docx, odt, ods, zip, rar, 7z, txt, dwg.</small>
        </div>
    </fieldset>
    <!-- On ajoute les cases à cocher en bas du formulaire : -->

    <div class="display-flex margin-bottom-20" style="flex-direction:column;align-items:center;">

        <?= builderHtmlCaptcha('Info', $langue, $site_num) ?>

        <button id="demande-info" type="submit" class="button background-secondary margin-all-20" aria-label="<?= TXT_CONTACT_SEND ?>"><?= TXT_BUTTON_CONTACT_SEND; ?></button>
        <p><small class="muted"><?= TXT_CONTACT_RETOUR; ?></small></p>
    </div>

</form>

<?php
$contentFormulaireRetour = ob_get_contents();  //Contenu pour l'accordion "Demande d'information" 
ob_end_clean(); // on arrete les sauvegarde du contenu html


//On commence la sauvegarde de l'html du contenu DEMANDE VISTE COMMERCIAL  
ob_start();
?>
<div class="display-flex flex-wrap-wrap">
    <div class="margin-right-20">
        <div class="margin-top-20 margin-bottom-20">Merci de remplir le formulaire ci-contre:</div>
        <img class="img-responsive" style="display:block; margin: 0 auto;width:250px;" src="imgs/carte-france-contact.jpg" alt="Carte de France">
        <?php ?>
    </div>

    <form id="formIdCom" style="flex:1;" method="POST" enctype="multipart/form-data">
        <?= builderHtmlMaterialDesign($tableElementsObjetRefCommercial, 2); ?>
        <?= builderHtmlMaterialDesign($tableElementsCoordonneesCommercial, 2); ?>
        <small><?= TXT_CONTACT_FORM_INFO; ?></small>

        <?= builderHtmlMaterialDesign($tableElementsMessageCommercial, 1); ?>

        <fieldset class="margin-bottom-20">
            <input type="hidden" name="MAX_FILE_SIZE" value="5300000">
            <input id="fichier_com" name="fichier" type="file" class="inputfile inputfile-6" data-multiple-caption="{count} fichiers sélectionnés" />
            <label for="fichier_com">
                <span></span>
                <span class="btn-inputfile"><i class="fa fa-download" aria-hidden="true"></i>
                    <?= TXT_CONTACT_FICHIER; ?>&hellip;
                    <span class="hidden-xs hidden-sm">
                        <?= TXT_CONTACT_FICHIER_FACULTATIF ?>
                    </span>
                </span>
            </label>
            <div>
                <small class="text-muted"><?= TXT_CONTACT_EXT; ?> jpg, jpeg, gif, png, pdf, doc, docx, odt, ods, zip, rar, 7z, txt, dwg.</small>
            </div>
        </fieldset>
        <div class="display-flex margin-bottom-20" style="flex-direction:column;align-items:center;">

            <?= builderHtmlCaptcha('Commercial', $langue, $site_num) ?>

            <button type="submit" class="button background-secondary margin-all-20" aria-label="<?= TXT_CONTACT_SEND ?>"><?= TXT_BUTTON_CONTACT_SEND; ?></button>
            <p><small class="muted">Vous recevrez automatiquement une copie de cet email.</small></p>

        </div>
    </form>

</div>
<!--FIN demande info flex-->

<?php
$contentFormulaireCommercial = ob_get_contents();  //Contenu pour l'accordion "DEMANDE VISTE COMMERCIAL" 
ob_end_clean(); // on arrete les sauvegarde du contenu html
$title = 'Demandez une visite par notre commercial';
$titleButton = strtolower(str_replace(" ", "_", $title));
?>

<div class="accordions">
    <?php

    //Demande d'informations  
    echo builderAccordion('buttonDemandeInfo', TXT_CONTACT_DEMANDE, $contentFormulaireRetour, $typeAffichage, $baliseType, 'open', $autoClose, $borderColor, $borderWidth, $borderType);

    //Demande commercial  
    echo builderAccordion('button' . $titleButton, $title, $contentFormulaireCommercial, $typeAffichage, $baliseType, 'open', $autoClose, $borderColor, $borderWidth, $borderType);

    ?>
</div> <!-- fin div accordions -->