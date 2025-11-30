<?php
require_once "Section.php";

class Portfolio extends Section {

    public function render() {
        return "
===================== PORTFOLIO KAMI =====================

1) Peralatan Servis Profesional
Kami menggunakan alat modern seperti solder rework station, ultrasonic cleaner, 
dan microscope digital untuk hasil servis presisi.

2) Proyek: Laptop Tidak Menyala
Perbaikan motherboard laptop yang tidak menyala. Setelah diagnosis dan 
penggantian komponen IC power, laptop kembali normal.

3) Servis AC Rumah Tangga
Pembersihan dan pengisian freon ulang dengan alat kalibrasi tekanan digital agar 
performa AC kembali optimal.
";
    }
}
