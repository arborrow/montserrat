<div class="mb-3">
    <ul role="tablist" class="nav nav-tabs">
        <li class="nav-item" role="tab">
            <a class="nav-link active" data-bs-toggle="tab" role="tab" href="#url_main">
                <i class="fa-solid fa-house"></i>
                <label>Personal (main)</label>
            </a>
        </li>
        <li class="nav-item" role="tab">
            <a class="nav-link" data-bs-toggle="tab" role="tab" href="#url_work">
                <i class="fa-solid fa-box-archive"></i>
                <label>Work</label>
            </a>
        </li>
        <li class="nav-item" role="tab">
            <a class="nav-link" data-bs-toggle="tab" role="tab" href="#url_facebook">
                <i class="fa-brands fa-facebook"></i>
                <label>Facebook</label>
            </a>
        </li>
        <li class="nav-item" role="tab">
            <a class="nav-link" data-bs-toggle="tab" role="tab" href="#url_google">
                <i class="fa-brands fa-square-google-plus"></i>
                <label>Google+</label>
            </a>
        </li>
        <li class="nav-item" role="tab">
            <a class="nav-link" data-bs-toggle="tab" role="tab" href="#url_instagram">
                <i class="fa-brands fa-instagram"></i>
                <label>Instagram</label>
            </a>
        </li>
        <li class="nav-item" role="tab">
            <a class="nav-link" data-bs-toggle="tab" role="tab" href="#url_linkedin">
                <i class="fa-brands fa-linkedin"></i>
                <label>LinkedIn</label>
            </a>
        </li>
        <li class="nav-item" role="tab">
            <a class="nav-link" data-bs-toggle="tab" role="tab" href="#url_twitter">
                <i class="fa-brands fa-square-twitter"></i>
                <label>Twitter</label>
            </a>
        </li>
    </ul>
    <div class="tab-content">
        <div id="url_main" class="tab-pane fade show active" role="tabpanel">
            <div class="row">
                <div class="col-lg-3 col-md-4">
                    {{ html()->label('Personal (main):', 'url_main') }}
                    {{ html()->text('url_main')->class('form-control') }}
                </div>
            </div>
        </div>
        <div id="url_work" class="tab-pane fade" role="tabpanel">
            <div class="row">
                <div class="col-lg-3 col-md-4">
                    {{ html()->label('Work:', 'url_work') }}
                    {{ html()->text('url_work')->class('form-control') }}
                </div>
            </div>
        </div>
        <div id="url_facebook" class="tab-pane fade" role="tabpanel">
            <div class="row">
                <div class="col-lg-3 col-md-4">
                    {{ html()->label('Facebook:', 'url_facebook') }}
                    {{ html()->text('url_facebook')->class('form-control') }}
                </div>
            </div>
        </div>
        <div id="url_google" class="tab-pane fade" role="tabpanel">
            <div class="row">
                <div class="col-lg-3 col-md-4">
                    {{ html()->label('Google+:', 'url_google') }}
                    {{ html()->text('url_google')->class('form-control') }}
                </div>
            </div>
        </div>
        <div id="url_instagram" class="tab-pane fade" role="tabpanel">
            <div class="row">
                <div class="col-lg-3 col-md-4">
                    {{ html()->label('Instagram:', 'url_instagram') }}
                    {{ html()->text('url_instagram')->class('form-control') }}
                </div>
            </div>
        </div>
        <div id="url_linkedin" class="tab-pane fade" role="tabpanel">
            <div class="row">
                <div class="col-lg-3 col-md-4">
                    {{ html()->label('LinkedIn:', 'url_linkedin') }}
                    {{ html()->text('url_linkedin')->class('form-control') }}
                </div>
            </div>
        </div>
        <div id="url_twitter" class="tab-pane fade" role="tabpanel">
            <div class="row">
                <div class="col-lg-3 col-md-4">
                    {{ html()->label('Twitter:', 'url_twitter') }}
                    {{ html()->text('url_twitter')->class('form-control') }}
                </div>
            </div>
        </div>
    </div>
</div>