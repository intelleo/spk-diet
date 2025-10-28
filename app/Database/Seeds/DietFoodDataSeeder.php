<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DietFoodDataSeeder extends Seeder
{
  public function run()
  {
    $db = \Config\Database::connect();

    // Hapus data lama untuk update
    $db->table('diet_food_recommendations')->truncate();

    // Data makanan yang boleh/hindari sesuai datasetReal.md
    $foodData = [
      // A1: Diet Rendah Garam (Hipertensi) - sesuai datasetReal.md
      [
        'jenis_diet' => 'A1',
        'kategori' => 'allowed',
        'makanan' => 'Nasi merah, sayur bening, ikan kukus, tahu/tempe rebus, buah segar, air putih',
      ],
      [
        'jenis_diet' => 'A1',
        'kategori' => 'restricted',
        'makanan' => 'Makanan tinggi garam (ikan asin, telur asin, sambal), makanan olahan (sosis, nugget, bakso instan), makanan cepat saji, gorengan, minuman manis, santan kental',
      ],

      // Data alergi sesuai datasetReal.md
      [
        'jenis_diet' => 'allergy',
        'kategori' => 'restricted',
        'makanan' => 'Seafood: Udang, cumi, kepiting. Telur: Telur ayam/bebek. Susu/Laktosa: Susu, keju, yogurt. Kacang Tanah: Kacang tanah, mede. Gluten: Roti gandum, mie terigu',
      ],
      [
        'jenis_diet' => 'allergy',
        'kategori' => 'allowed',
        'makanan' => 'Seafood: Ikan tawar, ayam kukus. Telur: Tahu, tempe. Susu/Laktosa: Susu kedelai. Kacang Tanah: Jagung, kentang rebus. Gluten: Nasi, singkong',
      ],

      // A2: Diet DM (Diabetes) - sesuai datasetReal.md
      [
        'jenis_diet' => 'A2',
        'kategori' => 'allowed',
        'makanan' => 'Nasi merah, ayam tanpa kulit, sayur rebus, buah rendah gula (apel, pir, alpukat), susu rendah lemak tanpa gula',
      ],
      [
        'jenis_diet' => 'A2',
        'kategori' => 'restricted',
        'makanan' => 'Buah tinggi gula (durian, mangga matang, anggur), makanan bersantan kental, gorengan, makanan bertepung tinggi',
      ],

      // A3: Diet Rendah Kalori (Obesitas) - sesuai datasetReal.md
      [
        'jenis_diet' => 'A3',
        'kategori' => 'allowed',
        'makanan' => 'Nasi merah porsi kecil, sayur rebus, ikan kukus, buah rendah kalori, yogurt rendah lemak, air putih min. 2L/hari',
      ],
      [
        'jenis_diet' => 'A3',
        'kategori' => 'restricted',
        'makanan' => 'Gorengan, makanan cepat saji, minuman manis, snack tinggi kalori, karbohidrat berlebih',
      ],

      // Data riwayat penyakit sesuai datasetReal.md (mengikuti kategori dari tabel)
      [
        'jenis_diet' => 'riwayat',
        'kategori' => 'restricted',
        'makanan' => 'Kolesterol Tinggi: Gorengan, santan, daging berlemak. Asam Urat: Jeroan, sarden, emping. Maag/Asam Lambung: Makanan pedas, asam, kopi, minuman bersoda. Ginjal Ringan: Garam, daging merah, jeroan. Diabetes Turunan: Gula, nasi putih berlebihan, minuman manis. Hipertensi Turunan: Makanan tinggi natrium, makanan instan',
      ],
      [
        'jenis_diet' => 'riwayat',
        'kategori' => 'allowed',
        'makanan' => 'Kolesterol Tinggi: Ikan kukus, ayam tanpa kulit, tahu tempe kukus, sayur hijau. Asam Urat: Ayam kukus, tempe, sayur bayam, kentang rebus. Maag/Asam Lambung: Nasi putih lembek, sayur bening, pisang, singkong rebus. Anemia: Bayam, hati ayam, daging sapi tanpa lemak, kacang hijau. Ginjal Ringan: Sayur rebus, tahu kukus, nasi merah, buah pepaya. Diabetes Turunan: Nasi merah, ubi rebus, buah rendah gula. Hipertensi Turunan: Nasi merah, ikan kukus, sayur bening',
      ],
    ];

    // Insert makanan
    foreach ($foodData as $data) {
      $db->table('diet_food_recommendations')->insert($data);
    }

    // Data jadwal makan
    $scheduleData = [
      // A1: Diet Rendah Garam - Pagi
      ['jenis_diet' => 'A1', 'waktu_makan' => 'Pagi', 'menu' => 'Oatmeal + pisang + teh tawar', 'kalori' => 250],
      ['jenis_diet' => 'A1', 'waktu_makan' => 'Pagi', 'menu' => 'Bubur ayam tanpa garam + telur rebus + air putih', 'kalori' => 300],
      ['jenis_diet' => 'A1', 'waktu_makan' => 'Pagi', 'menu' => 'Nasi merah + pepes ikan + sayur bayam bening', 'kalori' => 350],

      // A1: Diet Rendah Garam - Snack Pagi
      ['jenis_diet' => 'A1', 'waktu_makan' => 'Snack Pagi', 'menu' => 'Buah pepaya / semangka potong', 'kalori' => 80],
      ['jenis_diet' => 'A1', 'waktu_makan' => 'Snack Pagi', 'menu' => 'Pisang rebus + air putih', 'kalori' => 90],

      // A1: Diet Rendah Garam - Siang
      ['jenis_diet' => 'A1', 'waktu_makan' => 'Siang', 'menu' => 'Nasi merah + ayam kukus + tumis kangkung tanpa garam', 'kalori' => 400],
      ['jenis_diet' => 'A1', 'waktu_makan' => 'Siang', 'menu' => 'Nasi putih sedikit + ikan bakar + sayur asem tanpa penyedap', 'kalori' => 450],
      ['jenis_diet' => 'A1', 'waktu_makan' => 'Siang', 'menu' => 'Sup sayur + tempe rebus + nasi merah', 'kalori' => 380],

      // A1: Diet Rendah Garam - Snack Sore
      ['jenis_diet' => 'A1', 'waktu_makan' => 'Snack Sore', 'menu' => 'Roti gandum tawar + teh tawar', 'kalori' => 120],
      ['jenis_diet' => 'A1', 'waktu_makan' => 'Snack Sore', 'menu' => 'Buah apel / jeruk', 'kalori' => 90],

      // A1: Diet Rendah Garam - Malam
      ['jenis_diet' => 'A1', 'waktu_makan' => 'Malam', 'menu' => 'Sup tahu + sayur bening bayam + buah pepaya', 'kalori' => 300],
      ['jenis_diet' => 'A1', 'waktu_makan' => 'Malam', 'menu' => 'Nasi merah + ikan kukus + lalapan timun', 'kalori' => 350],
      ['jenis_diet' => 'A1', 'waktu_makan' => 'Malam', 'menu' => 'Sup bening + tempe kukus', 'kalori' => 280],

      // A2: Diet DM - Pagi
      ['jenis_diet' => 'A2', 'waktu_makan' => 'Pagi', 'menu' => 'Telur rebus + roti gandum + pepaya', 'kalori' => 250],
      ['jenis_diet' => 'A2', 'waktu_makan' => 'Pagi', 'menu' => 'Ubi rebus + susu rendah lemak tanpa gula', 'kalori' => 300],
      ['jenis_diet' => 'A2', 'waktu_makan' => 'Pagi', 'menu' => 'Nasi merah + ayam panggang + sayur buncis rebus', 'kalori' => 350],

      // A2: Diet DM - Snack Pagi
      ['jenis_diet' => 'A2', 'waktu_makan' => 'Snack Pagi', 'menu' => 'Apel / jambu air / pir', 'kalori' => 80],
      ['jenis_diet' => 'A2', 'waktu_makan' => 'Snack Pagi', 'menu' => 'Yogurt plain + 1 sdm chia seed', 'kalori' => 100],

      // A2: Diet DM - Siang
      ['jenis_diet' => 'A2', 'waktu_makan' => 'Siang', 'menu' => 'Nasi merah + ikan panggang + sayur bayam + tahu kukus', 'kalori' => 400],
      ['jenis_diet' => 'A2', 'waktu_makan' => 'Siang', 'menu' => 'Kentang rebus + telur dadar tanpa minyak + sayur hijau', 'kalori' => 420],
      ['jenis_diet' => 'A2', 'waktu_makan' => 'Siang', 'menu' => 'Nasi jagung + ayam tanpa kulit + lalapan + sambal tanpa gula', 'kalori' => 380],

      // A2: Diet DM - Snack Sore
      ['jenis_diet' => 'A2', 'waktu_makan' => 'Snack Sore', 'menu' => 'Kacang rebus / jagung rebus', 'kalori' => 150],
      ['jenis_diet' => 'A2', 'waktu_makan' => 'Snack Sore', 'menu' => 'Pisang rebus kecil + teh hijau tawar', 'kalori' => 120],

      // A2: Diet DM - Malam
      ['jenis_diet' => 'A2', 'waktu_makan' => 'Malam', 'menu' => 'Sup ayam + sayur sop + buah apel', 'kalori' => 300],
      ['jenis_diet' => 'A2', 'waktu_makan' => 'Malam', 'menu' => 'Bubur havermut + susu skim + buah potong', 'kalori' => 280],
      ['jenis_diet' => 'A2', 'waktu_makan' => 'Malam', 'menu' => 'Nasi merah + tahu tempe rebus + sayur bening', 'kalori' => 320],

      // A3: Diet Rendah Kalori - Pagi
      ['jenis_diet' => 'A3', 'waktu_makan' => 'Pagi', 'menu' => 'Smoothie buah (pepaya + pisang + yogurt plain)', 'kalori' => 200],
      ['jenis_diet' => 'A3', 'waktu_makan' => 'Pagi', 'menu' => 'Telur rebus + roti gandum + teh hijau', 'kalori' => 230],
      ['jenis_diet' => 'A3', 'waktu_makan' => 'Pagi', 'menu' => 'Oatmeal + susu skim + apel potong', 'kalori' => 250],

      // A3: Diet Rendah Kalori - Snack Pagi
      ['jenis_diet' => 'A3', 'waktu_makan' => 'Snack Pagi', 'menu' => 'Buah potong (melon / semangka / pir)', 'kalori' => 80],
      ['jenis_diet' => 'A3', 'waktu_makan' => 'Snack Pagi', 'menu' => 'Yogurt rendah lemak', 'kalori' => 100],

      // A3: Diet Rendah Kalori - Siang
      ['jenis_diet' => 'A3', 'waktu_makan' => 'Siang', 'menu' => 'Salad sayur + dada ayam panggang + kentang rebus', 'kalori' => 350],
      ['jenis_diet' => 'A3', 'waktu_makan' => 'Siang', 'menu' => 'Nasi merah (1/2 piring) + ikan kukus + sayur bayam', 'kalori' => 400],
      ['jenis_diet' => 'A3', 'waktu_makan' => 'Siang', 'menu' => 'Sup bening + tahu tempe kukus', 'kalori' => 320],

      // A3: Diet Rendah Kalori - Snack Sore
      ['jenis_diet' => 'A3', 'waktu_makan' => 'Snack Sore', 'menu' => 'Buah apel / jambu biji', 'kalori' => 90],
      ['jenis_diet' => 'A3', 'waktu_makan' => 'Snack Sore', 'menu' => 'Kacang rebus secukupnya', 'kalori' => 120],

      // A3: Diet Rendah Kalori - Malam
      ['jenis_diet' => 'A3', 'waktu_makan' => 'Malam', 'menu' => 'Sayur rebus + telur rebus + buah pepaya', 'kalori' => 250],
      ['jenis_diet' => 'A3', 'waktu_makan' => 'Malam', 'menu' => 'Nasi merah (sedikit) + ikan panggang + lalapan', 'kalori' => 300],
      ['jenis_diet' => 'A3', 'waktu_makan' => 'Malam', 'menu' => 'Sup ayam tanpa minyak + sayur brokoli', 'kalori' => 280],
    ];

    // Insert jadwal
    foreach ($scheduleData as $data) {
      $db->table('diet_food_schedules')->insert($data);
    }
  }
}
