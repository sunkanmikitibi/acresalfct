<x-site-layout>
    <!-- ========================
       page title
    =========================== -->
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
        <div class="bg-img"><img src="{{ asset('images/560.jpg') }}" alt="background"></div>
        <div class="container">
            <div class="row">
                <div class="col-12 col-xl-6 offset-xl-3">
                    <h1 class="pagetitle-heading">Frequently Asked Questions</h1>
                    <p class="pagetitle-desc">Find answers to common questions about the ACReSAL project and our
                        activities in the FCT.</p>
                    <nav>
                        <ol class="breadcrumb d-flex align-items-center justify-content-center mt-90 mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">FAQs</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================
      FAQs Layout
    =========================== -->
    <section class="faq-layout1 pt-130 pb-130">
        <div class="container">
            <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-8 offset-lg-2">
                    <div class="heading-layout2 text-center mb-50">
                        <h2 class="heading-subtitle text-primary uppercase tracking-widest font-bold">Have Questions?
                        </h2>
                        <h3 class="heading-title text-4xl font-bold">Frequently Asked Questions</h3>
                    </div>

                    <div x-data="{ active: 1 }" class="space-y-4">
                        <!-- FAQ Item 1 -->
                        <div class="bg-white rounded border border-zinc-100 overflow-hidden mb-20 shadow-sm"
                            style="box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                            <button @click="active = active === 1 ? null : 1"
                                class="w-full d-flex justify-content-between align-items-center p-4 text-left border-0 bg-transparent font-bold"
                                style="font-size: 1.1rem; color: #333; cursor: pointer;">
                                <span>What is the ACReSAL project?</span>
                                <i class="fas fa-chevron-down" style="transition: transform 0.3s ease;"
                                    :style="active === 1 ? 'transform: rotate(180deg);' : ''"></i>
                            </button>
                            <div x-show="active === 1" x-collapse x-cloak>
                                <div class="p-4 pt-0 text-zinc-600" style="line-height: 1.8;">
                                    The Agro-Climatic Resilience in Semi-Arid Landscapes (ACReSAL) is a six-year World
                                    Bank assisted Project committed to landscape restoration in Northern Nigeria. It
                                    aims to address issues of desertification, water scarcity, and the negative impacts
                                    of climate change on agricultural productivity.
                                </div>
                            </div>
                        </div>

                        <!-- FAQ Item 2 -->
                        <div class="bg-white rounded border border-zinc-100 overflow-hidden mb-20 shadow-sm"
                            style="box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                            <button @click="active = active === 2 ? null : 2"
                                class="w-full d-flex justify-content-between align-items-center p-4 text-left border-0 bg-transparent font-bold"
                                style="font-size: 1.1rem; color: #333; cursor: pointer;">
                                <span>Which areas does the project cover?</span>
                                <i class="fas fa-chevron-down" style="transition: transform 0.3s ease;"
                                    :style="active === 2 ? 'transform: rotate(180deg);' : ''"></i>
                            </button>
                            <div x-show="active === 2" x-collapse x-cloak>
                                <div class="p-4 pt-0 text-zinc-600" style="line-height: 1.8;">
                                    The project covers 19 Northern states of Nigeria and the Federal Capital Territory
                                    (FCT). Our specific focus on this platform is the implementation and management of
                                    these initiatives within the FCT.
                                </div>
                            </div>
                        </div>

                        <!-- FAQ Item 3 -->
                        <div class="bg-white rounded border border-zinc-100 overflow-hidden mb-20 shadow-sm"
                            style="box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                            <button @click="active = active === 3 ? null : 3"
                                class="w-full d-flex justify-content-between align-items-center p-4 text-left border-0 bg-transparent font-bold"
                                style="font-size: 1.1rem; color: #333; cursor: pointer;">
                                <span>Who are the key partners involved?</span>
                                <i class="fas fa-chevron-down" style="transition: transform 0.3s ease;"
                                    :style="active === 3 ? 'transform: rotate(180deg);' : ''"></i>
                            </button>
                            <div x-show="active === 3" x-collapse x-cloak>
                                <div class="p-4 pt-0 text-zinc-600" style="line-height: 1.8;">
                                    The project is led by the Federal Government of Nigeria (through the Ministries of
                                    Environment, Water Resources, and Agriculture) in collaboration with the World Bank.
                                    It is implemented at the state level by the respective state governments and the FCT
                                    administration.
                                </div>
                            </div>
                        </div>

                        <!-- FAQ Item 4 -->
                        <div class="bg-white rounded border border-zinc-100 overflow-hidden mb-20 shadow-sm"
                            style="box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                            <button @click="active = active === 4 ? null : 4"
                                class="w-full d-flex justify-content-between align-items-center p-4 text-left border-0 bg-transparent font-bold"
                                style="font-size: 1.1rem; color: #333; cursor: pointer;">
                                <span>How does ACReSAL help local farmers and communities?</span>
                                <i class="fas fa-chevron-down" style="transition: transform 0.3s ease;"
                                    :style="active === 4 ? 'transform: rotate(180deg);' : ''"></i>
                            </button>
                            <div x-show="active === 4" x-collapse x-cloak>
                                <div class="p-4 pt-0 text-zinc-600" style="line-height: 1.8;">
                                    ACReSAL aims to improve agricultural yields for rural farmers, especially women and
                                    youth groups, by promoting climate-resilient landscape management practices,
                                    distributing sustainable inputs, and tackling water scarcity issues to build
                                    long-term environmental and economic resilience.
                                </div>
                            </div>
                        </div>

                        <!-- FAQ Item 5 -->
                        <div class="bg-white rounded border border-zinc-100 overflow-hidden mb-20 shadow-sm"
                            style="box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                            <button @click="active = active === 5 ? null : 5"
                                class="w-full d-flex justify-content-between align-items-center p-4 text-left border-0 bg-transparent font-bold"
                                style="font-size: 1.1rem; color: #333; cursor: pointer;">
                                <span>How can I get involved or contact the team?</span>
                                <i class="fas fa-chevron-down" style="transition: transform 0.3s ease;"
                                    :style="active === 5 ? 'transform: rotate(180deg);' : ''"></i>
                            </button>
                            <div x-show="active === 5" x-collapse x-cloak>
                                <div class="p-4 pt-0 text-zinc-600" style="line-height: 1.8;">
                                    You can contact us via our general contact form on the home page, or call any of the
                                    official support lines listed. Our team is always open to inquiries, partnerships,
                                    and community feedback.
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- ========================
      CTA Banner
    =========================== -->
    <section class="cta-layout1 bg-primary pt-80 pb-80 position-relative overflow-hidden">
        <div class="bg-img opacity-10" style="position: absolute; top:0; left:0; width:100%; height:100%;"><img
                src="{{ asset('images/patterns/3.png') }}" alt="pattern"></div>
        <div class="container position-relative z-index-1">
            <div class="row align-items-center">
                <div class="col-sm-12 col-md-12 col-lg-8">
                    <h2 class="cta-title text-white text-4xl font-bold mb-0">Still have questions?</h2>
                    <p class="text-white opacity-80 mt-10 text-lg">Contact our team for more specific inquiries
                        regarding the ACReSAL FCT project.</p>
                </div>
                <div class="col-sm-12 col-md-12 col-lg-4 text-lg-right mt-30 mt-lg-0">
                    <a href="{{ route('home') }}#contact" class="btn btn-white btn-xl px-50 py-20 rounded-lg font-bold"
                        style="color: var(--color-primary); background: white; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                        <span>Contact Us</span>
                        <i class="icon-arrow-right-up"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-site-layout>
