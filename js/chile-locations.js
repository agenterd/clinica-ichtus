(function () {
  'use strict';

  var regionSelect = document.getElementById('region');
  var communeSelect = document.getElementById('commune');
  if (!regionSelect || !communeSelect) {
    return;
  }

  var data = [];
  var selectedCommune = communeSelect.getAttribute('data-selected') || '';

  function fillCommunes(regionName) {
    communeSelect.innerHTML = '';
    var placeholder = document.createElement('option');
    placeholder.value = '';
    placeholder.textContent = 'Selecciona comuna';
    communeSelect.appendChild(placeholder);

    var row = data.find(function (item) {
      return item.region === regionName;
    });
    if (!row || !row.comunas) {
      communeSelect.disabled = true;
      return;
    }

    communeSelect.disabled = false;
    row.comunas.forEach(function (name) {
      var opt = document.createElement('option');
      opt.value = name;
      opt.textContent = name;
      if (name === selectedCommune) {
        opt.selected = true;
      }
      communeSelect.appendChild(opt);
    });
  }

  fetch('../js/chile-regiones-comunas.json', { credentials: 'same-origin' })
    .then(function (res) {
      return res.json();
    })
    .then(function (json) {
      data = Array.isArray(json) ? json : [];
      regionSelect.innerHTML = '';
      var ph = document.createElement('option');
      ph.value = '';
      ph.textContent = 'Selecciona región';
      regionSelect.appendChild(ph);

      data.forEach(function (item) {
        var opt = document.createElement('option');
        opt.value = item.region;
        opt.textContent = item.region;
        if (item.region === regionSelect.getAttribute('data-selected')) {
          opt.selected = true;
        }
        regionSelect.appendChild(opt);
      });

      if (regionSelect.value) {
        fillCommunes(regionSelect.value);
      }
    })
    .catch(function () {
      regionSelect.innerHTML = '<option value="">Error al cargar regiones</option>';
    });

  regionSelect.addEventListener('change', function () {
    selectedCommune = '';
    fillCommunes(regionSelect.value);
  });
})();
