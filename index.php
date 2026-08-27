<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Magang</title>
    <style>
        /* CSS untuk mengatur tata letak dan desain */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .card {
            background-color: #ffffff;
            padding: 40px 60px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        h1 {
            color: #333333;
            margin: 0 0 10px 0;
            cursor: pointer;
            user-select: none;
            transition: transform 0.2s;
        }
        h1:hover {
            transform: scale(1.05);
        }
        p {
            color: #666666;
            font-size: 14px;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #333333;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }
    </style>
</head>
<body>

    <div class="card">
        <!-- PHP digunakan untuk mencetak tulisan -->
        <h1 id="judulTeks" onclick="jalankanJS()">
            <?php echo "ini project magang"; ?>
        </h1>
        <p>Klik tulisan di atas untuk menguji JavaScript</p>
        <nav>
            <a href="dhea.php">Halaman Dhea</a>
            <a href="tasya.php">Halaman Tasya</a>
        </nav>
    </div>

    <script>
        // JavaScript sederhana untuk interaksi
        function jalankanJS() {
            const judul = document.getElementById('judulTeks');
            
            // Menghasilkan warna hex acak
            const warnaAcak = '#' + Math.floor(Math.random()*16777215).toString(16);
            
            // Mengubah warna teks
            judul.style.color = warnaAcak;
            
            // Menampilkan pop-up alert
            alert('JavaScript berfungsi! Warna teks "ini project magang" telah diubah.');
        }
    </script>

</body>
</html>
