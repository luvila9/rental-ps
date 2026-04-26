<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TournamentModel;
use App\Models\TournamentParticipantModel;

class AdminTournament extends BaseController
{
    protected $tournamentModel;
    protected $participantModel;

    public function __construct()
    {
        // Inisialisasi Model di dalam construct agar bisa dipakai di semua fungsi
        $this->tournamentModel = new TournamentModel();
        $this->participantModel = new TournamentParticipantModel();
    }

    // =========================================================================
    // 1. FRONTEND / USER: PROSES PENDAFTARAN TURNAMEN
    // =========================================================================
    
    public function register($id)
    {
        // Cek apakah user sudah login
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu untuk mendaftar turnamen.');
        }

        $data['tournament'] = $this->tournamentModel->find($id);

        if (!$data['tournament']) {
            return redirect()->to('/')->with('error', 'Turnamen tidak ditemukan.');
        }

        return view('modules/tournament/register', $data);
    }

    public function storeParticipant()
    {
        // Pastikan user sudah login
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        // Simpan data pendaftar ke database
        $this->participantModel->save([
            'tournament_id' => $this->request->getPost('tournament_id'),
            'user_id'       => session()->get('id_user'), // Diperbaiki: menggunakan id_user
            'team_name'     => $this->request->getPost('team_name'),
            'in_game_name'  => $this->request->getPost('in_game_name'),
            'whatsapp'      => $this->request->getPost('whatsapp'),
            'status'        => 'pending',
            'created_at'    => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/dashboard')->with('success', 'Berhasil mendaftar turnamen! Silakan tunggu konfirmasi Admin.');
    }


    // =========================================================================
    // 2. BACKEND / ADMIN & MITRA: MANAJEMEN TURNAMEN (CRUD)
    // =========================================================================
    
    public function index()
    {
        if (!in_array(session()->get('role'), ['admin', 'mitra'])) return redirect()->to('/login');

        if (session()->get('role') == 'mitra') {
            $data['tournaments'] = $this->tournamentModel->where('partnership_id', session()->get('partnership_id'))->orderBy('id', 'DESC')->findAll();
        } else {
            $data['tournaments'] = $this->tournamentModel->orderBy('id', 'DESC')->findAll();
        }
        return view('backend/admin/tournaments/index', $data);
    }

    public function create()
    {
        if (!in_array(session()->get('role'), ['admin', 'mitra'])) return redirect()->to('/login');
        return view('backend/admin/tournaments/form');
    }

    public function store()
    {
        if (!in_array(session()->get('role'), ['admin', 'mitra'])) return redirect()->to('/login');

        $fileGambar = $this->request->getFile('image');
        $namaGambar = null;

        // Proses upload gambar jika ada
        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move('uploads/tournaments', $namaGambar);
        }

        $this->tournamentModel->save([
            'partnership_id'     => (session()->get('role') == 'mitra') ? session()->get('partnership_id') : null,
            'title'              => $this->request->getPost('title'),
            'game_title'         => $this->request->getPost('game_title'),
            'registration_start' => $this->request->getPost('registration_start'),
            'registration_end'   => $this->request->getPost('registration_end'),
            'event_date'         => $this->request->getPost('event_date'),
            'prize_pool'         => $this->request->getPost('prize_pool'),
            'max_slots'          => $this->request->getPost('max_slots'),
            'current_slots'      => $this->request->getPost('current_slots') ?? 0,
            'description'        => $this->request->getPost('description'),
            'image'              => $namaGambar,
            'is_active'          => $this->request->getPost('is_active') ? 1 : 0
        ]);

        return redirect()->to('/admin/tournaments')->with('success', 'Turnamen berhasil ditambahkan!');
    }

    // Menampilkan form edit dengan data lama
    public function edit($id)
    {
        if (!in_array(session()->get('role'), ['admin', 'mitra'])) return redirect()->to('/login');

        $data['tournament'] = $this->tournamentModel->find($id);
        
        if (!$data['tournament']) {
            return redirect()->to('/admin/tournaments')->with('error', 'Turnamen tidak ditemukan.');
        }

        return view('backend/admin/tournaments/edit', $data);
    }

    // Memproses penyimpanan data hasil editan
    public function update($id)
    {
        if (!in_array(session()->get('role'), ['admin', 'mitra'])) return redirect()->to('/login');

        $tournament = $this->tournamentModel->find($id);
        if (!$tournament) {
            return redirect()->to('/admin/tournaments')->with('error', 'Turnamen tidak ditemukan.');
        }

        $fileGambar = $this->request->getFile('image');
        $namaGambar = $tournament['image']; // Default: gunakan gambar lama

        // Jika admin mengupload gambar baru
        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            // Hapus gambar lama dari folder
            if (!empty($tournament['image']) && file_exists('uploads/tournaments/' . $tournament['image'])) {
                unlink('uploads/tournaments/' . $tournament['image']);
            }
            // Simpan gambar baru
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move('uploads/tournaments', $namaGambar);
        }

        // Update data ke database
        $this->tournamentModel->update($id, [
            'title'              => $this->request->getPost('title'),
            'game_title'         => $this->request->getPost('game_title'),
            'registration_start' => $this->request->getPost('registration_start'),
            'registration_end'   => $this->request->getPost('registration_end'),
            'event_date'         => $this->request->getPost('event_date'),
            'prize_pool'         => $this->request->getPost('prize_pool'),
            'max_slots'          => $this->request->getPost('max_slots'),
            'description'        => $this->request->getPost('description'),
            'image'              => $namaGambar,
            'is_active'          => $this->request->getPost('is_active') ? 1 : 0
        ]);

        return redirect()->to('/admin/tournaments')->with('success', 'Data Turnamen berhasil diperbarui!');
    }

    public function delete($id)
    {
        if (!in_array(session()->get('role'), ['admin', 'mitra'])) return redirect()->to('/login');

        $tournament = $this->tournamentModel->find($id);
        
        // Hapus file gambar fisik jika ada
        if ($tournament && !empty($tournament['image']) && file_exists('uploads/tournaments/' . $tournament['image'])) {
            unlink('uploads/tournaments/' . $tournament['image']);
        }

        $this->tournamentModel->delete($id);
        return redirect()->to('/admin/tournaments')->with('success', 'Turnamen berhasil dihapus!');
    }


    // =========================================================================
    // 3. BACKEND / ADMIN & MITRA: MANAJEMEN PESERTA
    // =========================================================================
    
    // Melihat daftar peserta di suatu turnamen
    public function participants($tournament_id)
    {
        if (!in_array(session()->get('role'), ['admin', 'mitra'])) return redirect()->to('/login');

        $db = \Config\Database::connect();
        $data['tournament'] = $this->tournamentModel->find($tournament_id);
        
        // Join tabel peserta dengan tabel user untuk mendapatkan username/email
        $data['participants'] = $db->table('tournament_participants tp')
                                   ->select('tp.*, u.username, u.email')
                                   ->join('users u', 'u.id = tp.user_id', 'left')
                                   ->where('tp.tournament_id', $tournament_id)
                                   ->orderBy('tp.created_at', 'DESC')
                                   ->get()->getResultArray();

        return view('backend/admin/tournaments/participants', $data);
    }

    // Acc / Tolak Pendaftar
    public function updateStatus($id, $status)
    {
        if (!in_array(session()->get('role'), ['admin', 'mitra'])) return redirect()->to('/login');

        $db = \Config\Database::connect();

        // 1. Ambil data peserta saat ini (sebelum statusnya diupdate)
        $participant = $db->table('tournament_participants')->where('id', $id)->get()->getRowArray();

        if ($participant) {
            $oldStatus = $participant['status'];
            $tournamentId = $participant['tournament_id'];

            // 2. Update status peserta di database
            $db->table('tournament_participants')->where('id', $id)->update(['status' => $status]);

            // 3. Logika Update Jumlah Slot otomatis (current_slots)
            if ($status === 'approved' && $oldStatus !== 'approved') {
                // Jika tombol 'Terima' diklik, tambah jumlah slot + 1
                $db->query("UPDATE tournaments SET current_slots = current_slots + 1 WHERE id = ?", [$tournamentId]);
            } elseif ($oldStatus === 'approved' && $status !== 'approved') {
                // Jika sebelumnya sudah 'Diterima' tapi Admin mengubahnya jadi 'Tolak', kurangi slot - 1
                $db->query("UPDATE tournaments SET current_slots = current_slots - 1 WHERE id = ?", [$tournamentId]);
            }
        }
        
        return redirect()->back()->with('success', 'Status pendaftar berhasil diubah!');
    }  
    
    // =========================================================================
    // 4. BACKEND / ADMIN & MITRA: FITUR KNOCKOUT / BRACKET
    // =========================================================================
    
    // Halaman melihat bracket turnamen
    public function bracket($tournament_id)
    {
        if (!in_array(session()->get('role'), ['admin', 'mitra'])) return redirect()->to('/login');

        $db = \Config\Database::connect();
        $data['tournament'] = $this->tournamentModel->find($tournament_id);
        
        // Ambil data pertandingan yang sudah di-generate
        $data['matches'] = $db->table('tournament_matches tm')
            ->select('tm.*, p1.team_name as team1, p2.team_name as team2')
            ->join('tournament_participants p1', 'p1.id = tm.player1_id', 'left')
            ->join('tournament_participants p2', 'p2.id = tm.player2_id', 'left')
            ->where('tm.tournament_id', $tournament_id)
            ->orderBy('tm.round', 'ASC')
            ->orderBy('tm.match_number', 'ASC')
            ->get()->getResultArray();

        // Hitung total peserta yang sudah "approved"
        $data['approved_count'] = $db->table('tournament_participants')
            ->where('tournament_id', $tournament_id)
            ->where('status', 'approved')
            ->countAllResults();

        return view('backend/admin/tournaments/bracket', $data);
    }

    // Fungsi Generate Bracket Otomatis (Memasangkan Peserta)
    public function generateBracket($tournament_id)
    {
        if (!in_array(session()->get('role'), ['admin', 'mitra'])) return redirect()->to('/login');

        $db = \Config\Database::connect();
        
        // Ambil peserta yang disetujui
        $participants = $db->table('tournament_participants')
                           ->where('tournament_id', $tournament_id)
                           ->where('status', 'approved')
                           ->get()->getResultArray();

        $count = count($participants);
        if ($count < 2) {
            return redirect()->back()->with('error', 'Peserta disetujui minimal 2 tim untuk membuat bracket.');
        }

        // Acak urutan peserta agar adil
        shuffle($participants);

        $matchModel = new \App\Models\TournamentMatchModel();
        
        // Hapus bracket lama jika admin men-generate ulang
        $matchModel->where('tournament_id', $tournament_id)->delete();

        $matchNumber = 1;
        // Pasangkan peserta 2 per 2 untuk Ronde 1
        for ($i = 0; $i < $count; $i += 2) {
            $player1 = $participants[$i]['id'];
            $player2 = isset($participants[$i+1]) ? $participants[$i+1]['id'] : null; // null jika jumlah ganjil (dapat BYE)

            $matchModel->save([
                'tournament_id' => $tournament_id,
                'round'         => 1,
                'match_number'  => $matchNumber,
                'player1_id'    => $player1,
                'player2_id'    => $player2,
                'status'        => 'pending'
            ]);
            $matchNumber++;
        }

        return redirect()->back()->with('success', 'Bagan/Bracket Turnamen berhasil di-generate secara acak!');
    }

    // Fungsi Update Skor Pertandingan
    public function updateScore()
    {
        if (!in_array(session()->get('role'), ['admin', 'mitra'])) return redirect()->to('/login');

        $matchId = $this->request->getPost('match_id');
        $score1 = $this->request->getPost('score1');
        $score2 = $this->request->getPost('score2');
        $winnerId = $this->request->getPost('winner_id');

        $matchModel = new \App\Models\TournamentMatchModel();
        $matchModel->update($matchId, [
            'score1' => $score1,
            'score2' => $score2,
            'winner_id' => $winnerId,
            'status' => 'completed'
        ]);

        return redirect()->back()->with('success', 'Skor berhasil diperbarui!');
    } 
}