<link rel="stylesheet" href="sidebar.css">

<aside>
    <div class="utama">
        <div class="kartu-sidebar">
            <a href="indexP.php">
                <i data-lucide="home"></i><br>
                <span>Home</span>
            </a>
        </div>
        <div class="kartu-sidebar">
            <a href="riwayat_pesanan.php">
                <i data-lucide="receipt"></i><br>
                <span>Riwayat</span>
            </a>
        </div>
        <div class="kartu-sidebar">
            <form action="proses_logout.php" method="post" onSubmit="return confirm('Apakah Anda yakin ingin logout?');">
                <button type="submit">
                    <i data-lucide="log-out"></i><br>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </div>
</aside>

<script src="https://unpkg.com/lucide@latest"></script>
<script>lucide.createIcons();</script>