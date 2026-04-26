<?= $this->extend('backend/template/layout') ?>

<?= $this->section('navbar') ?>
    <?= view('backend/template/navbar') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="min-h-screen bg-gray-900 pt-24 pb-12 px-4 sm:px-6 lg:px-8 flex items-center justify-center">
    <div class="max-w-md w-full bg-gray-800 rounded-2xl shadow-xl border border-gray-700 overflow-hidden">
        <div class="bg-indigo-600 p-6 text-center">
            <h2 class="text-2xl font-bold text-white mb-1">Daftar Turnamen</h2>
            <p class="text-indigo-200 text-sm"><?= esc($tournament['title']) ?></p>
        </div>
        
        <div class="p-6 md:p-8">
            <form action="<?= base_url('turnamen/store-participant') ?>" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="tournament_id" value="<?= $tournament['id'] ?>">

                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">Nama Tim / Squad</label>
                        <input type="text" name="team_name" required class="w-full bg-gray-900 border border-gray-600 rounded-lg p-3 text-white focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">Nickname In-Game (Kapten)</label>
                        <input type="text" name="in_game_name" required class="w-full bg-gray-900 border border-gray-600 rounded-lg p-3 text-white focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">No. WhatsApp Aktif</label>
                        <input type="number" name="whatsapp" required class="w-full bg-gray-900 border border-gray-600 rounded-lg p-3 text-white focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>
                </div>

                <div class="mt-8">
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-3 rounded-lg shadow-lg transition">
                        Konfirmasi Pendaftaran
                    </button>
                    <a href="<?= base_url('/') ?>" class="block text-center mt-4 text-sm text-gray-400 hover:text-white">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>