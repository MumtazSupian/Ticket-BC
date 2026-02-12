<?php

namespace Database\Seeders;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        if (!$user) {
            $user = User::create([
                'name' => 'Admin EliteTix',
                'email' => 'admin@elitetix.com',
                'password' => bcrypt('password'),
            ]);
        }

        Ticket::create([
            'user_id' => $user->id,
            'title' => 'Tiket Konser Bruno Mars Bermasalah',
            'description' => 'QR Code tidak bisa di-scan di gerbang utama.',
            'status' => 'open',
            'priority' => 'high',
        ]);

        Ticket::create([
            'user_id' => $user->id,
            'title' => 'Refund Tiket Coldplay',
            'description' => 'Saya ingin mengajukan pengembalian dana karena konser batal.',
            'status' => 'in_progress',
            'priority' => 'medium',
        ]);

        Ticket::create([
            'user_id' => $user->id,
            'title' => 'Ganti Nama Pemesan',
            'description' => 'Salah ketik nama saat pembelian tiket festival.',
            'status' => 'closed',
            'priority' => 'low',
        ]);
    }
}