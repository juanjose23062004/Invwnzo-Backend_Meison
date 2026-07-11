<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            font-size: 12px;
        }

        th {
            background: #f5f5f5;
        }

        h1 {
            text-align: center;
        }
    </style>

</head>

<body>

    <h1>Reporte de Productos - Invenzo</h1>

    <table>

        <thead>

            <tr>

                <th>ID</th>
                <th>Nombre</th>
                <th>Código</th>
                <th>Cantidad</th>
                <th>Stock mínimo</th>

            </tr>

        </thead>

        <tbody>

            @foreach ($productos as $producto)
                <tr>

                    <td>{{ $producto->id }}</td>

                    <td>{{ $producto->nombre }}</td>

                    <td>{{ $producto->codigo }}</td>

                    <td>{{ $producto->cantidad }}</td>

                    <td>{{ $producto->stock_minimo }}</td>

                </tr>
            @endforeach

        </tbody>

    </table>

</body>

</html>
