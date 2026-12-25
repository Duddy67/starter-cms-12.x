<div class="hero-container">
<h1 class="hero-title">
L'accroche<br /><i class="icon-hanging-moon-2 hanging-moon"></i><span class="blue-moon">Lune</span></h1>
   @if (isset($category))
       <div class="text-center hero-text">
           {!! $category->description !!}
       </div>
   @endif
</div>
