<!-- component-a partial -->
<div class="report-hero hero-comp-a">
    <div class="hero-badge-analytical">Component A · Sub-components A1, A2, A3</div>
    <h1>Watershed &amp; <em>Ecosystems</em> Management</h1>
    <p>Strategic watershed planning, irrigation development, ecosystem restoration and protected area
        management across participating states.</p>
    <div class="hero-stats">
        <div class="hstat">
            <div class="hstat-num" data-count="11">0</div>
            <div class="hstat-label">Tasks Achieved</div>
        </div>
        <div class="hstat">
            <div class="hstat-num" data-count="5">0</div>
            <div class="hstat-label">Ongoing</div>
        </div>
        <div class="hstat">
            <div class="hstat-num" data-count="60">0</div>
            <div class="hstat-label">Tubewells Installed</div>
        </div>
        <div class="hstat">
            <div class="hstat-num" data-count="30">0</div>
            <div class="hstat-label">Forest Guards Trained</div>
        </div>
    </div>
</div>

<section class="report-section section-dark">
    <div class="section-label-analytical">Impact by Numbers</div>
    <div class="section-title-analytical" style="color:#ffffff">Component A — Key Metrics</div>
    <div class="metrics-grid">
        <div class="metric-card report-fade-in">
            <div class="metric-icon">🗺️</div>
            <div class="metric-num" data-count="11">0</div>
            <div class="metric-desc">CMPs developed; 1 cleared by the Bank (Gwagwalada/Pandagi &amp; Rafin Zurfi)</div>
        </div>
        <div class="metric-card report-fade-in">
            <div class="metric-icon">👥</div>
            <div class="metric-num" data-count="65">0</div>
            <div class="metric-desc">Communities engaged via SDAs of FCT and Local Government Implementation Committees
            </div>
        </div>
        <div class="metric-card report-fade-in">
            <div class="metric-icon">💧</div>
            <div class="metric-num" data-count="60">0</div>
            <div class="metric-desc">Tubewells installed across 7 communities with solar-powered pumping systems</div>
        </div>
        <div class="metric-card report-fade-in">
            <div class="metric-icon">🌿</div>
            <div class="metric-num" data-count="47">0</div>
            <div class="metric-desc">CIGs with 577 individual farmers receiving irrigation support</div>
        </div>
        <div class="metric-card report-fade-in">
            <div class="metric-icon">🌳</div>
            <div class="metric-num" data-count="30">0</div>
            <div class="metric-desc">Forest Guards trained with NPS; equipped with motorcycles and field equipment</div>
        </div>
        <div class="metric-card report-fade-in">
            <div class="metric-icon">🏕️</div>
            <div class="metric-num" data-count="3">0</div>
            <div class="metric-desc">Institutions strengthened: Yankari Games Reserve, Jos Wildlife Park, NPS</div>
        </div>
        <div class="metric-card report-fade-in">
            <div class="metric-icon">🌾</div>
            <div class="metric-num" data-count="3">0</div>
            <div class="metric-desc">Communities with capacity building: Pukafa, Ike, and Tekpese</div>
        </div>
        <div class="metric-card report-fade-in">
            <div class="metric-icon">🌲</div>
            <div class="metric-num" data-count="4">0</div>
            <div class="metric-desc">Forest sites enriched: Buga, Kuje, Gwagwa, and Ushafa</div>
        </div>
    </div>
</section>

<section class="report-section section-alt">
    <div class="section-label-analytical">Gallery</div>
    <div class="section-title-analytical">Component A — Photo Gallery</div>
    <div class="gallery-grid-component"
        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 18px;">
        @forelse($componentA as $gallery)
            <x-analytical.component-a-gallery :gallery="$gallery" />
        @empty
            <div class="text-center col-12" style="padding: 40px 0;">No images available for Component A.</div>
        @endforelse
    </div>
</section>

<section class="report-section section-alt">
    <div class="section-label-analytical">A1 · Strategic Watershed Management</div>
    <div class="report-sub-heading sub-a1" style="margin-bottom:14px;">A1 Activities</div>
    <div class="pill-grid">
        <div class="report-pill pill-achieved"><span class="pill-dot"></span>Watershed Boundaries Identified</div>
        <div class="report-pill pill-achieved"><span class="pill-dot"></span>Stakeholder Engagement — 65 Communities
        </div>
        <div class="report-pill pill-achieved"><span class="pill-dot"></span>Field Trip to SCL (Regenerative
            Agriculture)</div>
        <div class="report-pill pill-achieved"><span class="pill-dot"></span>Prioritization Workshop Held</div>
        <div class="report-pill pill-ongoing"><span class="pill-dot"></span>11 CMPs Developed — 1 Cleared, 10 Pending
        </div>
        <div class="report-pill pill-ongoing"><span class="pill-dot"></span>Watershed Plan Appraisal &amp; Validation
        </div>
        <div class="report-pill pill-ongoing"><span class="pill-dot"></span>Capacity Building — 3 Communities</div>
    </div>
</section>

<section class="report-section">
    <div class="report-sub-heading sub-a2" style="margin-bottom:14px;">A2 — Watershed Infrastructure Activities</div>
    <div class="pill-grid">
        <div class="report-pill pill-achieved"><span class="pill-dot"></span>Irrigation Dev — 47 CIGs + 577 Farmers
        </div>
        <div class="report-pill pill-achieved"><span class="pill-dot"></span>Community Erosion Sensitization</div>
        <div class="report-pill pill-achieved"><span class="pill-dot"></span>Rangeland &amp; Fodder Management (Kebbi)
        </div>
        <div class="report-pill pill-ongoing"><span class="pill-dot"></span>Sand Dune Stabilization &amp; Nurseries
        </div>
        <div class="report-pill pill-pending"><span class="pill-dot"></span>Catchment Mgmt — Sedimentation Reduction
        </div>
        <div class="report-pill pill-pending"><span class="pill-dot"></span>Small Storage System Construction</div>
        <div class="report-pill pill-pending"><span class="pill-dot"></span>Flood Control — Gwagwalada Procurement
        </div>
    </div>
</section>

<section class="report-section section-alt">
    <div class="report-sub-heading sub-a3" style="margin-bottom:14px;">A3 — Ecosystem Restoration Activities</div>
    <div class="pill-grid">
        <div class="report-pill pill-achieved"><span class="pill-dot"></span>Forest Management — Buga, Kuje, Gwagwa,
            Ushafa</div>
        <div class="report-pill pill-achieved"><span class="pill-dot"></span>Protected Area Management — 30 Guards
            Trained</div>
        <div class="report-pill pill-achieved"><span class="pill-dot"></span>Yankari, Jos Wildlife &amp; NPS
            Strengthened</div>
        <div class="report-pill pill-ongoing"><span class="pill-dot"></span>Nguru Wetland Rehabilitation (Typha
            Removal)</div>
        <div class="report-pill pill-ongoing"><span class="pill-dot"></span>Oases Restoration — Yobe State</div>
    </div>
</section>

<div class="report-page-nav">
    <a class="report-page-nav-btn prev" href="{{ route('project-components') }}">↑ Back to Overview</a>
    <div class="report-page-nav-center">Watershed Management</div>
    <a class="report-page-nav-btn next-b" href="{{ route('component-b') }}">Continue to Component B ↓</a>
</div>
