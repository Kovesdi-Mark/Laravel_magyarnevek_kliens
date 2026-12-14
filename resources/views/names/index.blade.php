@extends('layout')

@section('content')
<div class="container">
    <div class="card m-auto col-md-10 col-lg-8 shadow-sm mt-3">
        <div class="card-header">
            <h1 class="text-dark">Nevek listája</h1>
        </div>

        <div class="card-body border rounded-3">
            <table class="table table-striped mb-0">
                <tr class="table-dark">
                    <th>Név</th>
                    <th>Nem</th>
                    <th>Leírás</th>
                    <th>Fonetikus írásmód</th>
                    
                </tr>
            </table>
        </div>
    </div>
</div>
@endsection