 <!DOCTYPE html>
 <html lang="en">

 <head>
     <meta charset="UTF-8" />
     <meta name="viewport" content="width=device-width, initial-scale=1.0" />
     <meta http-equiv="X-UA-Compatible" content="ie=edge" />
     <meta name="description" content="Welcome to FCT Agro-Climatic Resilience in Semi-Arid Landscapes">
     <link href="images/favicon/favicon.png" rel="icon">
     <title>FCT ACReSAL - Welcome to FCT Agro-Climatic Resilience in Semi-Arid Landscapes</title>
     @include('partials.styles')
     @livewireStyles

 </head>

 <body>

     <div class="wrapper">
         <!-- <div class="preloader">
             <div class="loading"><span></span><span></span><span></span><span></span></div>
         </div>--><!-- /.preloader -->

         <!-- =========================
        Header
    =========================== -->
         <header class="header header-layout1" style="z-index: 1050; position: relative;">
             <div class="header-topbar">
                 <div class="container-fluid">
                     <div class="row align-items-center">
                         <div class="col-12">
                             <div class="d-flex align-items-center justify-content-between">
                                 <ul class="contact-list d-flex flex-wrap align-items-center list-unstyled mb-0">
                                     <li>
                                         <span>Welcome to FCT Agro-Climatic Resilience in Semi-Arid Landscapes</span>
                                     </li>
                                     <li>
                                         <i class="icon-email color-secondary"></i>
                                         <a href="mail:infoacresal.org.ng">
                                             <span class="color-secondary">Email: </span>
                                             <span>info@acresal.org.ng</span>
                                         </a>
                                     </li>
                                     <li>
                                         <i class="icon-email color-secondary"></i>
                                         <a href="tel:+2349072682998">
                                             <span class="color-secondary">Phone: </span>
                                             <span> +2349072682998</span>
                                         </a>
                                     </li>

                                 </ul><!-- /.contact-list -->
                                 <div class="d-flex align-items-center">
                                     <ul class="header-topbar-links d-flex list-unstyled mb-0 mr-10">
                                         <li><a href="#">Drop Off Locations</a></li>
                                         <li><a href="#">Careers</a></li>
                                         <li><a href="{{ route('faqs') }}">FAQs</a></li>
                                     </ul><!-- /.social-icons -->
                                     <ul class="social-icons list-unstyled mb-0">
                                         <li><a href="https://www.facebook.com/fctacresal"><i
                                                     class="social-icon icon-facebook"></i></a></li>
                                         <li><a href="https://x.com/fctacresal?s=11&t=LDf8fzlgLNSoNjwpnwef3w"><i
                                                     class="social-icon icon-twitter"></i></a></li>
                                         <li><a href="#"><i class="social-icon icon-instagram"></i></a></li>
                                     </ul><!-- /.social-icons -->
                                 </div>
                             </div>
                         </div><!-- /.col-12 -->
                     </div><!-- /.row -->
                 </div><!-- /.container -->
             </div><!-- /.header-top -->
             <x-navigation />
         </header><!-- /.Header -->

         {{ $slot }}






         <!-- ========================
      Footer
    ========================== -->
         <x-footer />

         <div class="search-popup">
             <button type="button" class="search-popup-close"><i class="fas fa-times"></i></button>
             <form class="search-popup-form">
                 <input type="text" class="search-popup-form-input" placeholder="Type Words Then Enter">
                 <button class="search-popup-btn"><i class="icon-search"></i></button>
             </form>
         </div><!-- /.search-popup -->
     </div><!-- /.wrapper -->

     @include('partials.scripts')
     @livewireScripts
 </body>

 </html>
