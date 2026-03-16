@extends('front.layouts.master')
@section('content')
<style>
	.variant-selector {
		max-width: 960px;
		margin: 40px auto;
		background: #fff;
		border-radius: 12px;
		padding: 25px;
		box-shadow: 0 0 15px rgba(0,0,0,0.05);
	}
	.variant-selector h4 {
		text-align: center;
		margin-bottom: 25px;
	}
	.column-header {
		/*background-color: #d3f3df;*/
		background-color: #d3f9e9;
		text-align: center;
		/*padding: 8px;*/
		padding: 10px 77px;
		font-weight: bold;
		border: 1px solid #e0e0e0;
		color: #1bab6e;
	}
	.column {
		border-right: 1px solid #e0e0e0;
		max-height: 400px;
		overflow-y: auto;
	}
	.variant-button {
		width: 100%;
		border: none;
		text-align: left;
		padding: 12px;
		background: none;
		border-bottom: 1px solid #f0f0f0;
		transition: background-color 0.2s ease;
	}
	.variant-button.active {
		background-color: #d1f0e4;
		font-weight: 600;
	}
	.variant-button:hover{
		background-color: #e1e1e1;
		font-weight: 600;
	}
	.variant-button img {
		width: 30px;
		margin-right: 8px;
	}
	.confirm-btn {
		text-align: center;
		margin-top: 30px;
	}
	.confirm-btn button {
		padding: 12px 250px;
		border-radius: 8px;
		font-size: 18px;
	}
	
</style>
<div>
	<div class="variant-selector">
		<h4><strong>Select your dream car variant</strong></h4>

		<div class="row text-center mb-2">
			<div class="col column-header">Year</div>
			<div class="col column-header">Make</div>
			<div class="col column-header">Model</div>
			<div class="col column-header">Version</div>
		</div>

		<div class="row">
			<!-- Year Column -->
			<div class="col column">
				<button class="variant-button active">2025<span class="pull-right">➤</span></button>
				<button class="variant-button">2024</button>
				<button class="variant-button">2023</button>
				<button class="variant-button">2022</button>
				<button class="variant-button">2021<span class="pull-right">➤</span></button>
				<button class="variant-button">2020</button>
				<button class="variant-button">2019</button>
				<button class="variant-button">2018</button>
				<button class="variant-button">2017</button>
				<button class="variant-button">2016</button>
			</div>

			<!-- Make Column -->
			<div class="col column">
				<button class="variant-button active">
					<img src="{{asset('images/home/suzuki.png')}}"><span class="pull-right">➤</span>
				</button>
				<button class="variant-button">
					<img src="{{asset('images/home/suzuki.png')}}">
				</button>
				<button class="variant-button">
					<img src="{{asset('images/home/suzuki.png')}}"><span class="pull-right">➤</span>
				</button>
				<button class="variant-button">
					<img src="{{asset('images/home/suzuki.png')}}">
				</button>
				<button class="variant-button">
					<img src="{{asset('images/home/suzuki.png')}}">
				</button>
				<button class="variant-button">
					<img src="{{asset('images/home/suzuki.png')}}">
				</button>
				<button class="variant-button">
					<img src="{{asset('images/home/suzuki.png')}}">
				</button>
				<button class="variant-button">
					<img src="{{asset('images/home/suzuki.png')}}">
				</button>
				<button class="variant-button">
					<img src="{{asset('images/home/suzuki.png')}}">
				</button>
				<button class="variant-button">
					<img src="{{asset('images/home/suzuki.png')}}">
				</button>
			</div>

			<!-- Model Column -->
			<div class="col column">
				<button class="variant-button active">Corolla <span class="pull-right">➤</span></button>
				<button class="variant-button">Yaris</button>
				<button class="variant-button">Aqua ➤</button>
				<button class="variant-button">Fortune</button>
				<button class="variant-button">Fortune</button>
				<button class="variant-button">Fortune</button>
				<button class="variant-button">Fortune</button>
				<button class="variant-button">Fortune</button>
				<button class="variant-button">Fortune</button>
				<button class="variant-button">Fortune</button>
				<button class="variant-button">Fortune</button>
				<button class="variant-button">Fortune</button>
				<button class="variant-button">Fortune</button>
				<button class="variant-button">Fortune</button>
				<button class="variant-button">Fortune</button>
				<button class="variant-button">Fortune</button>
				<button class="variant-button">Fortune</button>
			</div>

			<!-- Version Column -->
			<div class="col column">
				<button class="variant-button active">GLI MT 1.3<br><small>1329cc, Manual, Petrol</small><span class="pull-right">➤</span></button>
				<button class="variant-button">GLI MT 1.3<br><small>1329cc, Manual, Petrol</small></button>
				<button class="variant-button">GLI MT 1.3<br><small>1329cc, Manual, Petrol</small></button>
				<button class="variant-button">GLI MT 1.3<br><small>1329cc, Manual, Petrol</small><span class="pull-right">➤</span></button>
				<button class="variant-button">GLI MT 1.3<br><small>1329cc, Manual, Petrol</small></button>
				<button class="variant-button">GLI MT 1.3<br><small>1329cc, Manual, Petrol</small></button>
				<button class="variant-button">GLI MT 1.3<br><small>1329cc, Manual, Petrol</small></button>
				<button class="variant-button">GLI MT 1.3<br><small>1329cc, Manual, Petrol</small></button>
				<button class="variant-button">GLI MT 1.3<br><small>1329cc, Manual, Petrol</small></button>
				<button class="variant-button">GLI MT 1.3<br><small>1329cc, Manual, Petrol</small></button>
				<button class="variant-button">GLI MT 1.3<br><small>1329cc, Manual, Petrol</small></button>
				<button class="variant-button">GLI MT 1.3<br><small>1329cc, Manual, Petrol</small></button>
				<button class="variant-button">GLI MT 1.3<br><small>1329cc, Manual, Petrol</small></button>
				<button class="variant-button">GLI MT 1.3<br><small>1329cc, Manual, Petrol</small></button>
				<button class="variant-button">GLI MT 1.3<br><small>1329cc, Manual, Petrol</small></button>
			</div>
		</div>

		<div class="confirm-btn">
			<button class="btn btn-success btn-lg d-block mx-auto">Confirm</button>
		</div>
	</div>
