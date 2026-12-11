<footer class="bg-black-custom mt-5 pt-4 pb-3">
    <div class="container">
        <div class="row gy-3">
            <div class="col-12 col-md-4 text-center text-md-start">
                <img src="{{ asset('media/logo-y.png') }}" alt="logo Presto" class="logo mb-2">
                <p class="mb-0 small">{{ __('ui.footer_tagline') }}</p>
            </div>
            <div class="col-12 col-md-4 text-center">
                <h5 class="text-yellow">{{ __('ui.useful_links') }}</h5>
                <ul class="list-unstyled small mb-0">
                    <li><a href="{{ route('homepage') }}">{{ __('ui.home') }}</a></li>
                    <li><a href="{{ route('article.index') }}">{{ __('ui.all_articles') }}</a></li>
                    <li><a href="{{ route('article.create') }}">{{ __('ui.insert_article') }}</a></li>
                    <li><a href="{{ route('revisor.workWithUs') }}">{{ __('ui.work_with_us') }}</a></li>
                </ul>
            </div>
            <div class="col-12 col-md-4 text-center text-md-end">
                <h5 class="text-yellow">{{ __('ui.follow_us') }}</h5>
                <a href="#" class="fs-4 me-3" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" class="fs-4 me-3" aria-label="Facebook"><i class="fa-brands fa-facebook"></i></a>
                <a href="#" class="fs-4" aria-label="GitHub"><i class="fa-brands fa-github"></i></a>
            </div>
        </div>
        <p class="text-center small mt-4 mb-0">&copy; {{ date('Y') }} Presto.it - {{ __('ui.rights') }}</p>
    </div>
</footer>
