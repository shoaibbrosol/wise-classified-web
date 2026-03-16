@extends('front.layouts.master')

@section('search')
	@parent
@endsection

@section('content')
	<style>
		.banner-image {
			margin: 15px 0px;
			width: 100%; /* Adjust the size as needed */
			height: auto; /* Maintain aspect ratio */
		}
		#homepage {
			padding-bottom: 0;
		}
	</style>

	<div class="main-container" id="homepage">
		
		@if (session()->has('flash_notification'))
			@include('front.common.spacer')
			@php
				$paddingTopExists = true;
			@endphp
			<div class="container">
				<div class="row">
					<div class="col-12">
						@include('flash::message')
					</div>
				</div>
			</div>
		@endif
		<div id="notification-area" class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1100000;">
		</div>


		@if (!empty($sections))
			@foreach($sections as $section)
				@php
					$section ??= [];
					$sectionView = data_get($section, 'view');
					$sectionData = (array)data_get($section, 'data');
				@endphp
				@if (!empty($sectionView) && view()->exists($sectionView))
					@include($sectionView, [
						'sectionData'  => $sectionData,
						'firstSection' => $loop->first
					])
				@endif
			@endforeach
		@endif

	</div>
@endsection

@section('after_scripts')
@endsection
