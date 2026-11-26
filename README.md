# Lab Sheet Pertemuan 5: Inheritance dan Method Overriding

- **Nama:** Okta Ramadhani
- **NIM:** 24.24.032095

## Diagram Hierarki Class & Komposisi

```text
[Pegawai] (+ nama, + gajiPokok, + hitungGaji(), final + info())
   ├── [Guru] (+ jamMengajar, + hitungGaji())
   ├── [Staf] (+ tunjangan, + hitungGaji())
   └── [Honorer] (+ gajiPerJam, + jamKerja, + hitungGaji())

[Sekolah] o---* [Pegawai]  (Komposisi: + tambahPegawai(Pegawai $p), + totalGaji(): float)
