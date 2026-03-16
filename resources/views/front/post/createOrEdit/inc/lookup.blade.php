<!-- Modal -->
@section('before_styles')
    <style>
        .variant-selector {
            max-width: 960px;
            /*margin: 40px auto;*/
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
        }

        .variant-selector h4 {
            text-align: center;
            margin-bottom: 25px;
        }

        .column-header {
            background-color: #d3f9e9;
            text-align: center;
            padding: 10px 77px;
            font-weight: bold;
            border: 1px solid #e0e0e0;
            color: #1bab6e;
        }


        .column-header-active {
            border: 1px solid #e0e0e0;
            border-bottom-color:#1BAB6E;
            border-bottom-width: 4px;
            text-align: center;
            padding: 10px 77px;
            font-weight: bold;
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

        button.variant-button.active,
        button.variant-button.active:hover {
            background-color: #d1f0e4;
            font-weight: 600;
            color: black;
            border: 1px solid #1BAB6E;
            border-radius: 6px;
            box-shadow: none !important;
        }

        button.variant-button:hover {
            background-color: #F5F5F5;
            font-weight: 600;
            color: black;
            border: 1px solid #E1E1E1;
            border-radius: 6px;
        }

        button.variant-button {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: white;
            font-weight: 600;
            color: black;
            border-radius: 0;
            padding: 12px;
            word-wrap: break-word;
            white-space: normal;
        }

        button.variant-button.active:not(#lookup-variant button)::after,
        button.variant-button:hover:not(#lookup-variant button)::after {
            content: "";
            display: block;
            width: 10px;
            height: 10px;
            background-image: url('/images/icon/forward-arrow.png');
            background-size: contain;
            background-repeat: no-repeat;
        }


        .variant-button:hover {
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
            width: 80%;
            padding: 12px 0;
            border-radius: 8px;
            font-size: 18px;
        }


        .loader-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 10;
            background: rgba(255, 255, 255, 0.7);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .column-loader {
            position: relative;
            min-height: 100px;
        }


    </style>
@endsection
<div class="modal fade" id="lookupmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="variant-selector">
                <h4><strong>Select your car variant</strong></h4>

                <div class="row text-center mb-2 border rounded">
                    <div id="year-header" class="col column-header-active">Year</div>
                    <div id="make-header" class="col column-header">Make</div>
                    <div id="model-header" class="col column-header">Model</div>
                    <div id="variant-header" class="col column-header">Variant</div>
                </div>

                <div class="row border rounded py-2">
                    <div class="col column column-loader" id="lookup-year"></div>
                    <div class="col column column-loader" id="lookup-make"></div>
                    <div class="col column column-loader" id="lookup-model"></div>
                    <div class="col column column-loader" id="lookup-variant"></div>
                </div>

                <div class="confirm-btn">
                    <button class="btn btn-success btn-lg d-block mx-auto">Confirm</button>
                </div>
            </div>
        </div>
    </div>
</div>