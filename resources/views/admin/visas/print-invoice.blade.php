<!DOCTYPE html>
<html lang="en">
<head>
    <title>Travel ERP </title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />



    @include('admin.includes.favicon')
    @include('admin.includes.styles')
    @vite(['resources/scss/admin/visa-detail-view.scss'])
    <style>
        .content {
            position: absolute;
            left: 0;
            top: 0;
            width: calc(100% - 0px);
            height: 100%;
            transition: all 0.5s ease;
            overflow: auto;
        }
    </style>

     <!--[if lt IE 9]>
         <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
         <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
         <link rel='stylesheet' href="css/ie/ie8.css">
     <![endif]-->
     

</head>
<body>
    <div id="main-wrapper">
        <div class="content scrollbar" id="fullpage" style="background-color: #f0f1f7;">
            <div class="content-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card table-card">
                            <div class="card-body p-0">
                                <div class="tab-content">
                                    <div class="tab-pane fade show active" role="tabpanel" id="invoice">
                                        <div class="wrapper-invoice">
                                            <div class="company-info">
                                                <div class="invoice-logo-brand">
                                                    <img src="{{ asset('images/admin/logo.png') }}" alt="" />
                                                </div>
                                                <div class="invoice-information">
                                                    <p><b>Travel ERP</b> </p>
                                                    <p>Banani </p>
                                                    <p><b>Mobile </b> : 01898765487</p>
                                                    <p><b>Email </b>: example@gmail.com</p>
                                                    <p>www.travel-erp.com</p>
                                                    <p>www.facebook.com/travel-erp</p>
                                                </div>
                                            </div>
        
        
                                            <hr>
                                            <div class="invoice-head">
                                                <div class="head client-info">
                                                    <p>Invoice To,</p>
                                                    <p><b>Name </b> : Abdul Karim</p>
                                                </div>
                                                <div class="head client-data">
                                                    <p><b>Invoice Date </b> : 02 Apr, 2024</p>
                                                    <p><b>Invoice No </b> : IV-00000234</p>
                                                    <p><b>Sales Date </b> : 02 Apr, 2024</p>
                                                    <p><b>Sales By </b> : Dev - Saler - 1</p>
                                                </div>
                                            </div>
                                            <!-- invoice body-->
                                            <div class="invoice-body">
                                                <table class="table">
                                                    <thead>
                                                        <tr>
                                                            <th>SL</th>
                                                            <th>Service</th>
                                                            <th>Visiting Country</th>
                                                            <th>Visa Type</th>
                                                            <th>Unit Price</th>
                                                            <th>Subtotal</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>1</td>
                                                            <td>Invoice(Visa)</td>
                                                            <td>Singapore</td>
                                                            <td>Travel Visa</td>
                                                            <td>Tk. 75.000</td>
                                                            <td>Tk. 75.000</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <div class="flex-table">
                                                    <div class="flex-column"></div>
                                                    <div class="flex-column">
                                                        <table class="table-subtotal">
                                                            <tbody>
                                                                <tr>
                                                                    <td>Subtotal</td>
                                                                    <td>Tk.80.000</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>PPN 10%</td>
                                                                    <td>Tk.5.000</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Credit</td>
                                                                    <td>Tk.0</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <!-- invoice total  -->
                                                <div class="invoice-total-amount">
                                                    <p>Total : Tk.80.000</p>
                                                </div>
                                            </div>
                                            <!-- invoice footer -->
                                            <div class="invoice-footer">
                                                <p>Thankyou</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    @include('admin.includes.scripts')

    <script>
        window.onload = function() {
            window.print();
            window.onafterprint = function() {
                window.close();
            }
        }
    </script>

</body>
</html>
