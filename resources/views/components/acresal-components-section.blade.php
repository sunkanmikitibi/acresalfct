{{-- ========================
      ACReSAL Components Section
    =========================== --}}
<section class="acresal-components-section overflow-hidden">
    <div class="row g-0">

        {{-- ── Left Panel ── --}}
        <div class="col-12 col-lg-6" style="background: #0d2b2b; padding: 70px 60px 60px;">

            {{-- Icon --}}
            <div class="mb-4">
                <i class="fas fa-th-large" style="font-size:1.6rem; color:#2ba888;"></i>
            </div>

            {{-- Heading --}}
            <h2
                style="color:#ffffff; font-size:2.4rem; font-weight:800;
                        letter-spacing:1px; text-transform:uppercase; margin-bottom:1rem;">
                ACReSAL Components
            </h2>
            <p style="color:#a8c5b5; font-size:.97rem; max-width:440px; margin-bottom:2.5rem; line-height:1.7;">
                The ACReSAL project is a multi-sectoral and multi-institutional scheme,
                covering Environment, Agriculture and Water.
            </p>

            {{-- Accordion --}}
            <div class="accordion acresal-accordion" id="componentsAccordion">

                {{-- Component A --}}
                <div class="accordion-item"
                    style="border:none; border-bottom:1px solid rgba(255,255,255,.12); background:transparent;">
                    <h2 class="accordion-header" id="headingA">
                        <button class="accordion-button collapsed acresal-acc-btn" type="button"
                            data-bs-toggle="collapse" data-bs-target="#collapseA" aria-expanded="false"
                            aria-controls="collapseA">
                            <span class="acc-number">1</span>
                            Component A: Dryland Management
                        </button>
                    </h2>
                    <div id="collapseA" class="accordion-collapse collapse show" aria-labelledby="headingA"
                        data-bs-parent="#componentsAccordion">
                        <div class="accordion-body acresal-acc-body">
                            Strategic Watershed Planning &bull; Landscape Investments &bull; Special Ecosystems
                        </div>
                    </div>
                </div>

                {{-- Component B --}}
                <div class="accordion-item"
                    style="border:none; border-bottom:1px solid rgba(255,255,255,.12); background:transparent;">
                    <h2 class="accordion-header" id="headingB">
                        <button class="accordion-button collapsed acresal-acc-btn" type="button"
                            data-bs-toggle="collapse" data-bs-target="#collapseB" aria-expanded="false"
                            aria-controls="collapseB">
                            <span class="acc-number">2</span>
                            Component B: Community Climate Resilience
                        </button>
                    </h2>
                    <div id="collapseB" class="accordion-collapse collapse" aria-labelledby="headingB"
                        data-bs-parent="#componentsAccordion">
                        <div class="accordion-body acresal-acc-body">
                            Community‑led adaptation &bull; Climate‑smart agriculture &bull;
                            Livelihood diversification for vulnerable groups.
                        </div>
                    </div>
                </div>

                {{-- Component C --}}
                <div class="accordion-item"
                    style="border:none; border-bottom:1px solid rgba(255,255,255,.12); background:transparent;">
                    <h2 class="accordion-header" id="headingC">
                        <button class="accordion-button collapsed acresal-acc-btn" type="button"
                            data-bs-toggle="collapse" data-bs-target="#collapseC" aria-expanded="false"
                            aria-controls="collapseC">
                            <span class="acc-number">3</span>
                            Component C: Institutional Strengthening and Project Management
                        </button>
                    </h2>
                    <div id="collapseC" class="accordion-collapse collapse" aria-labelledby="headingC"
                        data-bs-parent="#componentsAccordion">
                        <div class="accordion-body acresal-acc-body">
                            Capacity building &bull; Monitoring &amp; evaluation &bull;
                            Coordination across MDAs and World Bank reporting.
                        </div>
                    </div>
                </div>

                {{-- Component D --}}
                <div class="accordion-item" style="border:none; background:transparent;">
                    <h2 class="accordion-header" id="headingD">
                        <button class="accordion-button collapsed acresal-acc-btn" type="button"
                            data-bs-toggle="collapse" data-bs-target="#collapseD" aria-expanded="false"
                            aria-controls="collapseD">
                            <span class="acc-number">4</span>
                            Component D: Contingent Emergency Response
                        </button>
                    </h2>
                    <div id="collapseD" class="accordion-collapse collapse" aria-labelledby="headingD"
                        data-bs-parent="#componentsAccordion">
                        <div class="accordion-body acresal-acc-body">
                            Rapid‑response funding &bull; Disaster risk reduction &bull;
                            Emergency rehabilitation of affected landscapes.
                        </div>
                    </div>
                </div>

            </div>{{-- /.accordion --}}

            {{-- Read all button --}}
            <div class="mt-4">
                <a href="#" class="btn"
                    style="background:#2ba888; color:#fff; border-radius:4px;
                          padding: 10px 30px; font-weight:600; font-size:.9rem;">
                    Read all
                </a>
            </div>
        </div>{{-- /.col left --}}

        {{-- ── Right Panel – Image ── --}}
        <div class="col-12 col-lg-6 d-none d-lg-block" style="min-height:520px;">
            <img src="{{ asset('images/acresal.jpg') }}" alt="ACReSAL landscape"
                style="width:100%; height:100%; object-fit:cover; display:block;">
        </div>

    </div>{{-- /.row --}}
</section>{{-- /.acresal-components-section --}}
