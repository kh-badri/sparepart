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
        
        # 2. [PERBAIKAN 1] Baca SEMUA data dari tabel, biarkan Pandas yang memfilter
        # Ini jauh lebih 'future-proof' daripada hardcode nama kolom
        query = "SELECT * FROM dataset_sparepart"
        df = pd.read_sql(query, db)

        if df.empty:
            return {"status": "error", "message": "Dataset kosong, tidak ada data untuk dianalisis."}

        # [PERBAIKAN 2] Buang kolom non-data secara dinamis
        # 'errors='ignore'' berarti skrip tidak akan error jika kolom (misal 'id') tidak ada
        columns_to_drop = ['id', 'tanggal', 'created_at', 'updated_at']
        df = df.drop(columns=columns_to_drop, errors='ignore')

        # [PERBAIKAN 3] Konversi semua kolom sparepart (0/1) ke boolean (False/True)
        # Ini adalah format input terbaik dan paling efisien untuk apriori
        df = df.astype(bool)

        # 3. Jalankan Algoritma Apriori (Logika Anda sudah benar)
        frequent_itemsets = apriori(df, min_support=min_support, use_colnames=True)

        if frequent_itemsets.empty:
            return {"status": "info", "message": f"Tidak ada itemset yang memenuhi support minimum ({min_support}). Coba turunkan nilainya."}

        # 4. Buat Aturan Asosiasi (Logika Anda sudah benar)
        rules = association_rules(frequent_itemsets, metric="confidence", min_threshold=min_confidence)

        # Filter berdasarkan Lift (Logika Anda sudah benar)
        rules = rules[rules['lift'] >= min_lift]

        if rules.empty:
            return {"status": "info", "message": f"Tidak ada aturan yang memenuhi confidence ({min_confidence}) DAN lift ({min_lift}). Coba turunkan nilainya."}

        # 5. Filter dan bersihkan hasil (Logika Anda sudah benar)
        rules['antecedent_len'] = rules['antecedents'].apply(lambda x: len(x))
        rules['consequent_len'] = rules['consequents'].apply(lambda x: len(x))
        
        rules_simple = rules[
            (rules['antecedent_len'] == 1) & (rules['consequent_len'] == 1)
        ].copy() # .copy() untuk menghindari warning

        if rules_simple.empty:
             return {"status": "info", "message": "Analisis berhasil, namun tidak menemukan aturan 1-ke-1 yang kuat."}

        # [PERBAIKAN FINAL ANDA SUDAH BENAR]
        # Ini membersihkan frozenset menjadi string ('aki')
        rules_simple['antecedents'] = rules_simple['antecedents'].apply(lambda x: list(x)[0])
        rules_simple['consequents'] = rules_simple['consequents'].apply(lambda x: list(x)[0])
        
        # Pilih kolom yang mau disimpan
        rules_to_db = rules_simple[['antecedents', 'consequents', 'support', 'confidence', 'lift']]

        # 6. Simpan hasil ke tabel 'aturan_apriori' (Logika Anda sudah benar)
        cursor = db.cursor()
        
        # Kosongkan tabel hasil sebelumnya
        cursor.execute("TRUNCATE TABLE aturan_apriori")

        # Masukkan hasil baru
        sql_insert = "INSERT INTO aturan_apriori (antecedents, consequents, support, confidence, lift) VALUES (%s, %s, %s, %s, %s)"
        
        data_tuples = [tuple(row) for row in rules_to_db.itertuples(index=False)]
        
        cursor.executemany(sql_insert, data_tuples)
        db.commit()
        cursor.close()

        return {"status": "success", "message": f"Analisis berhasil! Ditemukan {len(data_tuples)} aturan baru."}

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