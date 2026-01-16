
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{__('admin.print Transaction')}}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>



.body-ar .col-6 h2 strong{
    margin: 0 15px;
}
        body {
            font-family: 'Lato', sans-serif;
            padding: 5px;
            
        }
        .body-ar{
            direction: rtl;
        }
        .header img {
            width: 700px;
        }
        
        .hello-title {
            line-height: 20px;
            color: rgb(0, 65, 90);
        }
        
        .title,
        .data {
            width: 160px;
            line-height: 20px;
        }
        .title {
            color: rgb(0, 65, 90);
        }
        
        .status {
            color: rgb(0, 65, 90);
            font-weight: 700;
        }
        
        #ContentArea {
            padding: 20px 0;
            width: 50%;
            text-align: center;
        }
        
        .emailContent {
            width: 600px;
            padding: 0 50px;
            display: flex;
            font-family: Lato;
            font-weight: Regular;
            font-size: 12px;
            line-height: 15px;
            border-top: 2px rgba(234, 234, 234, 0.5) solid;
        }
        
        .paymentDetails {
            padding: 15px;
            /*! display: flex; */
            font-family: Lato;
            font-weight: Regular;
            font-size: 12px;
            line-height: 15px;
            border-top: 2px rgba(234, 234, 234, 0.5) solid;
        }
        
        .img {
            padding: 0 5px;
        }
        
        .bottomContent {
            border-bottom: 1px rgba(234, 234, 234, 0.5) solid;
            padding: 20px 50px;
        }
        
        .Support {
            width: 1000px;
            padding: 2px 50px;
        }
        
        .copyright {
            font-family: Lato;
            font-weight: Regular;
            font-size: 13px;
            text-align: center;
        }
        
        .spacing {
            padding: 5px;
            white-space: nowrap;
        }
        
        .black {
            color: black;
        }
        .row{
            display: flex;
            justify-content: space-between;
        }
        .row .col-6{
            width: 50%;
        }
        .row .col-7{
            width: 50%;
        }
        .row .col-7 p{
            display: flex;
        }
        .row .col-5{
            width: 35%;
        }
        
        h4{
            margin: 0;
        }
        
        .row .col-5.more{
            width: 35%;
        }
        .row .col-5.more p strong{
            width: 80px;
        }
        /*.col-6 p, .col-7 p{*/
        /*    margin: 5px 0 0;*/
        /*    justify-content: space-between;*/
        /*    display: flex;*/
        /*    width: 100%;*/
        /*}*/
        .body-ar .col-6 h2{
            margin: 5px 0 0;
            justify-content: flex-end;
            display: flex;
            width: 100%;
        }
        .float-right{
            float: right;
            text-align: right;
        }
        .background-dark{
            background-color: #f5f5f5;
            padding: 10px;
        }
        table, th, td{
            border: 1px solid #e0e0e0;
            border-collapse: collapse;
            text-align: inherit;
        }
        .mb-1{margin-bottom: 5px;}
        
        .ta-0 {text-align: right;}
        
        .mb-{margin-bottom: 0;}
        .card-title{margin-top: 0;}
        .col-12{width: 100%;}
        hr{
            margin: 25px 0;
        }
        .w20{
            width: 20px;
        }
        .w50{
            width: 50px;
        }
        .vs-size{
            width: 5%;
        }
        .s-size{
            width: 12%;
        }
        .m-size{
            width: 18%;
        }
        .b-size{
            width: 300px;
        }
        .text-center{
            text-align: center;
        }
        .row .col-5 p strong, .row .col-5 h2 strong {
            width: 120px;
            
        }
        .row .col-7 p strong{
            width: 160px;
        }
        .row .col-7 p span{
            
            width: 300px;
        }
    
    
    
    </style>
