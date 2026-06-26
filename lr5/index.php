<?php include 'reviews.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>StreamVibe - Movies & Shows</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- Шапка сайта -->
  <header class="header">
    <div class="header-container">
      
     <!-- Логотип (Фото-заглушка) -->
      <!-- === ПРОСТО ЗАМЕНИТЕ logo.png НА НАЗВАНИЕ ВАШЕЙ КАРТИНКИ-ЛОГОТИПА === -->
      <a href="#" class="logo-image-wrapper">
        <img src="image/logo.png" alt="StreamVibe Logo" class="logo-picture">
      </a>

      <!-- Навигация -->
      <nav class="nav">
        <ul class="nav-list">
          <li class="nav-item"><a href="#" class="nav-link">Home</a></li>
          <li class="nav-item"><a href="#" class="nav-link active">Movies & Shows</a></li>
          <li class="nav-item"><a href="#" class="nav-link">Support</a></li>
          <li class="nav-item"><a href="#" class="nav-link">Subscriptions</a></li>
        </ul>
      </nav>

      <!-- Правые иконки (Фото-заглушки) -->
      <div class="header-actions">
        <!-- === ЗАМЕНИТЕ search.png НА НАЗВАНИЕ ВАШЕЙ КАРТИНКИ ПОИСКА === -->
        <button class="action-btn" aria-label="Поиск">
          <img src="image/search.png" alt="Поиск" class="header-icon-img">
        </button>
        <!-- === ЗАМЕНИТЕ bell.png НА НАЗВАНИЕ ВАШЕЙ КАРТИНКИ УВЕДОМЛЕНИЙ === -->
        <button class="action-btn" aria-label="Уведомления">
          <img src="image/bell.png" alt="Уведомления" class="header-icon-img">
        </button>
      </div>

    </div>
  </header>

  <!-- Главный баннер (Hero Section) -->
  <main class="hero-section">
    <div class="hero-container">
      
      <!-- Фоновое изображение и контент -->
      <div class="hero-banner">
        <div class="hero-overlay"></div>
        
        <div class="hero-content">
          <h1 class="hero-title">Avengers : Endgame</h1>
          <p class="hero-description">
            With the help of remaining allies, the Avengers must assemble once more in order to undo Thanos's actions and undo the chaos to the universe, no matter what consequences may be in store, and no matter who they face... Avenge the fallen.
          </p>
          
          <!-- Кнопки управления -->
          <div class="hero-controls">
            <button class="btn-play">
              <span class="btn-icon">▶</span> Play Now
            </button>
            <img src="image/plus.png" alt="Add" class="btn-img-icon">
            <img src="image/like.png" alt="Like" class="btn-img-icon">
            <img src="image/volume.png" alt="Volume" class="btn-img-icon">
          </div>
        </div>

        <!-- Стрелки навигации слайдера -->
        <button class="slider-arrow arrow-left" aria-label="Назад">←</button>
        <button class="slider-arrow arrow-right" aria-label="Вперед">→</button>

        <!-- Индикаторы слайдов (точки) -->
        <div class="slider-dots">
          <span class="dot active"></span>
          <span class="dot"></span>
          <span class="dot"></span>
          <span class="dot"></span>
        </div>

      </div>

    </div>
  </main>
  <!-- Секция жанров и топ-10 -->
  <section class="movies-content">
    <div class="content-container">

     <!-- ================= БЛОК: SHOWS - OUR GENRES ================= -->
      <div class="section-block separator-top">
        
        <div class="badge-container">
          <span class="badge-shows">Movies</span>
        </div>

        <div class="section-header">
          <h2 class="section-title">Our Genres</h2>
          <div class="section-navigation">
            <button class="nav-arrow" aria-label="Назад">←</button>
            <div class="nav-indicators">
              <span class="indicator-line active"></span>
              <span class="indicator-line"></span>
              <span class="indicator-line"></span>
            </div>
            <button class="nav-arrow" aria-label="Вперед">→</button>
          </div>
        </div>

        <div class="genres-grid">
          
          <!-- Карточка 1: Action -->
          <a href="#" class="genre-card">
            <div class="genre-images-grid">
              <img src="image/Our Genres1.png" alt="Action 1" class="genre-img-thumb collage-thumb-wide">
              <img src="image/Our Genres2.png" alt="Action 3" class="genre-img-thumb collage-thumb-wide">
            </div>
            <div class="genre-footer">
              <span class="genre-name">Action</span>
              <span class="genre-arrow">→</span>
            </div>
          </a>

          <!-- Карточка 2: Adventure -->
          <a href="#" class="genre-card">
            <div class="genre-images-grid">
              <img src="image/Our Genres3.png" alt="Adventure 1" class="genre-img-thumb collage-thumb-wide">
              <img src="image/Our Genres4.png" alt="Adventure 3" class="genre-img-thumb collage-thumb-wide">
            </div>
            <div class="genre-footer">
              <span class="genre-name">Adventure</span>
              <span class="genre-arrow">→</span>
            </div>
          </a>

          <!-- Карточка 3: Comedy -->
          <a href="#" class="genre-card">
            <div class="genre-images-grid">
              <img src="image/Our Genres5.png" alt="Comedy 1" class="genre-img-thumb collage-thumb-wide">
              <img src="image/Our Genres6.png" alt="Comedy 3" class="genre-img-thumb collage-thumb-wide">
            </div>
            <div class="genre-footer">
              <span class="genre-name">Comedy</span>
              <span class="genre-arrow">→</span>
            </div>
          </a>

          <!-- Карточка 4: Drama -->
          <a href="#" class="genre-card">
            <div class="genre-images-grid">
              <img src="image/Our Genres7.png" alt="Drama 1" class="genre-img-thumb collage-thumb-wide">
              <img src="image/Our Genres8.png" alt="Drama 3" class="genre-img-thumb collage-thumb-wide">
            </div>
            <div class="genre-footer">
              <span class="genre-name">Drama</span>
              <span class="genre-arrow">→</span>
            </div>
          </a>

          <!-- Карточка 5: Horror -->
          <a href="#" class="genre-card">
            <div class="genre-images-grid">
              <img src="image/Our Genres9.png" alt="Horror 1" class="genre-img-thumb collage-thumb-wide">
              <img src="image/Our Genres10.png" alt="Horror 3" class="genre-img-thumb collage-thumb-wide">
            </div>
            <div class="genre-footer">
              <span class="genre-name">Horror</span>
              <span class="genre-arrow">→</span>
            </div>
          </a>

        </div>
      </div>


      <!-- ================= БЛОК: POPULAR TOP 10 IN GENRES ================= -->
      <div class="section-block">
        <!-- Заголовок и навигация блока -->
        <div class="section-header">
          <h2 class="section-title">Popular Top 10 In Genres</h2>
          <div class="section-navigation">
            <button class="nav-arrow" aria-label="Назад">←</button>
            <div class="nav-indicators">
              <span class="indicator-line active"></span>
              <span class="indicator-line"></span>
              <span class="indicator-line"></span>
            </div>
            <button class="nav-arrow" aria-label="Вперед">→</button>
          </div>
        </div>

        <!-- Сетка карточек топ-10 -->
        <div class="top-grid">
          <!-- Топ 1: Action -->
          <a href="#" class="top-card">
            <div class="top-images-grid">
              <img src="image/Top10Genres1.png" alt="Top Action 1" class="genre-img-thumb">
              <img src="image/Top10Genres2.png" alt="Top Action 2" class="genre-img-thumb">
              <img src="image/Top10Genres3.png" alt="Top Action 3" class="genre-img-thumb">
              <img src="image/Top10Genres4.png" alt="Top Action 4" class="genre-img-thumb">
            </div>
            <div class="top-footer">
              <div class="top-tag">Top 10 In</div>
              <div class="top-row">
                <span class="genre-name">Action</span>
                <span class="genre-arrow">→</span>
              </div>
            </div>
          </a>

          <!-- Топ 2: Adventure -->
          <a href="#" class="top-card">
            <div class="top-images-grid">
              <img src="image/Top10Genres5.png" alt="Top Adventure 1" class="genre-img-thumb">
              <img src="image/Top10Genres6.png" alt="Top Adventure 2" class="genre-img-thumb">
              <img src="image/Top10Genres7.png" alt="Top Adventure 3" class="genre-img-thumb">
              <img src="image/Top10Genres8.png" alt="Top Adventure 4" class="genre-img-thumb">
            </div>
            <div class="top-footer">
              <div class="top-tag">Top 10 In</div>
              <div class="top-row">
                <span class="genre-name">Adventure</span>
                <span class="genre-arrow">→</span>
              </div>
            </div>
          </a>

          <!-- Топ 3: Comedy -->
          <a href="#" class="top-card">
            <div class="top-images-grid">
              <img src="image/Top10Genres9.png" alt="Top Comedy 1" class="genre-img-thumb">
              <img src="image/Top10Genres10.png" alt="Top Comedy 2" class="genre-img-thumb">
              <img src="image/Top10Genres11.png" alt="Top Comedy 3" class="genre-img-thumb">
              <img src="image/Top10Genres12.png" alt="Top Comedy 4" class="genre-img-thumb">
            </div>
            <div class="top-footer">
              <div class="top-tag">Top 10 In</div>
              <div class="top-row">
                <span class="genre-name">Comedy</span>
                <span class="genre-arrow">→</span>
              </div>
            </div>
          </a>

          <!-- Топ 4: Drama -->
          <a href="#" class="top-card">
            <div class="top-images-grid">
              <img src="image/Top10Genres13.png" alt="Top Drama 1" class="genre-img-thumb">
              <img src="image/Top10Genres14.png" alt="Top Drama 2" class="genre-img-thumb">
              <img src="image/Top10Genres15.png" alt="Top Drama 3" class="genre-img-thumb">
              <img src="image/Top10Genres16.png" alt="Top Drama 4" class="genre-img-thumb">
            </div>
            <div class="top-footer">
              <div class="top-tag">Top 10 In</div>
              <div class="top-row">
                <span class="genre-name">Drama</span>
                <span class="genre-arrow">→</span>
              </div>
            </div>
          </a>
        </div>
      </div>

    </div>
  </section>
  <!-- ================= БЛОК: TRENDING NOW ================= -->
      <div class="section-block">
        <!-- Заголовок и навигация блока -->
        <div class="section-header">
          <h2 class="section-title">Trending Now</h2>
          <div class="section-navigation">
            <button class="nav-arrow" aria-label="Назад">←</button>
            <div class="nav-indicators">
              <span class="indicator-line active"></span>
              <span class="indicator-line"></span>
              <span class="indicator-line"></span>
              <span class="indicator-line"></span>
            </div>
            <button class="nav-arrow" aria-label="Вперед">→</button>
          </div>
        </div>

        <!-- Сетка карточек трендов -->
        <div class="movies-grid">
          <!-- Карточка 1: Morbius -->
          <div class="movie-card">
            <div class="movie-poster-wrapper">
              <img src="image/trending1.png" alt="Morbius" class="movie-poster">
            </div>
            <div class="movie-meta">
              <span class="meta-item"><span class="meta-icon">⏱</span>1h 30min</span>
              <span class="meta-item"><span class="meta-icon">👁</span>2K</span>
            </div>
          </div>

          <!-- Карточка 2: Bhaijaan -->
          <div class="movie-card">
            <div class="movie-poster-wrapper">
              <img src="image/trending2.png" alt="Bhaijaan" class="movie-poster">
            </div>
            <div class="movie-meta">
              <span class="meta-item"><span class="meta-icon">⏱</span>1h 57min</span>
              <span class="meta-item"><span class="meta-icon">👁</span>1.5K</span>
            </div>
          </div>

          <!-- Карточка 3: Suraj Pe Mangal Bhari -->
          <div class="movie-card">
            <div class="movie-poster-wrapper">
              <img src="image/trending3.png" alt="Suraj Pe Mangal Bhari" class="movie-poster">
            </div>
            <div class="movie-meta">
              <span class="meta-item"><span class="meta-icon">⏱</span>2h 10min</span>
              <span class="meta-item"><span class="meta-icon">👁</span>1.8K</span>
            </div>
          </div>

          <!-- Карточка 4: Pathan -->
          <div class="movie-card">
            <div class="movie-poster-wrapper">
              <img src="image/trending4.png" alt="Pathan" class="movie-poster">
            </div>
            <div class="movie-meta">
              <span class="meta-item"><span class="meta-icon">⏱</span>2h 20min</span>
              <span class="meta-item"><span class="meta-icon">👁</span>3K</span>
            </div>
          </div>

          <!-- Карточка 5: Ant-Man -->
          <div class="movie-card">
            <div class="movie-poster-wrapper">
              <img src="image/trending5.png" alt="Ant-Man" class="movie-poster">
            </div>
            <div class="movie-meta">
              <span class="meta-item"><span class="meta-icon">⏱</span>1h 42min</span>
              <span class="meta-item"><span class="meta-icon">👁</span>5K</span>
            </div>
          </div>
        </div>
      </div>


      <!-- ================= БЛОК: NEW RELEASES ================= -->
      <div class="section-block">
        <!-- Заголовок и навигация блока -->
        <div class="section-header">
          <h2 class="section-title">New Releases</h2>
          <div class="section-navigation">
            <button class="nav-arrow" aria-label="Назад">←</button>
            <div class="nav-indicators">
              <span class="indicator-line active"></span>
              <span class="indicator-line"></span>
              <span class="indicator-line"></span>
              <span class="indicator-line"></span>
            </div>
            <button class="nav-arrow" aria-label="Вперед">→</button>
          </div>
        </div>

        <!-- Сетка карточек новых релизов -->
        <div class="movies-grid">
          <!-- Карточка 1: Adipurush -->
          <div class="movie-card">
            <div class="movie-poster-wrapper">
              <img src="image/NewRel1.png" alt="Adipurush" class="movie-poster">
            </div>
            <div class="release-date-badge">
              Released at 14 April 2023
            </div>
          </div>

          <!-- Карточка 2: Фильм 2 -->
          <div class="movie-card">
            <div class="movie-poster-wrapper">
              <img src="image/NewRel2.png" alt="New Release 2" class="movie-poster">
            </div>
            <div class="release-date-badge">
              Released at 22 April 2023
            </div>
          </div>

          <!-- Карточка 3: Sin City -->
          <div class="movie-card">
            <div class="movie-poster-wrapper">
              <img src="image/NewRel3.png" alt="Sin City" class="movie-poster">
            </div>
            <div class="release-date-badge">
              Released at 13 April 2023
            </div>
          </div>

          <!-- Карточка 4: The Tomorrow War -->
          <div class="movie-card">
            <div class="movie-poster-wrapper">
              <img src="image/NewRel4.png" alt="The Tomorrow War" class="movie-poster">
            </div>
            <div class="release-date-badge">
              Released at 19 April 2023
            </div>
          </div>

          <!-- Карточка 5: Misfire -->
          <div class="movie-card">
            <div class="movie-poster-wrapper">
              <img src="image/NewRel5.png" alt="Misfire" class="movie-poster">
            </div>
            <div class="release-date-badge">
              Released at 11 April 2023
            </div>
          </div>
        </div>
      </div>
      <!-- ================= БЛОК: MUST - WATCH MOVIES ================= -->
      <div class="section-block">
        <!-- Заголовок и навигация блока -->
        <div class="section-header">
          <h2 class="section-title">Must - Watch Movies</h2>
          <div class="section-navigation">
            <button class="nav-arrow" aria-label="Назад">←</button>
            <div class="nav-indicators">
              <span class="indicator-line active"></span>
              <span class="indicator-line"></span>
              <span class="indicator-line"></span>
              <span class="indicator-line"></span>
            </div>
            <button class="nav-arrow" aria-label="Вперед">→</button>
          </div>
        </div>

        <!-- Сетка карточек фильмов -->
        <div class="must-watch-grid">
          <!-- Карточка 1: Kantara -->
          <div class="movie-card">
            <div class="movie-poster-wrapper">
              <img src="image/Must1.png" alt="Kantara" class="movie-poster">
            </div>
            <div class="movie-meta">
              <span class="meta-item"><span class="meta-icon">⏱</span>1h 57min</span>
              <span class="meta-rating">
                <span class="stars">★★★★★</span>
                <span class="rating-count">20K</span>
              </span>
            </div>
          </div>

          <!-- Карточка 2: Pushpa -->
          <div class="movie-card">
            <div class="movie-poster-wrapper">
              <img src="image/Must2.png" alt="Pushpa" class="movie-poster">
            </div>
            <div class="movie-meta">
              <span class="meta-item"><span class="meta-icon">⏱</span>1h 30min</span>
              <span class="meta-rating">
                <span class="stars">★★★★★</span>
                <span class="rating-count">20K</span>
              </span>
            </div>
          </div>

          <!-- Карточка 3: Blade Runner 2049 -->
          <div class="movie-card">
            <div class="movie-poster-wrapper">
              <img src="image/Must3.png" alt="Blade Runner 2049" class="movie-poster">
            </div>
            <div class="movie-meta">
              <span class="meta-item"><span class="meta-icon">⏱</span>1h 42min</span>
              <span class="meta-rating">
                <span class="stars">★★★★★</span>
                <span class="rating-count">20K</span>
              </span>
            </div>
          </div>

          <!-- Карточка 4: Adipurush -->
          <div class="movie-card">
            <div class="movie-poster-wrapper">
              <img src="image/Must4.png" alt="Adipurush" class="movie-poster">
            </div>
            <div class="movie-meta">
              <span class="meta-item"><span class="meta-icon">⏱</span>2h 10min</span>
              <span class="meta-rating">
                <span class="stars">★★★★★</span>
                <span class="rating-count">20K</span>
              </span>
            </div>
          </div>
        </div>
      </div>
      <!-- ================= БЛОК: SHOWS - OUR GENRES ================= -->
      <div class="section-block separator-top">
        
        <!-- Красная плашка-индикатор раздела над заголовком -->
        <div class="badge-container">
          <span class="badge-shows">Shows</span>
        </div>

        <div class="section-block separator-top">
        


        <div class="section-header">
          <h2 class="section-title">Our Genres</h2>
          <div class="section-navigation">
            <button class="nav-arrow" aria-label="Назад">←</button>
            <div class="nav-indicators">
              <span class="indicator-line active"></span>
              <span class="indicator-line"></span>
              <span class="indicator-line"></span>
            </div>
            <button class="nav-arrow" aria-label="Вперед">→</button>
          </div>
        </div>

        <div class="genres-grid">
          
          <!-- Карточка 1: Action -->
          <a href="#" class="genre-card">
            <div class="genre-images-grid">
              <img src="image/Our Genres1.png" alt="Action 1" class="genre-img-thumb collage-thumb-wide">
              <img src="image/Our Genres2.png" alt="Action 3" class="genre-img-thumb collage-thumb-wide">
            </div>
            <div class="genre-footer">
              <span class="genre-name">Action</span>
              <span class="genre-arrow">→</span>
            </div>
          </a>

          <!-- Карточка 2: Adventure -->
          <a href="#" class="genre-card">
            <div class="genre-images-grid">
              <img src="image/Our Genres3.png" alt="Adventure 1" class="genre-img-thumb collage-thumb-wide">
              <img src="image/Our Genres4.png" alt="Adventure 3" class="genre-img-thumb collage-thumb-wide">
            </div>
            <div class="genre-footer">
              <span class="genre-name">Adventure</span>
              <span class="genre-arrow">→</span>
            </div>
          </a>

          <!-- Карточка 3: Comedy -->
          <a href="#" class="genre-card">
            <div class="genre-images-grid">
              <img src="image/Our Genres5.png" alt="Comedy 1" class="genre-img-thumb collage-thumb-wide">
              <img src="image/Our Genres6.png" alt="Comedy 3" class="genre-img-thumb collage-thumb-wide">
            </div>
            <div class="genre-footer">
              <span class="genre-name">Comedy</span>
              <span class="genre-arrow">→</span>
            </div>
          </a>

          <!-- Карточка 4: Drama -->
          <a href="#" class="genre-card">
            <div class="genre-images-grid">
              <img src="image/Our Genres7.png" alt="Drama 1" class="genre-img-thumb collage-thumb-wide">
              <img src="image/Our Genres8.png" alt="Drama 3" class="genre-img-thumb collage-thumb-wide">
            </div>
            <div class="genre-footer">
              <span class="genre-name">Drama</span>
              <span class="genre-arrow">→</span>
            </div>
          </a>

          <!-- Карточка 5: Horror -->
          <a href="#" class="genre-card">
            <div class="genre-images-grid">
              <img src="image/Our Genres9.png" alt="Horror 1" class="genre-img-thumb collage-thumb-wide">
              <img src="image/Our Genres10.png" alt="Horror 3" class="genre-img-thumb collage-thumb-wide">
            </div>
            <div class="genre-footer">
              <span class="genre-name">Horror</span>
              <span class="genre-arrow">→</span>
            </div>
          </a>

        </div>
      </div>

      </div>
      <!-- ================= БЛОК: SHOWS - POPULAR TOP 10 ================= -->
      <div class="section-block">
        <!-- Заголовок и навигация блока -->
        <div class="section-header">
          <h2 class="section-title">Popular Top 10 In Genres</h2>
          <div class="section-navigation">
            <button class="nav-arrow" aria-label="Назад">←</button>
            <div class="nav-indicators">
              <span class="indicator-line active"></span>
              <span class="indicator-line"></span>
              <span class="indicator-line"></span>
            </div>
            <button class="nav-arrow" aria-label="Вперед">→</button>
          </div>
        </div>

        <!-- Сетка карточек топ-10 -->
        <div class="top-grid">
          <!-- Топ 1: Action -->
          <a href="#" class="top-card">
            <div class="top-images-grid">
              <img src="image/Top10Genres17.png" alt="Top Show Action 1" class="genre-img-thumb">
              <img src="image/Top10Genres18.png" alt="Top Show Action 2" class="genre-img-thumb">
              <img src="image/Top10Genres19.png" alt="Top Show Action 3" class="genre-img-thumb">
              <img src="image/Top10Genres20.png" alt="Top Show Action 4" class="genre-img-thumb">
            </div>
            <div class="top-footer">
              <div class="top-tag">Top 10 In</div>
              <div class="top-row">
                <span class="genre-name">Action</span>
                <span class="genre-arrow">→</span>
              </div>
            </div>
          </a>

          <!-- Топ 2: Adventure -->
          <a href="#" class="top-card">
            <div class="top-images-grid">
              <img src="image/Top10Genres5.png" alt="Top Show Adventure 1" class="genre-img-thumb">
              <img src="image/Top10Genres6.png" alt="Top Show Adventure 2" class="genre-img-thumb">
              <img src="image/Top10Genres7.png" alt="Top Show Adventure 3" class="genre-img-thumb">
              <img src="image/Top10Genres8.png" alt="Top Show Adventure 4" class="genre-img-thumb">
            </div>
            <div class="top-footer">
              <div class="top-tag">Top 10 In</div>
              <div class="top-row">
                <span class="genre-name">Adventure</span>
                <span class="genre-arrow">→</span>
              </div>
            </div>
          </a>

          <!-- Топ 3: Comedy -->
          <a href="#" class="top-card">
            <div class="top-images-grid">
              <img src="image/Top10Genres9.png" alt="Top Show Comedy 1" class="genre-img-thumb">
              <img src="image/Top10Genres10.png" alt="Top Show Comedy 2" class="genre-img-thumb">
              <img src="image/Top10Genres11.png" alt="Top Show Comedy 3" class="genre-img-thumb">
              <img src="image/Top10Genres12.png" alt="Top Show Comedy 4" class="genre-img-thumb">
            </div>
            <div class="top-footer">
              <div class="top-tag">Top 10 In</div>
              <div class="top-row">
                <span class="genre-name">Comedy</span>
                <span class="genre-arrow">→</span>
              </div>
            </div>
          </a>

          <!-- Топ 4: Drama -->
          <a href="#" class="top-card">
            <div class="top-images-grid">
              <img src="image/Top10Genres13.png" alt="Top Show Drama 1" class="genre-img-thumb">
              <img src="image/Top10Genres14.png" alt="Top Show Drama 2" class="genre-img-thumb">
              <img src="image/Top10Genres15.png" alt="Top Show Drama 3" class="genre-img-thumb">
              <img src="image/Top10Genres16.png" alt="Top Show Drama 4" class="genre-img-thumb">
            </div>
            <div class="top-footer">
              <div class="top-tag">Top 10 In</div>
              <div class="top-row">
                <span class="genre-name">Drama</span>
                <span class="genre-arrow">→</span>
              </div>
            </div>
          </a>
        </div>
      </div>
      <!-- ================= БЛОК: TRENDING SHOWS NOW ================= -->
      <div class="section-block">
        <!-- Заголовок и навигация блока -->
        <div class="section-header">
          <h2 class="section-title">Trending Shows Now</h2>
          <div class="section-navigation">
            <button class="nav-arrow" aria-label="Назад">←</button>
            <div class="nav-indicators">
              <span class="indicator-line active"></span>
              <span class="indicator-line"></span>
              <span class="indicator-line"></span>
            </div>
            <button class="nav-arrow" aria-label="Вперед">→</button>
          </div>
        </div>

        <!-- Сетка карточек сериалов (4 колонки) -->
        <div class="shows-grid">
          <!-- Карточка 1: Stranger Things -->
          <div class="movie-card">
            <div class="movie-poster-wrapper">
              <img src="image/trending6.png" alt="Stranger Things" class="movie-poster">
            </div>
            <div class="movie-meta">
              <span class="meta-item"><span class="meta-icon">⏱</span>8h 20min</span>
              <span class="meta-item"><span class="meta-icon">📁</span>4 Season</span>
            </div>
          </div>

          <!-- Карточка 2: Money Heist -->
          <div class="movie-card">
            <div class="movie-poster-wrapper">
              <img src="image/trending7.png" alt="Money Heist" class="movie-poster">
            </div>
            <div class="movie-meta">
              <span class="meta-item"><span class="meta-icon">⏱</span>12h 23min</span>
              <span class="meta-item"><span class="meta-icon">📁</span>5 Season</span>
            </div>
          </div>

          <!-- Карточка 3: Lucifer -->
          <div class="movie-card">
            <div class="movie-poster-wrapper">
              <img src="image/trending8.png" alt="Lucifer" class="movie-poster">
            </div>
            <div class="movie-meta">
              <span class="meta-item"><span class="meta-icon">⏱</span>14h 30min</span>
              <span class="meta-item"><span class="meta-icon">📁</span>3 Season</span>
            </div>
          </div>

          <!-- Карточка 4: The Gray Man -->
          <div class="movie-card">
            <div class="movie-poster-wrapper">
              <img src="image/trending9.png" alt="The Gray Man" class="movie-poster">
            </div>
            <div class="movie-meta">
              <span class="meta-item"><span class="meta-icon">⏱</span>7h 40min</span>
              <span class="meta-item"><span class="meta-icon">📁</span>2 Season</span>
            </div>
          </div>
        </div>
      </div>
      <!-- ================= БЛОК: NEW RELEASED SHOWS ================= -->
      <div class="section-block">
        <!-- Заголовок и навигация блока -->
        <div class="section-header">
          <h2 class="section-title">New Released Shows</h2>
          <div class="section-navigation">
            <button class="nav-arrow" aria-label="Назад">←</button>
            <div class="nav-indicators">
              <span class="indicator-line active"></span>
              <span class="indicator-line"></span>
              <span class="indicator-line"></span>
            </div>
            <button class="nav-arrow" aria-label="Вперед">→</button>
          </div>
        </div>

        <!-- Сетка карточек сериалов (4 колонки) -->
        <div class="shows-grid">
          <!-- Карточка 1: Hightown -->
          <div class="movie-card">
            <div class="movie-poster-wrapper">
              <img src="image/NewRel6.png" alt="Hightown" class="movie-poster">
            </div>
            <div class="movie-meta">
              <span class="meta-item"><span class="meta-icon">⏱</span>12h 23min</span>
              <span class="meta-item"><span class="meta-icon">📁</span>5 Season</span>
            </div>
          </div>

          <!-- Карточка 2: Mirzapur -->
          <div class="movie-card">
            <div class="movie-poster-wrapper">
              <img src="image/NewRel7.png" alt="Mirzapur" class="movie-poster">
            </div>
            <div class="movie-meta">
              <span class="meta-item"><span class="meta-icon">⏱</span>7h 40min</span>
              <span class="meta-item"><span class="meta-icon">📁</span>2 Season</span>
            </div>
          </div>

          <!-- Карточка 3: Breathe: Into the Shadows -->
          <div class="movie-card">
            <div class="movie-poster-wrapper">
              <img src="image/NewRel8.png" alt="Breathe: Into the Shadows" class="movie-poster">
            </div>
            <div class="movie-meta">
              <span class="meta-item"><span class="meta-icon">⏱</span>8h 20min</span>
              <span class="meta-item"><span class="meta-icon">📁</span>4 Season</span>
            </div>
          </div>

          <!-- Карточка 4: Peaky Blinders -->
          <div class="movie-card">
            <div class="movie-poster-wrapper">
              <img src="image/NewRel9.png" alt="Peaky Blinders" class="movie-poster">
            </div>
            <div class="movie-meta">
              <span class="meta-item"><span class="meta-icon">⏱</span>10h 30min</span>
              <span class="meta-item"><span class="meta-icon">📁</span>3 Season</span>
            </div>
          </div>
        </div>
      </div>
      <!-- ================= БЛОК: MUST - WATCH SHOWS ================= -->
      <div class="section-block">
        <!-- Заголовок и навигация блока -->
        <div class="section-header">
          <h2 class="section-title">Must - Watch Shows</h2>
          <div class="section-navigation">
            <button class="nav-arrow" aria-label="Назад">←</button>
            <div class="nav-indicators">
              <span class="indicator-line active"></span>
              <span class="indicator-line"></span>
              <span class="indicator-line"></span>
            </div>
            <button class="nav-arrow" aria-label="Вперед">→</button>
          </div>
        </div>

        <!-- Сетка карточек сериалов с рейтингом (4 колонки) -->
        <?php
