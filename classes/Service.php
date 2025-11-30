<?php
require_once "Section.php";

class Service extends Section {

    private array $services;

    public function __construct() {
        $this->services = [
            [
                "title" => "Servis HP & Laptop",
                "desc"  => "Perbaikan cepat dan profesional untuk berbagai merek dan model perangkat Anda.",
                "features" => [
                    "Ganti layar & baterai",
                    "Instal ulang sistem",
                    "Bersih total & perawatan hardware"
                ]
            ],
            [
                "title" => "Servis Elektronik Rumah",
                "desc"  => "Perbaikan alat rumah tangga seperti TV, blender, dan lainnya dengan garansi kepuasan.",
                "features" => [
                    "Servis TV LED & Smart TV",
                    "Kipas, dispenser, setrika",
                    "Spare part original & garansi"
                ]
            ],
            [
                "title" => "Konsultasi Teknis",
                "desc"  => "Solusi terbaik sebelum servis dengan teknisi ahli.",
                "features" => [
                    "Diagnosa kerusakan awal",
                    "Estimasi biaya & waktu servis",
                    "Gratis konsultasi online"
                ]
            ]
        ];
    }

    public function render() {
        $output = "\n===================== LAYANAN KAMI =====================\n";

        foreach ($this->services as $s) {
            $output .= "\n{$s['title']}\n";
            $output .= "{$s['desc']}\n";

            foreach ($s['features'] as $f) {
                $output .= " - $f\n";
            }
        }

        return $output;
    }
}
