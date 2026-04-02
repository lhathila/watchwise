<?php
require "auth.php";
include "db.php";

$user_id = (int)($_SESSION['user_id'] ?? 0);

$user = null;
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$userResult = $stmt->get_result();
if ($userResult && $userResult->num_rows > 0) {
    $user = $userResult->fetch_assoc();
}
$stmt->close();

$isPremiumUser = false;
$checkSub = $conn->prepare("
    SELECT us.id
    FROM user_subscriptions us
    WHERE us.user_id = ?
      AND us.status = 'Active'
      AND us.end_date >= NOW()
    ORDER BY us.id DESC
    LIMIT 1
");
$checkSub->bind_param("i", $user_id);
$checkSub->execute();
$subRes = $checkSub->get_result();
$isPremiumUser = ($subRes && $subRes->num_rows > 0);
$checkSub->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WatchWise</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
    :root {
        --blue: #00c8ff;
        --bg: #050a12;
        --surface: #0d1520;
        --surface2: #111d2c;
        --border: rgba(255, 255, 255, .07);
        --text: #e8f0fe;
        --muted: #6b82a0;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        scrollbar-width: none
    }

    *::-webkit-scrollbar {
        display: none
    }

    body {
        font-family: 'DM Sans', sans-serif;
        background: var(--bg);
        color: var(--text);
        overflow-x: hidden
    }

    .navbar {
        position: fixed;
        top: 0;
        width: 100%;
        padding: 18px 5%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        z-index: 1000;
        background: linear-gradient(to bottom, rgba(5, 10, 18, .95), transparent);
        transition: background .4s
    }

    .navbar.scrolled {
        background: rgba(5, 10, 18, .98);
        border-bottom: 1px solid var(--border)
    }

    .logo {
        font-family: 'Bebas Neue', cursive;
        font-size: 32px;
        letter-spacing: 2px;
        color: var(--blue)
    }

    .nav-links {
        display: flex;
        list-style: none;
        gap: 28px
    }

    .nav-links a {
        text-decoration: none;
        color: var(--muted);
        font-size: 14px;
        font-weight: 500
    }

    .nav-links a:hover {
        color: #fff
    }

    .nav-right {
        display: flex;
        align-items: center;
        gap: 16px
    }

    .search-box {
        display: flex;
        align-items: center;
        background: rgba(13, 21, 32, .8);
        border: 1px solid rgba(0, 200, 255, .2);
        padding: 7px 14px;
        border-radius: 6px
    }

    .search-box input {
        background: transparent;
        border: none;
        color: #fff;
        padding: 3px 6px;
        outline: none;
        width: 200px;
        font-size: 14px
    }

    .profile-link {
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        color: #fff;
        background: rgba(13, 21, 32, .8);
        border: 1px solid rgba(0, 200, 255, .2);
        padding: 6px 12px;
        border-radius: 8px
    }

    .profile-img {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #00c8ff
    }

    .hero {
        height: 92vh;
        background-size: cover;
        background-position: center top;
        display: flex;
        align-items: flex-end;
        padding: 0 5% 80px;
        position: relative;
        transition: background-image .8s ease
    }

    .hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(to right, rgba(5, 10, 18, .95), rgba(5, 10, 18, .5) 60%, transparent)
    }

    .hero::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 200px;
        background: linear-gradient(to top, var(--bg), transparent)
    }

    .hero-content {
        max-width: 600px;
        z-index: 10
    }

    .hero-badge {
        display: inline-block;
        background: var(--blue);
        color: #000;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        padding: 4px 10px;
        border-radius: 3px;
        margin-bottom: 14px
    }

    .hero-title {
        font-family: 'Bebas Neue', cursive;
        font-size: 5rem;
        line-height: 1;
        margin-bottom: 16px
    }

    .hero-desc {
        font-size: 1.05rem;
        line-height: 1.7;
        color: #aec6e0;
        margin-bottom: 28px;
        font-weight: 300
    }

    .hero-btns,
    .modal-actions {
        display: flex;
        gap: 14px;
        flex-wrap: wrap
    }

    .btn {
        padding: 11px 26px;
        border-radius: 6px;
        border: none;
        font-size: .95rem;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none
    }

    .btn-play {
        background: var(--blue);
        color: #000
    }

    .btn-info {
        background: rgba(255, 255, 255, .1);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, .15)
    }

    .row-section {
        padding: 8px 5%;
        margin-bottom: 20px;
        position: relative;
        z-index: 20
    }

    .row-title {
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 14px;
        color: #cde
    }

    .row-container {
        position: relative;
        display: flex;
        align-items: center
    }

    .movie-row {
        display: flex;
        gap: 10px;
        overflow-x: auto;
        padding: 16px 0;
        scroll-behavior: smooth;
        width: 100%
    }

    .movie-card {
        min-width: 155px;
        height: 232px;
        border-radius: 6px;
        overflow: hidden;
        cursor: pointer;
        transition: all .3s ease;
        flex-shrink: 0;
        position: relative;
        background: #101826
    }

    .movie-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block
    }

    .movie-card:hover {
        transform: scale(1.08);
        z-index: 100;
        box-shadow: 0 0 25px rgba(0, 200, 255, .35);
        outline: 2px solid var(--blue)
    }

    .progress-bar-wrap {
        position: absolute;
        left: 8px;
        right: 8px;
        bottom: 8px;
        height: 6px;
        background: rgba(255, 255, 255, .2);
        border-radius: 10px;
        overflow: hidden
    }

    .progress-bar-fill {
        height: 100%;
        background: var(--blue)
    }

    .handle {
        position: absolute;
        background: rgba(5, 10, 18, .8);
        color: #fff;
        border: none;
        height: 232px;
        width: 38px;
        cursor: pointer;
        z-index: 50;
        font-size: 22px;
        opacity: 0;
        border: 1px solid var(--border)
    }

    .row-container:hover .handle {
        opacity: 1
    }

    .left-handle {
        left: 0;
        border-radius: 0 6px 6px 0
    }

    .right-handle {
        right: 0;
        border-radius: 6px 0 0 6px
    }

    #movieModal,
    #videoPlayerModal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, .85);
        justify-content: center;
        align-items: center;
        z-index: 2000;
        opacity: 0;
        transition: opacity .3s;
        backdrop-filter: blur(12px);
        overflow-y: auto;
        padding: 30px 16px
    }

    #movieModal.show,
    #videoPlayerModal.show {
        opacity: 1
    }

    .modal-box {
        background: var(--surface);
        width: 90%;
        max-width: 930px;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0, 0, 0, .8);
        position: relative;
        display: flex;
        min-height: 480px;
        margin: auto
    }

    .modal-img-side {
        width: 42%;
        flex-shrink: 0
    }

    .modal-img-side img {
        width: 100%;
        height: 100%;
        object-fit: cover
    }

    .modal-right {
        flex: 1;
        padding: 36px 36px 30px 30px;
        overflow-y: auto;
        display: flex;
        flex-direction: column
    }

    .modal-close {
        position: absolute;
        top: 14px;
        right: 14px;
        background: rgba(13, 21, 32, .9);
        color: #fff;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 10;
        border: 1px solid var(--border)
    }

    .modal-title {
        font-family: 'Bebas Neue', cursive;
        font-size: 2.6rem;
        line-height: 1;
        margin-bottom: 12px
    }

    .modal-meta {
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
        margin-bottom: 14px
    }

    .meta-tag {
        background: rgba(255, 255, 255, .06);
        border: 1px solid var(--border);
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        color: #aec6e0;
        font-weight: 500
    }

    .meta-match {
        color: var(--blue);
        font-weight: 700;
        font-size: 13px
    }

    .modal-desc {
        font-size: .93rem;
        line-height: 1.7;
        color: #aec6e0;
        margin-bottom: 20px;
        font-weight: 300
    }

    .btn-mylist {
        background: rgba(255, 255, 255, .08);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, .15);
        padding: 10px 22px;
        border-radius: 6px;
        font-size: .9rem;
        font-weight: 600;
        cursor: pointer
    }

    .btn-mylist.in-list {
        border-color: var(--blue);
        color: var(--blue)
    }

    .section-divider {
        height: 1px;
        background: var(--border);
        margin: 18px 0
    }

    .rating-section h4 {
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 10px;
        color: #cde
    }

    .star-row {
        display: flex;
        gap: 6px;
        margin-bottom: 12px
    }

    .star {
        font-size: 28px;
        cursor: pointer;
        color: #1e2d40;
        user-select: none;
        line-height: 1
    }

    .star.lit {
        color: var(--blue)
    }

    .review-textarea {
        width: 100%;
        background: rgba(255, 255, 255, .04);
        border: 1px solid var(--border);
        color: #fff;
        padding: 10px 14px;
        border-radius: 6px;
        resize: vertical;
        min-height: 70px;
        font-size: .88rem;
        margin-bottom: 10px;
        outline: none
    }

    .btn-submit {
        background: var(--blue);
        color: #000;
        border: none;
        padding: 9px 20px;
        border-radius: 6px;
        font-size: .88rem;
        font-weight: 700;
        cursor: pointer
    }

    .reviews-list {
        margin-top: 16px;
        display: flex;
        flex-direction: column;
        gap: 10px
    }

    .review-card {
        background: rgba(255, 255, 255, .03);
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 12px 14px
    }

    .review-stars {
        color: var(--blue);
        font-size: 13px;
        margin-bottom: 5px
    }

    .review-date {
        color: var(--muted);
        font-size: 11px;
        margin-left: 8px
    }

    .review-name {
        font-weight: 700;
        color: #fff
    }

    .review-text {
        font-size: .88rem;
        color: #aec6e0;
        line-height: 1.5
    }

    #myListSection {
        display: none
    }

    .menu-toggle {
        display: none;
        font-size: 28px;
        cursor: pointer
    }

    .video-shell {
        width: min(980px, 94vw);
        background: #000;
        border-radius: 18px;
        overflow: hidden;
        position: relative;
        box-shadow: 0 20px 60px rgba(0, 0, 0, .8)
    }

    .video-shell video {
        width: 100%;
        display: block;
        background: #000;
        max-height: 75vh
    }

    .video-header {
        padding: 14px 18px;
        background: #08111d;
        display: flex;
        justify-content: space-between;
        align-items: center
    }

    .episode-card {
        padding: 12px;
        background: #0b1624;
        border-radius: 10px;
        margin-top: 10px
    }

    .episode-card strong {
        display: block;
        margin-bottom: 5px
    }

    @media(max-width:768px) {
        .nav-links {
            position: absolute;
            top: 60px;
            left: 0;
            width: 100%;
            background: #000;
            flex-direction: column;
            align-items: center;
            display: none;
            padding: 20px 0
        }

        .nav-links.active {
            display: flex
        }

        .menu-toggle {
            display: block;
            color: white
        }
    }

    @media(max-width:700px) {
        .modal-box {
            flex-direction: column;
            min-height: unset
        }

        .modal-img-side {
            width: 100%;
            height: 220px
        }

        .modal-right {
            padding: 20px
        }

        .hero-title {
            font-size: 3rem
        }

        .nav-links {
            display: none
        }

        .search-box input {
            width: 120px
        }
    }
    </style>