// Подключаем базу данных
require 'db.php'; 

// Получаем только первые 4 элемента для главной страницы (как в твоем примере)
$stmt = $pdo->query("SELECT * FROM shows ORDER BY id DESC LIMIT 4");
$shows = $stmt->fetchAll();
?>

<!-- Начало заменяемого блока -->
<div class="shows-grid">
    
    <?php if (!empty($shows)): ?>
        <?php foreach ($shows as $show): ?>
            
            <!-- Карточка из БД -->
            <div class="movie-card">
                <div class="movie-poster-wrapper">
                    <!-- Выводим путь к картинке из БД -->
                    <img src="<?= htmlspecialchars($show['poster']) ?>" 
                         alt="<?= htmlspecialchars($show['title']) ?>" 
                         class="movie-poster"
                         onerror="this.src='image/placeholder.png'"> <!-- Заглушка, если картинки нет -->
                </div>
                
                <div class="movie-meta">
                    <span class="meta-item">
                        <span class="meta-icon">⏱</span>
                        <?= htmlspecialchars($show['duration']) ?>
                    </span>
                    
                    <span class="meta-rating">
                        <!-- Генерируем звезды или просто выводим рейтинг -->
                        <span class="stars">★ <?= number_format($show['rating'], 1) ?></span>
                        
                        <!-- Форматируем просмотры (15000 -> 15K) -->
                        <span class="rating-count">
                            <?php 
                                $views = $show['views'];
                                if ($views >= 1000) {
                                    echo round($views / 1000) . 'K';
                                } else {
                                    echo $views;
                                }
                            ?>
                        </span>
                    </span>
                </div>
                
                <!-- Добавил название под постером, так как оно теперь тоже из БД -->
                <div style="padding: 8px 10px;">
                    <h3 style="margin:0; font-size:14px; color:white; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                        <?= htmlspecialchars($show['title']) ?>
                    </h3>
                </div>
            </div>

        <?php endforeach; ?>
        
    <?php else: ?>
        <p style="color: #666; width: 100%;">В базе данных пока нет контента.</p>
    <?php endif; ?>

