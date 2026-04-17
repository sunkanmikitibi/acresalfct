 <x-site-layout>
     <div class="container py-5">
         <h1>Video Gallery</h1>

     </div>

     @php
         $videos = [
             'Z_rBEvk5FZs',
             'rG4EtY_qSq8',
             'oRAWJk2S-yg',
             'zGh9pzuj4x8',
             'jfNV2Eeog_Y',
             'B_syfhIbYXE',
             'sOmzWi-pNM8',
             '5xZrc35i-tw',
             'yvtm9jBgs84',
             'SRt5OuAcnzM',
             'wzUeuEbSax4',
         ];
     @endphp

     <div class="container">
         <div class="row">
             @foreach ($videos as $id)
                 <div class="col-lg-4 col-md-4 col-sm-12" style="padding-bottom: 20px;">
                     <iframe width="100%" height="300px;"
                         src="https://www.youtube.com/embed/{{ $id }}?rel=0&showinfo=0"
                         title="YouTube video player" frameborder="0"
                         allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                         allowfullscreen></iframe>
                 </div>
             @endforeach
         </div>

     </div>




 </x-site-layout>
