<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Netflix Search Page</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        /* ===== RESET ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: #141414;
            color: #fff;
        }

        /* ===== HEADER ===== */
        .header {
            padding: 15px 40px;
            background: #000;
            display: flex;
            align-items: center;
        }

        .logo {
            color: #e50914;
            font-size: 28px;
            font-weight: bold;
        }

        /* ===== SEARCH BAR ===== */
        .search-container {
            padding: 30px 40px;
        }

        .search-box {
            width: 100%;
            max-width: 500px;
            padding: 12px 15px;
            font-size: 16px;
            border: none;
            outline: none;
            border-radius: 4px;
        }

        /* ===== MOVIE GRID ===== */
        .movies {
            padding: 0 40px 40px;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 20px;
        }

        .movie {
            background: #222;
            border-radius: 6px;
            overflow: hidden;
            transition: transform 0.3s;
        }

        .movie:hover {
            transform: scale(1.08);
        }

        .movie img {
            width: 100%;
            height: 260px;
            object-fit: cover;
        }

        .movie h3 {
            padding: 10px;
            font-size: 16px;
            text-align: center;
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <div class="header">
        <div class="logo">NETFLIX</div>
    </div>

    <!-- SEARCH -->
    <div class="search-container">
        <input type="text" class="search-box" placeholder="Search for movies, shows..." onkeyup="searchMovies()">
    </div>

    <!-- MOVIES -->
    <div class="movies" id="movieList">

        <div class="movie">
            <img src="https://via.placeholder.com/300x450?text=Stranger+Things">
            <h3>Stranger Things</h3>
        </div>

        <div class="movie">
            <img src="https://via.placeholder.com/300x450?text=Money+Heist">
            <h3>Money Heist</h3>
        </div>

        <div class="movie">
            <img src="https://via.placeholder.com/300x450?text=Dark">
            <h3>Dark</h3>
        </div>

        <div class="movie">
            <img src="https://via.placeholder.com/300x450?text=Wednesday">
            <h3>Wednesday</h3>
        </div>

        <div class="movie">
            <img src="https://via.placeholder.com/300x450?text=Breaking+Bad">
            <h3>Breaking Bad</h3>
        </div>

    </div>

    <script>
        function searchMovies() {
            let input = document.querySelector(".search-box").value.toLowerCase();
            let movies = document.querySelectorAll(".movie");

            movies.forEach(movie => {
                let title = movie.querySelector("h3").innerText.toLowerCase();
                movie.style.display = title.includes(input) ? "block" : "none";
            });
        }
    </script>

</body>

</html>