@extends('user.component.layout')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Add New Seat</div>
<?php
$halls = \App\Models\Hall::all();
?>
                <div class="card-body">
                    <form method="POST" action="{{ route('seats.store') }}">
                        @csrf

                        <div class="form-group row">
                            <label for="hall_id" class="col-md-4 col-form-label text-md-right">Hall</label>

                            <div class="col-md-6">
                                <select id="hall_id" class="form-control @error('hall_id') is-invalid @enderror" name="hall_id" required>
                                    <option value="">Select Hall</option>
                                    @foreach($halls as $hall)
                                        <option value="{{ $hall->id }}" {{ old('hall_id') == $hall->id ? 'selected' : '' }}>
                                            {{ $hall->name }} (ID: {{ $hall->id }})
                                        </option>
                                    @endforeach
                                </select>

                                @error('hall_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="seat_number" class="col-md-4 col-form-label text-md-right">Seat Number</label>

                            <div class="col-md-6">
                                <input id="seat_number" type="text" class="form-control @error('seat_number') is-invalid @enderror" name="seat_number" value="{{ old('seat_number') }}" required autocomplete="seat_number" autofocus>

                                @error('seat_number')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    Add Seat
                                </button>
                                <a href="{{ route('seats.index') }}" class="btn btn-secondary">
                                    Cancel
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection