<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Chatbot extends Controller
{
    public function send()
    {
        $message = strtolower(trim($this->request->getPost('message')));

        $reply   = "Maaf kak, pertanyaannya belum bisa saya jawab 🙏";
        $unknown = true;

        // =========================
        // RULE CHATBOT KONTRAKAN
        // =========================

        if (str_contains($message, 'perbulan') || str_contains($message, 'harga')) {
            $reply = "Untuk harga sewa kamar berbeda-beda ya kak, bisa dicek di masing-masing kamar 😊";
            $unknown = false;
        } elseif (str_contains($message, 'tahunan')) {
            $reply = "Mohon maaf, untuk saat ini belum bisa ya kak 🙏";
            $unknown = false;
        } elseif (str_contains($message, '3 orang') || str_contains($message, 'bertiga')) {
            $reply = "Bisa kak, tapi jika tinggal dengan istri juga anak harus disertai syarat sudah menikah dan melampirkan surat nikahnya ya  🙏";
            $unknown = false;
        } elseif (str_contains($message, 'aturan') || str_contains($message, 'bebas')) {
            $reply = "Ada aturan dasar kak, demi kenyamanan bersama 😊";
            $unknown = false;
        } elseif (str_contains($message, 'syarat')) {
            $reply = "Syaratnya cukup isi semua yang ada di form pengajuan sewa ya kak 👍";
            $unknown = false;
        }

        return $this->response->setJSON([
            'reply'   => $reply,
            'unknown' => $unknown
        ]);
    }
}
