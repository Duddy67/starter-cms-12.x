<div class="position-relative">
    @include('themes.starter.partials.flash-message')

    @if (isset($category))
        <div class="row">
            <p class="h3">{{ $category->name }}</p>
            <div class="col-6">
                {!! $category->description !!}
            </div>
        </div>
    @endif

    <form action="{{ route('subscribe') }}" method="post" id="form" role="form" class="php-email-form">
        @csrf
        <div class="row">
            <div class="col-md-6 form-group mt-3 mt-md-0">
                <input type="email" class="form-control" name="email" id="email" value="{{ old('email') }}" placeholder="{{ __('labels.generic.your_email') }}" required>
                <div class="text-danger" id="emailError">
                    @if ($errors->any())
                        @foreach ($errors->all() as $error)
                            <span>{{ $error }}</span>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
        <div class="mt-3">
            <input class="btn btn-success" type="submit" value="Subscribe">
        </div>
        <input type="hidden" name="_page" value="{{ $page['name'] }}">
    </form>
</div>
