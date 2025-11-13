// assets/js/detalle.js
const API_BASE = 'https://mattprofe.com.ar/proyectos/app-estacion/';
const chipid = window.APP?.chipid;
const apodoEl = document.querySelector('#apodo');
const ubicEl = document.querySelector('#ubicacion');
const visitasEl = document.querySelector('#visitas');

async function fetchDetail(id) {
  try {
    const res = await fetch(API_BASE + 'api/estacion/' + encodeURIComponent(id) + '.json');
    if (!res.ok) throw new Error('HTTP ' + res.status);
    const data = await res.json();
    renderDetail(data);
  } catch (err) {
    console.error(err);
    if (apodoEl) apodoEl.textContent = 'Error cargando detalle';
  }
}

function renderDetail(d) {
  if (!d) return;
  apodoEl.textContent = d.apodo || d.nombre || '';
  ubicEl.textContent = d.ubicacion || d.location || '';
  visitasEl.textContent = d.visitas ?? '';
}

if (chipid) fetchDetail(chipid);