</div>
<!-- Конец заменяемого блока -->
      <!-- ================= БЛОК: CALL TO ACTION (FREE TRIAL) ================= -->
      <div class="trial-banner">
        <!-- Затемняющий слой для читаемости текста -->
        <div class="trial-overlay"></div>
        
        <!-- Контент баннера -->
        <div class="trial-content">
          <div class="trial-text">
            <h2 class="trial-title">Start your free trial today!</h2>
            <p class="trial-description">This is a clear and concise call to action that encourages users to sign up for a free trial of StreamVibe.</p>
          </div>
          <a href="#" class="btn-trial">Start a Free Trial</a>
        </div>
      </div>
      <section class="movies-content separator-top" id="guestbook">
        <div class="content-container">
            
            <!-- Заголовок секции -->
            <div class="section-header">
                <div class="title-wrapper">
                    <span class="badge-movies">Community</span>
                    <h2 class="section-title">Guest Book & Reviews</h2>
                    <p style="color: #999; font-size: 14px; margin-top: 5px;">Share your thoughts about our movies and shows!</p>
                </div>
            </div>

            <!-- Форма отправки отзыва -->
            <div class="support-form" style="margin-bottom: 40px; max-width: 800px;">
                <form method="POST" action="#guestbook">
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label class="form-label">Your Name</label>
                            <input type="text" name="guest_name" class="form-input" placeholder="Enter your name" required>
                        </div>
                        <div class="form-group full-width">
                            <label class="form-label">Your Review</label>
                            <textarea name="guest_text" class="form-textarea" rows="4" placeholder="What did you think about the latest release?" required></textarea>
                        </div>
                    </div>
                    <div class="form-footer" style="justify-content: flex-end;">
                        <button type="submit" class="btn-submit">Post Review</button>
                    </div>
                </form>
            </div>

            <!-- Список отзывов (Вывод из PHP) -->
            <div class="genres-grid" style="grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
                <?php if (!empty($reviews)): ?>
                    <?php foreach ($reviews as $review): ?>
                        <div class="genre-card" style="height: auto; align-items: flex-start;">
                            <div class="genre-footer" style="width: 100%; flex-direction: column; align-items: flex-start; gap: 5px;">
                                <div style="display: flex; justify-content: space-between; width: 100%;">
                                    <span class="genre-name" style="color: #e50914;"><?php echo $review['name']; ?></span>
                                    <span style="font-size: 12px; color: #666;"><?php echo $review['date']; ?></span>
                                </div>
                                <p style="font-size: 14px; color: #ccc; line-height: 1.5; margin-top: 10px;">
                                    <?php echo nl2br($review['text']); ?>
                                </p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="color: #666; grid-column: 1 / -1; text-align: center;">No reviews yet. Be the first to share your opinion!</p>
                <?php endif; ?>
            </div>

        </div>
    </section>
      <!-- ================= БЛОК: SUPPORT PAGE / CONTACT FORM ================= -->
      <!-- Простая форма StreamVibe -->
