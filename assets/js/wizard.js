/* HireSwipe Setup Wizard, Desktop Full-Form Mode, Map Auto-Fill, Nationality Lookup & Cute Avatars */
(() => {
  // 1. Typeable Nationality Dropdown with Country Lookup (works on onboarding & edit-profile)
  const NATIONALITIES = [
    ['Indian','india,in,bharat'],['American','usa,us,united states,america'],['British','uk,united kingdom,england,scotland,wales,britain'],
    ['Canadian','canada,ca'],['Australian','australia,au,aus'],['Emirati','uae,united arab emirates,dubai,abu dhabi'],
    ['Singaporean','singapore,sg'],['German','germany,de'],['French','france,fr'],['Japanese','japan,jp'],
    ['Chinese','china,cn'],['South Korean','south korea,korea,kr'],['Brazilian','brazil,br'],['Mexican','mexico,mx'],
    ['Italian','italy,it'],['Spanish','spain,es'],['Dutch','netherlands,holland,nl'],['Swiss','switzerland,ch'],
    ['Swedish','sweden,se'],['Norwegian','norway,no'],['Danish','denmark,dk'],['Finnish','finland,fi'],
    ['Irish','ireland,ie'],['New Zealander','new zealand,nz'],['South African','south africa,za'],['Nigerian','nigeria,ng'],
    ['Kenyan','kenya,ke'],['Egyptian','egypt,eg'],['Saudi Arabian','saudi arabia,saudi,ksa,sa'],['Qatari','qatar,qa'],
    ['Omani','oman,om'],['Kuwaiti','kuwait,kw'],['Bahraini','bahrain,bh'],['Pakistani','pakistan,pk'],
    ['Bangladeshi','bangladesh,bd'],['Sri Lankan','sri lanka,lk'],['Nepalese','nepal,np'],['Malaysian','malaysia,my'],
    ['Indonesian','indonesia,id'],['Thai','thailand,th'],['Vietnamese','vietnam,vn'],['Filipino','philippines,ph'],
    ['Polish','poland,pl'],['Portuguese','portugal,pt'],['Turkish','turkey,tr'],['Russian','russia,ru'],
    ['Israeli','israel,il'],['Argentine','argentina,ar'],['Colombian','colombia,co']
  ];
  const COUNTRY_TO_NAT = {};
  NATIONALITIES.forEach(([nat, aliases]) => {
    COUNTRY_TO_NAT[nat.toLowerCase()] = nat;
    aliases.split(',').forEach(a => { COUNTRY_TO_NAT[a.trim().toLowerCase()] = nat; });
  });

  document.querySelectorAll('[data-nat-picker]').forEach(wrap => {
    const inp = wrap.querySelector('input[name="nationality"]');
    const drop = wrap.querySelector('.nat-drop');
    if (!inp || !drop) return;
    const render = (q) => {
      const term = (q || '').trim().toLowerCase();
      const matches = NATIONALITIES.filter(([n, a]) => !term || n.toLowerCase().includes(term) || a.includes(term)).slice(0, 12);
      drop.innerHTML = matches.map(([n, a]) => `<div class="nat-opt" data-val="${n}"><span>${n}</span><small>${a.split(',')[0]}</small></div>`).join('');
      drop.classList.toggle('on', matches.length > 0);
    };
    inp.addEventListener('focus', () => render(inp.value));
    inp.addEventListener('input', () => render(inp.value));
    drop.addEventListener('mousedown', e => {
      const opt = e.target.closest('.nat-opt');
      if (opt) { inp.value = opt.dataset.val; drop.classList.remove('on'); }
    });
    document.addEventListener('click', e => { if (!wrap.contains(e.target)) drop.classList.remove('on'); });
  });

  // 2. Cute Preset Avatar Picker (works on onboarding & edit-profile)
  const presetHidden = document.getElementById('preset-avatar-input');
  const photoInp = document.getElementById('crop-photo-input');
  const photoPreview = document.getElementById('crop-photo-preview');
  document.querySelectorAll('.av-choice').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.av-choice').forEach(b => b.classList.remove('on'));
      btn.classList.add('on');
      const src = btn.dataset.avatar || '';
      if (presetHidden) presetHidden.value = src;
      if (photoInp) { photoInp.value = ''; photoInp.dataset.hasSaved = '1'; }
      if (photoPreview && src) { photoPreview.src = src; photoPreview.style.display = 'block'; }
    });
  });

  // 3. Setup Wizard (Step-by-step on mobile < 768px, Full Form on desktop >= 768px)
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

  const isDesktop = () => window.innerWidth >= 768;

  function showErr(msg) {
    if (!errBox) return;
    errBox.textContent = msg || '';
    errBox.style.display = msg ? 'block' : 'none';
    if (msg) errBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }

  function showStep(n) {
    idx = Math.max(0, Math.min(steps.length - 1, n));
    steps.forEach((s, i) => { s.hidden = isDesktop() ? false : (i !== idx); });
    if (prevBtn) prevBtn.style.visibility = idx === 0 ? 'hidden' : 'visible';
    if (nextBtn) nextBtn.style.display = idx === steps.length - 1 ? 'none' : 'inline-flex';
    if (finishBtn) finishBtn.style.display = (isDesktop() || idx === steps.length - 1) ? 'inline-flex' : 'none';
    if (progressBar) progressBar.style.width = Math.round(((idx + 1) / steps.length) * 100) + '%';
    if (stepLabel) stepLabel.textContent = `Step ${idx + 1} of ${steps.length}`;
    showErr('');
    if ((isDesktop() || steps[idx].querySelector('#map-picker')) && window._hsMap) {
      setTimeout(() => window._hsMap.invalidateSize(), 120);
    }
  }

  function validateStep(step) {
    const rule = step.dataset.validate || '';
    if (rule === 'tickets') {
      const vals = [...step.querySelectorAll('input[name="ticket_names[]"]')].map(i => i.value.trim()).filter(Boolean);
      if (vals.length < 1) { showErr('Please enter at least one ticket value.'); return false; }
      return true;
    }
    if (rule === 'industries') {
      if (step.querySelectorAll('input[name="industries[]"]:checked').length < 1) {
        showErr('Please select at least one industry.'); return false;
      }
      return true;
    }
    if (rule === 'experience') {
      const expEl = step.querySelector('input[name="experience"]');
      const ageEl = wizard.querySelector('input[name="age"]');
      const exp = parseInt((expEl?.value || '').trim(), 10);
      const age = parseInt((ageEl?.value || '').trim(), 10);
      if (Number.isNaN(exp) || exp < 0) { showErr('Enter a valid experience.'); return false; }
      if (!Number.isNaN(age) && exp >= age) { showErr('Experience should be less than age.'); return false; }
      return true;
    }
    for (const el of step.querySelectorAll('[data-req="1"]')) {
      if (el.type === 'file') {
        if (el.dataset.hasSaved !== '1' && (!el.files || el.files.length === 0)) {
          showErr(el.dataset.msg || 'Please upload the required file.'); return false;
        }
      } else if (!el.value || !el.value.trim()) {
        showErr(el.dataset.msg || 'This field is required.'); el.focus(); return false;
      } else if (el.type === 'number') {
        const num = Number(el.value);
        const min = el.min !== '' ? Number(el.min) : -Infinity;
        if (Number.isNaN(num) || num < min) { showErr(el.dataset.msg || 'Enter a valid number.'); el.focus(); return false; }
      }
    }
    return true;
  }

  function validateCurrentStep() {
    if (isDesktop()) {
      for (const s of steps) { if (!validateStep(s)) return false; }
      return true;
    }
    return validateStep(steps[idx]);
  }

  if (prevBtn) prevBtn.addEventListener('click', () => showStep(idx - 1));
  if (nextBtn) nextBtn.addEventListener('click', () => { if (validateStep(steps[idx])) showStep(idx + 1); });
  wizard.addEventListener('submit', e => { if (!validateCurrentStep()) e.preventDefault(); });
  window.addEventListener('resize', () => showStep(idx));

  // 4. Map picker + Reverse Geocoding Auto-Fill (City, State + Nationality)
  const mapEl = document.getElementById('map-picker');
  const latInp = document.getElementById('lat-inp');
  const lngInp = document.getElementById('lng-inp');
  const coordsText = document.getElementById('coords-text');
  const locInp = wizard.querySelector('input[name="city"], input[name="location"]');
  const natInp = wizard.querySelector('input[name="nationality"]');

  async function reverseFill(lat, lng) {
    try {
      const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${encodeURIComponent(lat)}&lon=${encodeURIComponent(lng)}&accept-language=en`);
      if (!res.ok) return;
      const data = await res.json();
      const addr = data && data.address ? data.address : {};
      const city = addr.city || addr.town || addr.village || addr.state_district || addr.county || '';
      const state = addr.state || '';
      const formatted = [city, state].filter(Boolean).join(', ');
      if (locInp && formatted) locInp.value = formatted;
      if (natInp && addr.country) {
        const mapped = COUNTRY_TO_NAT[String(addr.country).trim().toLowerCase()];
        if (mapped) natInp.value = mapped;
      }
    } catch (_) {}
  }

  if (mapEl && latInp && lngInp) {
    const initLat = parseFloat(latInp.value) || 23.0225;
    const initLng = parseFloat(lngInp.value) || 72.5714;
    const setCoords = (la, ln, shouldGeocode = false) => {
      latInp.value = Number(la).toFixed(6);
      lngInp.value = Number(ln).toFixed(6);
      if (coordsText) coordsText.textContent = `Pinned: ${latInp.value}, ${lngInp.value}`;
      if (shouldGeocode) reverseFill(la, ln);
    };
    setCoords(initLat, initLng, false);
    if (window.L) {
      const map = L.map(mapEl).setView([initLat, initLng], 12);
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(map);
      const marker = L.marker([initLat, initLng], { draggable: true }).addTo(map);
      marker.on('dragend', () => { const p = marker.getLatLng(); setCoords(p.lat, p.lng, true); });
      map.on('click', e => { marker.setLatLng(e.latlng); setCoords(e.latlng.lat, e.latlng.lng, true); });
      window._hsMap = map;
    } else {
      mapEl.innerHTML = '<div style="padding:1rem;text-align:center;color:#64748b;font-size:.85rem">Interactive map pin ready (click anywhere here to adjust coordinates)</div>';
      mapEl.addEventListener('click', e => {
        const r = mapEl.getBoundingClientRect();
        const la = 23.0225 + ((0.5 - (e.clientY - r.top) / r.height) * 0.1);
        const ln = 72.5714 + (((e.clientX - r.left) / r.width - 0.5) * 0.1);
        setCoords(la, ln, true);
      });
    }
  }

  // 5. Profile picture square crop + compress to <= 1 MB
  if (photoInp) {
    photoInp.addEventListener('change', () => {
      const file = photoInp.files && photoInp.files[0];
      if (!file || !file.type.startsWith('image/')) return;
      document.querySelectorAll('.av-choice').forEach(b => b.classList.remove('on'));
      if (presetHidden) presetHidden.value = '';
      const img = new Image();
      img.onload = () => {
        const size = Math.min(img.width, img.height, 600);
        const canvas = document.createElement('canvas');
        canvas.width = size; canvas.height = size;
        const ctx = canvas.getContext('2d');
        const minSide = Math.min(img.width, img.height);
        ctx.drawImage(img, (img.width - minSide) / 2, (img.height - minSide) / 2, minSide, minSide, 0, 0, size, size);
        canvas.toBlob(blob => {
          if (!blob) return;
          const cropped = new File([blob], 'profile.jpg', { type: 'image/jpeg' });
          const dt = new DataTransfer();
          dt.items.add(cropped);
          photoInp.files = dt.files;
          if (photoPreview) { photoPreview.src = URL.createObjectURL(blob); photoPreview.style.display = 'block'; }
        }, 'image/jpeg', 0.85);
      };
      img.src = URL.createObjectURL(file);
    });
  }

  // 6. CV PDF file name + size display
  const cvInp = document.getElementById('cv-pdf-input');
  const cvMeta = document.getElementById('cv-pdf-meta');
  if (cvInp && cvMeta) {
    cvInp.addEventListener('change', () => {
      const f = cvInp.files && cvInp.files[0];
      if (!f) return;
      const kb = f.size / 1024;
      cvMeta.textContent = `${f.name} (${kb >= 1024 ? (kb / 1024).toFixed(2) + ' MB' : Math.round(kb) + ' KB'})`;
    });
  }

  showStep(0);
})();
