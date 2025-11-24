<?php
include 'config.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = intval($_GET['id']);
    
    if ($id <= 0) {
        die("ID de producto inválido");
    }
    
    $sql = "SELECT * FROM productos WHERE id = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    if ($resultado->num_rows > 0) {
        $producto = $resultado->fetch_assoc();
    } else {
        die("Producto no encontrado");
    }
    
    $stmt->close();
} else {
    die("No se especificó un producto");
}

$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($producto['nombre']); ?> - Belleza Express</title>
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
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
        }
        
        .back-btn {
            display: inline-block;
            margin-bottom: 20px;
            padding: 12px 25px;
            background: #2196F3;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: background 0.3s;
        }
        
        .back-btn:hover {
            background: #1976D2;
        }
        
        .product-detail {
            background: #f7b299ff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        
        .product-header {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            padding: 40px;
        }
        
        .image-section {
            position: relative;
        }
        
        .product-image {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 15px;
            background: #f5f5f5;
        }
        
        .no-image-large {
            width: 100%;
            height: 400px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.3em;
        }
        
        .info-section h1 {
            color: #333;
            font-size: 2.2em;
            margin-bottom: 15px;
        }
        
        .product-brand {
            color: #ff7f50;
            font-size: 1.3em;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .product-type {
            color: #666;
            font-size: 1.1em;
            margin-bottom: 20px;
        }
        
        .product-price {
            font-size: 2.5em;
            color: #4CAF50;
            font-weight: bold;
            margin: 20px 0;
        }
        
        .stock-info {
            font-size: 1.2em;
            color: #2196F3;
            font-weight: bold;
            margin-bottom: 30px;
        }
        
        .description-section {
            padding: 40px;
            background: #f1ccbeff;
            border-top: 1px solid #e0e0e0;
        }
        
        .description-section h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 1.5em;
        }
        
        .description-text {
            font-size: 1.1em;
            line-height: 1.7;
            color: #555;
        }
        
        .action-buttons {
            padding: 30px 40px;
            background: #f7b299ff;
            border-top: 1px solid #e0e0e0;
            display: flex;
            gap: 15px;
        }
        
        .btn {
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            font-size: 1.1em;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: #ff7f50;
            color: white;
            flex: 1;
        }
        
        .btn-primary:hover {
            background: #ff723fff;
        }
        
        .btn-secondary {
            background: #2196F3;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #1976D2;
        }
        
        @media (max-width: 768px) {
            .product-header {
                grid-template-columns: 1fr;
                gap: 20px;
                padding: 20px;
            }
            
            .product-image, .no-image-large {
                height: 300px;
            }
            
            .info-section h1 {
                font-size: 1.8em;
            }
            
            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-btn">← Volver a la tienda</a>
        
        <div class="product-detail">
            <div class="product-header">
                <div class="image-section">
                    <?php if(!empty($producto['imagen'])): ?>
                        <img src="<?php echo htmlspecialchars($producto['imagen']); ?>" 
                             alt="<?php echo htmlspecialchars($producto['nombre']); ?>" 
                             class="product-image">
                    <?php else: ?>
                        <div class="no-image-large">
                            📷 Imagen no disponible
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="info-section">
                    <h1><?php echo htmlspecialchars($producto['nombre']); ?></h1>
                    <p class="product-brand"><?php echo htmlspecialchars($producto['marca']); ?></p>
                    <p class="product-type">Categoría: <?php echo htmlspecialchars($producto['tipo']); ?></p>
                    
                    <div class="product-price">$<?php echo number_format($producto['precio'], 2); ?></div>
                    
                    <div class="stock-info">
                        ✅ <?php echo $producto['stock']; ?> unidades en stock
                    </div>
                </div>
            </div>
            
            <div class="description-section">
                <h2>📋 Descripción del Producto</h2>
                <p class="description-text"><?php echo htmlspecialchars($producto['descripcion']); ?></p>
            </div>
            
            <div class="action-buttons">
                <a href="index.php" class="btn btn-primary">← Seguir comprando</a>
                <button class="btn btn-secondary" onclick="alert('Producto agregado al carrito')">
                    🛒 Agregar al carrito
                </button>
            </div>
        </div>
    </div>
</body>
</html>