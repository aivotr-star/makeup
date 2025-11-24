<?php
include 'config.php';

// Procesar búsqueda si existe
$busqueda = "";
if(isset($_GET['buscar']) && !empty($_GET['buscar'])) {
    $busqueda = $conexion->real_escape_string($_GET['buscar']);
    $sql = "SELECT * FROM productos 
            WHERE nombre LIKE '%$busqueda%' 
            OR marca LIKE '%$busqueda%' 
            OR tipo LIKE '%$busqueda%' 
            OR descripcion LIKE '%$busqueda%'";
} else {
    $sql = "SELECT * FROM productos";
}

$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Tienda de Maquillaje</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #f3cb9eff 0%, rgba(247, 173, 70, 1) 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .bg-orange {
      background-color: #ff7f50; /* Coral/Naranja */
    }
    .text-orange {
      color: #ff7f50;
    }
    .btn-orange {
      background-color: #ff7f50;
      color: white;
      border: none;
    }
    .btn-orange:hover {
      background-color: #e76e3c;
    }
    footer {
      background-color: #ff7f50;
    }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header {
            text-align: center;
            margin-bottom: 40px;
            padding: 30px;
            background: #f1ccbeff;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .header h1 {
            color: #FF7F50;
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        
        .header p {
            color: #666;
            font-size: 1.1em;
        }
        
        .search-container {
            background: #f1ccbeff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .search-form {
            display: flex;
            gap: 15px;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .search-input {
            flex: 1;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1em;
            transition: border-color 0.3s;
        }
        
        .search-input:focus {
            outline: none;
            border-color: #FF7F50;
        }
        
        .search-btn {
            padding: 15px 30px;
            background: #FF7F50;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 1em;
            transition: background 0.3s;
        }
        
        .search-btn:hover {
            background: #ff703cff;
        }
        
        .clear-search {
            padding: 15px 20px;
            background: #FF7F50;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            display: inline-block;
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
        }
        
        .product-card {
            background: #f1ccbeff;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }
        
        .product-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            background: WHITE;
        }
        
        .no-image {
            width: 100%;
            height: 250px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #f1ccbeff;
            font-size: 1.2em;
        }
        
        .product-info {
            padding: 25px;
        }
        
        .product-name {
            color: #333;
            font-size: 1.4em;
            margin-bottom: 10px;
        }
        
        .product-brand {
            color: #FF7F50;
            font-weight: bold;
            margin-bottom: 8px;
        }
        
        .product-type {
            color: #666;
            margin-bottom: 12px;
            font-size: 0.9em;
        }
        
        .product-description {
            color: #777;
            line-height: 1.5;
            margin-bottom: 15px;
            font-size: 0.95em;
        }
        
        .product-price {
            font-size: 1.8em;
            color: #4CAF50;
            font-weight: bold;
            margin: 15px 0;
        }
        
        .product-stock {
            color: #2196F3;
            font-weight: bold;
            margin-bottom: 20px;
            font-size: 1.1em;
        }
        
        .view-details-btn {
            display: block;
            width: 100%;
            padding: 15px;
            background: #FF7F50;
            color: white;
            text-decoration: none;
            text-align: center;
            border-radius: 8px;
            font-size: 1.1em;
            font-weight: bold;
            transition: background 0.3s;
        }
        
        .view-details-btn:hover {
            background: #ff703cff;
        }
        
        .no-products {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 15px;
            grid-column: 1 / -1;
        }
        
        .no-products h3 {
            color: #666;
            margin-bottom: 15px;
        }
        
        @media (max-width: 768px) {
            .search-form {
                flex-direction: column;
            }
            
            .products-grid {
                grid-template-columns: 1fr;
            }
            
            .header h1 {
                font-size: 2em;
            }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg bg-orange navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Base</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#">Inicio</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Productos</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Contacto</a></li>
      </ul>
    </div>
  </div>
</nav>
    <div class="container">
        <div class="header">
            <h1>💄 MAKEUP LOVERS</h1>
            <p>Multi cosas de MAQUILLAJE, a buen precio</p>
        </div>
        
        <div class="search-container">
            <form method="GET" action="" class="search-form">
                <input type="text" name="buscar" class="search-input" 
                       placeholder="Buscar productos por nombre, marca o tipo..." 
                       value="<?php echo htmlspecialchars($busqueda); ?>">
                <button type="submit" class="search-btn">🔍 Buscar</button>
            </form>
            
            <?php if(!empty($busqueda)): ?>
                <div style="text-align: center; margin-top: 15px;">
                    <a href="index.php" class="clear-search">🗑️ Limpiar búsqueda</a>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="products-grid">
            <?php if ($resultado->num_rows > 0): ?>
                <?php while($producto = $resultado->fetch_assoc()): ?>
                    <div class="product-card">
                        <?php if(!empty($producto['imagen'])): ?>
                            <img src="<?php echo htmlspecialchars($producto['imagen']); ?>" 
                                 alt="<?php echo htmlspecialchars($producto['nombre']); ?>" 
                                 class="product-image">
                        <?php else: ?>
                            <div class="no-image">
                                📷 Imagen no disponible
                            </div>
                        <?php endif; ?>
                        
                        <div class="product-info">
                            <h3 class="product-name"><?php echo htmlspecialchars($producto['nombre']); ?></h3>
                            <p class="product-brand"><?php echo htmlspecialchars($producto['marca']); ?></p>
                            <p class="product-type">Tipo: <?php echo htmlspecialchars($producto['tipo']); ?></p>
                            <p class="product-description"><?php echo htmlspecialchars($producto['descripcion']); ?></p>
                            
                            <div class="product-price">$<?php echo number_format($producto['precio'], 2); ?></div>
                            <div class="product-stock">📦 <?php echo $producto['stock']; ?> unidades disponibles</div>
                            
                            <a href="consultar_producto.php?id=<?php echo $producto['id']; ?>" class="view-details-btn">
                                👀 Ver detalles completos
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-products">
                    <h3>No se encontraron productos</h3>
                    <p>Intenta con otros términos de búsqueda o <a href="index.php">ve todos los productos</a></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <!-- FOOTER -->
<footer class="text-white text-center p-3">
  © 2025 - Todos los derechos reservados :D
</footer>

    <?php $conexion->close(); ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>