
@if (Session::has('error'))
<div class="alert alert-danger alert-s alert-dismissible">
    <button type="button" class="close mt-1" style="font-size: 30px;" data-dismiss="alert" aria-hidden="true">×</button>
    <h5 class="mt-2"><i class="icon fa fa-ban"></i>  {{ Session::get('error') }}</h5>
</div>
@endif

@if (Session::has('success'))
<div class="alert alert-success alert-s alert-dismissible">
    <button type="button" class="close mt-1" style="font-size: 30px;" data-dismiss="alert" aria-hidden="true">×</button>
    <h5 class="mt-2"><i class="icon fa fa-check"></i> {{ Session::get('success') }}</h5>
</div>      
@endif

{{-- we get these alert form 'adminlte alert' website --}}