<div class="support-container" style="max-width: 500px; margin: 50px auto; padding: 20px; background: #1a1b23; color: white; border-radius: 10px;">
    <h2 style="text-align: center; color: #e50914;">Связаться с поддержкой</h2>
    
    <form action="send_mail.php" method="POST">
        
        <!-- Имя -->
        <div style="margin-bottom: 15px;">
            <label>Ваше имя:</label>
            <input type="text" name="user_name" required 
                   style="width: 100%; padding: 10px; box-sizing: border-box; background: #333; border: 1px solid #444; color: white; border-radius: 5px;">
        </div>

        <!-- Email (КУДА ОТВЕТИТЬ) -->
        <div style="margin-bottom: 15px;">
            <label>Ваш Email (для ответа):</label>
            <input type="email" name="user_email" required 
                   style="width: 100%; padding: 10px; box-sizing: border-box; background: #333; border: 1px solid #444; color: white; border-radius: 5px;">
        </div>

        <!-- Сообщение -->
        <div style="margin-bottom: 15px;">
            <label>Сообщение:</label>
            <textarea name="user_message" rows="4" required 
                      style="width: 100%; padding: 10px; box-sizing: border-box; background: #333; border: 1px solid #444; color: white; border-radius: 5px;"></textarea>
        </div>

        <!-- Кнопка -->
        <button type="submit" name="send_btn" 
                style="width: 100%; padding: 12px; background: #e50914; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">
            Отправить сообщение
        </button>

    </form>
