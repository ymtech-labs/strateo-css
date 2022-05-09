<?php
//GESTION DES MODES DE PAIEMENTS          
$retrait = true;
//Par défaut on affiche tous les modes de paiement
$tabPaiement = array('cb' => 1, 'paypal' => 1, 'cheque' => 1, 'virement' => 1, 'mandat' => 1);

// Affichage des paiements en fonction des pays
if (isset($_SESSION['langue']) && ($_SESSION['langue'] != 1)) {
    //Le site FR accèpte tous les modes de paiement sur les autres site on desactive le chèque et le mandat
    $tabPaiement['cheque'] = 0;
    $tabPaiement['mandat'] = 0;
}

if (isset($clt_pays_livr) && ($clt_pays_livr > 1) && ($clt_pays == 1)) {
    // Cas où le pays de livraison est hors de France, on désactive le CR et le mandat
    $tabPaiement['mandat'] = 0;
} else if (isset($clt_pays_livr) && ($clt_pays_livr == 1) && ($clt_pays > 1)) {
    // Cas où le pays de livraison est en France, on autorise le CR mais pas le chéque ni le mandat
    $tabPaiement['cheque'] = 0;
    $tabPaiement['mandat'] = 0;
} else if (isset($clt_pays) && ($clt_pays > 1)) {
    // Cas où le pays de facturation = livraison est hors de France, on désactive tout sauf le virement
    $tabPaiement['cheque'] = 0;
    $tabPaiement['mandat'] = 0;
} else if (isset($clt_pays) && ($clt_pays == 1)) {
    // Cas où le pays de facturation = livraison est en France, on désactive tout sauf le virement
    $tabPaiement['cheque'] = 1;
    $tabPaiement['mandat'] = 1;
}


$txt_step4_CB3 = !$retrait ? TXT_STEP4_CB3 : 'Retrait du matériel possible dès le lendemain (uniquement pour les produits en délai 24/48h)';

//Credit card Additionnal Text
$additionalTextCard = [
    TXT_STEP4_CB1,
    TXT_STEP4_CB2,
    $txt_step4_CB3
];

//Paypal Config  Additionnal Text         
$additionalTextPaypal = [
    TXT_STEP4_PAYPAL1,
    TXT_STEP4_CB2,
    $txt_step4_CB3
];

// Virement Additionnal Text
$additionalTextVirement = $additionalTextCheque = "";
if ($retrait) {
    $additionalTextVirement = [
        ' Retrait du matériel possible sous 1 à 3 jours',
        ' Le temps de transfert des fonds entre votre établisssement bancaire et le notre peut prendre 1 à 3 jours.',
        ' Nous vous rappellons dès reception du virement'
    ];
}
// Chèque Additionnal Text  
if ($retrait) {
    $additionalTextCheque = [
        ' Retrait du matériel possible dès le lendemain (uniquement pour les produits en délai 24/48h)',
        ' Pièce d\'identité obligatoire ',
        ' Règlement à déposer lors du ramassage du matériel'
    ];
}

//Mandat addittionnal text
$additionalTextMandat = [
    'Pour les établissements publics',
    'Mairies, école publics, collectivités territoriales...'
];

$containerDataPayments = array(
    array("paie_num" => 2, "paymentName" => array_keys($tabPaiement)[0], "additionalText" => $additionalTextCard, "tabPaiement" => $tabPaiement['cb']),
    array("paie_num" => 8, "paymentName" => array_keys($tabPaiement)[1], "additionalText" => $additionalTextPaypal, "tabPaiement" => $tabPaiement['paypal']),
    array("paie_num" => 3, "paymentName" => array_keys($tabPaiement)[2], "additionalText" => $additionalTextVirement, "tabPaiement" => $tabPaiement['virement']),
    array("paie_num" => 1, "paymentName" => array_keys($tabPaiement)[3], "additionalText" => $additionalTextCheque, "tabPaiement" => $tabPaiement['cheque']),
    array("paie_num" => 5, "paymentName" => array_keys($tabPaiement)[4], "additionalText" => $additionalTextMandat, "tabPaiement" => $tabPaiement['cheque']),
);

?>


<!-- HTML CORRESPONDANT AU MODE DE PAIEMENT -->

<div class="accordions" style="max-width:600px; margin: 0 auto;">

    <?php

    foreach ($containerDataPayments as $key => $homeAccordionData) {

        //data required
        $numPaiement = $homeAccordionData['paie_num'];
        $tabPaiement = $homeAccordionData['tabPaiement'];

        //data optional
        $additionalText = isset($homeAccordionData['additionalText']) &&  $homeAccordionData['additionalText'] != "" ? $homeAccordionData['additionalText'] : '';

        //If the payment method activated for the selected country
        if ($tabPaiement == 1) {

            //DATA
            $dataPayment = $homeAccordionData['paymentName'];
            $paie_nom = $dataPayment;

            if ($retrait && $numPaiement == 1) {
                /*
                On récupére seulement le mot chéque pour les cheques retrait au dépot
                Il faudrait plutôt faire en sorte qu'un mode de paiement puisse avoir plusieurs instructions de commande 
                et supprimer le mode de paiement numéro 7 et il n'y aurai alors plus besoin de faire cette exeception
                */
                $paie_nom = explode(" ", $paie_nom);
                $paie_nom = $paie_nom_image =  $paie_nom[0];
            }

            /*
            On découpe le nom du paiement en plusieurs morceau et on récupère juste le premier mot
            Il faudrait ajouter un champs pour le nom de l'image en BDD et supprimer l'explode
            */
            $paie_nom_image = explode(" ", $paie_nom);
            $paie_nom_image =  $paie_nom_image[0];

            //dossier par pays
            $paysFolder = $langue > 3 ? $_SESSION['livr_pays'] : 'France';

            //titre de l'accordion
            $titleAccordion = ' <span class="display-flex align-items-center justify-content-space-between" >
                                    <span>' . TXT_STEP4_REGELMENT . ' ' . $paie_nom . '</span>
                                    <img class="img-responsive pull-right" style="max-height:30px;" src="https://api.iconify.design/ic:round-shopping-cart.svg" alt="Ico- ' . $paie_nom . '"/>
                                </span>';

            //Start save data html accordions
            ob_start();
    ?>
            <div class="display-flex align-items-center flex-direction-column">

                <?php if (isset($additionalText) && !empty($additionalText)) { ?>
                    <ul class="margin-all-20" style="text-align: center; list-style: none;">
                        <?php foreach ($additionalText as $contentAdditionalText) {
                            echo '<li class="margin-all" > ' . $contentAdditionalText . '</li>';
                        } ?>
                    </ul>

                <?php } ?>

                <button class="button background-secondary" style="display: inline-block;min-width:180px;"><?= TXT_STEP4_REGLER ?> <br> <strong><?= $paie_nom ?></strong> </button>
            </div>
    <?php
            $content = ob_get_contents();
            ob_end_clean(); // on arrete les sauvegarde du contenu html

            //homeAccordion Configuration
            if ($key == 0) {
                $opening = 'open';
            } else {
                $opening = 'close';
            }
            echo BuilderAccordion(
                'payment_' . $numPaiement,
                $titleAccordion,
                $content,
                'input',
                'div',
                $opening,
                'autoClose',
                'primary',
                '1',
                'all'
            );
        }
    } //fin foreach création mode de paiement 
    ?>
</div> <!--  div engloabeant les modes de paiement -->