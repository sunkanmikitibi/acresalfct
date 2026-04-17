<!-- component-c partial -->
<div class="report-hero hero-comp-c">
    <div class="hero-badge-analytical">Component C · Sub-components C1, C2</div>
    <h1>Institutional Capacity &amp; <em>Project Coordination</em></h1>
    <p>Digital infrastructure, geospatial laboratories, M&amp;E systems, policy development, and full PMU
        operations building the institutional backbone for sustained impact.</p>
    <div class="hero-stats">
        <div class="hstat">
            <div class="hstat-num" data-count="8">0</div>
            <div class="hstat-label">Tasks Achieved</div>
        </div>
        <div class="hstat">
            <div class="hstat-num" data-count="3">0</div>
            <div class="hstat-label">Ongoing</div>
        </div>
        <div class="hstat">
            <div class="hstat-num" data-count="3">0</div>
            <div class="hstat-label">Federal Ministries</div>
        </div>
        <div class="hstat">
            <div class="hstat-num" data-count="1">0</div>
            <div class="hstat-label">Geospatial Lab (NASRDA)</div>
        </div>
    </div>
</div>

<section class="report-section section-dark">
    <div class="section-label-analytical">Impact by Numbers</div>
    <div class="section-title-analytical" style="color:#ffffff">Component C — Key Metrics</div>
    <div class="metrics-grid">
        <div class="metric-card report-fade-in">
            <div class="metric-icon">🛰️</div>
            <div class="metric-num blue" data-count="1">0</div>
            <div class="metric-desc">Geospatial lab at NASRDA with drones, advanced computing &amp; renewable power
            </div>
        </div>
        <div class="metric-card report-fade-in">
            <div class="metric-icon">🖥️</div>
            <div class="metric-num blue" data-count="3">0</div>
            <div class="metric-desc">Federal Ministries with cloud analytics, dashboards &amp; virtual learning
                platforms</div>
        </div>
        <div class="metric-card report-fade-in">
            <div class="metric-icon">🏢</div>
            <div class="metric-num blue" data-count="1">0</div>
            <div class="metric-desc">FCT Cooperative Dept. fully digitalised with laptops and IT infrastructure</div>
        </div>
        <div class="metric-card report-fade-in">
            <div class="metric-icon">⚙️</div>
            <div class="metric-num blue" data-count="1">0</div>
            <div class="metric-desc">MIS system — offline &amp; online data entry, continuous tracking across all states
            </div>
        </div>
        <div class="metric-card report-fade-in">
            <div class="metric-icon">🤝</div>
            <div class="metric-num blue" data-count="1">0</div>
            <div class="metric-desc">All PMUs fully functional, contributing to PDO in all participating states</div>
        </div>
        <div class="metric-card report-fade-in">
            <div class="metric-icon">📜</div>
            <div class="metric-num blue" data-count="2">0</div>
            <div class="metric-desc">Policies under development — FCT Agricultural Policy &amp; New Forest Policy</div>
        </div>
    </div>
</section>

<section class="report-section section-alt">
    <div class="section-label-analytical">Gallery</div>
    <div class="section-title-analytical">Component C — Photo Gallery</div>
    <div class="gallery-grid-component"
        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 18px;">
        @forelse($componentC as $gallery)
            <x-analytical.component-c-gallery :gallery="$gallery" />
        @empty
            <div class="text-center col-12" style="padding: 40px 0;">No images available for Component C.</div>
        @endforelse
    </div>
</section>

<section class="report-section section-alt">
    <div>
        <div class="report-sub-heading sub-c1">C1 · Institutional Infrastructure &amp; Policy</div>
        <div class="pill-grid">
            <div class="report-pill pill-achieved"><span class="pill-dot"></span>Monitoring Infrastructure In Place
            </div>
            <div class="report-pill pill-achieved"><span class="pill-dot"></span>FCT Cooperative Dept. Digitalised</div>
            <div class="report-pill pill-achieved"><span class="pill-dot"></span>NASRDA Geospatial Lab Established</div>
            <div class="report-pill pill-achieved"><span class="pill-dot"></span>Cloud Analytics &amp; e-Dashboard
                Deployed</div>
            <div class="report-pill pill-achieved"><span class="pill-dot"></span>Capacity Building in All Participating
                States</div>
            <div class="report-pill pill-ongoing"><span class="pill-dot"></span>FCT Agric &amp; Forest Policy
                Development</div>
        </div>
    </div>
    <div>
        <div class="report-sub-heading sub-c2">C2 · Project Management &amp; Coordination</div>
        <div class="pill-grid">
            <div class="report-pill pill-achieved"><span class="pill-dot"></span>All PMUs Fully Functional</div>
            <div class="report-pill pill-achieved"><span class="pill-dot"></span>Procurement &amp; FM Oversight Achieved
            </div>
            <div class="report-pill pill-achieved"><span class="pill-dot"></span>Reporting to Stakeholders Completed
            </div>
            <div class="report-pill pill-ongoing"><span class="pill-dot"></span>M&amp;E System — Continuous Tracking
            </div>
            <div class="report-pill pill-ongoing"><span class="pill-dot"></span>Social Media &amp; TV/Radio Outreach
            </div>
        </div>
    </div>
</section>

<div class="report-page-nav">
    <a class="report-page-nav-btn prev" href="{{ route('component-b') }}">↑ Back to Component B</a>
    <div class="report-page-nav-center">Institutional Capacity</div>
    <a class="report-page-nav-btn next-gg" href="{{ route('project-gaps') }}">Continue to Gaps &amp; Guidance ↓</a>
</div>
