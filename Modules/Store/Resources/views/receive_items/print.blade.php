 <!DOCTYPE html>
<html lang="{{ session()->get('locale') }}" dir="{{ session()->get('locale') == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ __('admin.print Receive Item') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: 'Lato', sans-serif;
            padding: 15px;
            direction: {{ session()->get('locale') == 'ar' ? 'rtl' : 'ltr' }};
        }

        .header img {
            max-width: 100%;
        }

        .row {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }

        .col-6 {
            width: 47%;
        }

        .col-7 {
            width: 65%;
        }

        .col-5 {
            width: 30%;
        }
        .col-6 {
            width: 50%;
        }

        h4, p {
            margin: 5px 0;
        }

        .float-right {
            text-align: {{ session()->get('locale') == 'ar' ? 'left' : 'right' }};
        }

        .background-dark {
            background-color: #f5f5f5;
            padding: 10px;
        }

        table, th, td {
            border: 1px solid #e0e0e0;
            border-collapse: collapse;
            text-align: inherit;
            width: -webkit-fill-available;
            width: -moz-fill-available;
            width: -o-fill-available;
            width: fill-available;
        }

        table th, table td {
            padding: 10px;
        }

        .text-center {
            text-align: center;
        }

        .text-end {
            text-align: {{ session()->get('locale') == 'ar' ? 'left' : 'right' }};
        }

        .w20 {
            width: 20px;
        }

        .w50 {
            width: 50px;
        }

        .vs-size {
            width: 5%;
        }

        .s-size {
            width: 12%;
        }

        .m-size {
            width: 18%;
        }

        .b-size {
            width: 300px;
        }

        .mb-1 {
            margin-bottom: 5px;
        }
        .head{
            width: 45%;
        }
        .copyright {
            font-family: Lato;
            font-size: 13px;
            text-align: center;
        }
        .display-inline{
            display: inline-block;
        }

        @media (max-width: 768px) {
            .col-6, .col-7, .col-5 {
                width: 100%;
            }

            table {
                font-size: 12px;
            }
        }
    </style>
</head>

<body>
    <table class="head-table"  style="border: 0; padding: 0">
        <tbody>
            <tr>
                <td style="border: 0; padding: 0"><p class="mb-1"><strong>{{ __('admin.date') }} :</strong> {{ \Carbon\Carbon::parse($receive_item->date)->format('d-m-Y') }}</p></td>
                <td style="border: 0; padding: 0"><img src="{{ asset('uploads/configurations/source/'.$configuration->logo1) }}" width="100px" hight="100px" alt="Logo">
            </tr>
            <tr>
                <td style="border: 0; padding: 0"><p class="mb-1"><strong>{{ __('admin.type') }} :</strong> {{ __('admin.'.$receive_item->type) }} - <strong>{{ __('admin.number') }} :</strong> {{ $receive_item->invoice_number }}</p></td>
                <td style="border: 0; padding: 0"><p class="mb-1"><strong></strong> {{ session()->get('locale') == 'en' ? $receive_item->company->name_en : $receive_item->company->name_ar }}</p></td>
                
            </tr>
            <tr>
                <td style="border: 0; padding: 0"><p class="mb-1"><strong>{{ __('admin.account') }} :</strong> {{ session()->get('locale') == 'ar' ? $receive_item->client->name_ar : $receive_item->client->name_en }}</p></td>
                <td style="border: 0; padding: 0"><p class="mb-1"><strong>{{ __('admin.branch') }} :</strong> {{ session()->get('locale') == 'en' ? $receive_item->branch->name_en : $receive_item->branch->name_ar }}</p></td>
            </tr>
            <tr>
                 <td style="border: 0; padding: 0"><p class="mb-0"><strong>{{ __('admin.note') }} :</strong> {{ $receive_item->note }}</p></td>
                <td style="border: 0; padding: 0"><p class="mb-1"><strong>{{ __('admin.store') }} :</strong> {{ session()->get('locale') == 'ar' ? $receive_item->store->name_ar : $receive_item->store->name_en }}</p></td>

            </tr>
        </tbody>
    </table>
    <table class="paymentDetails" style="margin: 40px auto;">
        <thead>
            <tr>
                <th class="title">{{ __('admin.serial') }}</th>
                <th class="title">{{ __('admin.product') }}</th>
                <th class="title">{{ __('admin.unit') }}</th>
                <th class="title">{{ __('admin.quantity') }}</th>
                <th class="title">{{ __('admin.note') }}</th>
            </tr>
        </thead>
        <tbody>
            @php($total_qty=0)
            @foreach($receive_item->st_trans_details as $receive_item_detail)
            @php($total_qty +=$receive_item_detail->quantity)
            <tr>
                <td class="text-center">{{ $receive_item_detail->serial }}</td>
                <td>{{ session()->get('locale') == 'en' ? $receive_item_detail->product->name_en : $receive_item_detail->product->name_ar }}</td>
                <td>{{ session()->get('locale') == 'en' ? $receive_item_detail->unit->name_en : $receive_item_detail->unit->name_ar }}</td>
                <td class="">{{ $receive_item_detail->quantity }}</td>
                <td>{{ $receive_item_detail->note }}</td>
            </tr>
            @endforeach
              <tr>
            <td class="title spacing "  style="min-width: 100px; white-space: break-spaces; max-width: 100px; font-weight: bold;font-size:16px" colspan="3">{{__('admin.total')}} : {{ __('admin.only') }} <span> {{ $arabicWords }}</span> {{session()->get('locale') == 'ar' ? '' :  $st_trans_head->acc_currency->name_en}} <span></span><span>{{ __('admin.nothingelse') }}</span></td>
                
                <td>{{ $total_qty }}</td>
                <td></td>
            </tr>
        </tbody>
    </table>
    @if($receive_item->type == 'return_item')
        {!! $configuration->short_paragraph_ar !!}
    @endif
    <div style="margin: auto;">
        <!--<h3 class="copyright">{{ __('admin.last words') }}</3>-->
    </div>
    <div style="margin: auto;">
        <!--<p class="copyright">{{ date('Y') }} &copy; Hyper. {{ __('admin.all_rights_reserved') }}</p>-->
    </div>
    <script>
    document.getElementById("company-name").innerHTML = "({{ session()->get('locale') == 'en' ? $receive_item->company->name_en : $receive_item->company->name_ar }})";
    document.getElementById("client-name").innerHTML = "({{ session()->get('locale') == 'ar' ? $receive_item->client->name_ar : $receive_item->client->name_en }})";
    document.getElementById("total-price").innerHTML = "({{ $arabicWords }})";
    
    window.print();
</script>

</body>

</html>
