<?php
return [
 'required'=>'Kolom :attribute wajib diisi.','required_if'=>'Kolom :attribute wajib diisi saat :other bernilai :value.',
 'email'=>'Kolom :attribute harus berupa alamat email yang valid.','unique'=>'Nilai :attribute sudah digunakan.',
 'integer'=>'Kolom :attribute harus berupa angka bulat.','min'=>['numeric'=>':attribute minimal :min.','string'=>':attribute minimal :min karakter.','file'=>'Ukuran :attribute minimal :min KB.'],
 'max'=>['numeric'=>':attribute maksimal :max.','string'=>':attribute maksimal :max karakter.','file'=>'Ukuran :attribute maksimal :max KB.'],
 'between'=>['numeric'=>':attribute harus antara :min dan :max.'],'confirmed'=>'Konfirmasi :attribute tidak cocok.',
 'in'=>'Pilihan :attribute tidak valid.','exists'=>'Pilihan :attribute tidak ditemukan.','file'=>'Kolom :attribute harus berupa file.',
 'image'=>'Kolom :attribute harus berupa gambar.','mimes'=>'Format :attribute harus salah satu dari: :values.',
 'regex'=>'Format :attribute tidak valid.','date_format'=>'Format tanggal :attribute harus :format.',
 'after_or_equal'=>':attribute harus sesudah atau sama dengan :date.','not_in'=>'Nilai :attribute tidak diperbolehkan.',
 'attributes'=>['name'=>'nama','email'=>'email','password'=>'kata sandi','password_confirmation'=>'konfirmasi kata sandi','whatsapp'=>'nomor WhatsApp','payment_method_id'=>'metode pembayaran','quantity'=>'jumlah','proof'=>'bukti pembayaran','category_id'=>'kategori','price'=>'harga','image'=>'gambar','change'=>'perubahan stok','reason'=>'alasan','from'=>'tanggal awal','to'=>'tanggal akhir']
];