</head>
    @if(session()->get('locale') == 'ar')
        <body class="body-ar">
    @else
        <body>
    @endif
    <div class="row">
        <div class="col-6">
            <img width="100" src="{{asset('uploads/configurations/source/'.$configuration->logo1)}}">
        </div>
        <div class="col-5 more">
            <p class="mb-0"><strong>{{__('admin.company')}} :</strong>  {{session()->get('locale')  == 'en' ? $st_trans_head->company->name_en : $st_trans_head->company->name_ar }}</p>
            <p class="mb-1"><strong>{{__('admin.branch')}} :</strong> {{session()->get('locale')  == 'en' ? $st_trans_head->branch->name_en : $st_trans_head->branch->name_ar}}</p>
        </div>
        
    </div>
    <div class="row"><div class="col-12"><hr></div></div>
    <div class="row">
        <div class="col-7">
            <p class="mb-1"><strong  style="display: inline-block;">{{__('admin.trans_type')}} :</strong> <span style="" class="ta-0">{{__('admin.'.$st_trans_head->trans_type)}} - {{__('admin.'.$st_trans_head->type)}} - {{$st_trans_head->invoice_number}}</span></p>
            <p class="mb-1"><strong  style="display: inline-block;">{{__('admin.client')}} :</strong> <span style="" class="ta-0">{{session()->get('locale') == 'ar' ? $st_trans_head->client->name_ar :  $st_trans_head->client->name_en}}</span></p>
            <p class="mb-0"><strong  style="display: inline-block;">{{__('admin.date')}} :</strong> <span style="" class="ta-0">{{ \Carbon\Carbon::parse($st_trans_head->date)->format('d-m-Y') }}</span></p>
            <p class="mb-0"><strong  style="display: inline-block;">{{__('admin.due_date')}} :</strong> <span style="" class="ta-0">{{ \Carbon\Carbon::parse($st_trans_head->due_date)->format('d-m-Y') }}</span></p>
            @if($st_trans_head->note)
                <p class="mb-0"><strong  style="display: inline-block;">{{__('admin.note')}} :</strong> <span style="" class="ta-0">{{$st_trans_head->note}}</span></p>
            @endif
        </div>
        <div class="col-5">
            <p style="display:flex; justify-content-between" class="mb-1"><strong style="display: inline-block;">{{__('admin.acc_currency_id')}} :</strong> <span style="" class="ta-0">{{session()->get('locale') == 'ar' ? $st_trans_head->acc_currency->name_ar :  $st_trans_head->acc_currency->name_en}}</span></p>
            <p style="display:flex; justify-content-between" class="mb-1"><strong style="display: inline-block;">{{__('admin.total_value_head')}} :</strong> <span style="" class="ta-0">{{number_format($st_trans_head->total_value,2, '.', ',')}}</span></p>
            <p style="display:flex; justify-content-between" class="mb-0"><strong style="display: inline-block;">{{__('admin.total_discount_head')}} :</strong> <span style="" class="ta-0">{{number_format($st_trans_head->total_discount,2, '.', ',')}}</span></p>
            <p style="display:flex; justify-content-between" class="mb-0"><strong style="display: inline-block;">{{__('admin.total_tax_head')}} :</strong> <span style="" class="ta-0">{{number_format($st_trans_head->total_tax,2, '.', ',')}}</span></p>
            <p style="display:flex; justify-content-between" class="mb-0"><strong style="display: inline-block;">{{__('admin.total_invoice_head')}} :</strong> <span style="" class="ta-0">{{number_format($st_trans_head->total_invoice,2, '.', ',')}}</span></p>
        </div>
   
    </div>
    
    <table class="paymentDetails" style="margin: 10px auto">
        <thead>
            <th class="title spacing vs-size">{{__('admin.serial')}}</th>
            <th class="title spacing m-size">{{__('admin.product')}}</th>
            <!--<th class="title spacing vs-size">{{__('admin.unit')}}</th>-->
            <th class="title spacing vs-size text-center">{{__('admin.quantity')}}</th>
            <th class="title spacing vs-size">{{__('admin.price')}}</th>
            <th class="title spacing vs-size">{{__('admin.total_value')}}</th>
            <th class="title spacing vs-size">{{__('admin.discount')}}</th>
            <th class="title spacing vs-size">{{__('admin.tax')}}</th>
            <th class="title spacing vs-size">{{__('admin.total_invoice')}}</th>
            <!--<th class="title spacing b-size">{{__('admin.note')}}</th>-->

        </thead>
        {{--@php $sum_credit=0;$sum_debit=0; @endphp--}}
        @foreach($st_trans_head->st_trans_details as $st_trans_detail)
        {{--@php $sum_credit+=$st_trans_detail->credit_amount;$sum_debit+=$st_trans_detail->debit_amount; @endphp--}}
            <tr>
                <td class="title spacing text-center">{{$st_trans_detail->serial}}</td>
                <td class="title spacing" style="min-width: 140px; white-space: break-spaces; max-width: 140px;">{{session()->get('locale')=='en' ? $st_trans_detail->product->name_en : $st_trans_detail->product->name_ar}}</td>
                <!--<td class="title spacing ">{{session()->get('locale')=='en' ? $st_trans_detail->unit->name_en : $st_trans_detail->unit->name_ar}}</td>-->
                <td class="title text-end spacing text-center" >{{$st_trans_detail->quantity}}</td>
                <td class="title text-end spacing ">{{number_format($st_trans_detail->price,2, '.', ',')}}</td>
                <td class="title text-end spacing ">{{number_format($st_trans_detail->total_value,2, '.', ',')}}</td>
                <td class="title text-end spacing ">{{number_format($st_trans_detail->discount,2, '.', ',')}}</td>
                <td class="title text-end spacing ">{{number_format($st_trans_detail->tax,2, '.', ',')}}</td>
                <td class="title text-end spacing ">{{number_format($st_trans_detail->total_invoice,2, '.', ',')}}</td>
                <!--<td class="title spacing ">{{$st_trans_detail->note}}</td>-->
            </tr>
        @endforeach
       <tr>
            <td class="title text-end spacing "  style="min-width: 100px; white-space: break-spaces; max-width: 100px;" colspan="4">{{__('admin.total')}} : <span> {{ $arabicWords }}</span> {{session()->get('locale') == 'ar' ? $st_trans_head->acc_currency->name_ar :  $st_trans_head->acc_currency->name_en}} <span></span><span>{{ __('admin.nothing_else') }}</span></td>
            <td class="title text-end spacing ">{{number_format($st_trans_head->total_value,2, '.', ',')}}</td>
            <td class="title text-end spacing ">{{number_format($st_trans_head->total_discount,2, '.', ',')}}</td>
            <td class="title text-end spacing ">{{number_format($st_trans_head->total_tax,2, '.', ',')}}</td>
            <td class="title text-end spacing ">{{number_format($st_trans_head->total_invoice,2, '.', ',')}}</td>
            <!--<td class="title spacing "></td>-->
       </tr>
    </table>

 

    

    <!--<div style="margin: auto">-->
    <!--    <p class="copyright black">{{date('Y')}} &copy; Hyper. All Rights Reserved</p>-->
    <!--</div>-->
    <script>
        window.print();
    </script>

</body>
</html>