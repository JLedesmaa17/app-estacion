// assets/js/panel.js
const API_BASE = 'https://mattprofe.com.ar/proyectos/app-estacion/'; // AJUSTAR si corresponde
const stationsList = document.querySelector('#stations-list');
const template = document.querySelector('#station-template');

async function fetchStations() {
  try {
    // ejemplo endpoint real que suele usar la app: 'api/estaciones.php' o 'estaciones.json'
    const res = await fetch('/assets/data/stations.json');
    if (!res.ok) throw new Error('HTTP ' + res.status);
    const data = await res.json();
    // si la respuesta está envuelta: data = data.data; // adaptalo según veas en DevTools
    renderStations(data);
  } catch (err) {
    console.error(err);
    stationsList.innerHTML = '<li>Error cargando estaciones</li>';
  }
}

function renderStations(stations) {
  stationsList.innerHTML = '';
  stations.forEach(st => {
    const clone = template.content.cloneNode(true);
    clone.querySelector('.apodo').textContent = st.apodo || st.nombre || 'Sin apodo';
    clone.querySelector('.ubicacion').textContent = st.ubicacion || st.ubicación || st.location || '';
    clone.querySelector('.visitas').textContent = (st.visitas ?? st.cant ?? 0);

    const statusEl = clone.querySelector('.status');
    if (st.inactiva || st.activa === false) {
      statusEl.textContent = 'Inactiva';
    } else {
      statusEl.textContent = '';
      statusEl.style.display = 'none';
    }

    const li = clone.querySelector('li') || clone.firstElementChild;
    li.querySelector('.card').setAttribute('data-chipid', st.chipid || st.id || '');
    li.querySelector('.card').addEventListener('click', (e) => {
      const id = e.currentTarget.getAttribute('data-chipid');
      if (id) window.location.href = '/detalle/' + id;
    });

    stationsList.appendChild(clone);
  });
}

document.addEventListener('DOMContentLoaded', fetchStations);
