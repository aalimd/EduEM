(function () {
  function splitStatements(code) {
    const out = [];
    let current = '';
    let quote = '';
    for (let i = 0; i < code.length; i++) {
      const ch = code[i];
      if (quote) {
        current += ch;
        if (ch === '\\') {
          const next = code[i + 1];
          if (next) {
            current += next;
            i++;
          }
          continue;
        }
        if (ch === quote) quote = '';
        continue;
      }
      if (ch === '"' || ch === "'") {
        quote = ch;
        current += ch;
        continue;
      }
      if (ch === ';') {
        const stmt = current.trim();
        if (stmt) out.push(stmt);
        current = '';
        continue;
      }
      current += ch;
    }
    const last = current.trim();
    if (last) out.push(last);
    return out;
  }

  function parseArgs(argString, el, event) {
    const args = [];
    let current = '';
    let quote = '';
    let depth = 0;

    function pushToken() {
      const t = current.trim();
      current = '';
      if (!t) return;
      if (t === 'this') {
        args.push(el);
        return;
      }
      if (t === 'event') {
        args.push(event);
        return;
      }
      if (t === 'true') {
        args.push(true);
        return;
      }
      if (t === 'false') {
        args.push(false);
        return;
      }
      if (t === 'null') {
        args.push(null);
        return;
      }
      if (/^-?\d+(\.\d+)?$/.test(t)) {
        args.push(Number(t));
        return;
      }
      const m = t.match(/^(['"])([\s\S]*)\1$/);
      if (m) {
        args.push(m[2].replace(/\\(['"])/g, '$1').replace(/\\\\/g, '\\'));
        return;
      }
      if (/^[A-Za-z_$][\w$]*(\.[A-Za-z_$][\w$]*)*$/.test(t)) {
        const resolved = resolvePath(t);
        args.push(resolved);
        return;
      }
      args.push(t);
    }

    for (let i = 0; i < argString.length; i++) {
      const ch = argString[i];
      if (quote) {
        current += ch;
        if (ch === '\\') {
          const next = argString[i + 1];
          if (next) {
            current += next;
            i++;
          }
          continue;
        }
        if (ch === quote) quote = '';
        continue;
      }
      if (ch === '"' || ch === "'") {
        quote = ch;
        current += ch;
        continue;
      }
      if (ch === '(') depth++;
      if (ch === ')') depth = Math.max(0, depth - 1);
      if (ch === ',' && depth === 0) {
        pushToken();
        continue;
      }
      current += ch;
    }
    pushToken();
    return args;
  }

  // Never resolve code-execution / prototype-pollution primitives or dangerous globals.
  const FORBIDDEN = new Set([
    'eval', 'function', 'constructor', '__proto__', 'prototype',
    'globalthis', 'window', 'document', 'location', 'fetch', 'xmlhttprequest',
    'open', 'close', 'alert', 'prompt', 'confirm', 'settimeout', 'setinterval',
    'queuemicrotask', 'requestanimationframe', 'worker', 'sharedworker',
    'serviceworker', 'importscripts', 'require', 'import'
  ]);

  function resolvePath(path) {
    const parts = path.split('.');
    for (const p of parts) {
      if (FORBIDDEN.has(String(p).toLowerCase())) return undefined;
    }
    let obj = window;
    for (const p of parts) {
      if (obj == null) return undefined;
      if (p === '__proto__' || p === 'prototype' || p === 'constructor') return undefined;
      obj = obj[p];
    }
    return obj;
  }

  function resolveFunction(name) {
    const fn = resolvePath(name);
    return typeof fn === 'function' ? fn : null;
  }

  function runStatement(stmt, el, event) {
    if (stmt === 'return false' || stmt === 'return false;' || stmt === 'false') {
      event.preventDefault();
      event.stopPropagation();
      return false;
    }

    const retCall = stmt.match(/^return\s+(.+)$/);
    if (retCall) {
      const res = runStatement(retCall[1], el, event);
      if (res === false) {
        event.preventDefault();
        event.stopPropagation();
        return false;
      }
      return res;
    }

    // `location.href =` is allowed only for same-origin http(s) targets (or safe relative
    // paths). `javascript:`, `data:`, `vbscript:`, `blob:`, `file:`, cross-origin, and
    // protocol-relative targets are rejected. `window.open` is removed entirely.
    const assign = stmt.match(/^(window\.)?location(\.href)?\s*=\s*(['"])([\s\S]*)\3$/);
    if (assign) {
      const target = String(assign[4] || '').trim();
      try {
        const u = new URL(target, window.location.href);
        if (u.origin === window.location.origin && (u.protocol === 'http:' || u.protocol === 'https:')) {
          window.location.href = u.href;
        }
      } catch (_) {
        /* invalid URL: no-op */
      }
      return true;
    }

    const call = stmt.match(/^([A-Za-z_$][\w$]*(?:\.[A-Za-z_$][\w$]*)*)\s*\(([\s\S]*)\)$/);
    if (call) {
      const fnName = call[1];
      const fn = resolveFunction(fnName);
      const args = parseArgs(call[2], el, event);
      if (!fn) return true;
      const res = fn.apply(window, args);
      if (res === false) {
        event.preventDefault();
        event.stopPropagation();
        return false;
      }
      return res;
    }

    return true;
  }

  function executeHandler(code, el, event) {
    const statements = splitStatements(code);
    let last;
    for (const stmt of statements) {
      last = runStatement(stmt, el, event);
      if (last === false) return false;
    }
    return last;
  }

  function bindElement(el) {
    if (!el || el.nodeType !== 1) return;
    const attrs = Array.from(el.attributes || []);
    for (const attr of attrs) {
      if (!attr.name.startsWith('data-on-')) continue;
      const eventName = attr.name.slice('data-on-'.length);
      if (!eventName) continue;
      const marker = `data-on-bound-${eventName}`;
      if (el.hasAttribute(marker)) continue;
      const handler = attr.value || '';
      el.addEventListener(eventName, function (e) {
        if (
          el.classList.contains('disabled') ||
          el.getAttribute('aria-disabled') === 'true' ||
          el.disabled
        ) {
          e.preventDefault();
          e.stopPropagation();
          return false;
        }
        const res = executeHandler(handler, el, e);
        if (res === false) return;
      });
      el.setAttribute(marker, '1');
    }
  }

  function scan(root) {
    if (!root) return;
    if (root.nodeType === 1) bindElement(root);
    if (!root.querySelectorAll) return;
    root.querySelectorAll('*').forEach(bindElement);
  }

  function init() {
    scan(document);
    const obs = new MutationObserver((mutations) => {
      for (const m of mutations) {
        for (const node of m.addedNodes || []) {
          scan(node);
        }
      }
    });
    obs.observe(document.documentElement, { childList: true, subtree: true });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
