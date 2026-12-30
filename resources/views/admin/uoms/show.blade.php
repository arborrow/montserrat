@extends('template')
@section('content')

<div class="row bg-cover">
    <div class="col-lg-12">
        @can('update-uom')
        <h1>
            Unit of measure details: <strong><a href="{{url('admin/uom/'.$uom->id.'/edit')}}">{{ $uom->unit_name }}</a></strong>
        </h1>
        @else
        <h1>
            Unit of measure details: <strong>{{$uom->unit_name}}</strong>
        </h1>
        @endCan
    </div>
    <div class="col-lg-12">
        <span class="fw-bold">Type: </span> {{$uom->type}}<br />
        <span class="fw-bold">Unit name: </span> {{$uom->unit_name}}<br />
        <span class="fw-bold">Unit symbol: </span> {{$uom->unit_symbol}}<br />
        <span class="fw-bold">Description: </span> {{$uom->description}}<br />
        <span class="fw-bold">Active: </span>{{$uom->is_active ? 'Yes':'No'}}

    </div>
    <br />

    <div class="col-lg-12 mt-3">
        <div class="row">
            <div class="col-lg-6 text-end">
                @can('update-uom')
                    <a href="{{ action([\App\Http\Controllers\UomController::class, 'edit'], $uom->id) }}" class="btn btn-primary">{{ html()->img(asset('images/edit.png'), 'Edit')->attribute('title', "Edit") }}</a>
                @endCan
            </div>
            <div class="col-lg-6 text-start">
                @can('delete-uom')
                    {{ html()->form('DELETE', route('uom.destroy', [$uom->id]))->attribute('onsubmit', 'return ConfirmDelete()')->open() }}
                    {{ html()->input('image', 'btnDelete')->class('btn btn-danger')->attribute('title', 'Delete')->attribute('src', asset('images/delete.png')) }}
                    {{ html()->form()->close() }}
                @endCan
            </div>
        </div>
    </div>
</div>

@stop
