<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class PrediksiPO extends Command
{
    protected $signature = 'python:prediksi_po';
    protected $description = 'Menjalankan Python script untuk prediksi PO';

    public function handle()
    {
        $pythonFile = base_path('python/prediksi_harian_po.py');
        $output = null;
        $return_var = null;

        // Gunakan path python dari virtual environment
        $pythonPath = base_path('.venv/Scripts/python.exe'); // Windows
        // Linux/Mac: $pythonPath = base_path('.venv/bin/python');

        exec("\"$pythonPath\" \"$pythonFile\"", $output, $return_var);

        if ($return_var === 0) {
            $this->info("Prediksi PO berhasil dijalankan!");
        } else {
            $this->error("Gagal menjalankan prediksi PO.");
            $this->line(implode("\n", $output));
        }
    }
}