</div>
</section>

@include('front.banks.index')

@include('front.custom-listing.index', ['heading' => 'Popular Financed Cars In Pakistan', 'subheading' => 'Featured', 'viewMore' => 'View all featured'])


</div>
@endsection
@section('before_scripts')

@parent
<script>
	document.addEventListener("DOMContentLoaded", function () {
		const form = document.querySelector("form.car-form");

		form.addEventListener("submit", function (e) {
			e.preventDefault();
			const amount = document.getElementById("amount").value;
			const deposit = document.getElementById("deposit").value;
			const tenure = document.getElementById("tenure").value;


			if (!amount || !deposit || !tenure) {
				alert("Please fill in all fields before submitting.");
				return;
			}
			const url = `/find-finance?amount=${encodeURIComponent(amount)}&deposit=${encodeURIComponent(deposit)}&tenure=${encodeURIComponent(tenure)}`;
			window.location.href = url;
		});

		fetch('https://api.wisemarket.com.pk/api/v3/banks')
			.then(response => response.json())
			.then(data => {
				if (data.data && Array.isArray(data.data)) {
					const tbody = document.getElementById('bank-data');
					tbody.innerHTML = ''; // Clear existing content

					data.data.forEach(bank => {
						console.log(bank);
						const row = document.createElement('tr');

						// Add the bank logo
						const logoCell = document.createElement('td');
						const img = document.createElement('img');
						img.src = bank.media.full_path; // Assuming 'media.full_path' has the image URL
						img.alt = bank.title; // Assuming 'title' is the bank name
						img.className = 'bank-logo';
						logoCell.appendChild(img);
						row.appendChild(logoCell);

						// Add the finance rate
						const financeCell = document.createElement('td');
						financeCell.textContent = bank.finance + " %"; // Assuming 'finance' is in the API response
						row.appendChild(financeCell);

						// Add the insurance rate
						const insuranceCell = document.createElement('td');
						insuranceCell.textContent = bank.insurance + " %"; // Assuming 'insurance' is in the API response
						row.appendChild(insuranceCell);

						// Add the kibor rate
						const kiborCell = document.createElement('td');
						kiborCell.textContent = "Rs " + bank.processing_fee;
						row.appendChild(kiborCell);

						// Append the row to the table body
						tbody.appendChild(row);
					});
				}
			})
			.catch(error => console.error('Error fetching bank data:', error));

	});
</script>

@endsection
@section('after_scripts')
@endsection