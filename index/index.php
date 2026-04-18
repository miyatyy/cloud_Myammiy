<?php
// Pengaturan folder penyimpanan
$uploadDir = "uploads/";

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$files = [];
if (is_dir($uploadDir)) {
    $items = scandir($uploadDir);
    foreach ($items as $item) {
        if ($item !== "." && $item !== "..") {
            $filePath = $uploadDir . $item;
            if (is_file($filePath)) {
                $files[] = [
                    'name' => $item,
                    'size' => filesize($filePath),
                    'modified' => filemtime($filePath)
                ];
            }
        }
    }
}

function formatFileSize(int $bytes): string {
    if ($bytes >= 1024 * 1024) return round($bytes / (1024 * 1024), 2) . " MB";
    if ($bytes >= 1024) return round($bytes / 1024, 2) . " KB";
    return $bytes . " B";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Myammiy's Dreamy Cloud ☁️✨</title>
    <style>
        :root {
            --coksu: #d2b48c;
            --cream: #f5f5dc;
            --dark-brown: #5d4037;
            --soft-brown: #bc8f8f;
            --white-glass: rgba(255, 255, 255, 0.85);
        }

        /* Custom Cursor Trail Effect */
        body {
            font-family: 'Segoe UI', cursive, sans-serif;
            background: linear-gradient(-45deg, #f5f5dc, #e9dcc9, #d2b48c, #f5f5dc);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            color: var(--dark-brown);
            margin: 0;
            padding: 40px;
            overflow-x: hidden;
            cursor: url('https://cur.cursors-4u.net/symbols/sym-1/sym49.cur'), auto !important;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Ornamen Bergerak */
        .deco {
            position: fixed;
            font-size: 60px;
            z-index: -1;
            filter: drop-shadow(2px 2px 5px rgba(0,0,0,0.1));
            animation: float 5s ease-in-out infinite;
        }
        .top-left { top: 10%; left: 5%; animation-delay: 0s; }
        .top-right { top: 15%; right: 8%; animation-delay: 1s; }
        .bottom-left { bottom: 10%; left: 7%; animation-delay: 2s; }
        .bottom-right { bottom: 12%; right: 5%; animation-delay: 0.5s; }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(15px, -25px) rotate(10deg); }
            66% { transform: translate(-10px, 15px) rotate(-10deg); }
        }

        .container {
            max-width: 950px;
            margin: 0 auto;
            background: var(--white-glass);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 40px;
            box-shadow: 0 20px 50px rgba(93, 64, 55, 0.2);
            border: 5px solid white;
            position: relative;
            animation: slideUp 1s ease-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h1 { 
            text-align: center; 
            font-size: 2.5em;
            text-shadow: 2px 2px 0px white;
            margin-bottom: 40px;
            letter-spacing: 2px;
        }

        .upload-box {
            background: linear-gradient(135deg, #fff9f0 0%, #fdf5e6 100%);
            border: 3px dashed var(--coksu);
            padding: 30px;
            border-radius: 30px;
            text-align: center;
            margin-bottom: 40px;
            transition: 0.3s;
        }

        .upload-box:hover {
            transform: scale(1.02);
            border-color: var(--soft-brown);
        }

        button {
            background: linear-gradient(to right, var(--coksu), var(--soft-brown));
            color: white;
            border: none;
            padding: 15px 35px;
            border-radius: 50px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1.1em;
            box-shadow: 0 5px 15px rgba(210, 180, 140, 0.4);
            transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        button:hover {
            transform: scale(1.1) rotate(2deg);
            box-shadow: 0 8px 20px rgba(210, 180, 140, 0.6);
        }

        /* Tabel Gradasi & Animasi */
        table { width: 100%; border-collapse: separate; border-spacing: 0 15px; }
        th { 
            background: var(--dark-brown); 
            color: var(--cream); 
            padding: 18px; 
            text-transform: uppercase; 
            letter-spacing: 1px;
            border-radius: 15px;
        }
        
        tr { transition: 0.3s; }
        tr:hover td { transform: translateY(-5px); }

        td { 
            background: linear-gradient(90deg, #ffffff, #fffcf5);
            padding: 20px; 
            border-top: 2px solid #fff;
            border-bottom: 2px solid #eee;
            box-shadow: 0 5px 10px rgba(0,0,0,0.02);
        }
        
        td:first-child { border-radius: 20px 0 0 20px; border-left: 2px solid #fff; }
        td:last-child { border-radius: 0 20px 20px 0; border-right: 2px solid #fff; }

        .actions a { 
            text-decoration: none; 
            font-weight: bold; 
            padding: 10px 18px; 
            border-radius: 25px; 
            display: inline-block;
            transition: 0.3s;
            margin: 5px;
        }
        .download { background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }
        .delete { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }
        
        .download:hover { background: #0369a1; color: white; transform: rotate(-5deg); }
        .delete:hover { background: #b91c1c; color: white; transform: rotate(5deg); }
        
        .status-msg { 
            padding: 20px; 
            border-radius: 20px; 
            text-align: center; 
            margin-bottom: 25px;
            animation: bounceIn 0.8s;
            font-weight: bold;
        }
        @keyframes bounceIn {
            0% { transform: scale(0.3); opacity: 0; }
            50% { transform: scale(1.05); }
            70% { transform: scale(0.9); }
            100% { transform: scale(1); opacity: 1; }
        }
        .success { background: #dcfce7; color: #166534; border: 2px solid #bbf7d0; }

        /* Mya's Special Animation Tags */
        .file-name { font-weight: bold; color: var(--dark-brown); display: flex; align-items: center; gap: 10px; }
        .file-name::before { content: '📄'; animation: swing 2s infinite ease-in-out; }
        @keyframes swing {
            0%, 100% { transform: rotate(-15deg); }
            50% { transform: rotate(15deg); }
        }
    </style>
</head>
<body>
    <div class="deco top-left">🧸</div>
    <div class="deco top-right">☁️</div>
    <div class="deco bottom-left">🎀</div>
    <div class="deco bottom-right">🍪</div>

    <div class="container">
        <h1>✨ Myammiy's Cloud Space ✨</h1>

        <?php if (isset($_GET['status'])): ?>
            <?php 
                $msg = ($_GET['status'] === 'upload_success') ? "Yeay! File kamu sudah mendarat dengan aman! ✨" : "Sip! File-nya sudah terbang ke langit! 🗑️";
                if ($_GET['status'] !== 'error'): 
            ?>
                <div class="status-msg success"><?= $msg ?></div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="upload-box">
            <h3 style="margin-top:0">Upload File Baru Kamu 🌸</h3>
            <form action="upload.php" method="post" enctype="multipart/form-data">
                <input type="file" name="fileToUpload" required id="fileInput">
                <br><br>
                <button type="submit">Simpan di Awan 🚀</button>
            </form>
        </div>

        <?php if (count($files) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Nama File</th>
                        <th>Ukuran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($files as $file): ?>
                    <tr>
                        <td><div class="file-name"><?= htmlspecialchars($file['name']); ?></div></td>
                        <td style="color: var(--soft-brown); font-style: italic;"><?= formatFileSize((int)$file['size']); ?></td>
                        <td class="actions">
                            <a href="download.php?file=<?= urlencode($file['name']); ?>" class="download">📥 Ambil</a>
                            <a href="delete.php?file=<?= urlencode($file['name']); ?>" class="delete" onclick="return confirm('Buang file ini ke tong sampah?')">🗑️ Buang</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div style="text-align: center; padding: 40px;">
                <p style="font-size: 50px;">🥨</p>
                <p style="color: #999;">Belum ada file di sini, ayo isi awannya!</p>
            </div>
        <?php endif; ?>
    </div>

    <script>
        document.addEventListener('mousemove', function(e) {
            const star = document.createElement('div');
            star.innerHTML = '✨';
            star.style.position = 'fixed';
            star.style.left = e.clientX + 'px';
            star.style.top = e.clientY + 'px';
            star.style.fontSize = '15px';
            star.style.pointerEvents = 'none';
            star.style.zIndex = '9999';
            star.style.transition = '0.8s';
            document.body.appendChild(star);

            setTimeout(() => {
                star.style.transform = 'translateY(20px) scale(0)';
                star.style.opacity = '0';
            }, 10);

            setTimeout(() => {
                star.remove();
            }, 800);
        });
    </script>
</body>
</html>