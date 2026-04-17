 <x-site-layout>

     <section class="page-title-layout1 page-title-light text-center bg-overlay">
         <div class="bg-img"><img src="{{ asset('images/project-interventions.jpg') }}" alt="background"></div>
         <div class="container">
             <div class="row">
                 <div class="col-12 col-xl-6 offset-xl-3">
                     <h1 class="pagetitle-heading">Project Interventions</h1>
                     <nav>
                         <ol class="breadcrumb d-flex align-items-center justify-content-center mt-90 mb-0">
                             <li class="breadcrumb-item">
                                 <a href="index.html">Home</a>
                             </li>
                             <li class="breadcrumb-item active" aria-current="page">About Us</li>
                         </ol>
                     </nav>
                 </div><!-- /.col-xl-6 -->
             </div><!-- /.row -->
         </div><!-- /.container -->
     </section><!-- /.page-title -->


     <div class="container py-5">
         <h1>Project Interventions</h1>


         <div class="row">
             <div class="col-md-3">


                 <flux:button variant="primary" size="sm" icon="document-text"
                     :href="asset('pdfs/d217144b-dc28-43b7-af9a-291a1068db1a.pdf')" target="_blank"
                     class="bg-blue-600 hover:bg-blue-700">
                     Read Project Intervention Document
                 </flux:button>

             </div>

         </div>
     </div>
 </x-site-layout>
