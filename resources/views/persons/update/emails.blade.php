<div class="form-group">
    <div class="row">
        <div class="col-lg-3 col-md-4">
            {{ html()->label('Primary email:', 'primary_email_location_id') }}
            @if ($person->primary_email_location_type_id == 0)
                {{ html()->select('primary_email_location_id', $primary_email_locations, config('polanco.location_type.home'))->class('form-control') }}
            @else
                {{ html()->select('primary_email_location_id', $primary_email_locations, $person->primary_email_location_type_id)->class('form-control') }}
            @endIf
        </div>
    </div>
</div>
<div class="form-group">
    <ul role="tablist" class="nav nav-tabs">
        <li class="nav-item" role="tab">
            @if (($person->primary_email_location_type_id == config('polanco.location_type.home')) || ($person->primary_email_location_type_id == 0))
                <a class="nav-link active" data-toggle="tab" role="tab" href="#email_home">
            @else
                <a class="nav-link" data-toggle="tab" role="tab" href="#email_home">
            @endIf
                <i class="fa-solid fa-house"></i>
                <label>Home</label>
            </a>
        </li>
        <li class="nav-item" role="tab">
            @if ($person->primary_email_location_type_id == config('polanco.location_type.work'))
                <a class="nav-link active" data-toggle="tab" role="tab" href="#email_work">
            @else
                <a class="nav-link" data-toggle="tab" role="tab" href="#email_work">
            @endIf
                <i class="fa-solid fa-box-archive"></i>
                <label>Work</label>
            </a>
        </li>
        <li class="nav-item" role="tab">
            @if ($person->primary_email_location_type_id == config('polanco.location_type.other'))
                <a class="nav-link active" data-toggle="tab" role="tab" href="#email_other">
            @else
                <a class="nav-link" data-toggle="tab" role="tab" href="#email_other">
            @endIf
                <i class="fa-solid fa-gear"></i>
                <label>Other</label>
            </a>
        </li>
    </ul>
    <div class="tab-content" id="myTabContent">
        @if (($person->primary_email_location_type_id == config('polanco.location_type.home')) || ($person->primary_email_location_type_id == 0))
            <div aria-labelledby="tab1-tab" id="email_home" class="tab-pane fade show active" role="tabpanel">
        @else
            <div aria-labelledby="tab1-tab" id="email_home" class="tab-pane fade" role="tabpanel">
        @endIf
            <h4>Home email</h4>
            <div class="row">
                <div class="col-lg-3 col-md-4">
                    {{ html()->label('Email:', 'email_home') }}
                    {{ html()->text('email_home', $defaults['Home']['email'])->class('form-control') }}
                </div>
            </div>
        </div>
        @if ($person->primary_email_location_type_id == config('polanco.location_type.work'))
            <div aria-labelledby="tab2-tab" id="email_work" class="tab-pane fade show active" role="tabpanel">
        @else
            <div aria-labelledby="tab2-tab" id="email_work" class="tab-pane fade" role="tabpanel">
        @endIf
            <h4>Work email</h4>
            <div class="row">
                <div class="col-lg-3 col-md-4">
                    {{ html()->label('Email:', 'email_work') }}
                    {{ html()->text('email_work', $defaults['Work']['email'])->class('form-control') }}
                </div>
            </div>
        </div>
        @if ($person->primary_email_location_type_id == config('polanco.location_type.other'))
            <div aria-labelledby="tab3-tab" id="email_other" class="tab-pane fade show active" role="tabpanel">
        @else
            <div aria-labelledby="tab3-tab" id="email_other" class="tab-pane fade" role="tabpanel">
        @endIf
            <h4>Other email</h4>
            <div class="row">
                <div class="col-lg-3 col-md-4">
                    {{ html()->label('Email:', 'email_other') }}
                    {{ html()->text('email_other', $defaults['Other']['email'])->class('form-control') }}
                </div>
            </div>
        </div>
    </div>
</div>
<div class="form-group form-check">
    {{ html()->checkbox('do_not_email', $person->do_not_email, 1)->class('form-check-input')->id('do_not_email') }}
    {{ html()->label('Do not email', 'do_not_email')->class('form-check-label')->id('do_not_email') }}
</div>
