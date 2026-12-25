<form id="item-filters" action="{{ route('site.index', array_merge($query, ['pages' => $page['name'], 'id' => $category->id, 'slug' => $category->slug])) }}" method="get">
    <div class="row">
	<div class="col-sm mr-4">

	    <input id="search" type="text" class="form-control mb-2" name="search" placeholder="Rechercher un titre">

	    <button type="button" id="search-btn" class="btn btn-space btn-secondary">@lang ('labels.button.search')</button>
	    <button type="button" id="clear-search-btn" class="btn btn-space btn-secondary">@lang ('labels.button.clear')</button>
	</div>
    </div>
</form>


