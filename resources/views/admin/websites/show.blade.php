@extends('template')
@section('content')

<div class="row bg-cover">
    <div class="col-lg-12">
        @can('update-website')
        <h1>
            Website details: <strong><a href="{{url('admin/website/'.$website->id.'/edit')}}">{{ $website->url }}</a></strong>
        </h1>
        @else
        <h1>
            Website details: <strong>{{$website->url}}</strong>
        </h1>
        @endCan
    </div>
    <div class="col-lg-12">
        <span class="fw-bold">Website type:</span> {{$website->website_type}}<br />
        <span class="fw-bold">URL: </span> {{$website->url}}<br />
        <span class="fw-bold">Description: </span> {{$website->description}}<br />
        <span class="fw-bold">Contact ID: </span>{{$website->contact_id}}<br />
        <span class="fw-bold">Asset ID: </span>{{$website->asset_id}}
    </div>
    <br />

    <div class="col-lg-12 mt-3">
        <div class="row">
            <div class="col-lg-6 text-end">
                @can('update-website')
                    <a href="{{ action([\App\Http\Controllers\WebsiteController::class, 'edit'], $website->id) }}" class="btn btn-primary">{{ html()->img(asset('images/edit.png'), 'Edit')->attribute('title', "Edit") }}</a>
                @endCan
            </div>
            <div class="col-lg-6 text-start">
                @can('delete-website')
                    {{ html()->form('DELETE', route('website.destroy', [$website->id]))->attribute('onsubmit', 'return ConfirmDelete()')->open() }}
                    {{ html()->input('image', 'btnDelete')->class('btn btn-danger')->attribute('title', 'Delete')->attribute('src', asset('images/delete.png')) }}
                    {{ html()->form()->close() }}
                @endCan
            </div>
        </div>
    </div>
</div>

@stop
