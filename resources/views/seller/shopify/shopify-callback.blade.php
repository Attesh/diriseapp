@extends('frontend.layouts.app')

@section('content')
<section class="text-center py-6">
	<div class="container">
		<div class="row">
			<div class="col-lg-6 mx-auto">
				<!-- Error Meassages -->
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('flash_message'))
                    <div class="alert alert-{{ session('flash_type') }}">
                        {{ session('flash_message') }}
                    </div>
                @endif
			</div>
		</div>
    </div>
</section>
@endsection
