// Avoid `console` errors in browsers that lack a console.
(function () {
  var method;
  var noop = function () { };
  var methods = [
    'assert', 'clear', 'count', 'debug', 'dir', 'dirxml', 'error',
    'exception', 'group', 'groupCollapsed', 'groupEnd', 'info', 'log',
    'markTimeline', 'profile', 'profileEnd', 'table', 'time', 'timeEnd',
    'timeline', 'timelineEnd', 'timeStamp', 'trace', 'warn'
  ];
  var length = methods.length;
  var console = (window.console = window.console || {});

  while (length--) {
    method = methods[length];

    // Only stub undefined methods.
    if (!console[method]) {
      console[method] = noop;
    }
  }
}());

// Place any jQuery/helper plugins in here.
let getSiblings = function (e) {
  // for collecting siblings
  let siblings = [];
  // if no parent, return no sibling
  if (!e.parentNode) {
    return siblings;
  }
  // first child of the parent node
  let sibling = e.parentNode.firstChild;
  // collecting siblings
  while (sibling) {
    if (sibling.nodeType === 1 && sibling !== e) {
      siblings.push(sibling);
    }
    sibling = sibling.nextSibling;
  }
  return siblings;
};

//ACCORDION JS
function openAccordion(id, classAccordion) {
  var idAccordion = document.getElementById(id);
  var elementWithClass = idAccordion.parentNode;

  if (elementWithClass.classList.contains(classAccordion)) {
    elementWithClass.classList.remove(classAccordion);
  } else {
    if (elementWithClass.classList.contains("autoClose")) {
      let tableBrotherAccordion = getSiblings(elementWithClass.parentNode);

      for (let brotherAccordion of tableBrotherAccordion) {
        brotherAccordion.children[0].classList.remove(classAccordion);
      }
      //Si l'accordion où nous cliquons contient la classe autoClose, on cible les éléments frére de celui-ci et
      //on supprime la class openAccordions pour les autres accordion se ferme
    }

    var largeurEcran = window.innerWidth;
    if (
      elementWithClass.classList.contains("openDesktop") &&
      largeurEcran > 992
    ) {
      elementWithClass.classList.remove("openDesktop");
      console.log(elementWithClass);
      //Si l'élements contient pas la classe openDesktop et que l'on est sur desktop, on supprimer la class openDesktop
    } else {
      elementWithClass.classList.add(classAccordion);
      //Si l'élements ne contient pas la classe openDesktop, on ajout la class openAccordions
    }
  }
}
