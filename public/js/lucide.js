/*!
 * Lucide Icons — Local build
 * Icons included: only those used in The Bar Vault project
 * Replaces: https://unpkg.com/lucide@latest
 */
(function (global, factory) {
  typeof exports === 'object' && typeof module !== 'undefined' ? factory(exports) :
  typeof define === 'function' && define.amd ? define(['exports'], factory) :
  (global = typeof globalThis !== 'undefined' ? globalThis : global || self, factory(global.lucide = {}));
})(this, (function (exports) {
  'use strict';

  /* ── SVG path data for every icon used in the project ── */
  const icons = {
    "apple": [["path","d M12 20.94c1.5 2.01 4.15 3.56 6 3.06 1.5-.44 3-1.94 3-3.5 0-1.94-1.94-2.5-3-2.5-1.5 0-3 .5-4.5.5C12 18.5 9 18 9 15c0-2.5 2.5-4 5-4 1.5 0 3.5 1 5 3"],[["path","M7 12c-1.5-2-2-4-1-6 1.5 2.5 4 4 6 4 1 0 2-.5 3-1.5"]]],
    "arrow-left": [["polyline","9 18 3 12 9 6"], ["line","x1","3","y1","12","x2","21","y2","12"]],
    "arrow-right": [["polyline","15 18 21 12 15 6"], ["line","x1","3","y1","12","x2","21","y2","12"]],
    "bar-chart-2": [["line","x1","18","y1","20","x2","18","y2","10"], ["line","x1","12","y1","20","x2","12","y2","4"], ["line","x1","6","y1","20","x2","6","y2","14"]],
    "bar-chart-3": [["path","M3 3v18h18"], ["path","M18 17V9"], ["path","M13 17V5"], ["path","M8 17v-3"]],
    "bell": [["path","M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"], ["path","M13.73 21a2 2 0 0 1-3.46 0"]],
    "book-open": [["path","M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"], ["path","M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"]],
    "brain": [["path","M9.5 2A2.5 2.5 0 0 1 12 4.5v15a2.5 2.5 0 0 1-4.96-.46 2.5 2.5 0 0 1-1.07-4.69A2.5 2.5 0 0 1 4.5 9a2.5 2.5 0 0 1 .09-3.43A2.5 2.5 0 0 1 9.5 2Z"], ["path","M14.5 2A2.5 2.5 0 0 0 12 4.5v15a2.5 2.5 0 0 0 4.96-.46 2.5 2.5 0 0 0 1.07-4.69A2.5 2.5 0 0 0 19.5 9a2.5 2.5 0 0 0-.09-3.43A2.5 2.5 0 0 0 14.5 2Z"]],
    "briefcase": [["rect","x","2","y","7","width","20","height","14","rx","2","ry","2"], ["path","M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"]],
    "building-2": [["path","M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"], ["path","M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"], ["path","M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"], ["line","x1","10","y1","6","x2","10","y2","6"], ["line","x1","14","y1","6","x2","14","y2","6"], ["line","x1","10","y1","10","x2","10","y2","10"], ["line","x1","14","y1","10","x2","14","y2","10"], ["line","x1","10","y1","14","x2","10","y2","14"], ["line","x1","14","y1","14","x2","14","y2","14"]],
    "calendar": [["rect","x","3","y","4","width","18","height","18","rx","2","ry","2"], ["line","x1","16","y1","2","x2","16","y2","6"], ["line","x1","8","y1","2","x2","8","y2","6"], ["line","x1","3","y1","10","x2","21","y2","10"]],
    "check": [["polyline","20 6 9 17 4 12"]],
    "check-circle": [["path","M22 11.08V12a10 10 0 1 1-5.93-9.14"], ["polyline","22 4 12 14.01 9 11.01"]],
    "chevron-left": [["polyline","15 18 9 12 15 6"]],
    "chevron-right": [["polyline","9 18 15 12 9 6"]],
    "chrome": [["circle","cx","12","cy","12","r","10"], ["circle","cx","12","cy","12","r","4"], ["line","x1","21.17","y1","8","x2","12","y2","8"], ["line","x1","3.95","y1","6.06","x2","8.54","y2","14"], ["line","x1","10.88","y1","21.94","x2","15.46","y2","14"]],
    "clock": [["circle","cx","12","cy","12","r","10"], ["polyline","12 6 12 12 16 14"]],
    "credit-card": [["rect","x","1","y","4","width","22","height","16","rx","2","ry","2"], ["line","x1","1","y1","10","x2","23","y2","10"]],
    "file-check": [["path","M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"], ["polyline","14 2 14 8 20 8"], ["path","m9 15 2 2 4-4"]],
    "file-signature": [["path","M20 19.5v.5a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h8.5L18 5.5"], ["path","M8 18h1"], ["path","M18.42 9.61a2.1 2.1 0 1 1 2.97 2.97L16.95 17 13 18l.99-3.95 4.43-4.44Z"]],
    "file-text": [["path","M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"], ["polyline","14 2 14 8 20 8"], ["line","x1","16","y1","13","x2","8","y2","13"], ["line","x1","16","y1","17","x2","8","y2","17"], ["polyline","10 9 9 9 8 9"]],
    "gavel": [["path","m14.5 12.5-8 8a2.119 2.119 0 1 1-3-3l8-8"], ["path","m16 16 6-6"], ["path","m8 8 6-6"], ["path","m9 7 8 8"], ["path","m21 11-8-8"]],
    "graduation-cap": [["path","M22 10v6M2 10l10-5 10 5-10 5z"], ["path","M6 12v5c3 3 9 3 12 0v-5"]],
    "help-circle": [["circle","cx","12","cy","12","r","10"], ["path","M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"], ["line","x1","12","y1","17","x2","12.01","y2","17"]],
    "home": [["path","m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"], ["polyline","9 22 9 12 15 12 15 22"]],
    "instagram": [["rect","x","2","y","2","width","20","height","20","rx","5","ry","5"], ["path","M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"], ["line","x1","17.5","y1","6.5","x2","17.51","y2","6.5"]],
    "key": [["circle","cx","7.5","cy","15.5","r","5.5"], ["path","M21 2 9.6 13.4"], ["path","M15.4 7.6 18 10.2 21.4 6.8 18.8 4.2"]],
    "landmark": [["line","x1","3","y1","22","x2","21","y2","22"], ["line","x1","6","y1","18","x2","6","y2","11"], ["line","x1","10","y1","18","x2","10","y2","11"], ["line","x1","14","y1","18","x2","14","y2","11"], ["line","x1","18","y1","18","x2","18","y2","11"], ["polygon","12 2 20 7 4 7"]],
    "layout-dashboard": [["rect","x","3","y","3","width","7","height","9"], ["rect","x","14","y","3","width","7","height","5"], ["rect","x","14","y","12","width","7","height","9"], ["rect","x","3","y","16","width","7","height","5"]],
    "linkedin": [["path","M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"], ["rect","x","2","y","9","width","4","height","12"], ["circle","cx","4","cy","4","r","2"]],
    "lock": [["rect","x","3","y","11","width","18","height","11","rx","2","ry","2"], ["path","M7 11V7a5 5 0 0 1 10 0v4"]],
    "log-in": [["path","M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"], ["polyline","10 17 15 12 10 7"], ["line","x1","15","y1","12","x2","3","y2","12"]],
    "log-out": [["path","M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"], ["polyline","16 17 21 12 16 7"], ["line","x1","21","y1","12","x2","9","y2","12"]],
    "mail": [["path","M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"], ["polyline","22,6 12,13 2,6"]],
    "menu": [["line","x1","3","y1","12","x2","21","y2","12"], ["line","x1","3","y1","6","x2","21","y2","6"], ["line","x1","3","y1","18","x2","21","y2","18"]],
    "message-circle": [["path","M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"]],
    "moon": [["path","M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"]],
    "play": [["polygon","5 3 19 12 5 21 5 3"]],
    "play-circle": [["circle","cx","12","cy","12","r","10"], ["polygon","10 8 16 12 10 16 10 8"]],
    "plus": [["line","x1","12","y1","5","x2","12","y2","19"], ["line","x1","5","y1","12","x2","19","y2","12"]],
    "scale": [["path","M16 16s-1.5-2-4-2-4 2-4 2"], ["line","x1","12","y1","2","x2","12","y2","15"], ["path","M2 16s2 4 10 4 10-4 10-4"], ["line","x1","2","y1","10","x2","6","y2","10"], ["line","x1","18","y1","10","x2","22","y2","10"], ["line","x1","6","y1","10","x2","12","y2","3"], ["line","x1","18","y1","10","x2","12","y2","3"]],
    "search": [["circle","cx","11","cy","11","r","8"], ["line","x1","21","y1","21","x2","16.65","y2","16.65"]],
    "settings": [["path","M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"], ["circle","cx","12","cy","12","r","3"]],
    "shield-alert": [["path","M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"], ["line","x1","12","y1","8","x2","12","y2","12"], ["line","x1","12","y1","16","x2","12.01","y2","16"]],
    "sliders": [["line","x1","4","y1","21","x2","4","y2","14"], ["line","x1","4","y1","10","x2","4","y2","3"], ["line","x1","12","y1","21","x2","12","y2","12"], ["line","x1","12","y1","8","x2","12","y2","3"], ["line","x1","20","y1","21","x2","20","y2","16"], ["line","x1","20","y1","12","x2","20","y2","3"], ["line","x1","1","y1","14","x2","7","y2","14"], ["line","x1","9","y1","8","x2","15","y2","8"], ["line","x1","17","y1","16","x2","23","y2","16"]],
    "smartphone": [["rect","x","5","y","2","width","14","height","20","rx","2","ry","2"], ["line","x1","12","y1","18","x2","12.01","y2","18"]],
    "star": [["polygon","12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"]],
    "sun": [["circle","cx","12","cy","12","r","5"], ["line","x1","12","y1","1","x2","12","y2","3"], ["line","x1","12","y1","21","x2","12","y2","23"], ["line","x1","4.22","y1","4.22","x2","5.64","y2","5.64"], ["line","x1","18.36","y1","18.36","x2","19.78","y2","19.78"], ["line","x1","1","y1","12","x2","3","y2","12"], ["line","x1","21","y1","12","x2","23","y2","12"], ["line","x1","4.22","y1","19.78","x2","5.64","y2","18.36"], ["line","x1","18.36","y1","5.64","x2","19.78","y2","4.22"]],
    "target": [["circle","cx","12","cy","12","r","10"], ["circle","cx","12","cy","12","r","6"], ["circle","cx","12","cy","12","r","2"]],
    "timer": [["line","x1","10","y1","2","x2","14","y2","2"], ["line","x1","12","y1","14","x2","12","y2","8"], ["path","M16.24 7.76a6 6 0 0 1 0 8.49m-8.48-.01a6 6 0 0 1 0-8.49m11.31-2.82a10 10 0 0 1 0 14.14m-14.14 0a10 10 0 0 1 0-14.14"]],
    "trophy": [["path","M6 9H4.5a2.5 2.5 0 0 1 0-5H6"], ["path","M18 9h1.5a2.5 2.5 0 0 0 0-5H18"], ["path","M4 22h16"], ["path","M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"], ["path","M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"], ["path","M18 2H6v7a6 6 0 0 0 12 0V2Z"]],
    "twitter": [["path","M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"]],
    "user-plus": [["path","M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"], ["circle","cx","9","cy","7","r","4"], ["line","x1","19","y1","8","x2","19","y2","14"], ["line","x1","22","y1","11","x2","16","y2","11"]],
    "users": [["path","M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"], ["circle","cx","9","cy","7","r","4"], ["path","M23 21v-2a4 4 0 0 0-3-3.87"], ["path","M16 3.13a4 4 0 0 1 0 7.75"]],
    "video": [["polygon","23 7 16 12 23 17 23 7"], ["rect","x","1","y","5","width","15","height","14","rx","2","ry","2"]],
    "x": [["line","x1","18","y1","6","x2","6","y2","18"], ["line","x1","6","y1","6","x2","18","y2","18"]],
    "zap": [["polygon","13 2 3 14 12 14 11 22 21 10 12 10 13 2"]]
  };

  /* ── SVG builder ── */
  function buildSVG(name) {
    const paths = icons[name];
    if (!paths) return null;
    const svgNS = 'http://www.w3.org/2000/svg';
    const svg = document.createElementNS(svgNS, 'svg');
    svg.setAttribute('xmlns', svgNS);
    svg.setAttribute('width', '24');
    svg.setAttribute('height', '24');
    svg.setAttribute('viewBox', '0 0 24 24');
    svg.setAttribute('fill', 'none');
    svg.setAttribute('stroke', 'currentColor');
    svg.setAttribute('stroke-width', '2');
    svg.setAttribute('stroke-linecap', 'round');
    svg.setAttribute('stroke-linejoin', 'round');

    paths.forEach(item => {
      if (!Array.isArray(item)) return;
      const tag = item[0];
      const el = document.createElementNS(svgNS, tag);

      if (tag === 'path' || tag === 'polyline' || tag === 'polygon') {
        const attr = tag === 'path' ? 'd' : 'points';
        el.setAttribute(attr, item[1]);
      } else if (tag === 'line') {
        el.setAttribute('x1', item[1]); el.setAttribute('y1', item[2]);
        el.setAttribute('x2', item[3]); el.setAttribute('y2', item[4]);
      } else if (tag === 'circle') {
        el.setAttribute('cx', item[1]); el.setAttribute('cy', item[2]); el.setAttribute('r', item[3]);
      } else if (tag === 'rect') {
        el.setAttribute('x', item[1]); el.setAttribute('y', item[2]);
        el.setAttribute('width', item[3]); el.setAttribute('height', item[4]);
        if (item[5]) el.setAttribute('rx', item[5]);
        if (item[6]) el.setAttribute('ry', item[6]);
      } else if (tag === 'ellipse') {
        el.setAttribute('cx', item[1]); el.setAttribute('cy', item[2]);
        el.setAttribute('rx', item[3]); el.setAttribute('ry', item[4]);
      }
      svg.appendChild(el);
    });
    return svg;
  }

  /* ── createIcons: replaces all <i data-lucide="..."> elements ── */
  function createIcons(options) {
    const attrs = (options && options.attrs) || {};
    const elements = document.querySelectorAll('[data-lucide]');
    elements.forEach(el => {
      const name = el.getAttribute('data-lucide');
      const svg = buildSVG(name);
      if (!svg) {
        console.warn(`[lucide] Unknown icon: "${name}"`);
        return;
      }
      // Copy classes and other attributes from the original element
      el.classList.forEach(cls => svg.classList.add(cls));
      Array.from(el.attributes).forEach(attr => {
        if (attr.name !== 'data-lucide' && attr.name !== 'class') {
          svg.setAttribute(attr.name, attr.value);
        }
      });
      // Apply any extra attrs passed in options
      Object.keys(attrs).forEach(k => svg.setAttribute(k, attrs[k]));
      el.parentNode.replaceChild(svg, el);
    });
  }

  exports.createIcons = createIcons;
  exports.icons = icons;

  // Auto-expose on window for plain script tag usage
  if (typeof window !== 'undefined') {
    window.lucide = exports;
  }
}));
