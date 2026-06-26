<?php
require 'db.php';

// --- НАСТРОЙКИ ПАГИНАЦИИ ---
$limit = 4; // Показывать по 4 карточки на страницу (как в твоем примере)
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// --- ОБРАБОТКА ФИЛЬТРОВ И ПОИСКА ---
$where = [];
$params = [];

// 1. Поиск по названию
if (!empty($_GET['search'])) {
    $where[] = "title LIKE :search";
    $params[':search'] = '%' . $_GET['search'] . '%';
}

// 2. Фильтрация по жанру
if (!empty($_GET['genre']) && $_GET['genre'] !== 'all') {
    $where[] = "genre = :genre";
    $params[':genre'] = $_GET['genre'];
}

// 3. Сортировка
$sort = $_GET['sort'] ?? 'id';
$allowed_sorts = ['id', 'rating', 'views', 'year'];
if (!in_array($sort, $allowed_sorts)) $sort = 'id';
$order = ($_GET['order'] === 'asc') ? 'ASC' : 'DESC';

// Формируем WHERE clause
$sql_where = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

// --- ПОЛУЧЕНИЕ ДАННЫХ ДЛЯ ПАГИНАЦИИ ---
$count_sql = "SELECT COUNT(*) FROM shows $sql_where";
$stmt_count = $pdo->prepare($count_sql);
$stmt_count->execute($params);
$total_items = $stmt_count->fetchColumn();
$total_pages = ceil($total_items / $limit);

// --- ПОЛУЧЕНИЕ КАРТОЧЕК ---
$sql = "SELECT * FROM shows $sql_where ORDER BY $sort $order LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$shows = $stmt->fetchAll();

// Получаем список жанров для фильтра
$genres = $pdo->query("SELECT DISTINCT genre FROM shows")->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>StreamVibe Catalog</title>
    <!-- Твои стили остаются здесь -->
    <style>
        /* Добавь стили для панели управления */
        .catalog-controls { 
            display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap; align-items: center; 
            background: #1a1b23; padding: 15px; border-radius: 8px;
        }
        .catalog-controls select, .catalog-controls input { 
            padding: 8px; background: #333; color: white; border: 1px solid #444; border-radius: 4px; 
        }
        .pagination { display: flex; gap: 5px; margin-top: 20px; justify-content: center; }
        .pagination a { 
            padding: 8px 12px; background: #333; color: white; text-decoration: none; border-radius: 4px; 
        }
        .pagination a.active { background: #e50914; }
        .shows-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px; }
        
        /* Твой стиль карточки (адаптированный) */
        .movie-card { background: #1a1b23; border-radius: 8px; overflow: hidden; transition: transform 0.2s; }
        .movie-card:hover { transform: scale(1.03); }
        .movie-poster-wrapper img { width: 100%; height: auto; display: block; }
        .movie-meta { padding: 10px; display: flex; justify-content: space-between; font-size: 12px; color: #aaa; }
        .stars { color: #e50914; }
    </style>
</head>
<body style="background:#0f1014; color:white; font-family:sans-serif; padding:20px;">

    <h1>Каталог StreamVibe</h1>

    <!-- ПАНЕЛЬ УПРАВЛЕНИЯ (Поиск, Фильтр, Сортировка) -->
    <form class="catalog-controls" method="GET">
        <!-- Поиск -->
        <input type="text" name="search" placeholder="Поиск фильмов..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
        
        <!-- Фильтр по жанру -->
        <select name="genre">
            <option value="all">Все жанры</option>
            <?php foreach($genres as $g): ?>
                <option value="<?= $g ?>" <?= (($_GET['genre'] ?? '') == $g) ? 'selected' : '' ?>><?= $g ?></option>
            <?php endforeach; ?>
        </select>

        <!-- Сортировка -->
        <select name="sort" onchange="this.form.submit()">
            <option value="id" <?= ($sort=='id')?'selected':'' ?>>По умолчанию</option>
            <option value="rating" <?= ($sort=='rating')?'selected':'' ?>>По рейтингу</option>
            <option value="views" <?= ($sort=='views')?'selected':'' ?>>По просмотрам</option>
            <option value="year" <?= ($sort=='year')?'selected':'' ?>>По году</option>
        </select>
        
        <button type="submit" style="padding:8px 15px; background:#e50914; color:white; border:none; border-radius:4px; cursor:pointer;">Применить</button>
    </form>

    <!-- СЕТКА КАРТОЧЕК -->
    <div class="shows-grid">
        <?php if (empty($shows)): ?>
            <p style="grid-column: 1/-1; text-align:center;">Ничего не найдено :(</p>
        <?php else: ?>
            <?php foreach ($shows as $show): ?>
                <div class="movie-card">
                    <div class="movie-poster-wrapper">
                        <!-- Используем заглушку, если картинки нет -->
                        <img src="<?= htmlspecialchars($show['poster']) ?>" alt="<?= htmlspecialchars($show['title']) ?>" onerror="this.src='https://via.placeholder.com/300x450?text=No+Image'">
                    </div>
                    <div class="movie-meta">
                        <span><span class="stars">★</span> <?= $show['rating'] ?></span>
                        <span><?= htmlspecialchars($show['duration']) ?></span>
                    </div>
                    <div style="padding: 0 10px 10px;">
                        <strong><?= htmlspecialchars($show['title']) ?></strong>
                        <br><small style="color:#666"><?= $show['genre'] ?> • <?= $show['year'] ?></small>
                    </div>
                    
                    <!-- КНОПКА ДОБАВЛЕНИЯ В КОРЗИНУ (Пункт 3 чек-листа) -->
                    <form action="cart_add.php" method="POST" style="margin:0;">
                        <input type="hidden" name="show_id" value="<?= $show['id'] ?>">
                        <button type="submit" style="width:100%; padding:8px; background:#333; color:white; border:none; cursor:pointer; hover:bg:#e50914;">
                            Добавить в корзину
                        </button>
                    </form>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- ПАГИНАЦИЯ -->
    <?php if ($total_pages > 1): ?>
        <div class="pagination">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?page=<?= $i ?>&search=<?= urlencode($_GET['search'] ?? '') ?>&genre=<?= urlencode($_GET['genre'] ?? '') ?>&sort=<?= $sort ?>" 
                   class="<?= ($i == $page) ? 'active' : '' ?>">
                   <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>

</body>
</html>