</head>

<body>
    <div class="navbar" id="navbar">
        <div style="display:flex;align-items:center;gap:36px;">
            <div class="logo">WatchWise</div>
            <div class="menu-toggle" onclick="toggleMenu()">☰</div>
            <ul class="nav-links" id="navLinks">
                <li><a href="#hero">Home</a></li>
                <li><a href="#myListSection">My List</a></li>
                <li><a href="#moviesRow">Movies</a></li>
                <li><a href="#dramasRow">TV Shows</a></li>
                <li><a href="#cartoonsRow">Kids & Anime</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="nav-right">
            <div class="search-box">
                <span>🔍</span>
                <input type="text" placeholder="Search title or mood..." oninput="searchMovie(this.value)">
            </div>
            <a href="profile.php" class="profile-link">
                <img src="<?php echo htmlspecialchars($user['profile_image'] ?? 'uploads/default-user.png'); ?>"
                    alt="Profile" class="profile-img">
                <span><?php echo htmlspecialchars($user['name'] ?? 'Profile'); ?></span>
            </a>
        </div>
    </div>

    <section class="hero" id="hero">
        <div class="hero-content">
            <span class="hero-badge">🔥 Featured Today</span>
            <h1 class="hero-title" id="heroTitle">Loading...</h1>
            <p class="hero-desc" id="heroDesc">Loading...</p>
            <div class="hero-btns">
                <button class="btn btn-play" id="heroWatchBtn" onclick="playHero()">▶ Play Now</button>
                <button class="btn btn-info" onclick="openHeroModal()">ⓘ More Info</button>
            </div>
        </div>
    </section>
    <br>
    <div class="row-section" id="myListSection" style="margin-top:-50px;">
        <h2 class="row-title">⭐ My List</h2>
        <div class="row-container">
            <button class="handle left-handle" onclick="scrollRow('myList',-300)">❮</button>
            <div class="movie-row" id="myList"></div>
            <button class="handle right-handle" onclick="scrollRow('myList',300)">❯</button>
        </div>
    </div>

    <div class="row-section">
        <h2 class="row-title">⏱ Continue Watching</h2>
        <div class="row-container">
            <button class="handle left-handle" onclick="scrollRow('watchHistory',-300)">❮</button>
            <div class="movie-row" id="watchHistory"></div>
            <button class="handle right-handle" onclick="scrollRow('watchHistory',300)">❯</button>
        </div>
    </div>

    <div class="row-section" id="moviesRow">
        <h2 class="row-title">🎬 Trending Movies</h2>
        <div class="row-container">
            <button class="handle left-handle" onclick="scrollRow('movies',-300)">❮</button>
            <div class="movie-row" id="movies"></div>
            <button class="handle right-handle" onclick="scrollRow('movies',300)">❯</button>
        </div>
    </div>

    <div class="row-section" id="dramasRow">
        <h2 class="row-title">📺 Popular TV Dramas</h2>
        <div class="row-container">
            <button class="handle left-handle" onclick="scrollRow('dramas',-300)">❮</button>
            <div class="movie-row" id="dramas"></div>
            <button class="handle right-handle" onclick="scrollRow('dramas',300)">❯</button>
        </div>
    </div>

    <div class="row-section" id="cartoonsRow">
        <h2 class="row-title">🎨 Kids & Anime</h2>
        <div class="row-container">
            <button class="handle left-handle" onclick="scrollRow('cartoons',-300)">❮</button>
            <div class="movie-row" id="cartoons"></div>
            <button class="handle right-handle" onclick="scrollRow('cartoons',300)">❯</button>
        </div>
    </div>

    <div id="movieModal">
        <div class="modal-box">
            <span class="modal-close" onclick="closeModal()">✕</span>
            <div class="modal-img-side"><img id="modalImg" src="" alt=""></div>
            <div class="modal-right">
                <h2 class="modal-title" id="modalTitle">Title</h2>
                <div class="modal-meta">
                    <span class="meta-match" id="modalMatch">98% Match</span>
                    <span class="meta-tag" id="modalYear">2024</span>
                    <span class="meta-tag" id="modalGenre">Genre</span>
                    <span class="meta-tag" id="modalRatingBadge">U/A 16+</span>
                    <span class="meta-tag" id="modalDuration">2h</span>
                </div>
                <p class="modal-desc" id="modalDesc">Description here.</p>
                <div class="modal-actions">
                    <button id="watchLink" class="btn btn-play" onclick="playCurrentMovie()">▶ Watch Now</button>
                    <button class="btn-mylist" id="myListBtn" onclick="toggleMyList()">+ My List</button>
                </div>

                <div class="section-divider"></div>
                <div id="seasonTabs" style="display:flex;gap:10px;flex-wrap:wrap;"></div>
                <div id="episodeList"></div>

                <div class="section-divider"></div>
                <div class="rating-section">
                    <h4>Rate & Review</h4>
                    <div class="star-row" id="starRow">
                        <span class="star" data-v="1">★</span>
                        <span class="star" data-v="2">★</span>
                        <span class="star" data-v="3">★</span>
                        <span class="star" data-v="4">★</span>
                        <span class="star" data-v="5">★</span>
                    </div>
                    <textarea class="review-textarea" id="reviewText" placeholder="Share your thoughts..."></textarea>
                    <button class="btn-submit" onclick="submitReview()">✓ Post Review</button>
                    <div class="reviews-list" id="reviewsList"></div>
                </div>
            </div>
        </div>
    </div>

    <div id="videoPlayerModal">
        <div class="video-shell">
            <div class="video-header">
                <div>
                    <div style="font-weight:700" id="videoTitle">Now Playing</div>
                    <div style="font-size:12px;color:#8aa2bb">WatchWise inline video player</div>
                </div>
                <div class="modal-close" onclick="closeVideoModal()">✕</div>
            </div>
            <video id="videoPlayer" controls preload="metadata"></video>
        </div>
    </div>

    <script>
    const isPremiumUser = <?php echo $isPremiumUser ? 'true' : 'false'; ?>;

    let currentMovie = null;
    let selectedRating = 0;
    let heroCurrentIndex = 0;
    let allMovies = [];
    let heroItems = [];
    let myList = [];
    let watchHistory = [];
    let lastHistorySaveAt = 0;

    function normalizeMovie(item) {
        return {
            id: item.id || item.movie_id || 0,
            category: item.category || '',
            title: item.title || '',
            movie_desc: item.movie_desc || item.description || '',
            img: item.poster_url || 'img/image.png',
            poster_url: item.poster_url || 'img/image.png',
            banner_url: item.banner_url || item.poster_url || 'img/image.png',
            year: item.release_year || '',
            age_rating: item.age_rating || 'U/A 13+',
            rating: item.rating || item.match_rating || '90',
            trailer_url: item.trailer_url || '',
            video_path: item.video_path || '',
            moods: item.moods || '',
            genre: item.genre || '',
            duration: item.duration || '',
            cast_names: item.cast_names || '',
            content_type: item.content_type || 'movie',
            parent_series_id: item.parent_series_id || null,
            season_no: item.season_no || null,
            episode_no: item.episode_no || null,
            is_premium: item.is_premium || 0,
            progress_seconds: parseInt(item.progress_seconds || 0),
            duration_seconds: parseInt(item.duration_seconds || 0),
            watched_percent: parseFloat(item.watched_percent || 0)
        };
    }

    function fetchMovies() {
        fetch("get_movies.php")
            .then(res => res.json())
            .then(res => {
                if (res.status === "success") {
                    allMovies = res.data.map(normalizeMovie);
                    heroItems = allMovies.slice(0, 5);
                    loadSections();
                    updateHero();
                }
            });
    }

    function fetchMyList() {
        fetch("get_my_list.php")
            .then(res => res.json())
            .then(res => {
                if (res.status === "success") {
                    myList = res.data.map(normalizeMovie);
                    renderMyList();
                }
            });
    }

    function fetchWatchHistory() {
        fetch("get_watch_history.php")
            .then(res => res.json())
            .then(res => {
                if (res.status === "success") {
                    watchHistory = res.data.map(normalizeMovie);
                    createCards('watchHistory', watchHistory, true);
                }
            });
    }

    function createCards(containerId, list, withProgress = false) {
        const el = document.getElementById(containerId);
        el.innerHTML = '';

        list.forEach(item => {
            const d = document.createElement('div');
            d.className = 'movie-card';
            d.setAttribute('data-title', (item.title || '').toLowerCase());
            d.setAttribute('data-tags', ((item.moods || '') + ' ' + (item.genre || '')).toLowerCase());

            let progressHtml = '';
            if (withProgress) {
                const width = Math.max(0, Math.min(100, parseFloat(item.watched_percent || 0)));
                progressHtml = `
                <div class="progress-bar-wrap">
                    <div class="progress-bar-fill" style="width:${width}%"></div>
                </div>
            `;
            }

            d.innerHTML =
                `<img src="${item.poster_url || item.img}" alt="${item.title}" onerror="this.src='img/image.png'">${progressHtml}`;
            d.onclick = () => openModal(item);
            el.appendChild(d);
        });
    }

    function loadSections() {
        createCards('movies', allMovies.filter(m => m.category === 'movies' && m.content_type !== 'episode'));
        createCards('dramas', allMovies.filter(m => m.category === 'dramas' && m.content_type !== 'episode'));
        createCards('cartoons', allMovies.filter(m => m.category === 'cartoons' && m.content_type !== 'episode'));
        fetchMyList();
        fetchWatchHistory();
    }

    function updateHero() {
        if (!heroItems.length) return;
        const h = heroItems[heroCurrentIndex];
        document.getElementById('hero').style.backgroundImage = `url('${h.banner_url || h.poster_url}')`;
        document.getElementById('heroTitle').textContent = h.title || 'Featured';
        document.getElementById('heroDesc').textContent = h.movie_desc || '';
        heroCurrentIndex = (heroCurrentIndex + 1) % heroItems.length;
    }

    function openHeroModal() {
        if (!heroItems.length) return;
        const idx = (heroCurrentIndex - 1 + heroItems.length) % heroItems.length;
        openModal(heroItems[idx]);
    }

    function playHero() {
        if (!heroItems.length) return;
        const idx = (heroCurrentIndex - 1 + heroItems.length) % heroItems.length;
        playMovie(heroItems[idx]);
    }

    function scrollRow(id, amount) {
        document.getElementById(id).scrollBy({
            left: amount,
            behavior: 'smooth'
        });
    }

    function openModal(movie) {
        currentMovie = movie;
        const modal = document.getElementById('movieModal');

        document.getElementById('modalImg').src = movie.banner_url || movie.poster_url || '';
        document.getElementById('modalTitle').textContent = movie.title || '';
        document.getElementById('modalDesc').textContent = movie.movie_desc || '';
        document.getElementById('modalYear').textContent = movie.year || '';
        document.getElementById('modalGenre').textContent = movie.genre || 'Featured';
        document.getElementById('modalDuration').textContent = movie.duration || 'HD';
        document.getElementById('modalMatch').textContent = (movie.rating || '90') + '% Match';
        document.getElementById('modalRatingBadge').textContent = movie.age_rating || 'U/A 13+';

        const inList = myList.some(m => String(m.id) === String(movie.id));
        const btn = document.getElementById('myListBtn');
        btn.textContent = inList ? '✓ In My List' : '+ My List';
        btn.className = 'btn-mylist' + (inList ? ' in-list' : '');

        selectedRating = 0;
        updateStars();
        document.getElementById('reviewText').value = '';
        loadReviews(movie.id);

        if (movie.content_type === 'series') {
            loadSeriesSeasons(movie.id);
        } else {
            document.getElementById('seasonTabs').innerHTML = '';
            document.getElementById('episodeList').innerHTML = '';
        }

        modal.style.display = 'flex';
        setTimeout(() => modal.classList.add('show'), 10);
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        const modal = document.getElementById('movieModal');
        modal.classList.remove('show');
        setTimeout(() => {
            modal.style.display = 'none';
        }, 300);
        document.body.style.overflow = '';
    }

    function playCurrentMovie() {
        if (currentMovie) playMovie(currentMovie);
    }

    function playMovie(movie) {
        if (parseInt(movie.is_premium || 0) === 1 && !isPremiumUser) {
            alert("Aa content premium che. Premium plan active karo.");
            return;
        }

        currentMovie = movie;
        const playerModal = document.getElementById('videoPlayerModal');
        const player = document.getElementById('videoPlayer');

        document.getElementById('videoTitle').textContent = movie.title || 'Now Playing';
        player.src = movie.video_path || movie.trailer_url || '';
        playerModal.style.display = 'flex';
        setTimeout(() => playerModal.classList.add('show'), 10);

        player.onloadedmetadata = function() {
            const resumeAt = parseInt(movie.progress_seconds || 0);
            if (resumeAt > 0 && resumeAt < Math.floor(player.duration || 0)) {
                player.currentTime = resumeAt;
            }
            player.play().catch(() => {});
        };

        player.ontimeupdate = function() {
            const now = Date.now();
            if (now - lastHistorySaveAt >= 10000) {
                saveWatchHistory(movie.id, Math.floor(player.currentTime || 0), Math.floor(player.duration || 0));
                lastHistorySaveAt = now;
            }
        };

        player.onpause = function() {
            saveWatchHistory(movie.id, Math.floor(player.currentTime || 0), Math.floor(player.duration || 0));
        };

        player.onended = function() {
            saveWatchHistory(movie.id, Math.floor(player.duration || 0), Math.floor(player.duration || 0));
        };
    }

    function closeVideoModal() {
        const playerModal = document.getElementById('videoPlayerModal');
        const player = document.getElementById('videoPlayer');

        if (currentMovie && currentMovie.id) {
            saveWatchHistory(currentMovie.id, Math.floor(player.currentTime || 0), Math.floor(player.duration || 0));
        }

        player.pause();
        player.removeAttribute('src');
        player.load();

        playerModal.classList.remove('show');
        setTimeout(() => playerModal.style.display = 'none', 300);
    }

    document.getElementById('videoPlayerModal').addEventListener('click', function(e) {
        if (e.target === this) closeVideoModal();
    });
    document.getElementById('movieModal').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });

    function loadSeriesSeasons(seriesId) {
        fetch('get_movies.php?series_id=' + seriesId)
            .then(res => res.json())
            .then(res => {
                const episodes = (res.data || []).map(normalizeMovie);
                const seasons = [...new Set(episodes.map(x => parseInt(x.season_no)).filter(Boolean))];
                const tabBox = document.getElementById('seasonTabs');

                if (!seasons.length) {
                    tabBox.innerHTML = '';
                    document.getElementById('episodeList').innerHTML = '<p>No seasons found.</p>';
                    return;
                }

                tabBox.innerHTML = seasons.map(season => `
                <button class="btn btn-info" onclick="renderEpisodes(${seriesId}, ${season})">Season ${season}</button>
            `).join('');

                renderEpisodes(seriesId, seasons[0]);
            });
    }

    function renderEpisodes(seriesId, seasonNo) {
        fetch('get_movies.php?series_id=' + seriesId)
            .then(res => res.json())
            .then(res => {
                const episodes = (res.data || []).map(normalizeMovie).filter(x => parseInt(x.season_no) ===
                    parseInt(seasonNo));
                const box = document.getElementById('episodeList');

                if (!episodes.length) {
                    box.innerHTML = '<p>No episodes found.</p>';
                    return;
                }

                box.innerHTML = episodes.map((ep, index) => `
                <div class="episode-card">
                    <strong>Episode ${ep.episode_no}: ${ep.title}</strong>
                    <small>${ep.duration || ''}</small>
                    <div style="margin-top:10px;">
                        <button class="btn btn-play" type="button" data-index="${index}">▶ Watch</button>
                    </div>
                </div>
            `).join('');

                box.querySelectorAll('.btn-play').forEach((btn) => {
                    btn.addEventListener('click', function() {
                        const index = parseInt(this.getAttribute('data-index'));
                        playMovie(episodes[index]);
                    });
                });
            });
    }

    function toggleMyList() {
        if (!currentMovie) return;
        const fd = new FormData();
        fd.append("movie_id", currentMovie.id);

        fetch("toggle_my_list.php", {
                method: "POST",
                body: fd
            })
            .then(res => res.json())
            .then(res => {
                if (res.status === "success") {
                    fetchMyList();
                    const btn = document.getElementById('myListBtn');
                    if (res.action === "added") {
                        btn.textContent = '✓ In My List';
                        btn.className = 'btn-mylist in-list';
                    } else {
                        btn.textContent = '+ My List';
                        btn.className = 'btn-mylist';
                    }
                } else {
                    alert(res.message || "My List error");
                }
            });
    }

    function renderMyList() {
        const section = document.getElementById('myListSection');
        if (!myList.length) {
            section.style.display = 'none';
            document.getElementById('myList').innerHTML = '';
            return;
        }
        section.style.display = 'block';
        createCards('myList', myList);
    }

    function saveSearchHistory(searchText) {
        if (!searchText.trim()) return;
        const fd = new FormData();
        fd.append("search_text", searchText);
        fetch("save_search_history.php", {
            method: "POST",
            body: fd
        });
    }

    function searchMovie(val) {
        val = val.toLowerCase().trim();
        document.querySelectorAll('.movie-card').forEach(card => {
            const t = card.getAttribute('data-title') || '';
            const g = card.getAttribute('data-tags') || '';
            card.style.display = (!val || t.includes(val) || g.includes(val)) ? 'block' : 'none';
        });
        if (val.length > 1) saveSearchHistory(val);
    }

    document.querySelectorAll('.star').forEach(star => {
        star.addEventListener('click', () => {
            selectedRating = parseInt(star.getAttribute('data-v'));
            updateStars();
        });
        star.addEventListener('mouseenter', () => {
            const v = parseInt(star.getAttribute('data-v'));
            document.querySelectorAll('.star').forEach(s => {
                s.classList.toggle('lit', parseInt(s.getAttribute('data-v')) <= v);
            });
        });
    });
    document.getElementById('starRow').addEventListener('mouseleave', updateStars);

    function updateStars() {
        document.querySelectorAll('.star').forEach(s => {
            s.classList.toggle('lit', parseInt(s.getAttribute('data-v')) <= selectedRating);
        });
    }

    function submitReview() {
        if (!selectedRating) {
            alert('Please select a star rating first!');
            return;
        }
        if (!currentMovie || !currentMovie.id) {
            alert('Movie not selected');
            return;
        }

        const fd = new FormData();
        fd.append("movie_id", currentMovie.id);
        fd.append("stars", selectedRating);
        fd.append("review_text", document.getElementById('reviewText').value.trim());

        fetch("save_review.php", {
                method: "POST",
                body: fd
            })
            .then(res => res.json())
            .then(res => {
                if (res.status === "success") {
                    document.getElementById('reviewText').value = '';
                    selectedRating = 0;
                    updateStars();
                    loadReviews(currentMovie.id);
                } else {
                    alert(res.message || "Review not saved");
                }
            });
    }

    function loadReviews(movieId) {
        const container = document.getElementById('reviewsList');
        fetch("get_reviews.php?movie_id=" + movieId)
            .then(res => res.json())
            .then(res => {
                if (res.status !== "success" || !res.data.length) {
                    container.innerHTML = '<p class="no-reviews">No reviews yet. Be the first!</p>';
                    return;
                }

                container.innerHTML = res.data.map(r => `
                <div class="review-card">
                    <div class="review-stars">
                        <span class="review-name">${r.name || 'User'}</span> • ${'★'.repeat(r.stars)}${'☆'.repeat(5-r.stars)}
                        <span class="review-date">${r.created_at}</span>
                    </div>
                    <div class="review-text">${r.review_text ? r.review_text : 'No written review.'}</div>
                </div>
            `).join('');
            });
    }

    function saveWatchHistory(movieId, progressSeconds = 0, durationSeconds = 0) {
        if (!movieId) return;

        const fd = new FormData();
        fd.append("movie_id", movieId);
        fd.append("progress_seconds", progressSeconds);
        fd.append("duration_seconds", durationSeconds);

        fetch("save_watch_history.php", {
            method: "POST",
            body: fd
        }).then(() => fetchWatchHistory());
    }

    window.addEventListener('scroll', () => {
        document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 60);
    });

    function toggleMenu() {
        document.getElementById("navLinks").classList.toggle("active");
    }

    fetchMovies();
    setInterval(() => {
        if (heroItems.length) updateHero();
    }, 6000);
    </script>
</body>

</html>