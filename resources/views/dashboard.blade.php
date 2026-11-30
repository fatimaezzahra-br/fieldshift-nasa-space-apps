<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>FieldShift — Cultiver demain</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">


<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

  <!-- ======================================================================
       MENU LATÉRAL GAUCHE (SIDEBAR)
       ====================================================================== -->
  <aside class="sidebar">
    <div>
      <!-- Logo & Slogan -->
      <div class="brand">
        <div class="brand-logo">
          <div class="brand-icon">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
              <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
            </svg>
          </div>
          fieldshift
        </div>
        <div class="brand-tagline">CULTIVER DEMAIN</div>
      </div>

      <!-- Navigation principale -->
      <div class="nav-section-title">MON ESPACE</div>
      <ul class="nav-list" id="mainNav">
        <li class="nav-item active" data-target="view-overview" data-breadcrumb="Domaine des Oliviers">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>
          Vue d’ensemble
        </li>
        <li class="nav-item" data-target="view-parcels" data-breadcrumb="Mes parcelles">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="3 6 9 3 15 6 21 3 21 18 15 21 9 18 3 21"/><line x1="9" y1="3" x2="9" y2="18"/><line x1="15" y1="6" x2="15" y2="21"/></svg>
          Mes parcelles
        </li>
        <li class="nav-item" data-target="view-rotations" data-breadcrumb="Rotations">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/><path d="M16 16h5v5"/></svg>
          Rotations
        </li>
        <li class="nav-item" data-target="view-simulations" data-breadcrumb="Simulations">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>
          Simulations
        </li>
        <li class="nav-item" data-target="view-nasa" data-breadcrumb="Données NASA">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5V19A9 3 0 0 0 21 19V5"/><path d="M3 12A9 3 0 0 0 21 12"/></svg>
          Données NASA
        </li>
      </ul>
    </div>

    <!-- Bas de la sidebar -->
    <div class="sidebar-bottom">
      <div class="space-card">
        <div class="space-card-tag">DEPUIS L'ESPACE,</div>
        <h4>pour votre terre.</h4>
        <p>L’observation de la Terre au service de vos décisions.</p>
        <span class="space-card-link" onclick="navigateTo('view-nasa', 'Données NASA')">
          NASA Space Apps 2026 ↗
        </span>
      </div>

      <ul class="nav-list">
        <li class="nav-item" data-target="view-help" data-breadcrumb="Aide et ressources">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
          Aide et ressources
        </li>
        <li class="nav-item" data-target="view-settings" data-breadcrumb="Paramètres">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/></svg>
          Paramètres
        </li>
      </ul>

      <div class="sidebar-footer-info">
        <strong>FIELD SHIFT</strong>
        Version de démonstration
      </div>
    </div>
  </aside>

  <!-- ======================================================================
       CONTENEUR PRINCIPAL (TOPBAR + VUES)
       ====================================================================== -->
  <div class="main-wrapper">
    <!-- Barre supérieure -->
    <header class="topbar">
      <div class="breadcrumb">
        <span class="breadcrumb-muted">Mon exploitation</span>
        <span class="breadcrumb-muted">›</span>
        <span class="breadcrumb-current" id="breadcrumbTitle">Domaine des Oliviers</span>
      </div>

      <div class="topbar-actions">
        <select class="season-select" id="seasonSelect" aria-label="Saison">
          <option value="2026-2027">Saison 2026 – 2027</option>
          <option value="2025-2026">Saison 2025 – 2026</option>
          <option value="2027-2028">Saison 2027 – 2028</option>
        </select>

        <button class="icon-btn" title="Notifications" onclick="alert('1 alerte active : Humidité du sol en baisse sur la Parcelle Nord (−6 points sur 30 jours).')">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
          <span class="notif-dot"></span>
        </button>

        <div class="user-profile">
          <div class="user-info">
            <div class="user-name">FATIMA EZZAHRA</div>
            <div class="user-role">Exploitant agricole</div>
          </div>
          <button class="user-avatar-btn" onclick="navigateTo('view-settings', 'Paramètres')">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
        </div>
      </div>
    </header>

    <!-- ====================================================================
         1. VUE D'ENSEMBLE (MAQUETTE PRINCIPALE)
         ==================================================================== -->
    <main id="view-overview" class="app-view active">
      <div class="left-column">
        <div class="section-header">
          <div>
            <h1>Votre terre, une saison d’avance.</h1>
            <p>Observez vos parcelles. Comparez vos rotations. Décidez en confiance.</p>
          </div>
          <button class="btn-primary" onclick="openModal()">
            <span>+</span> Ajouter une parcelle
          </button>
        </div>

        <!-- 3 Cartes KPI -->
   <!-- 3 Cartes KPI -->
        <div class="kpi-grid">
          <div class="card">
            <div class="kpi-top">
              <span>Surface suivie</span>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#1C412B" stroke-width="2"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
            </div>
            <div class="kpi-value" id="kpiSurface">
              {{ number_format($parcelles->sum('superficie'), 1, ',', ' ') }} <span>ha</span>
            </div>
            <div class="kpi-sub" id="kpiParcelCount">
              {{ $parcelles->count() }} {{ $parcelles->count() > 1 ? 'parcelles enregistrées' : 'parcelle enregistrée' }}
            </div>
          </div>

          <div class="card">
            <div class="kpi-top">
              <span>Humidité du sol</span>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#1C412B" stroke-width="2"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg>
            </div>
            <div class="kpi-value" id="kpiHumidity">28 <span>%</span></div>
            <div class="kpi-sub warning" id="kpiHumidityTrend">− 6 points sur 30 jours</div>
          </div>

          <div class="card">
            <div class="kpi-top">
              <span>Température moyenne</span>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#1C412B" stroke-width="2"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
            </div>
            <div class="kpi-value">24,6 <span>°C</span></div>
            <div class="kpi-sub warning">+ 1,8 °C vs. normale saisonnière</div>
          </div>
        </div>

        <!-- Vos parcelles en un regard -->
        <section class="card parcel-card">
          <div class="parcel-card-header">
            <div>
              <h2>Vos parcelles en un regard</h2>
              <div class="parcel-location">Mornag, Tunisie</div>
            </div>
            <select class="parcel-filter-select" id="parcelSelector" aria-label="Sélectionner une parcelle">
              <option value="nord">Toutes les parcelles</option>
              <option value="sud">Parcelle Sud — Oliviers</option>
              <option value="est">Parcelle Est — Orge</option>
              <option value="ouest">Parcelle Ouest — Jachère</option>
            </select>
          </div>

          <div class="parcel-content">
            <!-- Carte schématique interactive -->
            <div class="map-container">
              <span class="map-badge">Vue schématique</span>
              <button class="map-layer-btn" title="Voir les données satellites" onclick="navigateTo('view-nasa', 'Données NASA')">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
              </button>

              <svg id="parcelMapSvg" width="100%" height="100%" viewBox="0 0 400 240" preserveAspectRatio="xMidYMid slice">
                <rect width="400" height="240" fill="#CBD5B6"/>
                <!-- Routes -->
                <path d="M-10 60 L110 110 L410 15" stroke="#F4F5EF" stroke-width="11" fill="none"/>
                <path d="M110 110 L95 250" stroke="#F4F5EF" stroke-width="10" fill="none"/>
                <path d="M220 72 L205 250" stroke="#F4F5EF" stroke-width="9" fill="none"/>
                <!-- Autres parcelles -->
                <polygon points="10,75 98,115 85,235 10,235" fill="#DCE3CC" class="map-poly" data-id="ouest"/>
                <polygon points="232,78 335,48 318,225 218,225" fill="#B5C57B" class="map-poly" data-id="sud"/>
                <polygon points="348,45 400,30 400,225 330,225" fill="#C7D29F" class="map-poly" data-id="est"/>
                <!-- Parcelle Nord sélectionnée -->
                <polygon points="118,108 175,78 212,102 202,225 112,225" fill="#7D9F4E" stroke="#4D742C" stroke-width="2.5" class="map-poly" data-id="nord"/>
                <polygon points="126,113 175,88 203,108 194,215 120,215" fill="none" stroke="#FFFFFF" stroke-width="1.5" stroke-opacity="0.75" pointer-events="none"/>
              </svg>

              <div class="map-tooltip">
                <strong id="tooltipName">Parcelle Nord</strong>
                <span id="tooltipMeta">12,4 ha · Blé dur</span>
              </div>

              <div class="map-legend">
                <div class="legend-item"><span class="dot-green"></span> Parcelle suivie</div>
                <div class="legend-item"><span class="dot-olive"></span> Autres cultures</div>
              </div>

              <div class="map-zoom">
                <button onclick="zoomMap(1.1)" title="Zoomer">+</button>
                <button onclick="zoomMap(0.9)" title="Dézoomer">−</button>
              </div>
            </div>

            <!-- Détails parcelle sélectionnée -->
            <div>
              <div class="parcel-label-tag">PARCELLE SÉLECTIONNÉE</div>
              <h3 class="parcel-title" id="detailName">Parcelle Nord</h3>
              <div class="parcel-meta">
                <span class="badge-pill badge-sand" id="detailCrop">Blé dur</span>
                <span id="detailSpecs">12,4 ha · Sol argilo-limoneux</span>
              </div>

              <div class="ndvi-row">
                <span>Indice de végétation</span>
                <strong id="detailNdvi">0,68</strong>
              </div>
              <div class="progress-track">
                <div class="progress-fill" id="detailNdviBar" style="width: 68%;"></div>
              </div>

              <div class="alert-box">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg>
                <div>
                  <strong id="detailAlertTitle">Vigilance : humidité en baisse</strong>
                  <span id="detailAlertSub">À surveiller avant le prochain semis.</span>
                </div>
              </div>

              <button class="diagnostic-link" onclick="navigateTo('view-parcels', 'Mes parcelles')">
                <span>Voir le diagnostic de la parcelle</span>
                <span>→</span>
              </button>
            </div>
          </div>
        </section>

        <!-- Préparez votre prochaine rotation -->
        <section class="card">
          <div class="rotation-header">
            <div>
              <h2>Préparez votre prochaine rotation</h2>
              <p id="rotationSubtitle">Parcelle Nord · Objectif : économiser l’eau et préserver le sol</p>
            </div>
            <span class="badge-pill badge-olive">Recommandation expliquée</span>
          </div>

          <div class="rotation-body">
            <div class="rotation-steps">
              <div class="step-card">
                <div class="step-year">2026 · EN COURS</div>
                <div class="step-crop" id="rot2026">Blé dur</div>
                <div class="step-type" id="rot2026Type">Céréale</div>
              </div>
              <span class="step-arrow">→</span>
              <div class="step-card recommended">
                <div class="step-year">2027 · RECOMMANDÉ</div>
                <div class="step-crop" id="rot2027">Pois chiche</div>
                <div class="step-type" id="rot2027Type">Légumineuse</div>
              </div>
              <span class="step-arrow">→</span>
              <div class="step-card">
                <div class="step-year">2028 · PROJECTION</div>
                <div class="step-crop" id="rot2028">Orge</div>
                <div class="step-type" id="rot2028Type">Céréale rustique</div>
              </div>
            </div>

            <div class="rotation-impact">
              <div class="impact-stat" id="rotWaterSave">− 18 %</div>
              <div class="impact-desc">de besoins en eau estimés¹</div>
              <div class="impact-check">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#3D6B2C" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                <span>Diversification des cultures</span>
              </div>
            </div>
          </div>

          <div class="rotation-footer">
            <span class="footnote">¹ vs. blé en continu · scénario illustratif</span>
            <button class="btn-primary" onclick="navigateTo('view-simulations', 'Simulations')">
              Comparer les scénarios <span>→</span>
            </button>
          </div>
        </section>

        <!-- Bas de page -->
        <div class="dashboard-disclaimer">
          <div>
            Sources envisagées : NASA POWER · SMAP · MODIS<br>
            Un outil d’accompagnement, en complément de votre expertise agronomique.
          </div>
          <div>Données d’exemple · Aucun flux connecté</div>
        </div>
      </div>

      <!-- COLONNE DROITE : ASSISTANT FIELD SHIFT -->
      <aside class="assistant-column">
        <div class="assistant-intro">
          <h2>La bonne décision commence ici.</h2>
          <p>Votre assistant, à l’écoute de votre terrain.</p>
        </div>

        <div class="chat-widget">
          <div class="chat-header">
            <div class="chat-header-left">
              <div class="chat-bot-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 2L14.5 9.5L22 12L14.5 14.5L12 22L9.5 14.5L2 12L9.5 9.5L12 2Z"/></svg>
              </div>
              <div>
                <h3>Assistant Field Shift</h3>
                <span>Comprendre. Anticiper. Cultiver.</span>
              </div>
            </div>
            <button style="color: #fff; opacity: 0.8;" title="Réinitialiser" onclick="resetChat()">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
          </div>

          <div class="chat-context-bar">
            <div class="chat-context-left">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#1C412B" stroke-width="2"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
              <span id="chatContextLabel">Parcelle Nord · Saison 2027</span>
            </div>
            <span>⌄</span>
          </div>

          <div class="chat-messages" id="chatMessages">
            <div class="chat-date-divider">AUJOURD'HUI · CONVERSATION D'EXEMPLE</div>

            <div class="msg-user-wrap">
              <div class="msg-user">Pourquoi planter du pois chiche après mon blé dur ?</div>
              <div class="msg-meta">Vous · 10:42</div>
            </div>

            <div>
              <div class="msg-ai-label">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L14.5 9.5L22 12L14.5 14.5L12 22L9.5 14.5L2 12L9.5 9.5L12 2Z"/></svg>
                FIELD SHIFT
              </div>
              <p class="msg-ai-text">
                Le pois chiche est une piste adaptée à votre objectif d’économie d’eau.<br>
                Voici pourquoi :
              </p>

              <div class="ai-point">
                <div class="ai-point-num">01</div>
                <div>
                  <strong>Moins de pression sur l’eau</strong>
                  <p>Des besoins généralement plus faibles que ceux du blé, selon les conditions.</p>
                </div>
              </div>

              <div class="ai-point">
                <div class="ai-point-num">02</div>
                <div>
                  <strong>Une rotation plus diversifiée</strong>
                  <p>Une légumineuse rompt la succession de céréales sur votre parcelle.</p>
                </div>
              </div>
            </div>
          </div>

          <div class="chat-footer">
            <div class="verify-box">
              <strong>À vérifier avant de semer</strong>
              <span>Drainage du sol, variété et calendrier local.</span>
            </div>

            <button class="suggestion-chip" id="quickChip">
              Et si la sécheresse se prolonge ? ↗
            </button>

            <form class="chat-input-box" id="chatForm">
              <input type="text" id="chatInput" placeholder="Posez votre question..." autocomplete="off" />
              <button type="submit" class="chat-send-btn" title="Envoyer">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg>
              </button>
            </form>
          </div>
        </div>

        <p class="ai-disclaimer">
          L’IA peut se tromper. Faites valider les décisions importantes par un conseiller agronomique.
        </p>
      </aside>
    </main>

    <!-- ====================================================================
         2. PAGE : MES PARCELLES
         ==================================================================== -->
    <section id="view-parcels" class="app-view">
      <div class="section-header">
        <div>
          <h1>Mes parcelles</h1>
          <p>Gérez le parcellaire du Domaine des Oliviers et consultez l’état hydrique de chaque unité.</p>
        </div>
        <button class="btn-primary" onclick="openModal()">
          <span>+</span> Ajouter une parcelle
        </button>
      </div>

      <div class="filter-bar" id="parcelFilters">
        <button class="filter-pill active" data-filter="all">Toutes les parcelles</button>
        <button class="filter-pill" data-filter="Céréale">Céréales</button>
        <button class="filter-pill" data-filter="Arboriculture">Arboriculture</button>
        <button class="filter-pill" data-filter="Repos">Jachère / Repos</button>
      </div>

      <div class="parcels-grid-list" id="parcelsCardsContainer"></div>
    </section>

    <!-- ====================================================================
         3. PAGE : ROTATIONS
         ==================================================================== -->
    <section id="view-rotations" class="app-view">
      <div class="section-header">
        <div>
          <h1>Planification des rotations</h1>
          <p>Calendrier pluriannuel 2026 – 2028 pour préserver la fertilité et économiser l’eau.</p>
        </div>
      </div>

      <div class="card table-wrapper">
        <table class="data-table">
          <thead>
            <tr>
              <th>Parcelle & Surface</th>
              <th>Type de sol</th>
              <th>2026 (En cours)</th>
              <th>2027 (Recommandé)</th>
              <th>2028 (Projection)</th>
              <th>Économie d'eau</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody id="rotationsTableBody"></tbody>
        </table>
      </div>
    </section>

    <!-- ====================================================================
         4. PAGE : SIMULATIONS
         ==================================================================== -->
    <section id="view-simulations" class="app-view">
      <div class="section-header">
        <div>
          <h1>Simulations climatiques & hydriques</h1>
          <p>Testez la résilience de vos cultures face aux scénarios de sécheresse.</p>
        </div>
      </div>

      <div class="sim-layout">
        <div class="card">
          <h3 style="margin-bottom: 18px;">Paramètres du scénario</h3>
          <div class="form-group">
            <label for="simParcel">Parcelle étudiée</label>
            <select id="simParcel" onchange="updateSimulation()">
              <option value="nord">Parcelle Nord (12,4 ha)</option>
              <option value="sud">Parcelle Sud (15,2 ha)</option>
              <option value="est">Parcelle Est (9,0 ha)</option>
            </select>
          </div>
          <div class="form-group">
            <label for="simCrop">Culture envisagée (2027)</label>
            <select id="simCrop" onchange="updateSimulation()">
              <option value="poischiche">Pois chiche (Recommandé)</option>
              <option value="ble">Blé dur en continu</option>
              <option value="feverole">Féverole d'hiver</option>
              <option value="orge">Orge rustique</option>
            </select>
          </div>
          <div class="slider-group">
            <div class="slider-label">
              <span>Déficit pluviométrique</span>
              <strong id="rainVal">{{ $meteo['precipitation'] ?? '--' }} mm</strong>
            </div>
            <input type="range" id="rainSlider" min="-40" max="20" value="-15" oninput="updateSimulation()">
          </div>
          <div class="slider-group">
            <div class="slider-label">
              <span>Anomalie de température</span>
              <strong id="tempVal">{{ $meteo['temperature'] ?? '--' }} °C</strong>
            </div>
            <input type="range" id="tempSlider" min="0" max="4" step="0.2" value="1.8" oninput="updateSimulation()">
          </div>
        </div>

        <div class="card">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h3>Résultats prévisionnels</h3>
            <span class="badge-pill badge-olive">Scénario calculé</span>
          </div>
          <div class="sim-results-grid">
            <div class="sim-metric-box">
              <span>Besoins en irrigation</span>
              <strong id="simWaterMetric">2 450 m³</strong>
            </div>
            <div class="sim-metric-box">
              <span>Rendement estimé</span>
              <strong id="simYieldMetric">22,5 q/ha</strong>
            </div>
            <div class="sim-metric-box">
              <span>Bilan azoté du sol</span>
              <strong id="simNitrogenMetric" style="color:#36522C;">+35 kg/ha</strong>
            </div>
          </div>
          <div class="alert-box" style="margin-bottom:0;">
            <div>
              <strong>Synthèse agronomique</strong>
              <span>Le choix d’une légumineuse en 2027 limite l’impact du déficit hydrique tout en enrichissant le sol en azote assimilable.</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ====================================================================
         5. PAGE : DONNÉES NASA
         ==================================================================== -->
    <section id="view-nasa" class="app-view">
      <div class="section-header">
        <div>
          <h1>Données d’observation NASA</h1>
          <p>Flux télédétection et agro-climatologie pour Mornag, Tunisie (36.68° N, 10.29° E).</p>
        </div>
      </div>

      <div class="nasa-grid">
        <div class="card">
          <span class="nasa-badge">NASA SMAP</span>
          <h3>Humidité superficielle du sol</h3>
          <p style="color:var(--text-muted); font-size:12.5px; margin:8px 0 14px;">Mesure radiométrique (0–5 cm)</p>
          <div class="kpi-value">0,28 <span>m³/m³</span></div>
          <div class="kpi-sub warning">− 6 points sur 30 jours</div>
        </div>
        <div class="card">
          <span class="nasa-badge">NASA MODIS</span>
          <h3>Indice de végétation (NDVI)</h3>
          <p style="color:var(--text-muted); font-size:12.5px; margin:8px 0 14px;">Capteur Terra/Aqua · Composite 16 jours</p>
          <div class="kpi-value">0,68 <span>NDVI</span></div>
          <div class="kpi-sub">Vigueur végétative modérée</div>
        </div>
        <div class="card">
          <span class="nasa-badge">NASA POWER</span>
          <h3>Température & Évapotranspiration</h3>
          <p style="color:var(--text-muted); font-size:12.5px; margin:8px 0 14px;">Bilan énergétique agro-climatique</p>
          <div class="kpi-value">24,6 <span>°C</span></div>
          <div class="kpi-sub warning">+ 1,8 °C vs. normale saisonnière</div>
        </div>
      </div>

      <div class="card">
        <h3 style="margin-bottom: 6px;">Évolution mensuelle de l’humidité du sol (SMAP %)</h3>
        <p style="color:var(--text-muted); font-size:13px;">Série temporelle sur 6 mois — Domaine des Oliviers</p>
        <div class="bar-chart">
          <div class="bar-col"><div class="bar-fill" style="height: 82%;"></div><span>Juin (41%)</span></div>
          <div class="bar-col"><div class="bar-fill" style="height: 72%;"></div><span>Juil (36%)</span></div>
          <div class="bar-col"><div class="bar-fill" style="height: 64%;"></div><span>Août (32%)</span></div>
          <div class="bar-col"><div class="bar-fill" style="height: 68%;"></div><span>Sept (34%)</span></div>
          <div class="bar-col"><div class="bar-fill" style="height: 62%;"></div><span>Oct (31%)</span></div>
          <div class="bar-col"><div class="bar-fill" style="height: 54%; background:#B45D24;"></div><span>Nov (28%)</span></div>
        </div>
      </div>
    </section>

    <!-- ====================================================================
         6. PAGE : AIDE ET RESSOURCES
         ==================================================================== -->
    <section id="view-help" class="app-view">
      <div class="section-header">
        <div>
          <h1>Aide et ressources</h1>
          <p>Comprendre les indicateurs satellites et les recommandations FieldShift.</p>
        </div>
      </div>
      <div class="card">
        <div class="faq-item">
          <h4>Comment lire l’indice de végétation (NDVI) ?</h4>
          <p>L’indice NDVI mesure la densité et la santé du couvert végétal entre 0 et 1. Entre 0,60 et 0,80, la culture présente une activité photosynthétique soutenue.</p>
        </div>
        <div class="faq-item">
          <h4>Pourquoi alterner blé dur et pois chiche ?</h4>
          <p>Le pois chiche est une légumineuse capable de fixer l’azote de l’air tout en consommant moins d’eau que les céréales d’hiver, préparant idéalement le sol pour la saison suivante.</p>
        </div>
      </div>
    </section>

    <!-- ====================================================================
         7. PAGE : PARAMÈTRES
         ==================================================================== -->
    <section id="view-settings" class="app-view">
      <div class="section-header">
        <div>
          <h1>Paramètres</h1>
          <p>Configuration du Domaine des Oliviers et de votre profil exploitant.</p>
        </div>
        <button class="btn-primary" onclick="alert('Paramètres enregistrés.')">Enregistrer</button>
      </div>
      <div class="settings-grid">
        <div class="card">
          <h3 style="margin-bottom: 16px;">Informations de l’exploitation</h3>
          <div class="form-group">
            <label>Exploitant</label>
            <input type="text" value="Amine Ben Ali">
          </div>
          <div class="form-group">
            <label>Domaine</label>
            <input type="text" value="Domaine des Oliviers">
          </div>
          <div class="form-group">
            <label>Localisation</label>
            <input type="text" value="Mornag, Tunisie">
          </div>
        </div>
        <div class="card">
          <h3 style="margin-bottom: 16px;">Préférences de suivi</h3>
          <div class="form-group">
            <label>Seuil d'alerte humidité (%)</label>
            <input type="number" value="30">
          </div>
          <div class="form-group">
            <label>Unité de surface</label>
            <select><option>Hectares (ha)</option></select>
          </div>
        </div>
      </div>
    </section>
  </div>

  <!-- ======================================================================
       MODALE : AJOUTER UNE PARCELLE
       ====================================================================== -->
 <<!-- ======================================================================
       MODALE : AJOUTER / MODIFIER UNE PARCELLE
       ====================================================================== -->
  <div class="modal-backdrop" id="parcelModal">
    <div class="modal-card">
      <h3 id="parcelModalTitle">Ajouter une parcelle</h3>

      <div id="parcelFeedback" style="display:none; padding:10px 14px; border-radius:8px; margin-bottom:14px; font-size:13.5px; font-weight:500;"></div>

      <form id="addParcelForm">
        @csrf
        <input type="hidden" id="editParcelId" value="" />
        <div class="form-group">
          <label for="newParcelName">Nom de la parcelle</label>
          <input type="text" id="newParcelName" name="nom" placeholder="Ex : Parcelle des Coteaux" required />
        </div>
        <div class="form-group">
          <label for="newParcelArea">Surface (ha)</label>
          <input type="number" step="0.1" id="newParcelArea" name="superficie" placeholder="Ex : 8.5" required />
        </div>
        <div class="form-group">
          <label for="newParcelCrop">Culture en cours</label>
          <select id="newParcelCrop" name="culture">
            <option value="Blé dur">Blé dur</option>
            <option value="Oliviers">Oliviers</option>
            <option value="Orge">Orge</option>
            <option value="Pois chiche">Pois chiche</option>
          </select>
        </div>
        <div class="form-group">
          <label for="newParcelSoil">Type de sol</label>
          <select id="newParcelSoil" name="type_sol">
            <option value="Argilo-limoneux">Argilo-limoneux</option>
            <option value="Sablo-limoneux">Sablo-limoneux</option>
            <option value="Calcaire">Calcaire</option>
            <option value="Argileux">Argileux</option>
          </select>
        </div>
        <div class="modal-actions">
          <button type="button" class="btn-secondary" onclick="closeParcelModal()">Annuler</button>
          <button type="submit" id="saveParcelBtn" class="btn-primary">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    window.fieldShiftMeteo = @json($meteo ?? []);
    window.fieldShiftMongoParcelles = @json($parcelles ?? []);
    window.fieldShiftChatHistory = @json($chatHistory ?? []);

    function getMongoId(p) {
      if (!p) return '';
      if (typeof p._id === 'object' && p._id.$oid) return p._id.$oid;
      return p._id || p.id || '';
    }

    // Données des 4 parcelles de référence pour la carte schématique
    const baseParcelsMap = {
      nord:  { nom: 'Parcelle Nord',  superficie: '12,4', culture: 'Blé dur' },
      sud:   { nom: 'Parcelle Sud',   superficie: '15,2', culture: 'Oliviers' },
      est:   { nom: 'Parcelle Est',   superficie: '9,0',  culture: 'Orge' },
      ouest: { nom: 'Parcelle Ouest', superficie: '6,2',  culture: 'Jachère' }
    };

    // Met à jour dynamiquement l'infobulle et la surbrillance de la carte
    function updateSchematicMap(selectedValue) {
      let info = baseParcelsMap[selectedValue];

      if (!info && selectedValue && selectedValue.startsWith('mongo_')) {
        const id = selectedValue.replace('mongo_', '');
        const p = (window.fieldShiftMongoParcelles || []).find(item => getMongoId(item) === id);
        if (p) {
          info = {
            nom: p.nom,
            superficie: parseFloat(p.superficie || 0).toFixed(1).replace('.', ','),
            culture: p.culture
          };
        }
      }

      if (!info) return;

      const titleEl = document.getElementById('mapTooltipTitle') || document.querySelector('.map-tooltip strong, .parcel-label strong');
      const metaEl  = document.getElementById('mapTooltipMeta')  || document.querySelector('.map-tooltip span, .parcel-label span');

      if (titleEl) titleEl.textContent = info.nom;
      if (metaEl)  metaEl.textContent  = `${info.superficie} ha · ${info.culture}`;

      const svg = document.querySelector('#view-overview svg');
      if (svg) {
        svg.querySelectorAll('polygon, path[data-parcel]').forEach(shape => {
          const isSelected = shape.dataset.parcel === selectedValue;
          shape.style.fill = isSelected ? '#4E733D' : '#B7C694';
          shape.style.transition = 'fill 0.25s ease';
        });
      }
    }
    // Active les boutons "Voir le diagnostic de la parcelle" et "Comparer les scénarios"
    function bindDashboardActionButtons() {
      const allClickables = document.querySelectorAll('#view-overview a, #view-overview button');

      allClickables.forEach(el => {
        const text = (el.textContent || '').trim().toLowerCase();

        // 1. Bouton "Comparer les scénarios →" -> ouvre Simulations sur la parcelle active
        if (text.includes('comparer les scénarios')) {
          el.addEventListener('click', function (e) {
            e.preventDefault();
            const currentParcel = document.getElementById('parcelSelector')?.value;

            if (typeof navigateTo === 'function') {
              navigateTo('view-simulations', 'Simulations');
            } else {
              document.querySelector('[data-target="view-simulations"]')?.click();
            }

            // Pré-sélectionne la même parcelle dans le simulateur
            const simSelect = document.getElementById('simParcel');
            if (simSelect && currentParcel) {
              simSelect.value = currentParcel;
              simSelect.dispatchEvent(new Event('change'));
            }
          });
        }

        // 2. Lien "Voir le diagnostic de la parcelle →" -> ouvre Mes parcelles
        if (text.includes('voir le diagnostic')) {
          el.addEventListener('click', function (e) {
            e.preventDefault();
            if (typeof navigateTo === 'function') {
              navigateTo('view-parcels', 'Mes parcelles');
            } else {
              document.querySelector('[data-target="view-parcels"]')?.click();
            }
          });
        }
      });
    }

    // Génère dynamiquement des zones sur la carte SVG pour les parcelles MongoDB Atlas
    function renderMongoPolygonsOnMap() {
      const svg = document.querySelector('#view-overview svg');
      if (!svg) return;

      svg.querySelectorAll('[data-mongo-shape="true"]').forEach(el => el.remove());

      (window.fieldShiftMongoParcelles || []).forEach((p, index) => {
        const id = 'mongo_' + getMongoId(p);
        const offsetX = 20 + (index * 65);
        const poly = document.createElementNS('http://www.w3.org/2000/svg', 'polygon');
        poly.setAttribute('points', `${offsetX},20 ${offsetX + 55},15 ${offsetX + 55},65 ${offsetX},70`);
        poly.setAttribute('data-parcel', id);
        poly.setAttribute('data-mongo-shape', 'true');
        poly.style.fill = '#B7C694';
        poly.style.stroke = '#FFFFFF';
        poly.style.strokeWidth = '2';
        poly.style.cursor = 'pointer';

        poly.addEventListener('click', () => {
          const selector = document.getElementById('parcelSelector');
          if (selector) {
            selector.value = id;
            selector.dispatchEvent(new Event('change'));
          }
          updateSchematicMap(id);
        });

        svg.appendChild(poly);
      });
    }

    function syncMongoKpis() {
      const baseSurface = 42.8;
      const baseCount = 4;
      const list = window.fieldShiftMongoParcelles || [];
      const mongoSurface = list.reduce((sum, p) => sum + parseFloat(p.superficie || 0), 0);
      const totalSurface = baseSurface + mongoSurface;
      const totalCount = baseCount + list.length;

      const kpiSurfaceEl = document.getElementById('kpiSurface');
      const kpiCountEl = document.getElementById('kpiParcelCount');

      if (kpiSurfaceEl) {
        kpiSurfaceEl.innerHTML = totalSurface.toFixed(1).replace('.', ',') + ' <span>ha</span>';
      }
      if (kpiCountEl) {
        kpiCountEl.textContent = totalCount + ' parcelles enregistrées';
      }
    }

    function syncParcelSelector() {
      const selectorEl = document.getElementById('parcelSelector');
      if (!selectorEl) return;

      selectorEl.querySelectorAll('option[data-mongo="true"]').forEach(opt => opt.remove());

      (window.fieldShiftMongoParcelles || []).forEach(p => {
        const id = getMongoId(p);
        const opt = document.createElement('option');
        opt.value = 'mongo_' + id;
        opt.dataset.mongo = 'true';
        opt.textContent = `${p.nom} — ${p.culture} (${parseFloat(p.superficie).toFixed(1).replace('.', ',')} ha)`;
        selectorEl.appendChild(opt);
      });
    }

    function renderMongoParcelCards() {
      const container = document.getElementById('parcelsCardsContainer');
      if (!container) return;

      container.querySelectorAll('.mongo-parcel-card').forEach(el => el.remove());

      (window.fieldShiftMongoParcelles || []).forEach(p => {
        const id = getMongoId(p);
        const surface = parseFloat(p.superficie || 0).toFixed(1).replace('.', ',');
        const soil = p.type_sol || 'Argilo-limoneux';
        const card = document.createElement('div');
        card.className = 'card mongo-parcel-card';
        card.innerHTML = `
          <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:10px;">
            <div>
              <h3 style="margin:0 0 4px 0;">${p.nom}</h3>
              <span style="font-size:12.5px; color:var(--text-muted);">${surface} ha · ${soil}</span>
            </div>
            <span class="badge-pill badge-sand">${p.culture}</span>
          </div>
          <div style="display:flex; gap:8px; margin-top:14px; padding-top:12px; border-top:1px solid rgba(0,0,0,0.06);">
            <button type="button" class="btn-secondary" style="padding:6px 12px; font-size:12.5px;" onclick="openEditParcelModal('${id}')">
              Modifier
            </button>
            <button type="button" class="btn-secondary" style="padding:6px 12px; font-size:12.5px; color:#A50E0E; border-color:#F6AEA9;" onclick="deleteMongoParcel('${id}', '${p.nom.replace(/'/g, "\\'")}')">
              Supprimer
            </button>
          </div>
        `;
        container.prepend(card);
      });
    }

    function getRotationRecommendation(culture2026) {
      const c = (culture2026 || '').toLowerCase();
      if (c.includes('blé')) return { y2027: 'Pois chiche', y2028: 'Orge', water: '− 18 %' };
      if (c.includes('orge')) return { y2027: 'Féverole', y2028: 'Blé dur', water: '− 16 %' };
      if (c.includes('pois')) return { y2027: 'Blé dur', y2028: 'Orge', water: '− 12 %' };
      return { y2027: 'Couvert légumineuse', y2028: 'Maintien', water: '− 15 %' };
    }

    function syncRotationsTable() {
      const tbody = document.getElementById('rotationsTableBody');
      if (!tbody) return;

      tbody.querySelectorAll('tr[data-mongo="true"]').forEach(tr => tr.remove());

      (window.fieldShiftMongoParcelles || []).forEach(p => {
        const surface = parseFloat(p.superficie || 0).toFixed(1).replace('.', ',');
        const rec = getRotationRecommendation(p.culture);

        const tr = document.createElement('tr');
        tr.dataset.mongo = 'true';
        tr.innerHTML = `
          <td><strong>${p.nom}</strong><br><span style="font-size:12px; color:var(--text-muted);">${surface} ha · Atlas</span></td>
          <td>${p.type_sol || 'Argilo-limoneux'}</td>
          <td><span class="badge-pill badge-sand">${p.culture}</span></td>
          <td><span class="badge-pill badge-olive">${rec.y2027}</span></td>
          <td>${rec.y2028}</td>
          <td><strong style="color:#36522C;">${rec.water}</strong></td>
          <td>
            <button type="button" class="btn-secondary" style="padding:5px 10px; font-size:12px;" onclick="navigateTo('view-simulations', 'Simulations')">
              Simuler →
            </button>
          </td>
        `;
        tbody.prepend(tr);
      });
    }

    function syncSimulationsSelect() {
      const simSelect = document.getElementById('simParcel');
      if (!simSelect) return;

      simSelect.querySelectorAll('option[data-mongo="true"]').forEach(opt => opt.remove());

      (window.fieldShiftMongoParcelles || []).forEach(p => {
        const id = getMongoId(p);
        const surface = parseFloat(p.superficie || 0).toFixed(1).replace('.', ',');
        const opt = document.createElement('option');
        opt.value = 'mongo_' + id;
        opt.dataset.mongo = 'true';
        opt.textContent = `${p.nom} (${surface} ha)`;
        simSelect.appendChild(opt);
      });
    }

    function syncAllMongoUI() {
      syncMongoKpis();
      syncParcelSelector();
      renderMongoParcelCards();
      syncRotationsTable();
      syncSimulationsSelect();
      renderMongoPolygonsOnMap();
    }

    window.openEditParcelModal = function (id) {
      const p = (window.fieldShiftMongoParcelles || []).find(item => getMongoId(item) === id);
      if (!p) return;

      document.getElementById('parcelModalTitle').textContent = 'Modifier la parcelle';
      document.getElementById('editParcelId').value = id;
      document.getElementById('newParcelName').value = p.nom;
      document.getElementById('newParcelArea').value = p.superficie;
      document.getElementById('newParcelCrop').value = p.culture;
      if (document.getElementById('newParcelSoil')) {
        document.getElementById('newParcelSoil').value = p.type_sol || 'Argilo-limoneux';
      }
      document.getElementById('parcelFeedback').style.display = 'none';

      if (typeof openModal === 'function') openModal();
    };

    window.closeParcelModal = function () {
      document.getElementById('parcelModalTitle').textContent = 'Ajouter une parcelle';
      document.getElementById('editParcelId').value = '';
      document.getElementById('addParcelForm').reset();
      document.getElementById('parcelFeedback').style.display = 'none';
      if (typeof closeModal === 'function') closeModal();
    };

    window.deleteMongoParcel = async function (id, nom) {
      if (!confirm(`Supprimer définitivement la parcelle « ${nom} » de MongoDB Atlas ?`)) return;

      try {
        const response = await fetch(`/parcelles/${id}`, {
          method: 'DELETE',
          headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          }
        });

        const data = await response.json();
        if (response.ok && data.success) {
          window.fieldShiftMongoParcelles = window.fieldShiftMongoParcelles.filter(item => getMongoId(item) !== id);
          syncAllMongoUI();
        } else {
          alert(data.message || 'Impossible de supprimer cette parcelle.');
        }
      } catch (err) {
        alert('Erreur de connexion au serveur Laravel.');
      }
    };

    window.addEventListener('DOMContentLoaded', () => {
      syncAllMongoUI();
      bindDashboardActionButtons();

      // Écoute le changement dans le menu déroulant des parcelles
      document.getElementById('parcelSelector')?.addEventListener('change', function () {
        updateSchematicMap(this.value);
      });

      const filterBar = document.getElementById('parcelFilters');
      if (filterBar) {
        filterBar.addEventListener('click', () => setTimeout(renderMongoParcelCards, 20));
      }

      const chatBox = document.getElementById('chatMessages');
      if (chatBox && Array.isArray(window.fieldShiftChatHistory) && window.fieldShiftChatHistory.length > 0) {
        window.fieldShiftChatHistory.forEach(msg => {
          if (msg.role === 'user') {
            const wrap = document.createElement('div');
            wrap.className = 'msg-user-wrap';
            wrap.innerHTML = `<div class="msg-user">${msg.content}</div><div class="msg-meta">Vous · Historique</div>`;
            chatBox.appendChild(wrap);
          } else {
            const aiDiv = document.createElement('div');
            aiDiv.innerHTML = `<div class="msg-ai-label">FIELD SHIFT</div><p class="msg-ai-text">${msg.content.replace(/\n/g, '<br>')}</p>`;
            chatBox.appendChild(aiDiv);
          }
        });
        chatBox.scrollTop = chatBox.scrollHeight;
      }
    });

    document.getElementById('addParcelForm').addEventListener('submit', async function (e) {
      e.preventDefault();
      e.stopImmediatePropagation();

      const btn = document.getElementById('saveParcelBtn');
      const feedback = document.getElementById('parcelFeedback');
      const editId = document.getElementById('editParcelId')?.value || '';
      const isEdit = Boolean(editId);

      const payload = {
        nom: document.getElementById('newParcelName').value.trim(),
        superficie: parseFloat(document.getElementById('newParcelArea').value),
        culture: document.getElementById('newParcelCrop').value,
        type_sol: document.getElementById('newParcelSoil')?.value || 'Argilo-limoneux'
      };

      btn.disabled = true;
      btn.textContent = isEdit ? 'Mise à jour...' : 'Enregistrement...';
      feedback.style.display = 'none';

      try {
        const url = isEdit ? `/parcelles/${editId}` : "{{ route('parcelles.store') }}";
        const method = isEdit ? 'PUT' : 'POST';

        const response = await fetch(url, {
          method: method,
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          },
          body: JSON.stringify(payload)
        });

        const data = await response.json();

        if (response.ok && data.success) {
          if (isEdit) {
            const idx = window.fieldShiftMongoParcelles.findIndex(item => getMongoId(item) === editId);
            if (idx !== -1) window.fieldShiftMongoParcelles[idx] = data.parcelle;
          } else {
            window.fieldShiftMongoParcelles.unshift(data.parcelle);
          }

          syncAllMongoUI();

          feedback.style.display = 'block';
          feedback.style.backgroundColor = '#E6F4EA';
          feedback.style.color = '#1E4620';
          feedback.style.border = '1px solid #A8DAB5';
          feedback.textContent = '✓ ' + data.message;

          setTimeout(() => {
            closeParcelModal();
          }, 1200);
        } else {
          const errorMsg = data.message || (data.errors ? Object.values(data.errors).flat().join(' ') : 'Erreur de validation.');
          feedback.style.display = 'block';
          feedback.style.backgroundColor = '#FCE8E6';
          feedback.style.color = '#A50E0E';
          feedback.style.border = '1px solid #F6AEA9';
          feedback.textContent = '✕ ' + errorMsg;
        }
      } catch (err) {
        feedback.style.display = 'block';
        feedback.style.backgroundColor = '#FCE8E6';
        feedback.style.color = '#A50E0E';
        feedback.textContent = '✕ Impossible de joindre le serveur Laravel.';
      } finally {
        btn.disabled = false;
        btn.textContent = 'Enregistrer';
      }
    }, true);
  </script>

  <script src="{{ asset('app.js') }}"></script>
</body>

</html>