<style>
@font-face{
    font-family: 'Courier New, Courier, monospace';
}
body {
            font-family: 'Courier New', 'monospace';
            background-color: ;
    }
h2{
            font-weight: 800;
        }
        .invoice {
            width: 100%;
            margin: 20px auto;
            padding: 20px;
            height: 100vh;
        }

        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .invoice-header-left {
            flex: 1;
        }

        .invoice-header-right {
            flex: 1;
            text-align: right;
        }

        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20%;
        }

        .invoice-table th,
        .invoice-table td {
            border: 1px solid #000;
            padding: 10px;
            text-align: center;
        }

        .invoice-table th {
            background-color: #E64A19;
            color: #fff;
            font-weight: bold;
            text-align: center;
        }

        .invoice-total {
            float: right;
        }
    </style>


<div class="invoice">
    <div class="invoice-header">
        <div class="invoice-header-left">

            <h1>{{$title}}</h1>
            <p>avenida Eduardo Mondlane, n22</p>
            <p>Email: farmaciamaputo@maputo.com</p>
            <p>Numero de telefone: +258 84 69 00 855</p>
        </div>
        <div class="invoice-header-right">
            <h2></h2>
            <p></p>
            <p>Data: {{$date}}</p>
        </div>
    </div>

    <table class="invoice-table">
        <thead>
            <tr>
                <th scope="col">Id</th>
                <th scope="col">batch id</th>
                <th scope="col">data de validade</th>
                <th scope="col">quantidade</th>
                <th scope="col">preco por unidade</th>
                <th scope="col">rate</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($stock as $value )

            <tr>
                <td>{{!empty($value->getMedicineName->name) ? $value->getMedicineName->name : ''}}</td>
                <td>{{$value->batch_id}}</td>
                <td>{{$value->exp_date}}</td>
                <td>{{$value->quantity}}</td>
                <td>{{$value->mrp}}</td>
                <td>{{$value->rate}}</td>
            </tr>
           @endforeach
        </tbody>
    </table>



    <div class="invoice-footer">
      <div class="text-center mt-3">
<p>Thank you for your support</p>

</div>
    </div>
</div>
