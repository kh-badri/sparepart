import sys
import pandas as pd
from mlxtend.frequent_patterns import apriori, association_rules
import mysql.connector
import json

# [WAJIB DIUBAH] Sesuaikan dengan koneksi database Anda
DB_CONFIG = {
    'host': 'localhost',
    'user': 'root',         # Ganti dengan user DB Anda
    'password': '',         # Ganti dengan password DB Anda
    'database': 'sparepart_db' # GANTI dengan nama database Anda
}

def run_apriori(min_support, min_confidence, min_lift):
    db = None
    try:
        # 1. Koneksi ke Database
        db = mysql.connector.connect(**DB_CONFIG)
        
        # 2. Baca SEMUA data dari tabel
        query = "SELECT * FROM dataset_sparepart"
        df = pd.read_sql(query, db)

        if df.empty:
            return {"status": "error", "message": "Dataset kosong, tidak ada data untuk dianalisis."}

        # 3. Buang kolom non-data secara dinamis
        columns_to_drop = ['id', 'tanggal', 'created_at', 'updated_at']
        df = df.drop(columns=columns_to_drop, errors='ignore')

        # 4. Konversi semua kolom (0/1) ke boolean (False/True)
        df = df.astype(bool)

        # 5. [TERAPKAN RUMUS 1: SUPPORT]
        frequent_itemsets = apriori(df, min_support=min_support, use_colnames=True)

        if frequent_itemsets.empty:
            return {"status": "info", "message": f"Tidak ada itemset yang memenuhi Support minimum ({min_support}). Coba turunkan nilainya."}

        # 6. [TERAPKAN RUMUS 2 & 3: CONFIDENCE & LIFT]
        rules = association_rules(frequent_itemsets, metric="confidence", min_threshold=min_confidence)
        rules = rules[rules['lift'] >= min_lift]

        if rules.empty:
            return {"status": "info", "message": f"Tidak ada aturan yang memenuhi Confidence ({min_confidence}) DAN Lift ({min_lift}). Coba turunkan nilainya."}

        # 7. [TERAPKAN KETENTUAN 1: Filter 1-ke-Banyak]
        rules['antecedent_len'] = rules['antecedents'].apply(lambda x: len(x))
        rules_filtered = rules[
            (rules['antecedent_len'] == 1)
        ].copy() 

        if rules_filtered.empty:
             return {"status": "info", "message": "Analisis berhasil, namun tidak menemukan aturan 1-ke-Banyak yang kuat."}

        # Bersihkan frozenset 
        rules_filtered['antecedents'] = rules_filtered['antecedents'].apply(lambda x: list(x)[0]) # Menjadi string 'gejala_A'
        rules_filtered['consequents'] = rules_filtered['consequents'].apply(lambda x: list(x)) # Menjadi LIST ['part_A', 'part_B']
        
        # 8. [TERAPKAN KETENTUAN 2: Filter Gejala -> Sparepart]
        gejala_fields = [
            'mesin_susah_menyala', 'pengapian_bermasalah', 'rem_blong_tidak_berfungsi',
            'rem_berdecit', 'rem_tidak_pakem', 'kopling_selip', 'transmisi_berisik',
            'roda_goyang', 'starter_mati', 'lampu_mati', 'servis_rutin'
        ]
        sparepart_fields = [
            'busi', 'koil', 'cdi', 'soket_pengapian',
            'kampas_rem', 'minyak_rem', 'piringan_cakram', 'kabel_rem',
            'kampas_kopling', 'gear_set', 'bearing',
            'aki', 'bohlam', 'oli', 'filter_udara', 'filter_oli'
        ]

        # Terapkan filter IF [Gejala]
        is_gejala = rules_filtered['antecedents'].isin(gejala_fields)
        
        # Terapkan filter THEN [Sparepart(s)]
        def all_are_spareparts(consequent_list):
            return all(item in sparepart_fields for item in consequent_list)
        
        is_sparepart = rules_filtered['consequents'].apply(all_are_spareparts)
        
        rules_final = rules_filtered[is_gejala & is_sparepart]

        if rules_final.empty:
            return {"status": "info", "message": "Menemukan aturan, tapi tidak ada yang sesuai format [Gejala] -> [Sparepart(s)]."}

        # 9. [PERBAIKAN] Urutkan Aturan (TANPA HAPUS DUPLIKAT)
        # Filter "drop_duplicates" telah dihapus
        
        # Urutkan berdasarkan Confidence (tertinggi ke terendah)
        rules_sorted = rules_final.sort_values(by='confidence', ascending=False)
        
        # 10. Persiapan Database
        # Ubah list ['part_A', 'part_B'] menjadi string "part_A, part_B"
        # KITA GUNAKAN 'rules_sorted' (semua aturan), BUKAN 'rules_deduplicated'
        rules_sorted['consequents'] = rules_sorted['consequents'].apply(lambda x: ', '.join(x))
        rules_to_db = rules_sorted[['antecedents', 'consequents', 'support', 'confidence', 'lift']]

        # 11. Simpan hasil ke tabel 'aturan_apriori'
        cursor = db.cursor()
        cursor.execute("TRUNCATE TABLE aturan_apriori")

        sql_insert = "INSERT INTO aturan_apriori (antecedents, consequents, support, confidence, lift) VALUES (%s, %s, %s, %s, %s)"
        data_tuples = [tuple(row) for row in rules_to_db.itertuples(index=False)]
        
        cursor.executemany(sql_insert, data_tuples)
        db.commit()
        cursor.close()

        # [PERBAIKAN] Ubah pesan sukses
        return {"status": "success", "message": f"Analisis berhasil! Ditemukan {len(data_tuples)} SEMUA aturan (termasuk duplikat gejala)."}

    except mysql.connector.Error as err:
        return {"status": "error", "message": f"Database Error: {err}"}
    except Exception as e:
        return {"status": "error", "message": f"Python Error: {e}"}
    finally:
        if db and db.is_connected():
            db.close()

if __name__ == "__main__":
    try:
        min_support_arg = float(sys.argv[1])
        min_confidence_arg = float(sys.argv[2])
        min_lift_arg = float(sys.argv[3]) 
        
        result = run_apriori(min_support_arg, min_confidence_arg, min_lift_arg)
        
        print(json.dumps(result))

    except IndexError:
        print(json.dumps({"status": "error", "message": "Error: Support, Confidence, dan Lift wajib diisi."}))
    except ValueError:
        print(json.dumps({"status": "error", "message": "Error: Support, Confidence, dan Lift harus berupa angka (misal: 0.1)."}))
    except Exception as e:
        print(json.dumps({"status": "error", "message": f"Fatal Error: {e}"}))