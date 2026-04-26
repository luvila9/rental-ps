<?= $this->extend('backend/template/layout-admin') ?>

<?= $this->section('sidebar') ?>
<?= view('backend/template/sidebar') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="w-full p-4">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Bagan Turnamen (Knockout)</h2>
            <p class="text-sm text-gray-500 font-medium mt-1"><i class="fa-solid fa-trophy text-yellow-500 mr-1"></i> <?= esc($tournament['title'] ?? 'Turnamen') ?></p>
        </div>
        <div class="flex gap-2">
            <a href="<?= base_url('admin/tournament/generate-bracket/' . $tournament['id']) ?>" onclick="return confirm('Peringatan: Ini akan me-reset/menghapus skor dan bagan yang sudah berjalan. Lanjutkan?')" class="text-white bg-orange-600 hover:bg-orange-700 font-medium rounded-lg text-sm px-4 py-2 shadow-sm transition">
                <i class="fa-solid fa-shuffle mr-1"></i> Generate / Acak Ulang
            </a>
            <a href="<?= base_url('admin/tournaments') ?>" class="text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 font-medium rounded-lg text-sm px-4 py-2 shadow-sm transition dark:bg-gray-800 dark:border-gray-600 dark:hover:bg-gray-700 dark:text-white">
                Kembali
            </a>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400" role="alert">
            <span class="font-medium">Berhasil!</span> <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')) : ?>
        <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400" role="alert">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <div class="bg-gray-100 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl shadow-inner p-6 overflow-x-auto min-h-[500px]">
        
        <?php if(empty($matches)): ?>
            <div class="flex flex-col items-center justify-center h-64 text-center">
                <div class="w-20 h-20 bg-gray-200 dark:bg-gray-800 rounded-full flex items-center justify-center mb-4">
                    <i class="fa-solid fa-sitemap text-3xl text-gray-400"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-700 dark:text-gray-300 mb-2">Bagan Belum Dibuat</h3>
                <p class="text-sm text-gray-500 mb-4">Ada <?= $approved_count ?> tim yang disetujui. Klik tombol Generate di atas untuk memasangkan mereka.</p>
            </div>
        <?php else: ?>
            <div class="flex flex-row gap-12 items-center">
                
                <div class="flex flex-col gap-6 w-64 shrink-0">
                    <h4 class="text-center font-bold text-gray-500 uppercase tracking-wider mb-2 text-sm">Round 1</h4>
                    <?php foreach($matches as $m): ?>
                        <div class="bg-white dark:bg-gray-800 border-2 <?= $m['status'] == 'completed' ? 'border-green-500' : 'border-gray-300 dark:border-gray-700' ?> rounded-lg shadow-md overflow-hidden relative">
                            
                            <button onclick="openScoreModal('<?= $m['id'] ?>', '<?= esc(addslashes($m['team1'] ?? 'TBD')) ?>', '<?= esc(addslashes($m['team2'] ?? 'BYE')) ?>', '<?= $m['player1_id'] ?>', '<?= $m['player2_id'] ?>', <?= $m['score1'] ?>, <?= $m['score2'] ?>)" class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-indigo-600 text-white text-[10px] px-2 py-1 rounded opacity-0 hover:opacity-100 transition duration-300 z-10">Edit Skor</button>

                            <div class="flex justify-between items-center p-2 border-b dark:border-gray-700 <?= $m['winner_id'] == $m['player1_id'] ? 'bg-green-50 dark:bg-green-900/20 font-bold' : '' ?>">
                                <span class="text-sm text-gray-800 dark:text-gray-200 truncate pr-2 <?= empty($m['team1']) ? 'italic text-gray-400' : '' ?>">
                                    <?= esc($m['team1'] ?? 'TBD') ?>
                                </span>
                                <span class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300 text-xs px-2 py-1 rounded font-mono w-8 text-center"><?= $m['score1'] ?></span>
                            </div>
                            
                            <div class="flex justify-between items-center p-2 <?= $m['winner_id'] == $m['player2_id'] ? 'bg-green-50 dark:bg-green-900/20 font-bold' : '' ?>">
                                <span class="text-sm text-gray-800 dark:text-gray-200 truncate pr-2 <?= empty($m['team2']) ? 'italic text-gray-400' : '' ?>">
                                    <?= esc($m['team2'] ?? 'BYE') ?>
                                </span>
                                <span class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300 text-xs px-2 py-1 rounded font-mono w-8 text-center"><?= $m['score2'] ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

            </div>
        <?php endif; ?>

    </div>
</div>

<div id="score-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm p-4">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl w-full max-w-sm overflow-hidden">
        <div class="p-4 border-b dark:border-gray-700 flex justify-between items-center">
            <h3 class="font-bold text-gray-900 dark:text-white">Update Hasil Pertandingan</h3>
            <button onclick="closeScoreModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-white"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form action="<?= base_url('admin/tournament/update-score') ?>" method="POST" class="p-4">
            <?= csrf_field() ?>
            <input type="hidden" name="match_id" id="modal_match_id">
            
            <div class="flex items-center justify-between mb-4 gap-4">
                <div class="flex-1 text-center">
                    <label id="lbl_team1" class="block text-xs font-bold text-gray-500 mb-2 truncate">Team 1</label>
                    <input type="number" name="score1" id="modal_score1" class="w-16 text-center text-xl font-bold bg-gray-100 dark:bg-gray-700 border-none rounded-lg p-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                </div>
                <div class="text-gray-400 font-bold text-lg">VS</div>
                <div class="flex-1 text-center">
                    <label id="lbl_team2" class="block text-xs font-bold text-gray-500 mb-2 truncate">Team 2</label>
                    <input type="number" name="score2" id="modal_score2" class="w-16 text-center text-xl font-bold bg-gray-100 dark:bg-gray-700 border-none rounded-lg p-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-xs font-bold text-gray-500 mb-2">Pilih Pemenang</label>
                <select name="winner_id" id="modal_winner_id" class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white text-sm rounded-lg p-2.5">
                    <option value="">Belum Selesai (Seri / Ditunda)</option>
                    <option value="" id="opt_winner1">Team 1</option>
                    <option value="" id="opt_winner2">Team 2</option>
                </select>
            </div>

            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 rounded-lg transition">Simpan Hasil</button>
        </form>
    </div>
</div>

<script>
    function openScoreModal(matchId, t1Name, t2Name, t1Id, t2Id, s1, s2) {
        document.getElementById('score-modal').classList.remove('hidden');
        document.getElementById('score-modal').classList.add('flex');
        
        document.getElementById('modal_match_id').value = matchId;
        document.getElementById('lbl_team1').innerText = t1Name;
        document.getElementById('lbl_team2').innerText = t2Name;
        document.getElementById('modal_score1').value = s1;
        document.getElementById('modal_score2').value = s2;

        document.getElementById('opt_winner1').value = t1Id;
        document.getElementById('opt_winner1').innerText = t1Name;
        
        document.getElementById('opt_winner2').value = t2Id;
        document.getElementById('opt_winner2').innerText = t2Name;
    }

    function closeScoreModal() {
        document.getElementById('score-modal').classList.add('hidden');
        document.getElementById('score-modal').classList.remove('flex');
    }
</script>
<?= $this->endSection() ?>