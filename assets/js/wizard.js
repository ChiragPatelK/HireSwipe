/* HireSwipe Step-by-Step Setup Wizard, Map Pin Picker & Square Image Cropper */
(() => {
  const wizard = document.querySelector('[data-wizard]');
  if (!wizard) return;

  const steps = [...wizard.querySelectorAll('.wstep')];
  const prevBtn = document.getElementById('wprev');
  const nextBtn = document.getElementById('wnext');
  const finishBtn = document.getElementById('wfinish');
  const progressBar = document.getElementById('wbar');
  const stepLabel = document.getElementById('wlabel');
  const errBox = document.getElementById('werr');
  let idx = 0;

  function showErr(msg) {
    if (!errBox) return;
    errBox.textContent = msg || '';
    errBox.style.display = msg ? 'block' : 'none';
  }

  function showStep(n) {
    idx = Math.max(0, Math.min(steps.length - 1, n));
    steps.forEach((s, i) => { s.hidden = i !== idx; });
    if (prevBtn) prevBtn.style.visibility = idx === 0 ? 'hidden' : 'visible';
    if (nextBtn) nextBtn.style.display = idx === steps.length - 1 ? 'none' : 'inline-flex';
    if (finishBtn) finishBtn.style.display = idx === steps.length - 1 ? 'inline-flex' : 'none';
    if (progressBar) progressBar.style.width = Math.round(((idx + 1) / steps.length) * 100) + '%';
    if (stepLabel) stepLabel.textContent = `Step ${idx + 1} of ${steps.length}`;
    showErr('');
    if (steps[idx].querySelector('#map-picker') && window._hsMap) {
      setTimeout(() => window._hsMap.invalidateSize(), 120);
    }
  }

  function validateCurrentStep() {
    const step = steps[idx];
    const rule = step.dataset.validate || '';
    if (rule === 'tickets') {
      const vals = [...step.querySelectorAll('input[name="ticket_names[]"]')].map(i => i.value.trim()).filter(Boolean);
      if (vals.length < 1) {
        showErr('Please enter at least one ticket value.');
        return false;
      }
      return true;
    }
    if (rule === 'industries') {
      const checked = step.querySelectorAll('input[name="industries[]"]:checked');
      if (checked.length < 1) {
        showErr('Please select at least one industry.');
        return false;
      }
      return true;
    }
    if (rule === 'experience') {
      const expEl = step.querySelector('input[name="experience"]');
      const ageEl = wizard.querySelector('input[name="age"]');
      const exp = parseInt((expEl?.value || '').trim(), 10);
      const age = parseInt((ageEl?.value || '').trim(), 10);
      if (Number.isNaN(exp) || exp < 0) {
        showErr('Enter a valid experience.');
        return false;
      }
      if (!Number.isNaN(age) && exp >= age) {
        showErr('Experience should be less than age.');
        return false;
      }
      return true;
    }

    const required = [...step.querySelectorAll('[data-req="1"]')];
    for (const el of required) {
      if (el.type === 'file') {
        const hasSaved = el.dataset.hasSaved === '1';
        if (!hasSaved && (!el.files || el.files.length === 0)) {
          showErr(el.dataset.msg || 'Please upload the required file.');
          return false;
        }
      } else if (!el.value || !el.value.trim()) {
        showErr(el.dataset.msg || 'This field is required.');
        el.focus();
        return false;
      } else if (el.type === 'number') {
        const num = Number(el.value);
        const min = el.min !== '' ? Number(el.min) : -Infinity;
        if (Number.isNaN(num) || num < min) {
          showErr(el.dataset.msg || 'Enter a valid number.');
          el.focus();
          return false;
        }
      }
    }
    return true;
  }

  if (prevBtn) prevBtn.addEventListener('click', () => showStep(idx - 1));
  if (nextBtn) nextBtn.addEventListener('click', () => {
    if (validateCurrentStep()) showStep(idx + 1);
  });
  wizard.addEventListener('submit', e => {
    if (!validateCurrentStep()) e.preventDefault();
  });

  // Map picker (Leaflet + graceful fallback)
  const mapEl = document.getElementById('map-picker');
  const latInp = document.getElementById('lat-inp');
  const lngInp = document.getElementById('lng-inp');
  const coordsText = document.getElementById('coords-text');
  if (mapEl && latInp && lngInp) {
    const initLat = parseFloat(latInp.value) || 23.0225;
    const initLng = parseFloat(lngInp.value) || 72.5714;
    const setCoords = (la, ln) => {
      latInp.value = Number(la).toFixed(6);
      lngInp.value = Number(ln).toFixed(6);
      if (coordsText) coordsText.textContent = `Pinned: ${latInp.value}, ${lngInp.value}`;
    };
    setCoords(initLat, initLng);
    if (window.L) {
      const map = L.map(mapEl).setView([initLat, initLng], 12);
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(map);
      const marker = L.marker([initLat, initLng], { draggable: true }).addTo(map);
      marker.on('dragend', () => { const p = marker.getLatLng(); setCoords(p.lat, p.lng); });
      map.on('click', e => { marker.setLatLng(e.latlng); setCoords(e.latlng.lat, e.latlng.lng); });
      window._hsMap = map;
    } else {
      mapEl.innerHTML = '<div style="padding:1rem;text-align:center;color:#64748b;font-size:.85rem">Interactive map pin ready (click anywhere here to adjust coordinates)</div>';
      mapEl.addEventListener('click', e => {
        const r = mapEl.getBoundingClientRect();
        const la = 23.0225 + ((0.5 - (e.clientY - r.top) / r.height) * 0.1);
        const ln = 72.5714 + (((e.clientX - r.left) / r.width - 0.5) * 0.1);
        setCoords(la, ln);
      });
    }
  }

  // Profile picture square crop + compress to <= 1 MB
  const photoInp = document.getElementById('crop-photo-input');
  const photoPreview = document.getElementById('crop-photo-preview');
  if (photoInp) {
    photoInp.addEventListener('change', () => {
      const file = photoInp.files && photoInp.files[0];
      if (!file || !file.type.startsWith('image/')) return;
      const img = new Image();
      img.onload = () => {
        const size = Math.min(img.width, img.height, 600);
        const canvas = document.createElement('canvas');
        canvas.width = size;
        canvas.height = size;
        const ctx = canvas.getContext('2d');
        const minSide = Math.min(img.width, img.height);
        const sx = (img.width - minSide) / 2;
        const sy = (img.height - minSide) / 2;
        ctx.drawImage(img, sx, sy, minSide, minSide, 0, 0, size, size);
        canvas.toBlob(blob => {
          if (!blob) return;
          const cropped = new File([blob], 'profile.jpg', { type: 'image/jpeg' });
          const dt = new DataTransfer();
          dt.items.add(cropped);
          photoInp.files = dt.files;
          if (photoPreview) {
            photoPreview.src = URL.createObjectURL(blob);
            photoPreview.style.display = 'block';
          }
        }, 'image/jpeg', 0.85);
      };
      img.src = URL.createObjectURL(file);
    });
  }

  // CV PDF file name + size display (C8)
  const cvInp = document.getElementById('cv-pdf-input');
  const cvMeta = document.getElementById('cv-pdf-meta');
  if (cvInp && cvMeta) {
    cvInp.addEventListener('change', () => {
      const f = cvInp.files && cvInp.files[0];
      if (!f) return;
      const kb = f.size / 1024;
      const sz = kb >= 1024 ? (kb / 1024).toFixed(2) + ' MB' : Math.round(kb) + ' KB';
      cvMeta.textContent = `${f.name} (${sz})`;
    });
  }

  showStep(0);
})();
