<?php
$host = "127.0.0.1";
$dbname = "shoptime";
$username = "root";
$password = "";

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $username,
        $password
    );

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "SELECT * FROM products";
    $stmt = $conn->query($sql);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    die("Базаға қосылу қатесі: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="kk">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>ShopTime дүкені</title>

<style>
body {
    font-family: Arial;
    background: #f5f3ff;
    margin: 0;
}

header {
    background: #6c3cff;
    color: white;
    text-align: center;
    padding: 25px;
}

h1 {
    margin: 0;
}

.container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    padding: 25px;
}

.card {
    background: white;
    border-radius: 15px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 4px 10px #ddd;
}

.card img {
    width: 100%;
    height: 150px;
    object-fit: contain;
}

.price {
    color: #6c3cff;
    font-size: 22px;
    font-weight: bold;
}

button {
    background: #6c3cff;
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 8px;
    cursor: pointer;
}

button:hover {
    background: #4b20cc;
}
</style>
</head>

<body>

<header>
    <h1>🛍️ ShopTime</h1>
    <p>Менің интернет дүкенім</p>
</header>

<div class="container">

<?php foreach($products as $product): ?>

<div class="card">

    <img
    src="<?= htmlspecialchars($product['image'] ?? '') ?>"
    alt="Тауар">

    <h2>
        <?= htmlspecialchars($product['name']) ?>
    </h2>

    <p class="price">
        <?= htmlspecialchars($product['price']) ?> ₸
    </p>

    <p>
        <?= htmlspecialchars($product['description'] ?? '') ?>
    </p>

    <button onclick="alert('Тауар таңдалды!')">
        🛒 Сатып алу
    </button>

</div>

<?php endforeach; ?>

</div>

</body>
</html>