</div>
      <!-- ================= БЛОК: ФУТЕР (FOOTER) ================= -->
  <footer class="footer">
    <div class="footer-container">
      
      <!-- Верхняя часть футера со ссылками и соцсетями -->
      <div class="footer-main">
        
        <!-- Колонка 1 -->
        <div class="footer-column">
          <h3 class="footer-heading">Home</h3>
          <ul class="footer-list">
            <li><a href="#" class="footer-link">Categories</a></li>
            <li><a href="#" class="footer-link">Devices</a></li>
            <li><a href="#" class="footer-link">Pricing</a></li>
            <li><a href="#" class="footer-link">FAQ</a></li>
          </ul>
        </div>

        <!-- Колонка 2 -->
        <div class="footer-column">
          <h3 class="footer-heading">Movies</h3>
          <ul class="footer-list">
            <li><a href="#" class="footer-link">Genres</a></li>
            <li><a href="#" class="footer-link">Trending</a></li>
            <li><a href="#" class="footer-link">New Release</a></li>
            <li><a href="#" class="footer-link">Popular</a></li>
          </ul>
        </div>

        <!-- Колонка 3 -->
        <div class="footer-column">
          <h3 class="footer-heading">Shows</h3>
          <ul class="footer-list">
            <li><a href="#" class="footer-link">Genres</a></li>
            <li><a href="#" class="footer-link">Trending</a></li>
            <li><a href="#" class="footer-link">New Release</a></li>
            <li><a href="#" class="footer-link">Popular</a></li>
          </ul>
        </div>

        <!-- Колонка 4 -->
        <div class="footer-column">
          <h3 class="footer-heading">Support</h3>
          <ul class="footer-list">
            <li><a href="#" class="footer-link">Contact Us</a></li>
          </ul>
        </div>

        <!-- Колонка 5 -->
        <div class="footer-column">
          <h3 class="footer-heading">Subscription</h3>
          <ul class="footer-list">
            <li><a href="#" class="footer-link">Plans</a></li>
            <li><a href="#" class="footer-link">Features</a></li>
          </ul>
        </div>

        <!-- Колонка 6: Соцсети -->
        <div class="footer-column">
          <h3 class="footer-heading">Connect With Us</h3>
          <div class="social-links">
            <a href="#" class="social-btn" aria-label="Facebook">
              <span class="social-icon">f</span>
            </a>
            <a href="#" class="social-btn" aria-label="Twitter">
              <span class="social-icon">鳥</span>
            </a>
            <a href="#" class="social-btn" aria-label="LinkedIn">
              <span class="social-icon">in</span>
            </a>
          </div>
        </div>

      </div>
      

      <!-- Нижняя часть футера (Копирайт и Правила) -->
      <div class="footer-bottom">
        <p class="copyright">@2023 streamvib, All Rights Reserved</p>
        <div class="legal-links">
          <a href="#" class="legal-link">Terms of Use</a>
          <a href="#" class="legal-link">Privacy Policy</a>
          <a href="#" class="legal-link">Cookie Policy</a>
        </div>
      </div>

    </div>
  </footer>
  

</body>
</html>