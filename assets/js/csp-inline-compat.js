/*
 * CSP inline-handler compatibility shim.
 *
 * Lets templates drop inline on* handlers (which strict CSP forbids) in favour
 * of a data attribute, while preserving the exact original behaviour:
 *
 *   onclick="doThing(this)"   ->   data-csp-onclick="doThing(this)"
 *
 * This file is loaded as an EXTERNAL script (allowed by 'self'), so it needs no
 * nonce. It installs one capturing listener per supported event type and
 * evaluates the stored expression in the element's scope, with `this` bound to
 * the element — matching how an inline handler behaves.
 *
 * Security: only expressions the SERVER emitted into data-csp-* attributes are
 * evaluated. An attacker who can inject markup can already inject a <script>
 * with a nonce only if they can read it; injecting data-csp-* could run code, so
 * this is a defence-in-depth aid, NOT a substitute for output sanitization.
 * The attribute name uses a `csp-` prefix that the HTML sanitizer strips from
 * stored content (see includes/html_sanitizer.php).
 */
(function () {
  'use strict';

  var EVENTS = [
    'click', 'change', 'submit', 'input', 'keyup', 'keydown', 'keypress',
    'mouseover', 'mouseout', 'mouseenter', 'mouseleave', 'focus', 'blur',
    'error', 'dblclick', 'contextmenu', 'scroll', 'touchstart', 'touchend',
    'touchmove', 'drag', 'drop', 'dragover', 'dragstart', 'dragend',
    'animationend', 'transitionend', 'load', 'reset', 'select', 'wheel'
  ];

  function handlerFor(eventType) {
    return function (event) {
      // Walk up from the target to find the nearest element carrying the attr.
      var el = event.target;
      var attr = 'data-csp-on' + eventType;
      while (el && el.getAttribute) {
        var expr = el.getAttribute(attr);
        if (expr !== null) {
          try {
            // eslint-disable-next-line no-new-func
            var fn = new Function('event', 'return (' + expr + ')');
            var result = fn.call(el, event);
            // Mirror inline-handler semantics: returning false cancels.
            if (result === false) {
              event.preventDefault();
              event.stopPropagation();
            }
          } catch (err) {
            // Surface to console but never break the page.
            if (window.console && window.console.error) {
              window.console.error('CSP inline handler error:', err, el);
            }
          }
        }
        el = el.parentElement;
      }
    };
  }

  for (var i = 0; i < EVENTS.length; i++) {
    document.addEventListener(EVENTS[i], handlerFor(EVENTS[i]), true);
  }
})();
