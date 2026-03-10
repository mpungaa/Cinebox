<?php
require_once 'db_config.php';

$genre = isset($_GET['genre']) ? htmlspecialchars($_GET['genre']) : '';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Movies - CINEBOX</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body style="background: url('/cinebox.net/a.jpg.jpg') center/cover fixed no-repeat, url('a.jpg.jpg') center/cover fixed no-repeat; background-color:#04121a;">
    <div class="main">
        <div class="navbar">
            <h2 class="logo">CINEBOX</h2>
        </div>
        <div class="menu">
            <ul>
                <li><a href="index.html" class="glow-link glow-link-red">Home</a></li>
                <li><a href="movies.php" class="glow-link glow-link-blue">Movies</a></li>
                <li><a href="translator.html" class="glow-link glow-link-purple">Translators</a></li>
                <li><a href="upload_movie.html" class="glow-link glow-link-green">Upload</a></li>
            </ul>
        </div>
    </div>

    <main style="padding:28px;">
        <h1 style="color:#fff; text-align:center; margin-bottom:18px;">
            <?php echo $genre ? htmlspecialchars($genre) . ' Movies' : 'All Movies'; ?>
        </h1>
        
        <div class="movies-container" id="moviesContainer" style="display:grid; grid-template-columns:repeat(auto-fill, minmax(200px, 1fr)); gap:20px; margin-top:20px;">
            <!-- Movies will be loaded here -->
        </div>

        <div class="back-link" style="text-align:center; margin-top:30px;">
            <a href="genre.html" style="color:#fff; text-decoration:none; font-size:16px;">← Back to Genres</a>
        </div>
    </main>

    <script>
        const genre = '<?php echo addslashes($genre); ?>';
        const container = document.getElementById('moviesContainer');

        // Fetch movies from the genre folder
        fetch('get_movies.php')
            .then(response => response.json())
            .then(movies => {
                // Filter movies by genre if specified
                let filtered = movies;
                if (genre) {
                    filtered = movies.filter(movie => movie.genre === genre);
                }

                if (filtered.length === 0) {
                    container.innerHTML = '<p style="color:#fff; grid-column:1/-1; text-align:center;">No movies found in this genre.</p>';
                    return;
                }

                filtered.forEach(movie => {
                    const movieCard = document.createElement('div');
                    movieCard.style.cssText = 'background:#1a1a1a; border-radius:8px; overflow:hidden; cursor:pointer; transition:transform 0.3s;';
                    movieCard.innerHTML = `
                        <img src="uploads/thumbnails/${movie.thumbnail}" alt="${movie.title}" style="width:100%; height:250px; object-fit:cover;">
                        <div style="padding:10px;">
                            <h3 style="color:#fff; margin:0 0 5px 0; font-size:14px;">${movie.title}</h3>
                            <p style="color:#aaa; margin:0; font-size:12px;">${movie.genre || movie.category}</p>
                            <div style="margin-top:8px; display:flex; gap:5px;">
                                <button onclick="event.stopPropagation(); window.open('${movie.file_path}', '_blank')" style="flex:1; padding:5px; background:#e60830; color:#fff; border:none; border-radius:4px; cursor:pointer;">▶ Play</button>
                                <button onclick="event.stopPropagation(); window.location.href='${movie.file_path}'" style="flex:1; padding:5px; background:#333; color:#fff; border:none; border-radius:4px; cursor:pointer;">⬇ Download</button>
                            </div>
                        </div>
                    `;
                    movieCard.addEventListener('mouseover', () => movieCard.style.transform = 'scale(1.05)');
                    movieCard.addEventListener('mouseout', () => movieCard.style.transform = 'scale(1)');
                    container.appendChild(movieCard);
                });
            })
            .catch(error => {
                console.error('Error loading movies:', error);
                container.innerHTML = '<p style="color:#fff; grid-column:1/-1; text-align:center;">Error loading movies.</p>';
            });
    </script>
</body>
</html>
