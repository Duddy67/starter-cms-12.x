 @if (isset($category))
     <div class="hero-content text-light rounded-start">
         <h1 class="hero-title">{{ $category->getExtraFieldByAlias('extra_title') }}</h1>
         {!! $category->description !!} 
     </div>
 @endif

