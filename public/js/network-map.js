/* Interactive Pakistan SVG Network Map Logic */

document.addEventListener('DOMContentLoaded', () => {
  const mapWrapper = document.getElementById('network-map-wrapper');
  if (mapWrapper) {
    initNetworkMap(mapWrapper);
  }
});

function initNetworkMap(wrapper) {
  // Define Hub City Nodes with relative coordinates in 500x500 viewport
  const hubs = [
    { id: 'khi', name: 'Karachi', x: 130, y: 410, type: 'Mega Hub', status: 'Active' },
    { id: 'lhr', name: 'Lahore', x: 320, y: 190, type: 'Mega Hub', status: 'Active' },
    { id: 'isb', name: 'Islamabad', x: 300, y: 100, type: 'Mega Hub', status: 'Active' },
    { id: 'pew', name: 'Peshawar', x: 240, y: 90, type: 'Regional Hub', status: 'Active' },
    { id: 'qta', name: 'Quetta', x: 100, y: 260, type: 'Regional Hub', status: 'Active' },
    { id: 'mux', name: 'Multan', x: 230, y: 230, type: 'Regional Hub', status: 'Active' },
    { id: 'lyp', name: 'Faisalabad', x: 290, y: 180, type: 'Regional Hub', status: 'Active' },
    { id: 'skt', name: 'Sialkot', x: 340, y: 140, type: 'Regional Hub', status: 'Active' }
  ];

  // Draw Dynamic SVG Map
  let svgContent = `
    <svg viewBox="0 0 420 500" width="100%" height="100%" class="pakistan-svg-map">
      <!-- Outer Map Polygon border approximation -->
      <polygon points="230,30 310,40 330,70 370,120 340,150 350,170 330,210 280,260 250,330 180,430 120,440 60,400 100,320 50,270 120,200 170,140" 
               fill="#EEF2F7" stroke="#CBD5E1" stroke-width="2" stroke-linejoin="round"/>
               
      <!-- Grid background effect -->
      <g stroke="rgba(203, 213, 225, 0.25)" stroke-width="0.5">
        <line x1="50" y1="0" x2="50" y2="500" />
        <line x1="100" y1="0" x2="100" y2="500" />
        <line x1="150" y1="0" x2="150" y2="500" />
        <line x1="200" y1="0" x2="200" y2="500" />
        <line x1="250" y1="0" x2="250" y2="500" />
        <line x1="300" y1="0" x2="300" y2="500" />
        <line x1="350" y1="0" x2="350" y2="500" />
        <line x1="0" y1="100" x2="420" y2="100" />
        <line x1="0" y1="200" x2="420" y2="200" />
        <line x1="0" y1="300" x2="420" y2="300" />
        <line x1="0" y1="400" x2="420" y2="400" />
      </g>
      
      <!-- Network connections (Routes) -->
      <g id="map-routes-group">
        <!-- Karachi connections -->
        <path id="route-khi-lhr" d="M130,410 Q225,300 320,190" class="map-route-line" stroke="var(--primary-sky)" stroke-width="1.5" fill="none" opacity="0.3"/>
        <path id="route-khi-qta" d="M130,410 Q115,335 100,260" class="map-route-line" stroke="var(--primary-sky)" stroke-width="1.5" fill="none" opacity="0.3"/>
        <path id="route-khi-isb" d="M130,410 Q215,255 300,100" class="map-route-line" stroke="var(--primary-sky)" stroke-width="1.5" fill="none" opacity="0.3"/>
        
        <!-- Islamabad connections -->
        <path id="route-isb-pew" d="M300,100 L240,90" class="map-route-line" stroke="var(--primary-sky)" stroke-width="1.5" fill="none" opacity="0.3"/>
        <path id="route-isb-lhr" d="M300,100 L320,190" class="map-route-line" stroke="var(--primary-sky)" stroke-width="1.5" fill="none" opacity="0.3"/>
        <path id="route-isb-skt" d="M300,100 L340,140" class="map-route-line" stroke="var(--primary-sky)" stroke-width="1.5" fill="none" opacity="0.3"/>
        
        <!-- Lahore connections -->
        <path id="route-lhr-mux" d="M320,190 L230,230" class="map-route-line" stroke="var(--primary-sky)" stroke-width="1.5" fill="none" opacity="0.3"/>
        <path id="route-lhr-lyp" d="M320,190 L290,180" class="map-route-line" stroke="var(--primary-sky)" stroke-width="1.5" fill="none" opacity="0.3"/>
        
        <!-- Multan / Quetta connection -->
        <path id="route-mux-qta" d="M230,230 L100,260" class="map-route-line" stroke="var(--primary-sky)" stroke-width="1.5" fill="none" opacity="0.3"/>
      </g>

      <!-- Pulse overlays group -->
      <g id="map-glows-group"></g>

      <!-- Hub City Dots -->
      <g id="map-hubs-group">
  `;

  hubs.forEach(hub => {
    svgContent += `
      <g class="map-hub-marker" data-hub-id="${hub.id}" style="cursor:pointer;">
        <!-- Base interactive target -->
        <circle cx="${hub.x}" cy="${hub.y}" r="14" fill="transparent" />
        <!-- Inner glow -->
        <circle cx="${hub.x}" cy="${hub.y}" r="6" fill="var(--primary-royal)" class="hub-dot-node" />
        <!-- Center core -->
        <circle cx="${hub.x}" cy="${hub.y}" r="3.5" fill="#ffffff" />
      </g>
    `;
  });

  svgContent += `
      </g>
    </svg>
  `;

  wrapper.innerHTML = svgContent;

  // Add styles directly
  const mapStyles = document.createElement('style');
  mapStyles.textContent = `
    .pakistan-svg-map {
      background-color: #ffffff;
      border-radius: var(--radius-lg);
      border: 1px solid var(--border-color);
      box-shadow: var(--shadow-md);
      transition: var(--transition-smooth);
    }
    .map-route-line.active-route {
      stroke: var(--primary-royal);
      stroke-width: 3px;
      opacity: 1;
      stroke-dasharray: 6;
      animation: drawRoute 1.5s linear infinite;
    }
    .map-hub-marker:hover .hub-dot-node,
    .map-hub-marker.selected .hub-dot-node {
      fill: var(--accent-yellow);
      transform: scale(1.4);
      transform-origin: center;
      transition: var(--transition-fast);
    }
  `;
  wrapper.appendChild(mapStyles);

  // Setup Interaction Hooks
  const hubMarkers = wrapper.querySelectorAll('.map-hub-marker');
  const routeLines = wrapper.querySelectorAll('.map-route-line');
  const glowsGroup = wrapper.querySelector('#map-glows-group');

  // Insert pulse indicators dynamically
  hubs.forEach(hub => {
    const pulseSvg = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
    pulseSvg.setAttribute('cx', hub.x);
    pulseSvg.setAttribute('cy', hub.y);
    pulseSvg.setAttribute('r', 12);
    pulseSvg.setAttribute('fill', 'rgba(47, 128, 237, 0.2)');
    pulseSvg.setAttribute('class', 'pulse-pin');
    pulseSvg.style.transformOrigin = `${hub.x}px ${hub.y}px`;
    glowsGroup.appendChild(pulseSvg);
  });

  // Hovering markers updates lines and details
  hubMarkers.forEach(marker => {
    const hubId = marker.getAttribute('data-hub-id');
    const hubData = hubs.find(h => h.id === hubId);

    marker.addEventListener('mouseenter', () => {
      highlightHub(hubId);
      updateInfoCard(hubData);
    });

    marker.addEventListener('click', () => {
      selectHub(hubId);
      updateInfoCard(hubData);
    });
  });

  // Sidebar controls
  const listItems = document.querySelectorAll('.network-sidebar-item');
  if (listItems) {
    listItems.forEach(item => {
      const hubId = item.getAttribute('data-hub-id');
      const hubData = hubs.find(h => h.id === hubId);

      item.addEventListener('mouseenter', () => {
        highlightHub(hubId);
        listItems.forEach(i => i.classList.remove('active'));
        item.classList.add('active');
      });

      item.addEventListener('click', () => {
        selectHub(hubId);
        listItems.forEach(i => i.classList.remove('active'));
        item.classList.add('active');
        updateInfoCard(hubData);
      });
    });
  }

  function highlightHub(hubId) {
    routeLines.forEach(line => {
      if (line.id.includes(hubId)) {
        line.classList.add('active-route');
      } else {
        line.classList.remove('active-route');
      }
    });

    hubMarkers.forEach(marker => {
      if (marker.getAttribute('data-hub-id') === hubId) {
        marker.classList.add('selected');
      } else {
        marker.classList.remove('selected');
      }
    });
  }

  function selectHub(hubId) {
    highlightHub(hubId);
  }

  function updateInfoCard(data) {
    const detailsContainer = document.getElementById('network-city-details');
    if (detailsContainer && data) {
      detailsContainer.innerHTML = `
        <div class="card-glass reveal active" style="padding: 1.5rem;">
          <h3 style="font-size:1.35rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.5rem;">${data.name} Hub</h3>
          <p style="margin-bottom:0.5rem; font-size:0.95rem; color:var(--text-muted);">Classification: <strong>${data.type}</strong></p>
          <p style="margin-bottom:0.75rem; font-size:0.95rem; color:var(--text-muted);">Status: <span style="color:#10B981; font-weight:700;">● ${data.status}</span></p>
          <div style="border-top: 1px solid var(--border-color); padding-top:0.75rem; font-size:0.85rem; color:var(--text-muted);">
            Fully equipped with automated sorting conveyor belts and same-day dispatch routes.
          </div>
        </div>
      `;
    }
  }

  // Trigger default city details (Karachi)
  updateInfoCard(hubs[0]);
}
