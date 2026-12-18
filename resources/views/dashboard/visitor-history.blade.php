<details class="sv-history" data-sv-history data-endpoint="{{ route('sakira.visitors.history', [], false) }}">
    <summary>Riwayat harian <span aria-hidden="true">⌄</span></summary>
    <div class="sv-history-body">
        <p class="sv-history-note">Termasuk pengunjung umum dan admin. Satu browser dihitung sekali per hari, berdasarkan waktu WITA.</p>
        <form class="sv-history-form" data-sv-history-form>
            <label>Dari <input type="date" name="start" required aria-label="Tanggal awal riwayat pengunjung"></label>
            <label>Sampai <input type="date" name="end" required aria-label="Tanggal akhir riwayat pengunjung"></label>
            <button type="submit">Tampilkan</button>
            <button type="button" data-sv-history-recent="7">7 hari</button>
            <button type="button" data-sv-history-recent="30">30 hari</button>
        </form>
        <p class="sv-history-message" data-sv-history-message role="status">Buka riwayat untuk melihat jumlah pengunjung per tanggal.</p>
        <div class="sv-history-scroll" data-sv-history-table-wrap hidden>
            <table>
                <caption data-sv-history-caption>Jumlah pengunjung tercatat per hari</caption>
                <thead><tr><th scope="col">Tanggal</th><th scope="col">Pengunjung tercatat</th></tr></thead>
                <tbody data-sv-history-rows></tbody>
            </table>
        </div>
        <p class="sv-history-note">Data sebelum catatan pertama ditandai “Belum tercatat”. Total periode merupakan penjumlahan kunjungan harian.</p>
    </div>
</details>
