'use strict';
const formMap = L.map('post-map').setView([33.8392, 132.7657], 13);
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
  maxZoom: 19, attribution: '&copy; OpenStreetMap contributors'
}).addTo(formMap);
let pin = null;
const latInput = document.getElementById('latitude');
const lngInput = document.getElementById('longitude');
const coords = document.getElementById('coordinates');
function setPoint(lat, lng) {
  latInput.value = lat.toFixed(7); lngInput.value = lng.toFixed(7);
  coords.textContent = `指定した位置：緯度 ${lat.toFixed(5)}／経度 ${lng.toFixed(5)}`;
  if (pin) pin.setLatLng([lat, lng]);
  else pin = L.marker([lat, lng]).addTo(formMap);
}
formMap.on('click', e => setPoint(e.latlng.lat, e.latlng.lng));
if (latInput.value && lngInput.value) {
  setPoint(Number(latInput.value), Number(lngInput.value));
  formMap.setView([Number(latInput.value), Number(lngInput.value)], 15);
}
