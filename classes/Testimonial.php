<?php
require_once "Section.php";

class Testimonial extends Section {

    public function render() {
        return "
===================== ULASAN PELANGGAN =====================

Rina (Jakarta • 2 hari lalu)
\"Pelayanan cepat dan ramah! Laptop saya jadi seperti baru lagi\"

Budi (Bandung • 1 minggu lalu)
\"Teknisi profesional dan jujur. Sangat puas, highly recommended!\"

Andi (Surabaya • 3 minggu lalu)
\"Pelayanan oke, cuma antri agak lama. Tapi hasilnya bagus banget\"
";
    }
}
