<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>DWES05 Microservicios</title>
    <style>
        body {
            font-family: Arial;
            margin: 40px;
            background: #f4f4f4;
        }
        .card {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table th,
        table td {
            border: 1px solid #ccc;
            padding: 10px;
        }
        table th {
            background: #eee;
        }
    </style>
</head>
<body>

<h1>Aplicación Microservicios DWES05</h1>

<div class="card">
    <h2>Productos (Laravel + MySQL)</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Stock</th>
        </tr>

        @foreach($products as $product)
        <tr>
            <td>{{ $product->id }}</td>
            <td>{{ $product->name }}</td>
            <td>{{ $product->price }}</td>
            <td>{{ $product->stock }}</td>
        </tr>
        @endforeach
    </table>
</div>

<div class="card">
    <h2>Valoraciones (Spring Boot)</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Producto</th>
            <th>Usuario</th>
            <th>Comentario</th>
            <th>Rating</th>
        </tr>

        @foreach($reviews as $review)
        <tr>
            <td>{{ $review['id'] }}</td>
            <td>{{ $review['productId'] }}</td>
            <td>{{ $review['userName'] }}</td>
            <td>{{ $review['comment'] }}</td>
            <td>{{ $review['rating'] }}</td>
        </tr>
        @endforeach
    </table>
</div>

</body>
</html>